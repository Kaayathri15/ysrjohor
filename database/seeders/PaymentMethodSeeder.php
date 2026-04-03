<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = config('payment_methods.methods');
        $popular = config('payment_methods.popular', []);
        
        $order = 0;
        foreach ($methods as $code => $method) {
            // Check if method already exists
            $existing = PaymentMethod::where('code', $code)->first();
            
            $data = [
                'code' => $code,
                'name' => $method['name'],
                'category' => $method['category'],
                'icon' => $method['icon'] ?? null,
                'description' => $method['description'] ?? null,
                'is_enabled' => true,
                'display_order' => $order++,
                'is_popular' => in_array($code, $popular),
            ];

            if ($existing) {
                // Update existing method (preserve usage stats)
                $existing->update($data);
            } else {
                // Create new method
                PaymentMethod::create($data);
            }
        }

        if (isset($this->command)) {
            $this->command->info('Payment methods seeded successfully!');
        }
    }
}
