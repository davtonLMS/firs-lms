@extends('layouts.Staff')
@section('content')
<style>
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
                <h4 class="text-success my-3 text-center weight-semi-bold text-uppercase ">{{$company->name}} Training Calendar</h4>
                <h6 class="text-white my-3  text-center">{{ now()->format('F Y') }} </h6>
            </div>
            <div class="">
                @foreach ($groupedEvents as $date => $event)
                <div class="event-day">
                    <div class="event-day-title">
                        @if ($date == $today->format('Y-m-d'))
                        Today
                        @elseif ($date == $today->copy()->addDay()->format('Y-m-d'))
                        Tomorrow
                        @else
                        {{ \Carbon\Carbon::parse($date)->format('l d/m/Y') }}
                        @endif
                    </div>
                    @foreach ($eventsDisplay as $eventd)
                    @php
                    $randomColor = $colors[array_rand($colors)];
                    @endphp
                    @if($eventd->training) {{-- Ensure training is not null --}}
                    <div class="event">
                        <div class="event-content">
                            <div class="event-title">
                                <div class="event-dot" style="background-color: {{ $randomColor['bg']  }};"></div>
                                {{ $eventd->training->title }}
                            </div>
                            <div class="event-time">
                                {{ \Carbon\Carbon::parse($eventd->training->start_time)->format('g:i A') }} -
                                {{ \Carbon\Carbon::parse($eventd->training->end_time)->format('g:i A') }}
                            </div>
                            @if ($eventd->training->extra_material_link)
                            <a href="{{ $eventd->training->extra_material_link }}" class="event-link" target="_blank">
                                {{ $eventd->training->extra_material_link }}
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif
                    @endforeach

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
    // document.addEventListener('DOMContentLoaded', function() {
    //     var calendarEl = document.getElementById('calendar');
    //     var calendar = new FullCalendar.Calendar(calendarEl, {
    //         initialView: 'dayGridMonth',
    //         headerToolbar: {
    //             left: 'prev,next,month', // Navigation buttons
    //             center: 'title', // Calendar title
    //             right: 'dayGridMonth,timeGridDay,timeGridWeek,listYear' // Custom views: Month, Day, Week, Year
    //         },
    //         views: {
    //             listYear: {
    //                 type: 'listYear', // Year view
    //                 buttonText: 'Year' // Customize button text
    //             }
    //         },
    //         dayCellClassNames: function(arg) {
    //             const today = new Date().toLocaleDateString('en-CA'); // Format as "YYYY-MM-DD"
    //             const cellDate = arg.date.toLocaleDateString('en-CA'); // Format as "YYYY-MM-DD"
    //             if (cellDate === today) {
    //                 return 'fc-today-custom'; // Add a custom class for the current day
    //             }
    //             return '';
    //         },
    //         events: @json($events),
    //         // Attach a custom tooltip using Tippy.js
    //         eventClick: function(info) {
    //             const event = info.event;
    //             const tooltipContent = `
    //             <strong>${event.title}</strong><br>
    //             Start: ${event.start ? event.start.toLocaleString() : 'N/A'}<br>
    //             End: ${event.end ? event.end.toLocaleString() : 'N/A'}<br>
    //             ${event.extendedProps.description || ''}
    //         `;

    //            // Initialize Tippy.js for the event element
    //         const tip = tippy(info.el, {
    //             content: tooltipContent,
    //             allowHTML: true, // Allow HTML content in the tooltip
    //             placement: 'top', // Tooltip position
    //             theme: 'light', // Tooltip theme
    //             arrow: true, // Show an arrow
    //             trigger: 'manual', // Manual trigger (show/hide programmatically)
    //             interactive: true, // Allow interaction with the tooltip
    //         });

    //             // Show tooltip on click
    //             info.el.addEventListener('click', function() {
    //                 // Hide any other visible tooltips
    //                 document.querySelectorAll('.tippy-box').forEach(t => t._tippy.hide());

    //                 // Show the tooltip for the clicked event
    //                 tip.show();
    //             });

    //             // Hide tooltip when clicking outside
    //             document.addEventListener('click', function(event) {
    //                 if (!info.el.contains(event.target)) {
    //                     tip.hide();
    //                 }
    //             });
    //         }


    //     });
    //     calendar.render();
    // });


    document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next,month',
            center: 'title',
            right: 'dayGridMonth,timeGridDay,timeGridWeek,listYear'
        },
        views: {
            listYear: {
                type: 'listYear',
                buttonText: 'Year'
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
});
</script>
@endsection