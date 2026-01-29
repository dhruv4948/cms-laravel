<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class GenerateApiResources extends Command
{
    protected $signature = 'skillsLink:api
                            {name : The name of the resource to generate}
                            {--fields-file= : Path to the JSON fields file}
                            {--prefix= : The prefix for the resource}';

    protected $description = 'Generate API resources like models, controllers, repositories, and migrations for CRUD operations.';

    protected $prefix;
    protected $namespace;
    protected $name;

    public function handle()
    {
        $this->name = $this->argument('name');
        $fieldsFile = $this->option('fields-file');
        $this->prefix = $this->option('prefix');

        // Validate inputs
        if (!$fieldsFile || !$this->prefix) {
            $this->error('Both --fields-file and --prefix options are required.');
            return 1;
        }

        if (!File::exists($fieldsFile)) {
            $this->error("Fields file not found: {$fieldsFile}");
            return 1;
        }

        try {
            $fields = json_decode(
                File::get($fieldsFile),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (\Exception $e) {
            $this->error("Invalid JSON in fields file: " . $e->getMessage());
            return 1;
        }

        // Convert prefix to namespace format
        $this->namespace = str_replace('/', '\\', $this->prefix);

        try {

            $this->createDirectories();
            $this->generateController();
            $this->generateModel($fields);
            $this->generateRepository();
            $this->generateRequest($fields);
            $this->generateTransformer($fields);
            $this->generateMigration($fields);

            $this->info('All resources generated successfully!');

            if ($this->confirm('Would you like to run the migration now?')) {
                $this->info('Running migration...');
                Artisan::call('migrate');
                $this->info('Migration completed successfully!');
            }

            return 0;

        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            return 1;
        }
    }

    protected function createDirectories()
    {
        $directories = [
            app_path("Http/Controllers/{$this->prefix}"),
            app_path("Http/Requests/{$this->prefix}"),
            app_path("Models/{$this->prefix}"),
            app_path("Repositories/{$this->prefix}"),
            app_path("Transformers/{$this->prefix}")
        ];

        foreach ($directories as $directory) {
            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
        }
    }

    protected function generateController()
    {
        $controllerPath = app_path(
            "Http/Controllers/{$this->prefix}/{$this->name}Controller.php"
        );

        $stub = <<<EOT
<?php

namespace App\Http\Controllers\\{$this->namespace};

use App\Http\Controllers\Controller;
use App\Http\Requests\\{$this->namespace}\\{$this->name}Request;
use App\Repositories\\{$this->namespace}\\{$this->name}Repository;
use App\Transformers\\{$this->namespace}\\{$this->name}Transformer;
use App\Response\Response;

class {$this->name}Controller extends Controller
{
    protected \$repository;
    protected \$transformer;

    public function __construct(
        {$this->name}Repository \$repository,
        {$this->name}Transformer \$transformer
    ) {
        \$this->repository = \$repository;
        \$this->transformer = \$transformer;
    }

    public function index()
    {
        \$data = \$this->repository->all();
        return Response::successArray(\$data);
    }

    public function store({$this->name}Request \$request)
    {
        \$mappedData = \$this->transformer->mapModel(\$request);

        \$data = \$this->repository->create(\$mappedData);

        return Response::successArray(
            \$data,
            '{$this->name} created successfully',
            201
        );
    }

    public function show(int \$id)
    {
        \$data = \$this->repository->find(\$id);
        return Response::successArray(\$data);
    }

    public function update({$this->name}Request \$request, int \$id)
    {
        \$mappedData = \$this->transformer->mapModel(\$request);

        \$data = \$this->repository->update(\$id, \$mappedData);

        return Response::successArray(
            \$data,
            '{$this->name} updated successfully'
        );
    }

    public function destroy(int \$id)
    {
        \$this->repository->delete(\$id);

        return Response::successArray(
            '{$this->name} deleted successfully'
        );
    }
}
EOT;

        File::put($controllerPath, $stub);
        $this->info("Controller created successfully!");
    }

    protected function generateModel($fields)
    {
        $modelPath = app_path(
            "Models/{$this->prefix}/{$this->name}.php"
        );

        $fillableFields = collect($fields)
            ->where('fillable', true)
            ->pluck('name')
            ->map(fn($field) => "'" . $field . "'")
            ->implode(', ');

        $stub = <<<EOT
<?php

namespace App\Models\\{$this->namespace};

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class {$this->name} extends Model
{
    use HasFactory;

    protected \$fillable = [{$fillableFields}];
}
EOT;

        File::put($modelPath, $stub);
        $this->info("Model created successfully!");
    }

    protected function generateRepository()
    {
        $repositoryPath = app_path(
            "Repositories/{$this->prefix}/{$this->name}Repository.php"
        );

        $stub = <<<EOT
<?php

namespace App\Repositories\\{$this->namespace};

use App\Models\\{$this->namespace}\\{$this->name};
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class {$this->name}Repository
{
    protected \$model;

    public function __construct({$this->name} \$model)
    {
        \$this->model = \$model;
    }

    public function all(): Collection
    {
        return \$this->model->all();
    }

    public function find(int \$id): Model
    {
        return \$this->model->findOrFail(\$id);
    }

    public function create(array \$data): Model
    {
        return \$this->model->create(\$data);
    }

    public function update(int \$id, array \$data): Model
    {
        \$record = \$this->find(\$id);
        \$record->update(\$data);

        return \$record;
    }

    public function delete(int \$id): bool
    {
        return \$this->find(\$id)->delete();
    }
}
EOT;

        File::put($repositoryPath, $stub);
        $this->info("Repository created successfully!");
    }

    protected function generateRequest($fields)
    {
        $requestPath = app_path(
            "Http/Requests/{$this->prefix}/{$this->name}Request.php"
        );

        $rules = collect($fields)
            ->where('fillable', true)
            ->map(function ($field) {
                $validations = empty($field['validations'])
                    ? 'nullable'
                    : $field['validations'];

                return "            '{$field['name']}' => '{$validations}'";
            })
            ->implode(",\n");

        $stub = <<<EOT
<?php

namespace App\Http\Requests\\{$this->namespace};

use Illuminate\Foundation\Http\FormRequest;

class {$this->name}Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
{$rules}
        ];
    }
}
EOT;

        File::put($requestPath, $stub);
        $this->info("Request created successfully!");
    }

    protected function generateTransformer($fields)
    {
        $transformerPath = app_path(
            "Transformers/{$this->prefix}/{$this->name}Transformer.php"
        );

        $transformFields = collect($fields)
            ->where('fillable', true)
            ->map(function ($field) {
                $name = $field['name'];
                return "            '{$name}' => \$request->{$name}";
            })
            ->implode(",\n");

        $stub = <<<EOT
<?php

namespace App\Transformers\\{$this->namespace};

use Illuminate\Http\Request;

class {$this->name}Transformer
{
    public function mapModel(Request \$request)
    {
        return [
{$transformFields}
        ];
    }
}
EOT;

        File::ensureDirectoryExists(dirname($transformerPath));
        File::put($transformerPath, $stub);

        $this->info("Transformer created successfully!");
    }

    protected function generateMigration($fields)
    {
        $tableName = Str::snake(Str::plural($this->name));

        $migrationName =
            date('Y_m_d_His') . "_create_{$tableName}_table.php";

        $migrationPath =
            database_path("migrations/{$migrationName}");

        $tableFields = collect($fields)
            ->map(function ($field) {

                $type = $field['dbType'];
                $name = $field['name'];

                if ($name === 'id' && $type === 'increments') {
                    return "\$table->id();";
                }

                if (in_array($name, ['created_at', 'updated_at'])) {
                    return null;
                }

                $column = "\$table->{$type}('{$name}')";

                if (!empty($field['nullable'])) {
                    $column .= "->nullable()";
                }

                return $column . ";";
            })
            ->filter()
            ->map(fn($line) => "            " . $line)
            ->implode("\n");

        $stub = <<<EOT
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('{$tableName}', function (Blueprint \$table) {

{$tableFields}

            \$table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('{$tableName}');
    }
};
EOT;

        File::put($migrationPath, $stub);
        $this->info("Migration created successfully!");
    }
}
