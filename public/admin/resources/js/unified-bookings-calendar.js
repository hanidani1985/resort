$(document).ready(function () {
    var calendarEl = document.getElementById('unified-calendar');
    if (!calendarEl) {
        return;
    }

    var calendarTitle = document.getElementById('unified-calendar-title');
    var houseSelect = $('#calendarHouseSelect');
    var siteSelect = $('#calendarSiteSelect');
    var serviceSelect = $('#calendarServiceSelect');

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
        var viewType = calendar.view.type;
        var selectedType = 'room';
        if (viewType.indexOf('timeGrid') !== -1 || serviceSelect.val()) {
            selectedType = 'service';
        } else {
            var promptValue = prompt('Create booking type: "room" or "service"? (Cancel to abort)');
            if (!promptValue) {
                return;
            }
            selectedType = promptValue.toLowerCase();
        }
        if (selectedType === 'room') {
            var resortId = houseSelect.val();
            if (!resortId) {
                alert('Select a house first.');
                return;
            }
            $.ajax({
                url: window.location.origin + '/dashboard/ajax/calendar/set-event-with-date',
                method: 'GET',
                data: {
                    start: info.dateStr,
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
        } else if (selectedType === 'service') {
            $('#serviceBookingDate').val(info.dateStr);
            $('#serviceBookingDateHidden').val(info.dateStr);
            $('#serviceBookingSession').val(info.dateStr);
            $('#serviceBookingModal').modal('show');
        }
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
            window.location.href = window.location.origin + '/dashboard/reservations/edit/' + info.event.id.replace('room-', '');
        } else {
            window.location.href = window.location.origin + '/dashboard/service-bookings/' + info.event.extendedProps.booking_id;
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
});
