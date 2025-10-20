<?php

namespace Database\Seeders;

use App\Models\ServiceSetting;
use Illuminate\Database\Seeder;

class ServiceSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $services = [
            'Manual JDS',
            'Manual JS',
            'Radiant Design',
            'Rescheck',
            'Plumbing',
            'Electrical',
            'Architecture',
            'Material Takeoff',
        ];

        foreach ($services as $service) {
            ServiceSetting::firstOrCreate(
                ['name' => $service],
                ['status' => 1]
            );
        }
    }
}
