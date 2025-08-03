<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use App\Services\AuthService\AuthManager;
use Illuminate\Http\JsonResponse;
use App\Enums\ApiErrorCode;


abstract class ApiController extends Controller
{
    protected AuthManager $authManager;

    protected function success(?array $data, int $statusCode, array $headers = []) : JsonResponse{
        $data = $data ?? [];
        $results = array_merge(['success' => true], $data);
        return response()->json($results, $statusCode, $headers);
    }
    
    protected function error(string $message, int $statusCode, ?ApiErrorCode $errorCode = null, array $headers = [], array $errors = []) : JsonResponses{
        $result = ['success' => false, 'error_code' => $statusCode, 'error_message' => $message];
        if(!empty($errors)){
            $result['errors'] = $errors;
        }

        return response()->json($results, $statusCode, $headers);


    }
}
