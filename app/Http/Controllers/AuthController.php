<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\User;

/**
 * Authentication Controller
 * 
 * This controller handles all authentication-related functionality including:
 * - User login and logout
 * - Profile management
 * - Password changes
 * - Security logging and monitoring
 * 
 * @package App\Http\Controllers
 * @author Foundation Development Team
 * @version 1.0.0
 */
class AuthController extends Controller
{
    /**
     * Maximum number of login attempts allowed per IP/email combination
     */
    private const MAX_LOGIN_ATTEMPTS = 5;
    
    /**
     * Decay time for login attempts in minutes
     */
    private const LOGIN_ATTEMPT_DECAY = 15;
    
    /**
     * Show the login form
     * 
     * This method displays the login form to unauthenticated users.
     * If a user is already authenticated, they are redirected to their
     * appropriate dashboard based on their role.
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showLoginForm()
    {
        // Always display login form - users can login even if already authenticated
        // This allows for user switching or re-authentication
        return view('auth.login');
    }

    /**
     * Handle user login request
     * 
     * This method processes login attempts with comprehensive security measures:
     * - Input validation and sanitization
     * - Rate limiting to prevent brute force attacks
     * - Account status verification
     * - Security logging and monitoring
     * - Session management
     * 
     * @param Request $request The HTTP request containing login credentials
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Generate rate limiting key based on IP and email
        $key = $this->getRateLimitKey($request);
        
        // Check if user has exceeded maximum login attempts
        if (RateLimiter::tooManyAttempts($key, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);
            
            // Log rate limit exceeded
            Log::warning('Rate limit exceeded for login attempts', [
                'ip' => $request->ip(),
                'email' => $request->input('email'),
                'seconds_remaining' => $seconds,
            ]);
            
            return redirect()->back()
                ->withErrors(['email' => "Too many login attempts. Please try again in {$seconds} seconds."])
                ->withInput($request->except('password'));
        }

        // Validate input data with comprehensive rules
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6|max:255',
            'recaptcha_token' => ['required', 'string', new \App\Rules\RecaptchaV3('login')],
            'recaptcha_action' => 'nullable|string',
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email address is too long.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.max' => 'Password is too long.',
            'recaptcha_token.required' => 'Recaptcha failed to initialize. Please refresh and try again.',
        ]);

        // Return validation errors if any
        if ($validator->fails()) {
            // Increment rate limiter for failed attempts
            RateLimiter::hit($key, self::LOGIN_ATTEMPT_DECAY * 60);
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        // No separate recaptcha verification here; handled by validation rule

        // Extract credentials from request
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // Additional security: Check if user exists and is active before attempting login
        $user = User::where('email', $credentials['email'])->first();
        
        // Check if user account is deactivated
        if ($user && !$user->isActive()) {
            // Log attempt to login with deactivated account
            Log::warning('Login attempt with deactivated account', [
                'email' => $credentials['email'],
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            
            return redirect()->back()
                ->withErrors(['email' => 'Your account has been deactivated. Please contact administrator.'])
                ->withInput($request->except('password'));
        }

        // Attempt to authenticate user
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            // Clear rate limiter on successful login
            RateLimiter::clear($key);
            
            // Update user's last login information
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            // Regenerate session ID for security
            $request->session()->regenerate();

            // Log successful login for security monitoring
            Log::info('User logged in successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'remember' => $remember,
            ]);

            // Redirect user to appropriate dashboard based on role
            return $this->redirectBasedOnRole($user);
        }

        // Increment rate limiter for failed login attempt
        RateLimiter::hit($key, self::LOGIN_ATTEMPT_DECAY * 60);

        // Log failed login attempt for security monitoring
        Log::warning('Failed login attempt', [
            'email' => $credentials['email'],
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'attempts_remaining' => RateLimiter::remaining($key, self::MAX_LOGIN_ATTEMPTS),
        ]);

        return redirect()->back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->withInput($request->except('password'));
    }

    /**
     * Generate rate limiting key for login attempts
     * 
     * Creates a unique key based on IP address and email to prevent
     * brute force attacks while allowing legitimate users to retry.
     * 
     * @param Request $request The HTTP request
     * @return string The rate limiting key
     */
    private function getRateLimitKey(Request $request): string
    {
        return Str::lower($request->input('email')) . '|' . $request->ip();
    }

    /**
     * Handle user logout request
     * 
     * This method safely logs out the user by:
     * - Clearing the authentication session
     * - Invalidating the current session
     * - Regenerating the CSRF token
     * - Logging the logout event
     * 
     * @param Request $request The HTTP request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Get user information before logout for logging
        $user = Auth::user();
        
        // Log the logout event for security monitoring
        if ($user) {
            Log::info('User logged out', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        // Perform logout
        Auth::logout();

        // Invalidate the current session to prevent session fixation attacks
        $request->session()->invalidate();
        
        // Regenerate CSRF token for security
        $request->session()->regenerateToken();

        // Redirect to login page with success message
        return redirect()->route('login')
            ->with('success', 'You have been successfully logged out.');
    }

    /**
     * Redirect user to appropriate dashboard based on their role
     * 
     * This method determines the correct dashboard for a user based on their
     * assigned role. It provides a centralized way to manage role-based
     * redirections and can be easily extended for new roles.
     * 
     * @param User $user The authenticated user
     * @return \Illuminate\Http\RedirectResponse
     */
    private function redirectBasedOnRole(User $user)
    {
        // Log the redirection for audit purposes
        Log::info('User redirected to dashboard', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role->name ?? 'no_role',
        ]);

        // Redirect based on user role hierarchy
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isManagement()) {
            return redirect()->route('management.dashboard');
        } elseif ($user->isDonor()) {
            return redirect()->route('donor.dashboard');
        }

        // Fallback: redirect to home page for users without specific roles
        Log::info('User redirected to home page (no specific role)', [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);
        
        return redirect()->route('home');
    }

    /**
     * Show change password form.
     */
    public function showChangePasswordForm()
    {
        return view('auth.change-password');
    }

    /**
     * Handle change password request.
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $wasForced = $user->needs_password_change;

        $user->update([
            'password' => Hash::make($request->password),
            'needs_password_change' => false,
        ]);

        if ($wasForced) {
            return $this->redirectBasedOnRole($user)
                ->with('success', 'Password changed successfully.');
        }

        return redirect()->back()
            ->with('success', 'Password changed successfully.');
    }

    /**
     * Show profile form.
     */
    public function showProfile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    /**
     * Handle profile update request.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $user->update($request->only(['name', 'email', 'phone']));

        return redirect()->back()
            ->with('success', 'Profile updated successfully.');
    }
    /**
     * Update user theme preference.
     */
    public function updateTheme(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'theme' => 'required|in:light,dark,system',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        if ($user) {
            $user->update(['theme' => $request->theme]);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 401);
    }
}
