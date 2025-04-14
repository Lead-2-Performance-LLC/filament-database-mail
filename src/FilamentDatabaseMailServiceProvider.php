<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail;

use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use MartinPetricko\FilamentDatabaseMail\Services\Unlayer\UnlayerClient;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentDatabaseMailServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-database-mail';

    public static string $viewNamespace = 'filament-database-mail';

    public static string $assetPackageName = 'martinpetricko/filament-database-mail';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasTranslations()
            ->hasViews(static::$viewNamespace);
    }

    public function packageRegistered(): void
    {
        $this->app->bind(UnlayerClient::class, function () {
            $unlayerApiKey = config('filament-database-mail.unlayer.api_key');
            if (!is_string($unlayerApiKey)) {
                $unlayerApiKey = '';
            }
            return new UnlayerClient($unlayerApiKey);
        });
    }

    public function packageBooted(): void
    {
        FilamentAsset::register([
            Css::make('filament-database-mail-styles', __DIR__ . '/../resources/dist/filament-database-mail.css'),
            AlpineComponent::make('filament-database-mail', __DIR__ . '/../resources/dist/filament-database-mail.js'),
        ], static::$assetPackageName);
    }
}
