<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

class AuthController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'two_factor_code' => 'nullable|string',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Check if user is active
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact administrator.',
                ]);
            }

            // Update last login information
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            // Check if two-factor authentication is enabled
            if ($user->hasTwoFactorAuth()) {
                if (!$request->filled('two_factor_code')) {
                    Auth::logout();
                    Session::put('2fa:user:id', $user->id);
                    
                    if ($request->expectsJson()) {
                        return response()->json([
                            'status' => '2fa_required',
                            'message' => 'Two-factor authentication code required',
                        ]);
                    }
                    
                    return redirect()->route('2fa.challenge');
                }

                // Verify two-factor code
                if (!$this->validateTwoFactorCode($user, $request->input('two_factor_code'))) {
                    Auth::logout();
                    
                    if ($request->expectsJson()) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Invalid two-factor authentication code',
                        ], 401);
                    }
                    
                    return back()->withErrors([
                        'two_factor_code' => 'Invalid two-factor authentication code',
                    ]);
                }
            }

            $request->session()->regenerate();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Login successful',
                    'user' => $user,
                    'permissions' => $user->getPermissions(),
                    'redirect' => route('dashboard')
                ]);
            }
            
            return redirect()->intended(route('dashboard'));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid credentials',
            ], 401);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Logged out successfully',
                'redirect' => route('login')
            ]);
        }
        
        return redirect()->route('login');
    }

    public function me(): JsonResponse
    {
        $user = Auth::user();
        
        return response()->json([
            'status' => 'success',
            'user' => $user,
            'permissions' => $user->getPermissions(),
            'roles' => User::getRoles(),
        ]);
    }

    /**
     * Show two-factor authentication challenge
     */
    public function showTwoFactorChallenge(): View
    {
        if (!Session::has('2fa:user:id')) {
            return redirect()->route('login');
        }

        return view('auth.2fa-challenge');
    }

    /**
     * Handle two-factor authentication challenge
     */
    public function handleTwoFactorChallenge(Request $request)
    {
        $request->validate([
            'two_factor_code' => 'required|string',
        ]);

        if (!Session::has('2fa:user:id')) {
            return redirect()->route('login');
        }

        $userId = Session::get('2fa:user:id');
        $user = User::find($userId);

        if (!$user) {
            Session::forget('2fa:user:id');
            return redirect()->route('login');
        }

        if ($this->validateTwoFactorCode($user, $request->input('two_factor_code'))) {
            Auth::login($user);
            Session::forget('2fa:user:id');
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'two_factor_code' => 'Invalid two-factor authentication code',
        ]);
    }

    /**
     * Enable two-factor authentication
     */
    public function enableTwoFactor(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        // Generate secret key
        $secret = $this->google2fa->generateSecretKey();
        
        // Generate QR code URL
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        return response()->json([
            'status' => 'success',
            'secret' => $secret,
            'qr_code_url' => $qrCodeUrl,
        ]);
    }

    /**
     * Confirm two-factor authentication
     */
    public function confirmTwoFactor(Request $request): JsonResponse
    {
        $request->validate([
            'secret' => 'required|string',
            'code' => 'required|string',
        ]);

        $user = Auth::user();

        if ($this->google2fa->verifyKey($request->input('secret'), $request->input('code'))) {
            $user->update([
                'two_factor_secret' => encrypt($request->input('secret')),
                'two_factor_confirmed_at' => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Two-factor authentication enabled successfully',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid verification code',
        ], 400);
    }

    /**
     * Disable two-factor authentication
     */
    public function disableTwoFactor(Request $request): JsonResponse
    {
        $request->validate([
            'password' => 'required|string',
            'code' => 'required|string',
        ]);

        $user = Auth::user();

        // Verify password
        if (!Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid password',
            ], 400);
        }

        // Verify two-factor code
        if (!$this->validateTwoFactorCode($user, $request->input('code'))) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid two-factor authentication code',
            ], 400);
        }

        $user->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Two-factor authentication disabled successfully',
        ]);
    }

    /**
     * Generate recovery codes
     */
    public function generateRecoveryCodes(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $recoveryCodes = [];
        for ($i = 0; $i < 8; $i++) {
            $recoveryCodes[] = strtoupper(str_random(8));
        }

        $user->update([
            'two_factor_recovery_codes' => json_encode($recoveryCodes),
        ]);

        return response()->json([
            'status' => 'success',
            'recovery_codes' => $recoveryCodes,
            'message' => 'Recovery codes generated. Save them in a secure location.',
        ]);
    }

    /**
     * Validate two-factor authentication code
     */
    private function validateTwoFactorCode(User $user, string $code): bool
    {
        if (!$user->two_factor_secret) {
            return false;
        }

        try {
            $secret = decrypt($user->two_factor_secret);
            return $this->google2fa->verifyKey($secret, $code);
        } catch (\Exception $e) {
            return false;
        }
    }
}
