<?php

namespace App\Response;


use MarcinOrlowski\ResponseBuilder\ResponseBuilder;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class Response extends ResponseBuilder
{

    public static function successArray($data = null, string $message = null): HttpResponse
	{
		
        if (static::isArrayList($data)) {
            $newData['items'] = $data;
        }
        else {
            $newData['item'] = $data;
        }

        $response = static::asSuccess()->withData($newData); 
        
            if ($message !== null)
            {
                $response->withMessage($message);
            }

		return	$response->build();
	}
    
    private static function isArrayList($data): bool{
        
        if (!is_array($data)) {
            return false; // Not an array
        }
        
        $isArray = true;
        foreach ($data as $element) {
            if (!is_array($element)) {
                $isArray  = false;
                break;
            }
        }
        
        return $isArray; // No sub-arrays found
    } 

    public static function created($data = null, string $message = null): HttpResponse
	{
		
        $message = $message. " has been added successfully";
        
        return static::asSuccess()
			->withData($data)
            ->withMessage($message)
			->build();
	}


    public static function updated($data = null, string $message = null): HttpResponse
	{
		
        $message = $message. " has been updated successfully";
        return static::asSuccess()
			->withData($data)
            ->withMessage($message)
			->build();
	}

    public static function deleteSuccess(string $message = null): HttpResponse
	{
        $message = $message. " has been deleted successfully";
        return static::asSuccess(204)
            ->withMessage($message)
			->build();
	}

    public static function deleteError(string $message = null): HttpResponse
	{
        $message = $message. " has not been deleted, Record not found";
        return static::asError(205)
            ->withMessage($message)
			->build();
	}


    public static function validationError($errors = null, string $message = null): HttpResponse
    {
        // Use the null coalescing operator to provide a default message
        $message = $message == null ? "Form Validation error" : $message ." Validation error";

        // Ensure $errors is an array or an empty array if not provided
        $errors = $errors ?? [];

        // Build the response array
        $response = [
            'success' => false,
            'message' => $message,
            'code' => 200,  // Assuming 422 is the status code for validation errors
            'locale' => 'en',
            'errors' => $errors,
        ];

        // Return the JSON response
        return response()->json($response, 200);
    }

    public static function errorDataNotFound(string $message = null): HttpResponse
	{   
        $message = $message == null ? "Data not found" : $message;

        $data = $data ?? (object) [];  
              
        $response = [
            'success' => false,
            'message' => $message, 
            'code' => 200,
            'locale' => 'en',
            'data' => $data,
        ];

        return response()->json($response, 200);
         
	}

    public static function customeError(string $message = null, $data = null): HttpResponse
	{   
        $message = $message == null ? "Something went wrong" : $message;

        $data = $data ?? (object) [];  
              
        $response = [
            'success' => false,
            'message' => $message, 
            'code' => 200,
            'locale' => 'en',
            'data' => $data,
        ];

        return response()->json($response, 200);
         
	}

     

}