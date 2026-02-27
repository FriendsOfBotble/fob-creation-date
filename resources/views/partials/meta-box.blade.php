<div class="fob-creation-date-wrapper">
    <div class="d-flex align-items-center justify-content-between">
        <span>
            {{ trans('plugins/fob-creation-date::creation-date.created_at') }}:
            <strong class="fob-creation-date-display">{{ BaseHelper::formatDate($model->created_at) }}</strong>
        </span>
        <a href="#" class="fob-creation-date-change btn btn-sm btn-link p-0">
            <i class="ti ti-edit"></i>
            {{ trans('plugins/fob-creation-date::creation-date.change') }}
        </a>
    </div>
</div>

<div
    class="modal fade"
    id="fob-creation-date-modal"
    tabindex="-1"
    data-update-url="{{ route('fob-creation-date.update') }}"
    data-model-type="{{ get_class($model) }}"
    data-model-id="{{ $model->getKey() }}"
    data-current-date="{{ $model->created_at->format('Y-m-d H:i') }}"
>
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ trans('plugins/fob-creation-date::creation-date.modal_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">{{ trans('plugins/fob-creation-date::creation-date.date_label') }}</label>
                <input
                    type="text"
                    class="form-control fob-creation-date-input"
                    value="{{ $model->created_at->format('Y-m-d H:i') }}"
                    readonly
                >
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link" data-bs-dismiss="modal">
                    {{ trans('plugins/fob-creation-date::creation-date.cancel') }}
                </button>
                <button type="button" class="btn btn-primary fob-creation-date-save">
                    {{ trans('plugins/fob-creation-date::creation-date.save') }}
                </button>
            </div>
        </div>
    </div>
</div>
