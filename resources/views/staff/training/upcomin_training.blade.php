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

    .bgNotyround {
        background-color: #F3F3F3;
        border: 1px solid #000;
    }

    .day-noty {
        color: #A7A7A7;
        font-size: 13px;
        font-weight: 500;
    }

    .title-notty {
        font-family: Poppins;
        font-size: 14px;
        font-weight: 600;
        line-height: 21px;
        text-align: left;
        text-underline-position: from-font;
        text-decoration-skip-ink: none;
        margin: 2px;
    }
    .spany-notty{
        font-family: Poppins;
font-size: 13px;
font-weight: 500;
line-height: 19.5px;
text-align: left;
text-underline-position: from-font;
text-decoration-skip-ink: none;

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
                <h4 class="text-success my-3 text-center weight-semi-bold text-uppercase ">{{$company->name}}  Training Calendar</h4>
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

    <div class="modal fade" id="notification-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-bs-backdrop="static" style="margin-top: -80px; margin-left: -90px;">
        <div class="modal-dialog modal-dialog-centered" role="document"> 
            <div class="modal-content">

                <div class="modal-body">
                    <div>
                        @php
                            $trainCount = 0;
                        @endphp
                        <h4 class="my-3 ">Upcoming Trainings </h4>
                        <div class="bgNotyround p-2 ">
                            <h6 class="text-success">Notification</h6>
                        </div>
                        @foreach ($groupedEvents as $date => $event)
                            <div class="my-3">
                                <p class="day-noty">
                                @if ($date == $today->format('Y-m-d'))
                                    Today
                                @elseif ($date == $today->copy()->addDay()->format('Y-m-d'))
                                    Tomorrow
                                @else
                                    {{ \Carbon\Carbon::parse($date)->format('l d/m/Y') }}
                                @endif
                                </p>
                            </div>
                            @foreach ($eventsDisplay as $eventd)
                                @php
                                    $randomColor = $colors[array_rand($colors)];
                                @endphp
                                @if($eventd->training)
                                @php 
                                    $trainCount++;
                                @endphp
                                <div class="row">
                                    <div class="col-md-2">
                                        <img src="{{ asset('staff/img/nottty.png') }}">
                                    </div>
                                    <div class="col-md-8">
                                        <p class="title-notty">You have a scheduled training ({{$eventd->training->title}})</p>
                                        <div class="row">
                                            <p class="spany-notty col-lg-8"> {{ \Carbon\Carbon::parse($eventd->training->start_date)->format('F d, Y') }}</p>
                                            <p class="spany-notty col-lg-4">{{ \Carbon\Carbon::parse($eventd->training->start_time)->format('g:i A') }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#notification-modal').modal('show');
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next,month', // Navigation buttons
                center: 'title', // Calendar title
                right: 'dayGridMonth,timeGridDay,timeGridWeek,listYear' // Custom views: Month, Day, Week, Year
            },
            views: {
                listYear: {
                    type: 'listYear', // Year view
                    buttonText: 'Year' // Customize button text
                }
            },
            dayCellClassNames: function(arg) {
                const today = new Date().toLocaleDateString('en-CA'); // Format as "YYYY-MM-DD"
                const cellDate = arg.date.toLocaleDateString('en-CA'); // Format as "YYYY-MM-DD"
                if (cellDate === today) {
                    return 'fc-today-custom'; // Add a custom class for the current day
                }
                return '';
            },
            events: @json($events),
            // events: [
            //     {
            //         title: 'Meeting',
            //         start: '2024-11-30',
            //         backgroundColor: '#FF5733', // Orange
            //         borderColor: '#FF5733'
            //     },
            //     {
            //         title: 'Workshop',
            //         start: '2024-11-28T10:00:00',
            //         end: '2024-11-28T12:00:00',
            //         backgroundColor: '#33FF57', // Green
            //         borderColor: '#33FF57'
            //     },
            //     {
            //         title: 'Conference',
            //         start: '2024-11-29',
            //         backgroundColor: '#3357FF', // Blue
            //         borderColor: '#3357FF'
            //     }
            // ]


        });
        calendar.render();
    });
</script>
@endsection