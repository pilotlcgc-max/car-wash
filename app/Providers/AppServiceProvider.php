<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $tz = config('carwash.timezone', 'Asia/Makassar');
        config(['app.timezone' => $tz]);
        date_default_timezone_set($tz);
        Carbon::setLocale('id');

        // Pemakaian di Blade: @rupiah($angka)
        Blade::directive('rupiah', fn ($expr) => "<?php echo 'Rp' . number_format((float) ($expr), 0, ',', '.'); ?>");
    }
}
