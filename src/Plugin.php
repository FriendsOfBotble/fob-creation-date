<?php

namespace FriendsOfBotble\CreationDate;

use Botble\PluginManagement\Abstracts\PluginOperationAbstract;
use Botble\Setting\Facades\Setting;

class Plugin extends PluginOperationAbstract
{
    public static function remove(): void
    {
        Setting::delete([
            'fob_creation_date_enabled_models',
        ]);
    }
}
