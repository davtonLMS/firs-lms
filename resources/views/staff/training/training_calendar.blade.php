@extends('layouts.Staff')
@section('content')
<style>
    .training-bg {
        background-color: #18181B;
    }

    .training-cla-bg {
        background: #fff;
    }

    [data-theme="dark"] .training-bg {
        background-color: #EFF6FF;
    }
    [data-theme="dark"] .training-cla-bg {
        background-color: #18181B;
    }

    .event-day {
        margin-top: 20px;
    }

    .event-day-title {
        font-size: 0.7rem;
        font-weight: bold;
        margin-bottom: 10px;
        text-transform: uppercase;
        color: #fff;
    }

    .event {
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .event-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 10px;
        margin-top: 5px;
        /* position: absolute; */
    }

    .event-content {
        flex: 1;
        width: 70%;
    }

    .event-title {
        font-weight: bold;
        font-size: 1rem;
        color: #fff;
        display: flex;
    }

    .event-time {
        font-size: 0.85rem;
        margin-top: 5px;
        color: #c8d7d1;
    }

    .event-link {
        font-size: 0.8rem;
        color: #9fd3c7;
    }

    .fc-today-custom {
        background-color: #EFF6FF !important;
    }
    [data-theme="dark"] .fc-today-custom {
        background-color: #2c3e50 !important;
    }

    .fc .fc-timegrid-slot-minor {
        border-top-style: none !important;
    }

    .fc-theme-standard .fc-scrollgrid {
        border: none !important;
    }

    /* calender preview  */
    .container-Prev {
        max-width: 300px;
        margin: auto;
        color: white;
        background-color: #1e1e1e;
        padding: 15px;
        border-radius: 12px;
    }
    [data-theme="dark"] .container-Prev {
        color:  #1e1e1e;
        background-color: white;
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .calendar-header button {
        background: none;
        border: none;
        font-size: 20px;
        color: white;
        cursor: pointer;
    }

    .calendar-header h2 {
        font-size: 20px;
        margin: 0;
    }

    #calendar-preview {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 6px;
        margin-top: 15px;
    }

    .day {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        /* background-color: #2e2e2e; */
        font-size: 14px;
        color: white;
    }
    [data-theme="dark"] .day {
        color:  #1e1e1e;
    }
    /* [data-theme="dark"]  {
        color:  white;
    } */
    [data-theme="dark"] .fc-toolbar-title {
        color:  white;
    }
    [data-theme="dark"] .fc-timegrid-axis-cushion {
        color:  white;
    }
    [data-theme="dark"] .fc-scrollgrid-shrink-cushion {
        color:  white;
    } 
    [data-theme="dark"] .fc-scrollgrid-sync-inner {
        color:  white;
    }

    .today {
        background-color: #007bff;
    }

    .empty {
        background-color: transparent;
    }
</style>
<style>
    .custom-schedule-container {
        background-color: #1e1e1e;
        color: white;
        font-family: Arial, sans-serif;
        padding: 20px;
        border-radius: 12px;
        max-width: 400px;
    }

    [data-theme="dark"] .custom-schedule-container {
        color:  #1e1e1e;
        background-color: white;
    }
    .custom-header {
        font-weight: bold;
        margin-bottom: 1px;
        display: flex;
        gap: 5px;
        align-items: center;
    }

    .custom-header .custom-date {
        color: #999;
    }

    .custom-weather {
        color: #ffdf00;
    }

    .custom-today .custom-date {
        color: #007bff;
    }

    .custom-meeting {
        background-color: #9b51e0;
        color: white;
        padding: 8px 12px;
        border-radius: 12px;
        margin-bottom: 10px;
        display: inline-block;
    }

    .custom-event {
        display: flex;
        align-items: center;
        margin-bottom: 2px;
    }

    .custom-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-right: 10px;
    }

    .custom-blue {
        background-color: #007bff;
    }

    .custom-pink {
        background-color: #e91e63;
    }

    .custom-yellow {
        background-color: #ffc107;
    }

    .custom-time {
        color: #ccc;
        margin-right: 10px;
    }

    .custom-icon {
        margin-right: 10px;
    }

    #year {
        color: #EF4444 !important;
    }

    .recent-tilep {
        font-size: 12px;
    }
</style>
<!-- Page Content  -->
<div id="content">

    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
        <div class="container-fluid">
            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
            </button>
        </div>
    </nav>

    <div class="row ">
        <div class="col-md-3 training-bg">
            <div class="">
                <div class="container-Prev">
                    <div class="calendar-header">
                        <h2><span id="month"></span> <span id="year"></span></h2>
                        <div class="">
                            <button id="prevMonth">&lt;</button>
                            <button id="nextMonth">&gt;</button>
                        </div>
                    </div>
                    <div id="calendar-preview"></div>
                </div>
            </div>
            <div class="custom-schedule-container">
                @foreach ($recentEvents as $event)
                <div class="custom-section">
                    <div class="custom-header custom-today">{{$event['day']}} <span class="custom-date">{{$event['date']}}</span></div>
                    <div class="custom-event">
                        <span class="custom-dot custom-blue"></span>
                        <span class="custom-time">{{$event['time']}}</span>
                        <span class="custom-icon">{{$event['icon']}}</span>
                    </div>
                    <p class="recent-tilep">{{$event['title']}}</p>
                </div>
                @endforeach
            </div>
        </div>
        <div class="col-md-9 p-4 training-cla-bg">
            <div class="" id='calendar'>

            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // console.log(@json($events))
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',

            // initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next,month',
                center: 'title',
                right: 'dayGridMonth,timeGridDay,timeGridWeek,listYear'
            },
            slotMinTime: '08:00:00', // Start at 8 AM
            slotMaxTime: '22:00:00', // End at 10 PM 
            // views: {
            //     listYear: {
            //         type: 'listYear',
            //         buttonText: 'Year'
            //     }
            // }
            views: {
                timeGridWeek: {
                    dayHeaderFormat: {
                        weekday: 'short',
                        day: 'numeric'
                    }
                }
            },
            dayCellClassNames: function(arg) {
                const today = new Date().toLocaleDateString('en-CA');
                const cellDate = arg.date.toLocaleDateString('en-CA');
                if (cellDate === today) {
                    return 'fc-today-custom';
                }
                return '';
            },
            events: @json($events),
            // Attach a custom tooltip using Tippy.js
            eventDidMount: function(info) {
                const event = info.event;
                const tooltipContent = `
                <strong>${event.title}</strong><br>
                Start: ${event.start ? event.start.toLocaleDateString() : 'N/A'}<br>
                End: ${event.end ? event.end.toLocaleDateString() : 'N/A'}<br>
                ${event.extendedProps.description || ''}
            `;

                // Initialize Tippy.js for the event element
                const tip = tippy(info.el, {
                    content: tooltipContent,
                    allowHTML: true, // Allow HTML content in the tooltip
                    placement: 'top', // Tooltip position
                    theme: 'light', // Tooltip theme
                    arrow: true, // Show an arrow
                    trigger: 'manual', // Manual trigger (show/hide programmatically)
                    interactive: true, // Allow interaction with the tooltip
                });

                // Show tooltip on click
                info.el.addEventListener('click', function(event) {
                    event.stopPropagation(); // Prevent event bubbling

                    // Hide any other visible tooltips
                    document.querySelectorAll('[data-tippy-root]').forEach(t => {
                        const instance = t._tippy;
                        if (instance && instance !== tip) {
                            instance.hide();
                        }
                    });

                    // Toggle the tooltip for the clicked event
                    if (tip.state.isVisible) {
                        tip.hide();
                    } else {
                        tip.show();
                    }
                });

                // Hide tooltip when clicking outside
                document.addEventListener('click', function(event) {
                    if (!info.el.contains(event.target)) {
                        tip.hide();
                    }
                });
            }
        });

        calendar.render();



        //short preview Date
        const calendarPreview = document.getElementById('calendar-preview');
        const monthEl = document.getElementById('month');
        const yearEl = document.getElementById('year');
        const prevButton = document.getElementById('prevMonth');
        const nextButton = document.getElementById('nextMonth');

        const monthNames = [
            "January", "February", "March", "April", "May", "June",
            "July", "August", "September", "October", "November", "December"
        ];

        let currentDate = new Date();

        function renderCalendar(date) {
            calendarPreview.innerHTML = '';
            const year = date.getFullYear();
            const month = date.getMonth();

            monthEl.textContent = monthNames[month];
            yearEl.textContent = year;

            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const prevMonthDays = new Date(year, month, 0).getDate();

            // Add previous month's days
            for (let i = firstDay - 1; i >= 0; i--) {
                const day = document.createElement('div');
                day.classList.add('day', 'empty');
                day.textContent = prevMonthDays - i;
                calendarPreview.appendChild(day);
            }

            // Add current month's days
            for (let i = 1; i <= daysInMonth; i++) {
                const day = document.createElement('div');
                day.classList.add('day');
                day.textContent = i;

                if (
                    i === new Date().getDate() &&
                    month === new Date().getMonth() &&
                    year === new Date().getFullYear()
                ) {
                    day.classList.add('today');
                }

                // Example for adding dots (random events)
                const dotsCount = Math.floor(Math.random() * 4); // 0-3 dots
                for (let j = 0; j < dotsCount; j++) {
                    const dot = document.createElement('div');
                    dot.classList.add('dot');
                    day.appendChild(dot);
                }

                calendarPreview.appendChild(day);
            }
        }

        prevButton.addEventListener('click', function() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar(currentDate);
        });

        nextButton.addEventListener('click', function() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar(currentDate);
        });

        renderCalendar(currentDate);
    });
</script>
@endsection