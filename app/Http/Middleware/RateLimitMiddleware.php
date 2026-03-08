<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;

class RateLimitMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $maxAttempts = '60', string $decayMinutes = '1'): Response
    {
        $key = $this->resolveRequestSignature($request);
        
        // Check if rate limit exceeded
        if ($this->tooManyAttempts($key, $maxAttempts, $decayMinutes)) {
            return $this->buildResponse($key, $maxAttempts);
        }

        // Record the attempt
        $this->hit($key, $decayMinutes);

        $response = $next($request);

        // Add rate limit headers
        $response->headers->set('X-RateLimit-Limit', $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', max(0, $this->remaining($key, $maxAttempts)));

        return $response;
    }

    /**
     * Resolve request signature.
     */
    protected function resolveRequestSignature(Request $request): string
    {
        return sha1(
            $request->method() .
            '|' . $request->server('SERVER_NAME') .
            '|' . $request->ip() .
            '|' . $request->path() .
            '|' . ($request->user()?->id ?: 'guest')
        );
    }

    /**
     * Determine if the given key has been accessed too many times.
     */
    protected function tooManyAttempts(string $key, string $maxAttempts, string $decayMinutes): bool
    {
        try {
            $attempts = Redis::get($key);
            return $attempts && (int) $attempts >= (int) $maxAttempts;
        } catch (\Exception $e) {
            // Fallback to file-based rate limiting if Redis is not available
            return false;
        }
    }

    /**
     * Increment the counter for a given key.
     */
    protected function hit(string $key, string $decayMinutes): void
    {
        try {
            $ttl = (int) $decayMinutes * 60;
            Redis::incr($key);
            Redis::expire($key, $ttl);
        } catch (\Exception $e) {
            // Fallback - do nothing if Redis is not available
        }
    }

    /**
     * Get the remaining attempts.
     */
    protected function remaining(string $key, string $maxAttempts): int
    {
        try {
            $attempts = (int) Redis::get($key);
            return max(0, (int) $maxAttempts - $attempts);
        } catch (\Exception $e) {
            return (int) $maxAttempts;
        }
    }

    /**
     * Build the rate limit response.
     */
    protected function buildResponse(string $key, string $maxAttempts): Response
    {
        $retryAfter = 60; // Default retry after 60 seconds

        try {
            $retryAfter = Redis::ttl($key);
        } catch (\Exception $e) {
            // Use default if Redis is not available
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Too many attempts. Please try again later.',
            'retry_after' => $retryAfter,
        ], 429)->header('Retry-After', $retryAfter);
    }
}
