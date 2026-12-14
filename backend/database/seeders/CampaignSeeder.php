<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Screen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        Storage::disk('public')->deleteDirectory('arts');

        $navidad = Campaign::create([
            'client' => 'Pupusas Doña Tere',
            'name' => 'Navidad 2026',
            'start_date' => '2026-12-15',
            'end_date' => '2026-12-24',
        ]);

        $verano = Campaign::create([
            'client' => 'Café La Montaña',
            'name' => 'Verano Fresco',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-05',
        ]);

        $this->book($navidad, 'Plaza Mayor', 1920, 1080, [200, 30, 40]);
        $this->book($navidad, 'Centro Comercial', 1080, 1920, [30, 120, 60]);
        $this->book($verano, 'Plaza Mayor', 1920, 1080, [20, 90, 170]);
        $this->book($verano, 'Paseo Escalón', 432, 432, [230, 150, 20]);

        $this->exportSampleArts();
    }

    private function book(Campaign $campaign, string $screenName, int $width, int $height, array $color): void
    {
        $screen = Screen::where('name', $screenName)->firstOrFail();
        $path = 'arts/' . Str::slug($campaign->name . ' ' . $screenName) . '.png';

        Storage::disk('public')->put(
            $path,
            $this->png($width, $height, $color, $screenName . ' ' . $width . 'x' . $height)
        );

        $days = $campaign->days();

        $campaign->bookings()->create([
            'screen_id' => $screen->id,
            'art_path' => $path,
            'art_width' => $width,
            'art_height' => $height,
            'daily_price' => $screen->daily_price,
            'days' => $days,
            'total_price' => round($screen->daily_price * $days, 2),
        ]);
    }

    private function exportSampleArts(): void
    {
        $folder = base_path('../sample-arts');
        File::ensureDirectoryExists($folder);

        $files = [
            'ok-megaled-1920x1080.png' => [1920, 1080, [200, 30, 40]],
            'ok-megaled-3840x2160.png' => [3840, 2160, [150, 20, 90]],
            'ok-mupi-1080x1920.png' => [1080, 1920, [30, 120, 60]],
            'ok-cuadrado-432x432.png' => [432, 432, [230, 150, 20]],
            'ok-cuadrado-864x864.png' => [864, 864, [90, 90, 200]],
            'error-resolucion-menor-960x540.png' => [960, 540, [100, 100, 100]],
            'error-proporcion-1920x1200.png' => [1920, 1200, [60, 60, 60]],
            'error-proporcion-864x432.png' => [864, 432, [20, 20, 20]],
        ];

        foreach ($files as $name => [$width, $height, $color]) {
            File::put($folder . '/' . $name, $this->png($width, $height, $color, $name));
        }
    }

    private function png(int $width, int $height, array $color, string $label): string
    {
        $image = imagecreatetruecolor($width, $height);

        imagefill($image, 0, 0, imagecolorallocate($image, ...$color));
        imagestring($image, 5, 20, 20, $label, imagecolorallocate($image, 255, 255, 255));

        ob_start();
        imagepng($image);

        return ob_get_clean();
    }
}
