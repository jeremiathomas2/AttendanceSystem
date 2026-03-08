<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = Auth::user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Authentication required'
                ], 401);
            }
            
            return redirect()->route('login');
        }

        // Check if user is active
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Account is deactivated'
                ], 403);
            }
            
            return redirect()->route('login')->with('error', 'Your account has been deactivated.');
        }

        // Check role-based permissions
        switch ($role) {
            case 'super_admin':
                if (!$user->isSuperAdmin()) {
                    return $this->unauthorizedResponse($request);
                }
                break;
            case 'admin':
                if (!$user->isAdmin()) {
                    return $this->unauthorizedResponse($request);
                }
                break;
            case 'manager':
                if (!$user->isManager()) {
                    return $this->unauthorizedResponse($request);
                }
                break;
            case 'supervisor':
                if (!in_array($user->role, ['supervisor', 'manager', 'admin', 'super_admin'])) {
                    return $this->unauthorizedResponse($request);
                }
                break;
            case 'user':
                // All authenticated users can access
                break;
            default:
                return $this->unauthorizedResponse($request);
        }

        return $next($request);
    }

    /**
     * Return unauthorized response
     */
    private function unauthorizedResponse(Request $request): Response
    {
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Insufficient permissions'
            ], 403);
        }

        return redirect()->route('dashboard')->with('error', 'Insufficient permissions to access this page.');
    }
}
