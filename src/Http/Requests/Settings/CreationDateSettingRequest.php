<?php

namespace FriendsOfBotble\CreationDate\Http\Requests\Settings;

use Botble\Base\Rules\OnOffRule;
use Botble\Support\Http\Requests\Request;
use FriendsOfBotble\CreationDate\Facades\CreationDate;

class CreationDateSettingRequest extends Request
{
    public function rules(): array
    {
        $rules = [];

        foreach (CreationDate::getRegisteredModels() as $modelClass => $label) {
            $key = 'fob_creation_date_model_' . md5($modelClass);
            $rules[$key] = new OnOffRule();
        }

        return $rules;
    }
}
