<?php

namespace FriendsOfBotble\CreationDate\Http\Controllers;

use Botble\Base\Facades\BaseHelper;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Carbon\Carbon;
use FriendsOfBotble\CreationDate\Facades\CreationDate;
use FriendsOfBotble\CreationDate\Http\Requests\UpdateCreationDateRequest;

class CreationDateController extends BaseController
{
    public function update(UpdateCreationDateRequest $request): BaseHttpResponse
    {
        $modelClass = $request->validated('model_type');

        if (! CreationDate::isModelEnabled($modelClass)) {
            abort(403);
        }

        $model = $modelClass::query()->findOrFail($request->validated('model_id'));

        $model->timestamps = false;
        $model->created_at = Carbon::createFromFormat('Y-m-d H:i', $request->validated('created_at'));
        $model->save();

        return $this
            ->httpResponse()
            ->setMessage(trans('plugins/fob-creation-date::creation-date.updated_successfully'))
            ->setData([
                'formatted_date' => BaseHelper::formatDate($model->created_at),
            ]);
    }
}
