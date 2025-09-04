<?php

namespace App\Traits;

use Illuminate\Http\Response;

trait baseApiResponse
{

    /**
     * Building success response
     * @param $data
     * @param int $code
     * @return JsonResponse
     */

    public function successResponse($message = null, $data = null, $statusCode = Response::HTTP_OK)
    {



        return response()->json([

            'status' => true,
            'message' => $message,
            'data' => $data,

        ], $statusCode);
    }

    /**
     * Building success response
     * @param $data
     * @param int $code
     * @return JsonResponse
     */


     public function errorResponse($message = null, $statusCode = Response::HTTP_NOT_FOUND)
     {
         return response()->json([
             'status' => false,
             'message' => $message,
             'data' => null
         ], $statusCode);
     }
     public function handleNotFound($model, $statusCode = Response::HTTP_NOT_FOUND)
     {

         return response()->json([
             'status' => false,
             'message' => $model . ' ' . 'Not Found !',
             'data' => null
         ], $statusCode);
     }
     public function validationErrorResponse($errors, $message = 'Validation error', $statusCode =
     Response::HTTP_UNPROCESSABLE_ENTITY)
     {
         $response = [
             'status' => false,
             'message' => $message,
             'data' => [
                 'errors' => $errors,
             ],
         ];

         return response()->json($response, $statusCode);
     }
}
