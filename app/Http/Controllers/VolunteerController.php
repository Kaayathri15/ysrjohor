<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreVolunteerRequest;
use App\Models\Volunteer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class VolunteerController extends Controller
{
    public function store(StoreVolunteerRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            DB::beginTransaction();

            $volunteer = Volunteer::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'gender' => $data['gender'],
                'phone_no' => $data['phone_no'],
                'availability' => $data['availability'],
                'address_1' => $data['address_1'],
                'address_2' => $data['address_2'] ?? null,
                'postcode' => $data['postcode'],
                'district' => $data['district'],
                'has_physical_disability' => $data['has_physical_disability'],
                'disability_details' => $data['disability_details'] ?? null,
                'employment_status' => $data['employment_status'],
                'other_employment_status' => $data['other_employment_status'] ?? null,
                'job_title' => $data['job_title'] ?? null,
                'company' => $data['company'] ?? null,
                'emergency_name' => $data['emergency_name'],
                'emergency_phone' => $data['emergency_phone'],
                'emergency_relationship' => $data['emergency_relationship'],
                'status' => 'new',
            ]);

            // ✅ Safe defaults
            $volunteer->preference()->create([
                'areas_of_interest' => $data['areas_of_interest'],
                'other_interests' => $data['other_interests'] ?? null,
                'skills' => $data['skills'],
                'other_skills' => $data['other_skills'] ?? null,
                'status' => 'new',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Volunteer registered successfully.',
            ]);

        } catch (Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => config('app.debug') ? $e->getMessage() : 'Something went wrong.',
            ], 500);
        }
    }
}