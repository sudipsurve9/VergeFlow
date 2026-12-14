<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        \Illuminate\Auth\AuthenticationException::class,
        \Illuminate\Auth\Access\AuthorizationException::class,
        \Symfony\Component\HttpKernel\Exception\HttpException::class,
        \Illuminate\Database\Eloquent\ModelNotFoundException::class,
        \Illuminate\Validation\ValidationException::class,
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
        'credit_card',
        'cvv',
        'ssn',
        'api_key',
        'secret',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        // Report exceptions to external services (Sentry, etc.)
        $this->reportable(function (Throwable $e) {
            try {
                // Log to daily log file in production
                $appEnv = $_ENV['APP_ENV'] ?? getenv('APP_ENV') ?? 'local';
                $isProduction = $appEnv === 'production';
                
                if ($isProduction) {
                    $context = [
                        'message' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'exception' => get_class($e),
                    ];
                    
                    // Add request context if available
                    try {
                        if (app()->bound('request')) {
                            $request = app('request');
                            $context['url'] = $request->fullUrl();
                            $context['method'] = $request->method();
                            $context['ip'] = $request->ip();
                        }
                    } catch (\Exception $e) {
                        // Ignore
                    }
                    
                    // Add user context if available
                    try {
                        if (auth()->check()) {
                            $context['user_id'] = auth()->id();
                        }
                    } catch (\Exception $e) {
                        // Ignore
                    }
                    
                    Log::channel('daily')->error('Exception occurred', $context);
                }

                // Send to Sentry if installed and configured
                try {
                    if (app()->bound('sentry')) {
                        $sentryDsn = config('sentry.dsn');
                        if (!empty($sentryDsn)) {
                            app('sentry')->captureException($e);
                        }
                    }
                } catch (\Exception $sentryException) {
                    // Ignore Sentry errors
                }
            } catch (\Exception $logException) {
                // Silently fail if logging fails to prevent infinite loops
            }
        })->stop();

        // Handle specific exception types
        $this->renderable(function (Throwable $e, Request $request) {
            // Custom handling for API requests
            if ($request->expectsJson() || $request->is('api/*')) {
                return $this->handleApiException($e, $request);
            }
        });
    }

    /**
     * Handle API exceptions
     *
     * @param Throwable $e
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleApiException(Throwable $e, Request $request)
    {
        $statusCode = 500;
        $message = 'Internal Server Error';

        if (method_exists($e, 'getStatusCode')) {
            $statusCode = $e->getStatusCode();
        }

        $appEnv = $_ENV['APP_ENV'] ?? getenv('APP_ENV') ?? 'local';
        if (method_exists($e, 'getMessage') && $appEnv === 'local') {
            $message = $e->getMessage();
        }

        return response()->json([
            'success' => false,
            'error' => [
                'message' => $message,
                'code' => $statusCode,
            ],
        ], $statusCode);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $e)
    {
        // In production, hide sensitive error details
        try {
            $appEnv = $_ENV['APP_ENV'] ?? getenv('APP_ENV') ?? 'local';
            $isProduction = $appEnv === 'production';
            
            if ($isProduction && !$this->isHttpException($e)) {
                // Log the full error but show generic message to user
                Log::error('Unhandled exception', [
                    'exception' => get_class($e),
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);
            }
        } catch (\Exception $logException) {
            // Silently fail if logging fails
        }

        return parent::render($request, $e);
    }

    /**
     * Determine if the exception is an HTTP exception.
     *
     * @param  \Throwable  $e
     * @return bool
     */
    protected function isHttpException(Throwable $e)
    {
        return $e instanceof \Symfony\Component\HttpKernel\Exception\HttpException;
    }
}
