<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['vehicle-repair', 'Vehicle Repair', 'wrench', 'Tell us what you’re hearing, seeing or feeling on the road. The workshop can review your vehicle and discuss the repair work it needs.'],
            ['customization', 'Customization', 'settings', 'Bring your ideas for your vehicle’s appearance and personal touches. Share your project with the workshop to discuss the scope and options.'],
            ['detailing', 'Detailing', 'sparkles', 'Give the interior and exterior of your vehicle extra attention. Discuss the condition of your car and the areas you would like the team to focus on.'],
            ['car-wash', 'Car Wash', 'droplets', 'Request a wash for your vehicle and let the team know if there are particular areas you would like cleaned.'],
        ];

        foreach ($services as [$slug, $name, $icon, $description]) {
            DB::table('workshop_services')->insertOrIgnore([
                'slug' => $slug, 'name' => $name, 'icon' => $icon, 'description' => $description, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        foreach ([
            ['engine-filters', 'Engine & Filters', 'engine'],
            ['brakes', 'Brakes', 'disc'],
            ['suspension', 'Suspension', 'suspension'],
            ['electrical-lighting', 'Electrical & Lighting', 'zap'],
            ['tyres-wheels', 'Tyres & Wheels', 'wheel'],
            ['lubricants-fluids', 'Lubricants & Fluids', 'oil'],
            ['steering', 'Steering', 'wheel'],
            ['transmission', 'Transmission', 'settings'],
            ['interior-accessories', 'Interior Accessories', 'seat'],
            ['exterior-accessories', 'Exterior Accessories', 'car'],
            ['car-care', 'Car Care', 'sparkles'],
        ] as [$slug, $name, $icon]) {
            DB::table('categories')->insertOrIgnore([
                'slug' => $slug, 'name' => $name, 'icon' => $icon, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
}
