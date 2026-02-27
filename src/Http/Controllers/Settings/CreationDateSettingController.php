<?php

namespace FriendsOfBotble\CreationDate\Http\Controllers\Settings;

use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Base\Supports\Breadcrumb;
use Botble\Setting\Facades\Setting;
use Botble\Setting\Http\Controllers\SettingController;
use FriendsOfBotble\CreationDate\Facades\CreationDate;
use FriendsOfBotble\CreationDate\Forms\Settings\CreationDateSettingForm;
use FriendsOfBotble\CreationDate\Http\Requests\Settings\CreationDateSettingRequest;

class CreationDateSettingController extends SettingController
{
    protected function breadcrumb(): Breadcrumb
    {
        return parent::breadcrumb()
            ->add(trans('core/base::base.panel.others'));
    }

    public function edit()
    {
        $this->pageTitle(trans('plugins/fob-creation-date::creation-date.settings.title'));

        return CreationDateSettingForm::create()->renderForm();
    }

    public function update(CreationDateSettingRequest $request): BaseHttpResponse
    {
        $enabledModels = [];

        foreach (CreationDate::getRegisteredModels() as $modelClass => $label) {
            $key = 'fob_creation_date_model_' . md5($modelClass);

            if ($request->input($key)) {
                $enabledModels[] = $modelClass;
            }
        }

        Setting::set('fob_creation_date_enabled_models', json_encode($enabledModels));
        Setting::save();

        return $this
            ->httpResponse()
            ->setMessage(trans('core/base::notices.update_success_message'));
    }
}
