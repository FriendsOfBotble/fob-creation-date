<?php

use Botble\Base\Facades\AdminHelper;
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'FriendsOfBotble\CreationDate\Http\Controllers'], function (): void {
    AdminHelper::registerRoutes(function (): void {
        Route::group(['prefix' => 'settings/fob-creation-date', 'as' => 'fob-creation-date.settings', 'permission' => 'fob-creation-date.settings'], function (): void {
            Route::get('/', [
                'uses' => 'Settings\CreationDateSettingController@edit',
            ]);

            Route::put('/', [
                'as' => '.update',
                'uses' => 'Settings\CreationDateSettingController@update',
            ]);
        });

        Route::group(['prefix' => 'fob-creation-date', 'as' => 'fob-creation-date.'], function (): void {
            Route::put('update', [
                'as' => 'update',
                'uses' => 'CreationDateController@update',
                'permission' => false,
            ]);
        });
    });
});
