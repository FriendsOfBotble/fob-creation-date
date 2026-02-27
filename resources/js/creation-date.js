(function ($) {
    'use strict'

    var flatpickrInstance = null

    function init() {
        $(document).on('click', '.fob-creation-date-change', function (e) {
            e.preventDefault()

            var $modal = $('#fob-creation-date-modal')
            var $input = $modal.find('.fob-creation-date-input')
            var currentDate = $modal.data('current-date')

            if (flatpickrInstance) {
                flatpickrInstance.destroy()
                flatpickrInstance = null
            }

            flatpickrInstance = flatpickr($input[0], {
                enableTime: true,
                dateFormat: 'Y-m-d H:i',
                defaultDate: currentDate,
                time_24hr: true,
            })

            var bsModal = new bootstrap.Modal($modal[0])
            bsModal.show()
        })

        $(document).on('click', '.fob-creation-date-save', function () {
            var $btn = $(this)
            var $modal = $('#fob-creation-date-modal')
            var newDate = $modal.find('.fob-creation-date-input').val()

            if (!newDate) {
                return
            }

            $btn.prop('disabled', true).addClass('btn-loading')

            $.ajax({
                url: $modal.data('update-url'),
                type: 'PUT',
                data: {
                    model_type: $modal.data('model-type'),
                    model_id: $modal.data('model-id'),
                    created_at: newDate,
                },
                success: function (response) {
                    if (response.data && response.data.formatted_date) {
                        $('.fob-creation-date-display').text(response.data.formatted_date)
                        $modal.data('current-date', newDate)
                    }

                    Botble.showSuccess(response.message)
                    bootstrap.Modal.getInstance($modal[0]).hide()
                },
                error: function (xhr) {
                    var msg = xhr.responseJSON?.message || 'An error occurred.'
                    Botble.showError(msg)
                },
                complete: function () {
                    $btn.prop('disabled', false).removeClass('btn-loading')
                },
            })
        })
    }

    $(function () {
        init()
    })
})(jQuery)
