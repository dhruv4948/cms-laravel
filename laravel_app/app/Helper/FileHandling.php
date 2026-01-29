<?php

namespace App\Helper;

use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class FileHandling
{

    function __construct() {}

    public static function uploadMedia($filePath, $requestFile)
    {
        $uploadPath = public_path($filePath);

        if (!File::isDirectory($uploadPath)) {
            File::makeDirectory($uploadPath, 0775, true); // Create Directory if not exist            
        }

        $file = $requestFile->file('file');

        $fileName = $file->getClientOriginalName();

        $newFileName = self::generateFileName($fileName);

        $file->move($uploadPath, $newFileName);

        $newFilePath = $filePath . '/' . $newFileName;

        if (File::exists($newFilePath)) {
            $response = array();
            $response['status']     = true;
            $response['message']    = 'Image Upload Successfully';
            $response['file_name']  = $newFileName;
            return $response;
        } else {
            $response = array();
            $response['status']     = false;
            $response['message']    = 'Image Upload Error';
            return $response;
        }
    }

    public static function generateFileName($fileName)
    {

        $now        = Carbon::now()->format('YmdHis');              // Get Current Date Time
        $fileArray  = explode('.', $fileName);                       // Split file name
        $extension  = end($fileArray);                                // Get extension
        $basename   = basename($fileName, '.' . $extension);          // Get basename 

        $basename   = preg_replace('!\s+!', ' ', trim($basename));   // Remove more than one space
        $basename   = str_replace(' ', '-', $basename);              // replace Space replace with dash
        $finalName  = strtolower(trim($basename));                   // set name in lower case 

        $fileNewName = $finalName . '-' . $now . '.' . $extension;          // Set new name

        return $fileNewName;
    }
}
