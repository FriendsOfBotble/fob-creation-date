<?php

namespace FriendsOfBotble\CreationDate\Providers;

use Botble\Base\Facades\PanelSectionManager;
use Botble\Base\PanelSections\PanelSectionItem;
use Botble\Base\Supports\ServiceProvider;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Botble\Blog\Models\Post;
use Botble\Ecommerce\Models\Product;
use Botble\Setting\PanelSections\SettingOthersPanelSection;
use FriendsOfBotble\CreationDate\Facades\CreationDate;
use FriendsOfBotble\CreationDate\Supports\CreationDateManager;
use Illuminate\Foundation\AliasLoader;

class CreationDateServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register(): void
    {
        $this->app->singleton('fob-creation-date', function () {
            return new CreationDateManager();
        });

        AliasLoader::getInstance()->alias('CreationDate', CreationDate::class);
    }

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/fob-creation-date')
            ->loadAndPublishConfigurations(['permissions'])
            ->loadAndPublishTranslations()
            ->loadAndPublishViews()
            ->loadRoutes()
            ->publishAssets();

        PanelSectionManager::default()->beforeRendering(function (): void {
            PanelSectionManager::registerItem(
                SettingOthersPanelSection::class,
                fn () => PanelSectionItem::make('fob-creation-date')
                    ->setTitle(trans('plugins/fob-creation-date::creation-date.settings.title'))
                    ->withIcon('ti ti-calendar-event')
                    ->withPriority(170)
                    ->withDescription(trans('plugins/fob-creation-date::creation-date.settings.panel_description'))
                    ->withRoute('fob-creation-date.settings')
            );
        });

        $this->app->booted(function (): void {
            $this->registerDefaultModels();
            $this->app->register(HookServiceProvider::class);
        });
    }

    protected function registerDefaultModels(): void
    {
        if (class_exists(Product::class)) {
            CreationDate::registerModel(Product::class, 'Product');
        }

        if (class_exists(Post::class)) {
            CreationDate::registerModel(Post::class, 'Post');
        }
    }

    public function provides(): array
    {
        return ['fob-creation-date'];
    }
}
