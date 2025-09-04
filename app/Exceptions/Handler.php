<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->renderable(function (ValidationException $e, $request) {
            return $this->convertValidationExceptionToResponse($e, $request);
        });

        $this->renderable(function (UnauthorizedException $e, $request) {
            return response()->json([
                'message' => 'ليس لديك صلاحية لتنفيذ هذا الإجراء.',
            ], 403);
        });
    }
    protected function convertValidationExceptionToResponse(ValidationException $e, $request)
    {
        $errors = $e->errors();
        $messages = $e->validator->errors()->toArray();

        if ($request->expectsJson()) {
            $firstMessage = array_values($messages)[0] ?? '';
            $firstMessage = is_array($firstMessage) ? array_values($firstMessage)[0] : $firstMessage;
            return new JsonResponse([
                'status'  => false,
                'message' => $firstMessage,
                'errors'  => $errors,
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $this->invalid($request, $e);
    }
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof TooManyRequestsHttpException) {
            return response()->json(
                [
                    'status' => false,
                    'error' => 'Too many requests. Please try again later.',
                    'data' => null
                ],
                429
            );
        }

        return parent::render($request, $exception);
    }


}
