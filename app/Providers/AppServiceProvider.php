<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting; // ✅ INI YANG BENAR
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // ambil theme dari table settings
        $theme = Setting::where('key', 'theme')->value('value') ?? 'light';

        // share ke semua blade
        View::share('theme', $theme);
    }
}
