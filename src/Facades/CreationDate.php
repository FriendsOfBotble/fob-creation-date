<?php

namespace FriendsOfBotble\CreationDate\Facades;

use FriendsOfBotble\CreationDate\Supports\CreationDateManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static static registerModel(string $modelClass, string $label)
 * @method static array getRegisteredModels()
 * @method static array getEnabledModels()
 * @method static bool isModelEnabled(string $modelClass)
 *
 * @see CreationDateManager
 */
class CreationDate extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'fob-creation-date';
    }
}
