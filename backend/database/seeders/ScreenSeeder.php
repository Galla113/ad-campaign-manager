<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Screen;

class ScreenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $screens = [
            ['name' => 'Plaza Mayor', 'type' => 'megaled', 'country' => 'El Salvador', 'city' => 'San Salvador', 'width' => 1920, 'height' => 1080, 'daily_price' => 45.00],
            ['name' => 'Paseo Escalón', 'type' => 'megaled', 'country' => 'El Salvador', 'city' => 'San Salvador', 'width' => 432, 'height' => 432, 'daily_price' => 30.00],
            ['name' => 'Centro Comercial', 'type' => 'mupi', 'country' => 'El Salvador', 'city' => 'Santa Tecla', 'width' => 1080, 'height' => 1920, 'daily_price' => 18.00],
            ['name' => 'Carretera Norte', 'type' => 'megaled', 'country' => 'Guatemala', 'city' => 'Ciudad de Guatemala', 'width' => 1920, 'height' => 1080, 'daily_price' => 52.00],
            ['name' => 'Zona Viva', 'type' => 'mupi', 'country' => 'Guatemala', 'city' => 'Ciudad de Guatemala', 'width' => 1080, 'height' => 1920, 'daily_price' => 22.00],
            ['name' => 'Aeropuerto', 'type' => 'megaled', 'country' => 'El Salvador', 'city' => 'San Luis Talpa', 'width' => 3840, 'height' => 2160, 'daily_price' => 70.00],
        ];

        foreach ($screens as $screen) {
            Screen::create($screen);
        }
    }
}
