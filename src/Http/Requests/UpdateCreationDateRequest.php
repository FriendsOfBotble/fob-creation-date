<?php

namespace FriendsOfBotble\CreationDate\Http\Requests;

use Botble\Support\Http\Requests\Request;

class UpdateCreationDateRequest extends Request
{
    public function rules(): array
    {
        return [
            'model_type' => ['required', 'string'],
            'model_id' => ['required'],
            'created_at' => ['required', 'date_format:Y-m-d H:i'],
        ];
    }
}
