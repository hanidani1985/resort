$(document).ready(function () {
    if($('#apartment-calendar')[0]) {
        var calendarEl = document.getElementById('apartment-calendar');
        var calendarTitle = document.getElementById("calendar-title");
        var calendar = new FullCalendar.Calendar(calendarEl, {
            plugins: [ 'interaction', 'dayGrid' ],
            timeZone: 'local',
            defaultView: 'dayGridMonth',
            editable: !0,
            header: !1,
            height: "auto",
            events: function (info, successCallback, failureCallback) {
                loadEvents(info.startStr, info.endStr, successCallback);
            },
            datesRender: function () {
                var e = calendar.getDate();
                calendarEl.setAttribute("data-calendar-month", e.getMonth() + 1), (calendarTitle.innerText = calendar.view.title);
            },
            datesRender: function () {
                var e = calendar.getDate();
                calendarEl.setAttribute("data-calendar-month", e.getMonth() + 1), (calendarTitle.innerText = calendar.view.title);
            },
            datesSet: function (info) {
                var events = [
                    {id: 1, title: "4 Person", start: new Date(r, n, 1), end: new Date(r, n, 5), allDay: !0},
                    {id: 2, title: "2 Person", start: new Date(r, n, 4), end: new Date(r, n, 9), allDay: !0},
                ];
                calendar.refetchEvents();
            },
            dateClick: function(info) {
                // Szűrjük az eseményeket, amelyek a kattintott dátumot érintik
                var eventsOnDate = calendar.getEvents().filter(function(event) {
                    // Ellenőrizzük, hogy a kattintott dátum az esemény tartományán belül van-e
                    return info.date >= event.start && info.date <= new Date(event.end.getTime() - 1);
                });
                if (eventsOnDate.length > 0) {
                    if(eventsOnDate.length < 2){
                        var daytime = info.date.toLocaleDateString();
                        var edaytime = eventsOnDate.map(function(e) {
                            var adjustedEndTime = e.end.getTime() - 86400000;
                            var date = new Date(adjustedEndTime);
                            return date.toLocaleDateString();
                        });
                        if(daytime == edaytime){
                            setNewEvent(info.dateStr);
                        }
                    }
                } else {
                    setNewEvent(info.dateStr);
                }
            },
            eventClick: function(info) {
                getEventData(info.event.id);
            }
        });
        calendar.render(),
        $("[data-calendar-view]").on("click", function (e) {
            switch ((e.preventDefault(), $(this).data("calendar-view"))) {
                case "next":
                    calendar.next();
                    break;
                case "prev":
                    calendar.prev();
                    break;
                case "today":
                    calendar.today();
            }
        });
    }

    function loadEvents(startDate, endDate, callback) {
        $.ajax({
            url: window.location.origin+'/dashboard/ajax/calendar/get-events',
            method: 'GET',
            data: {
                start: startDate,
                end: endDate,
                resort: $('#resortId').val()
            },
            success: function (data) {
                callback(data);
            },
            error: function () {
                alert('An error occurred while loading events! Please refresh the page!');
            }
        });
    }

    function setNewEvent(startDate){
        $.ajax({
            url: window.location.origin+'/dashboard/ajax/calendar/set-event-with-date',
            method: 'GET',
            data: {
                start: startDate,
                resort: $('#resortId').val()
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
        });
    }

    function getEventData(id) {
        $.ajax({
            url: window.location.origin+'/dashboard/ajax/calendar/get-event',
            method: 'GET',
            data: {
                id: id,
            },
            success: function (response) {
                $('#quick-content').html(response);
                $('#quick-center-modal').modal('show');
            },
        });
    }

    $('.paid-btn').click(function(){
        var id = $(this).data('eventid');
        $.ajax({
            url: $(this).data('url'),
            type: $(this).data('type'),
            data: {
                id: id,
            },
            success: function (response) {
                if(response != 0){
                    $('#eventrow-'+id).html('<span class="text-success">YES</span>');
                    $(".tooltip").tooltip("hide");
                }
            }
        })
    });
});
