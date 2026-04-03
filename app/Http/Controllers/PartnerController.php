<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StorePartnerRequest;
use App\Models\Partner;
use App\Models\PartnerProfile;
use App\Models\PartnerDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PartnerController extends Controller
{
    public function store(StorePartnerRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();

            $partner = Partner::create([
                'agency_name' => $data['agency_name'],
                'ssm_number' => $data['ssm_number'],
                'organization_type' => $data['organization_type'],
                'years_in_operation' => $data['years_in_operation'],
                'office_address' => $data['office_address'],
                'website_url' => $data['website_url'] ?? null,
                'contact_person' => $data['contact_person'],
                'contact_phone' => $data['contact_phone'],
                'contact_email' => $data['contact_email'],
            ]);

            PartnerProfile::create([
                'partner_id' => $partner->id,
                'core_services' => $data['core_services'],
                'target_experience' => $data['target_experience'],
                'staff_count' => $data['staff_count'],
                'partnership_category' => $data['partnership_category'],
                'proposed_contribution' => $data['proposed_contribution'],
                'geographic_coverage' => $data['geographic_coverage'],
                'csr_track_record' => $data['csr_track_record'],
                'conflict_of_interest' => $data['conflict_of_interest'],
            ]);

            $profile = $request->file('profile_document_path')
                ->store('partners/profile', 'public');

            $ssm = $request->file('ssm_document_path')
                ->store('partners/ssm', 'public');

            $audit = $request->file('audit_document_path')
                ? $request->file('audit_document_path')->store('partners/audit', 'public')
                : null;

            PartnerDocument::create([
                'partner_id' => $partner->id,
                'profile_document_path' => $profile,
                'ssm_document_path' => $ssm,
                'audit_document_path' => $audit,
                'authorized_signatory' => true,
                'pdpa_consent' => true,
                'status' => 'new',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Partner registered successfully'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Server error',
            ], 500);
        }
    }
}