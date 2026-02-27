<?php

namespace FriendsOfBotble\CreationDate\Forms\Settings;

use Botble\Base\Forms\FieldOptions\CheckboxFieldOption;
use Botble\Base\Forms\Fields\OnOffCheckboxField;
use Botble\Setting\Forms\SettingForm;
use FriendsOfBotble\CreationDate\Facades\CreationDate;
use FriendsOfBotble\CreationDate\Http\Requests\Settings\CreationDateSettingRequest;

class CreationDateSettingForm extends SettingForm
{
    public function setup(): void
    {
        parent::setup();

        $this
            ->setSectionTitle(trans('plugins/fob-creation-date::creation-date.settings.title'))
            ->setSectionDescription(trans('plugins/fob-creation-date::creation-date.settings.description'))
            ->setValidatorClass(CreationDateSettingRequest::class);

        $enabledModels = CreationDate::getEnabledModels();

        foreach (CreationDate::getRegisteredModels() as $modelClass => $label) {
            $key = 'fob_creation_date_model_' . md5($modelClass);

            $this->add(
                $key,
                OnOffCheckboxField::class,
                CheckboxFieldOption::make()
                    ->label(trans('plugins/fob-creation-date::creation-date.settings.enable_for', ['model' => $label]))
                    ->value(old($key, in_array($modelClass, $enabledModels) ? '1' : '0'))
            );
        }
    }
}
