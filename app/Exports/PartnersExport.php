<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Partner;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PartnersExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Partner::with(['profile', 'documents'])
            ->get()
            ->map(function (Partner $p): array {
                return [
                    // ===== PARTNER TABLE =====
                    'Agency Name' => $p->agency_name,
                    'SSM Number' => $p->ssm_number,
                    'Organization Type' => $p->organization_type,
                    'Years in Operation' => $p->years_in_operation,
                    'Office Address' => $p->office_address,
                    'Website' => $p->website_url,

                    // ===== CONTACT =====
                    'Contact Person' => $p->contact_person,
                    'Contact Phone' => $p->contact_phone,
                    'Contact Email' => $p->contact_email,

                    // ===== PROFILE =====
                    'Core Services' => isset($p->profile?->core_services)
                        ? implode(', ', $p->profile->core_services)
                        : '',

                    'Target Experience' => $p->profile->target_experience ?? '',
                    'Staff Count' => $p->profile->staff_count ?? '',
                    'Partnership Category' => $p->profile->partnership_category ?? '',
                    'Proposed Contribution' => $p->profile->proposed_contribution ?? '',

                    'Geographic Coverage' => isset($p->profile?->geographic_coverage)
                        ? implode(', ', $p->profile->geographic_coverage)
                        : '',

                    'CSR Track Record' => $p->profile->csr_track_record ?? '',
                    'Conflict of Interest' => $p->profile->conflict_of_interest ?? '',

                    // ===== DOCUMENTS (NO FILE PATHS) =====
                    'Authorized Signatory' => $p->documents?->authorized_signatory ? 'Yes' : 'No',
                    'PDPA Consent' => $p->documents?->pdpa_consent ? 'Yes' : 'No',
                    'Status' => $p->documents?->status ?? 'new',

                    // ===== TIMESTAMP =====
                    'Created At' => $p->created_at?->format('Y-m-d H:i:s'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Agency Name',
            'SSM Number',
            'Organization Type',
            'Years in Operation',
            'Office Address',
            'Website',
            'Contact Person',
            'Contact Phone',
            'Contact Email',
            'Core Services',
            'Target Experience',
            'Staff Count',
            'Partnership Category',
            'Proposed Contribution',
            'Geographic Coverage',
            'CSR Track Record',
            'Conflict of Interest',
            'Authorized Signatory',
            'PDPA Consent',
            'Status',
            'Created At',
        ];
    }
}