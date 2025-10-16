$(document).ready(function () {
    var calendarEl = document.getElementById('unified-calendar');
    if (!calendarEl) {
        return;
    }

    var calendarTitle = document.getElementById('unified-calendar-title');
    var houseSelect = $('#calendarHouseSelect');
    var siteSelect = $('#calendarSiteSelect');
    var serviceSelect = $('#calendarServiceSelect');
    var bookingTypeModal = $('#bookingTypeModal');
    var serviceModal = $('#serviceBookingModal');
    var serviceDetailModal = $('#serviceBookingDetailModal');
    var selectedDateStr = null;

    if (typeof $.ajaxSetup === 'function') {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    }

    var calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: ['interaction', 'dayGrid', 'timeGrid'],
        headerToolbar: false,
        timeZone: 'local',
        editable: true,
        selectable: true,
        initialView: 'dayGridMonth',
        events: fetchEvents,
        eventDrop: handleEventDrop,
        eventResize: handleEventResize,
        dateClick: handleDateClick,
        eventClick: handleEventClick,
        slotDuration: '00:30:00',
        slotLabelInterval: '01:00',
        height: 'auto',
        businessHours: {
            daysOfWeek: [1, 2, 3, 4, 5, 6],
            startTime: '07:00',
            endTime: '21:00'
        },
        datesSet: function (info) {
            if (calendarTitle) {
                calendarTitle.innerText = info.view.title;
            }
        }
    });
    calendar.render();

    function formatDateTimeLocal(date) {
        var tzOffset = date.getTimezoneOffset() * 60000;
        var localISOTime = (new Date(date.getTime() - tzOffset)).toISOString().slice(0, 16);
        return localISOTime;
    }

    function calculateServiceEnd(startValue, durationMinutes) {
        if (!startValue) {
            return '-';
        }
        var startDate = new Date(startValue);
        if (isNaN(startDate.getTime())) {
            startDate = new Date(startValue.replace(' ', 'T'));
        }
        if (isNaN(startDate.getTime())) {
            return '-';
        }
        var endDate = new Date(startDate.getTime() + durationMinutes * 60000);
        return endDate.toLocaleString();
    }

    function fetchEvents(info, successCallback, failureCallback) {
        $.ajax({
            url: window.location.origin + '/dashboard/ajax/calendar/unified-events',
            data: {
                start: info.startStr,
                end: info.endStr,
                house_id: houseSelect.val(),
                site_id: siteSelect.val(),
                service_id: serviceSelect.val(),
            },
            success: function (response) {
                successCallback(response);
            },
            error: function () {
                alert('Unable to load calendar events.');
                if (failureCallback) {
                    failureCallback();
                }
            }
        });
    }

    function handleDateClick(info) {
        selectedDateStr = info.dateStr;
        var viewType = calendar.view.type;
        var preferredType = (viewType.indexOf('timeGrid') !== -1 || serviceSelect.val()) ? 'service' : 'room';

        if (preferredType === 'service') {
            openServiceBookingModal(info.date);
            return;
        }

        $('#bookingTypeDate').text(new Date(info.dateStr).toLocaleString());
        bookingTypeModal.data('date', info.dateStr);
        bookingTypeModal.modal('show');
    }

    function handleEventDrop(info) {
        var event = info.event;
        var payload = {
            id: event.extendedProps.type === 'room' ? event.id.replace('room-', '') : event.id.replace('service-', ''),
            start: info.event.startStr,
            end: info.event.endStr || info.event.startStr,
        };
        var url;
        if (event.extendedProps.type === 'room') {
            url = window.location.origin + '/dashboard/ajax/reservations/update-dates';
        } else {
            url = window.location.origin + '/dashboard/ajax/service-sessions/update';
        }
        $.ajax({
            url: url,
            method: 'POST',
            data: payload,
            success: function () {
                calendar.refetchEvents();
            },
            error: function () {
                alert('Unable to move event.');
                info.revert();
            }
        });
    }

    function handleEventResize(info) {
        if (info.event.extendedProps.type !== 'service') {
            info.revert();
            return;
        }

        $.ajax({
            url: window.location.origin + '/dashboard/ajax/service-sessions/update',
            method: 'POST',
            data: {
                id: info.event.id.replace('service-', ''),
                start: info.event.startStr,
                end: info.event.endStr,
            },
            success: function () {
                calendar.refetchEvents();
            },
            error: function () {
                alert('Unable to resize event.');
                info.revert();
            }
        });
    }

    function handleEventClick(info) {
        if (info.event.extendedProps.type === 'room') {
            openRoomBookingModal(info.event.id.replace('room-', ''));
        } else {
            openServiceBookingDetail(info.event.extendedProps.booking_id);
        }
    }

    $(document).on('submit', '#serviceBookingForm', function () {
        $('#serviceBookingDateHidden').val($('#serviceBookingDate').val());
    });

    $('[data-calendar-action]').on('click', function (e) {
        e.preventDefault();
        var action = $(this).data('calendar-action');
        if (action === 'next') {
            calendar.next();
        } else if (action === 'prev') {
            calendar.prev();
        } else if (action === 'today') {
            calendar.today();
        } else if (action === 'view-month') {
            calendar.changeView('dayGridMonth');
        } else if (action === 'view-week') {
            calendar.changeView('timeGridWeek');
        } else if (action === 'view-day') {
            calendar.changeView('timeGridDay');
        }
    });

    houseSelect.add(siteSelect).add(serviceSelect).on('change', function () {
        if (serviceSelect.val()) {
            if (calendar.view.type === 'dayGridMonth') {
                calendar.changeView('timeGridWeek');
            }
        } else if (calendar.view.type.indexOf('timeGrid') !== -1 && !houseSelect.val()) {
            calendar.changeView('dayGridMonth');
        }
        calendar.refetchEvents();
    });

    $('#bookingTypeRoom').on('click', function () {
        bookingTypeModal.modal('hide');
        if (!selectedDateStr) {
            return;
        }
        var resortId = houseSelect.val();
        if (!resortId) {
            alert('Select a house first.');
            return;
        }
        openRoomBookingForm(selectedDateStr, resortId);
    });

    $('#bookingTypeService').on('click', function () {
        bookingTypeModal.modal('hide');
        if (!selectedDateStr) {
            return;
        }
        openServiceBookingModal(new Date(selectedDateStr));
    });

    serviceSelect.on('change', updateServiceFormDefaults);
    $('#serviceBookingService').on('change', updateServiceFormDefaults);
    $('#serviceBookingSession').on('change', function () {
        var duration = parseInt($('#serviceBookingService option:selected').data('duration')) || 60;
        $('#serviceBookingEndDisplay').text(calculateServiceEnd($(this).val(), duration));
    });

    function updateServiceFormDefaults() {
        var option = $('#serviceBookingService option:selected');
        var duration = parseInt(option.data('duration')) || 60;
        var currency = option.data('currency') || 'USD';
        $('#serviceBookingCurrency').val(currency);
        var startValue = $('#serviceBookingSession').val();
        $('#serviceBookingEndDisplay').text(calculateServiceEnd(startValue, duration));
    }

    function openRoomBookingForm(dateStr, resortId) {
        $.ajax({
            url: window.location.origin + '/dashboard/ajax/calendar/set-event-with-date',
            method: 'GET',
            data: {
                start: dateStr,
                resort: resortId,
            },
            success: function (response) {
                $('#quick-content').html(response);
                $('#quick-center-modal').modal('show');
                $('.date-picker').flatpickr({
                    enableTime: false,
                    nextArrow: '<i class="zwicon-arrow-right" />',
                    prevArrow: '<i class="zwicon-arrow-left" />'
                });
            },
            error: function () {
                alert('Failed to load reservation form.');
            }
        });
    }

    function openRoomBookingModal(reservationId) {
        $.ajax({
            url: window.location.origin + '/dashboard/ajax/calendar/get-event',
            method: 'GET',
            data: { id: reservationId },
            success: function (response) {
                $('#quick-content').html(response);
                $('#quick-center-modal').modal('show');
            },
            error: function () {
                alert('Unable to load reservation details.');
            }
        });
    }

    function openServiceBookingModal(date) {
        var option = $('#serviceBookingService option:selected');
        if (!option || !option.val()) {
            $('#serviceBookingService').val(serviceSelect.val());
            option = $('#serviceBookingService option:selected');
        }
        var startDate = date instanceof Date ? date : new Date(date);
        $('#serviceBookingDate').val(startDate.toISOString().slice(0, 10));
        $('#serviceBookingDateHidden').val(startDate.toISOString().slice(0, 10));
        $('#serviceBookingSession').val(formatDateTimeLocal(startDate));
        updateServiceFormDefaults();
        serviceModal.modal('show');
    }

    function openServiceBookingDetail(bookingId) {
        $.ajax({
            url: window.location.origin + '/dashboard/ajax/service-bookings/' + bookingId,
            method: 'GET',
            success: function (response) {
                $('#serviceBookingDetailContent').html(response);
                serviceDetailModal.modal('show');
            },
            error: function () {
                window.location.href = window.location.origin + '/dashboard/service-bookings/' + bookingId;
            }
        });
    }

    serviceModal.on('shown.bs.modal', function () {
        var option = $('#serviceBookingService option:selected');
        if (!option.val()) {
            $('#serviceBookingService').val(serviceSelect.val());
        }
        updateServiceFormDefaults();
    });
});
