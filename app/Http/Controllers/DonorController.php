<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Http\Requests\StoreDonerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DonorController extends Controller
{
    /**
     * Show the donor profile creation form.
     */
    public function create(): \Illuminate\View\View
    {
        return view('donor.create-profile');
    }

    /**
     * Test method to verify the route is working
     */
    public function test(): \Illuminate\Http\JsonResponse
    {
        return response()->json(['message' => 'DonorController is working!']);
    }

    /**
     * Test database creation
     */
    public function testDb()
    {
        try {
            DB::beginTransaction();
            $donor = Donor::create([
                'first_name' => 'Test',
                'last_name' => 'User',
                'email' => 'test' . time() . '@example.com',
                'phone' => '1234567890',
                'address' => 'Test Address',
                'city' => 'Test City',
                'state' => 'Test State',
                'country' => 'Test Country',
                'postal_code' => '12345',
                'date_of_birth' => '1990-01-01',
                'gender' => 'male',
                'email_verified_at' => now(),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Test donor created successfully!',
                'donor_id' => $donor->id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created donor profile.
     */
    public function store(StoreDonerRequest $request)
    {
        // Log security event for audit trail
        Log::info('Donor profile creation attempt', [
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'email' => $request->email,
            'timestamp' => now(),
            'referer' => $request->header('referer'),
        ]);
        
        try {
            $donor = Donor::create([
                'first_name' => Str::limit((string) $request->first_name, 255, ''),
                'last_name' => Str::limit((string) $request->last_name, 255, ''),
                'email' => Str::limit((string) $request->email, 255, ''),
                'phone' => Str::limit((string) $request->phone, 20, ''),
                'address' => Str::limit((string) $request->address, 500, ''),
                'city' => Str::limit((string) $request->city, 100, ''),
                'state' => Str::limit((string) $request->state, 100, ''),
                'country' => Str::limit((string) $request->country, 100, ''),
                'postal_code' => Str::limit((string) $request->postal_code, 20, ''),
                'date_of_birth' => $request->date_of_birth,
                'gender' => Str::limit((string) $request->gender, 32, ''),
                'occupation' => Str::limit((string) $request->occupation, 100, ''),
                'company' => Str::limit((string) $request->company, 100, ''),
                'notes' => Str::limit((string) $request->notes, 1000, ''),
                'email_verified_at' => now(),
            ]);
            
            // Create associated user account (registration) and auto-login
            $name = trim($request->first_name . ' ' . $request->last_name);
            $donorRole = Role::where('name', 'donor')->first();
            $user = new User([
                'name' => Str::limit($name ?: (string) $request->email, 255, ''),
                'email' => Str::limit((string) $request->email, 255, ''),
                'password' => Hash::make($request->password),
                'role_id' => $donorRole?->id,
                'phone' => Str::limit((string) $request->phone, 20, ''),
                'is_active' => true,
            ]);
            $user->save();
            // Link user to donor
            $user->donor_id = $donor->id;
            $user->save();
            $donor->user_id = $user->id;

            // Auto-login the new user
            Auth::login($user);

            DB::commit();

            // Send Welcome Email (Send immediately)
            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeNewUser($user));
                Log::info('Welcome email sent for new detailed donor registration', ['user_id' => $user->id]);
            } catch (\Exception $e) {
                Log::error('Failed to send welcome email for donor registration', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
            }

            // Log successful creation for audit trail
            Log::info('Donor profile created successfully', [
                'donor_id' => $donor->id,
                'email' => $donor->email,
                'ip_address' => $request->ip(),
                'timestamp' => now(),
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your donor profile has been created successfully!',
                    'redirect' => route('donor.profile.success')
                ]);
            }

            return redirect()->route('donor.profile.success')
                ->with('success', 'Your donor profile has been created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            // Log security event for failed attempts (don't expose sensitive error details)
            Log::warning('Donor profile creation failed', [
                'error_type' => get_class($e),
                'error_message' => $e->getMessage(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'email' => $request->email ?? 'unknown',
                'timestamp' => now(),
                'error_code' => $e->getCode(),
                'lengths' => [
                    'first_name' => strlen((string)$request->first_name),
                    'last_name' => strlen((string)$request->last_name),
                    'email' => strlen((string)$request->email),
                    'phone' => strlen((string)$request->phone),
                    'address' => strlen((string)$request->address),
                    'city' => strlen((string)$request->city),
                    'state' => strlen((string)$request->state),
                    'country' => strlen((string)$request->country),
                    'postal_code' => strlen((string)$request->postal_code),
                    'occupation' => strlen((string)$request->occupation),
                    'company' => strlen((string)$request->company),
                    'notes' => strlen((string)$request->notes),
                ],
            ]);
            
            // Generic error message to prevent information disclosure
            $errorMessage = 'There was an error creating your profile. Please try again.';
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }

            return redirect()->back()
                ->with('error', $errorMessage)
                ->withInput();
        }
    }

    /**
     * Show the success page after profile creation.
     */
    public function success(): View
    {
        return view('donor.profile-success');
    }

    /**
     * Display the donor profile for the authenticated user.
     */
    public function showProfile(): View|RedirectResponse
    {
        $user = auth()->user();
        if (!$user || !$user->donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }
        
        return $this->show($user->donor);
    }

    /**
     * Show the form for editing the donor profile for the authenticated user.
     */
    public function editProfile(): View|RedirectResponse
    {
        $user = auth()->user();
        if (!$user || !$user->donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }
        
        return $this->edit($user->donor);
    }

    /**
     * Update the donor profile for the authenticated user.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();
        if (!$user || !$user->donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }
        
        return $this->update($request, $user->donor);
    }

    /**
     * Display the donor profile.
     */
    public function show(Donor $donor): View
    {
        // Check if user is authorized to view this profile
        if (auth()->user() && auth()->user()->donor_id === $donor->id) {
            return view('donor.profile', compact('donor'));
        }
        
        // For admin users, allow access
        if (auth()->user() && auth()->user()->hasRole('admin')) {
            return view('donor.profile', compact('donor'));
        }
        
        abort(403, 'Unauthorized access to donor profile.');
    }

    /**
     * Show the form for editing the donor profile.
     */
    public function edit(Donor $donor): View
    {
        // Check if user is authorized to edit this profile
        if (auth()->user() && auth()->user()->donor_id === $donor->id) {
            return view('donor.edit-profile', compact('donor'));
        }
        
        // For admin users, allow access
        if (auth()->user() && auth()->user()->hasRole('admin')) {
            return view('donor.edit-profile', compact('donor'));
        }
        
        abort(403, 'Unauthorized access to edit donor profile.');
    }

    /**
     * Update the donor profile.
     */
    public function update(Request $request, Donor $donor): RedirectResponse
    {
        // Check if user is authorized to update this profile
        if (!auth()->user() || (auth()->user()->donor_id !== $donor->id && !auth()->user()->hasRole('admin'))) {
            abort(403, 'Unauthorized access to update donor profile.');
        }
        
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:donors,email,' . $donor->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'occupation' => 'nullable|string|max:100',
            'company' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Handle password change if provided
        if ($request->filled('current_password') || $request->filled('new_password')) {
            $user = auth()->user();
            
            // Verify current password
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'The current password is incorrect.'])
                    ->withInput();
            }
            
            // Update user password
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);
        }

        // Handle profile photo upload
        $profilePhotoPath = $donor->profile_photo; // Keep existing photo if no new one uploaded
        
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($donor->profile_photo && \Storage::disk('public')->exists($donor->profile_photo)) {
                \Storage::disk('public')->delete($donor->profile_photo);
            }
            
            // Store new photo
            $profilePhotoPath = $request->file('profile_photo')->store('donor-photos', 'public');
        }

        $donor->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'postal_code' => $request->postal_code,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'occupation' => $request->occupation,
            'company' => $request->company,
            'notes' => $request->notes,
            'profile_photo' => $profilePhotoPath,
        ]);

        $successMessage = 'Your profile has been updated successfully!';
        if ($request->filled('new_password')) {
            $successMessage .= ' Your password has also been changed.';
        }
        
        return redirect()->route('donor.profile.show', $donor)
            ->with('success', $successMessage);
    }
}