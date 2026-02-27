<?php

namespace FriendsOfBotble\CreationDate\Providers;

use Botble\Base\Facades\Assets;
use Botble\Base\Facades\MetaBox;
use Botble\Base\Models\BaseModel;
use FriendsOfBotble\CreationDate\Facades\CreationDate;
use Illuminate\Support\ServiceProvider;

class HookServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->addMetaBox();
    }

    protected function addMetaBox(): void
    {
        add_action(BASE_ACTION_META_BOXES, function (string $context, $object): void {
            if ($context !== 'side') {
                return;
            }

            if (! $object instanceof BaseModel || ! $object->exists) {
                return;
            }

            if (! CreationDate::isModelEnabled($object::class)) {
                return;
            }

            Assets::addScriptsDirectly('vendor/core/plugins/fob-creation-date/js/creation-date.js');

            MetaBox::addMetaBox(
                'fob_creation_date',
                trans('plugins/fob-creation-date::creation-date.title'),
                fn () => view('plugins/fob-creation-date::partials.meta-box', [
                    'model' => $object,
                ])->render(),
                $object::class,
                'side',
                'low'
            );
        }, 130, 2);
    }
}
