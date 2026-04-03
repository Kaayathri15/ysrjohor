<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Map volunteers into donors where possible
        if (Schema::hasTable('volunteers')) {
            $volunteers = DB::table('volunteers')->get();

            foreach ($volunteers as $v) {
                // If donor with same email exists, skip insert
                $exists = DB::table('donors')->where('email', $v->email)->exists();
                if ($exists) {
                    continue;
                }

                DB::table('donors')->insert([
                    'first_name' => $v->first_name ?? null,
                    'last_name' => $v->last_name ?? null,
                    'email' => $v->email ?? null,
                    'phone' => $v->phone ?? null,
                    'address' => $v->address ?? null,
                    'city' => $v->city ?? null,
                    'state' => $v->state ?? null,
                    'country' => $v->country ?? null,
                    'postal_code' => $v->postal_code ?? null,
                    'date_of_birth' => $v->date_of_birth ?? null,
                    'gender' => $v->gender ?? null,
                    'occupation' => $v->occupation ?? null,
                    'company' => $v->company ?? null,
                    'notes' => DB::raw("CASE WHEN COALESCE(TRIM(?), '') <> '' THEN ? ELSE NULL END") ,
                    'is_anonymous' => false,
                    'is_active' => true,
                    'email_opt_in' => false,
                    'sms_opt_in' => false,
                    'communication_preferences' => json_encode([]),
                    'total_donated' => 0,
                    'donation_count' => 0,
                    'created_at' => $v->created_at,
                    'updated_at' => $v->updated_at,
                ], [
                    // bindings for DB::raw above
                    ($v->motivation ?? ''),
                    ($v->motivation ?? ''),
                ]);
            }
        }

        // Drop volunteer-related tables
        foreach (['volunteer_applications', 'volunteer_opportunities', 'volunteers'] as $table) {
            if (Schema::hasTable($table)) {
                Schema::drop($table);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cannot reliably recreate dropped tables or unmigrate donors
        // Provide no-op down migration to avoid data loss on rollback
    }
};


