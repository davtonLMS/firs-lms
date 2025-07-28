<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\TrainingCalenderStaff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SfTrainingCalenderController extends Controller
{
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['pagename'] = 'dashboard';
    }

    public function trainingCalender(Request $request)
    {
        try {


            $user_id = Auth::id();

            $this->data['company'] = $request->tenant;
            $this->data['colors'] = $colors = [
                ['bg' => '#0369A1', 'text' => '#FFFFFF'],
                ['bg' => '#007bff', 'text' => '#FFFFFF'],
                ['bg' => '#28a745', 'text' => '#FFFFFF'],
                ['bg' => '#dc3545', 'text' => '#FFFFFF'],
                ['bg' => '#ffc107', 'text' => '#FFFFFF'],
                ['bg' => '#17a2b8', 'text' => '#FFFFFF'],
            ];

            $trainingStaff = TrainingCalenderStaff::where('user_id', $user_id)->with('users', 'training')->get();
            // dd( $trainingStaff);
            $events = [];
            $colorIndex = 0; // Initialize a color index
            $recentEvents = [];
            $currentDate = Carbon::now();

            // Define icons for each training type
            $typeIcons = [
                'E-learning/Online' => '🎥',
                'In-person classroom' => '🏫',
                'Hybrid' => '🔄',
                'E-learning' => '💻',
                'Classroom' => '🏫',
                'E-learning/ Classroom' => '📚'
            ];

            // foreach ($trainingStaff as $training) {
            //         $color = $colors[$colorIndex % count($colors)]; // Cycle through the colors array
            //         $events[] = [
            //             'title' => $training->training->title,
            //             'start' => $training->training->start_date,
            //             'end' => $training->training->end_date, // Add the end date here
            //             'backgroundColor' => $color['bg'],
            //             'textColor' => $color['text'],
            //             'borderColor' => $color['bg'],
            //             'description' => $training->training->description,
            //         ];
            //         $colorIndex++; // Increment the color index
            // }

            // foreach ($trainingStaff as $training) {
            //     $startDate = Carbon::parse($training->training->start_date);
            //     $endDate = Carbon::parse($training->training->end_date);

            //     $startDateTime = Carbon::parse($training->training->start_date . ' ' . $training->training->start_time);
            //     $endDateTime = Carbon::parse($training->training->end_date . ' ' . $training->training->end_time);
            //     $color = $colors[$colorIndex % count($colors)];
            //     // $color = $colors[array_rand($colors)];



            //     while ($startDate <= $endDate) {
            //         // Check if time is specified, if not, set to 9 AM and 5 PM
            //         // $startTime =  $startDateTime;
            //         // $endTime =  $endDateTime;
            //         // $startTime = $startDateTime->format('H:i:s') === '00:00:00' ? $startDateTime->copy()->setHour(9)->setMinute(0)->setSecond(0) : $startDateTime;
            //         // $endTime = $startDateTime->format('H:i:s') === '00:00:00' ? $startDateTime->copy()->setHour(17)->setMinute(0)->setSecond(0) : $startDateTime;
            //         $startTime = $startDate->format('H:i:s') === '00:00:00' ? $startDate->copy()->setHour(9)->setMinute(0)->setSecond(0) : $startDate;
            //         $endTime = $startDate->format('H:i:s') === '00:00:00' ? $startDate->copy()->setHour(17)->setMinute(0)->setSecond(0) : $startDate;

            //         $events[] = [
            //             'title' => $training->training->title,
            //             'start' => $startTime->format('Y-m-d H:i:s'),
            //             'end' => $endTime->format('Y-m-d H:i:s'),
            //             'backgroundColor' => $color['bg'],
            //             'textColor' => $color['text'],
            //             'borderColor' => $color['bg'],
            //             'description' => $training->training->description,
            //             'type' => $training->training->type,
            //         ];

            //         $icon = $typeIcons[$training->training->type] ?? '❓'; // Default to question mark if type not found

            //         // Check for recent events (within next 5 days)
            //         if ($startDate->isBetween($currentDate, $currentDate->copy()->addDays(2))) {
            //             $dayLabel = $startDate->isToday() ? 'Today' : ($startDate->isTomorrow() ? 'Tomorrow' : $startDate->format('l'));
            //             $recentEvents[] = [
            //                 'title' => $training->training->title,
            //                 'date' => "{$startDate->format('m/d/Y')}",
            //                 'day' => $dayLabel,
            //                 'time' => $startTime->format('g A') . ' - ' . $endTime->format('g A'),
            //                 'description' => $training->training->description,
            //                 'type' => $training->training->type,
            //                 'icon' => $icon,
            //             ];
            //         }
            //         $startDate->addDay(); // Move to the next day
            //     }

            //     $colorIndex++; // Increment the color index
            // }


            foreach ($trainingStaff as $training) {
                $trainingData = $training->training;

                $startDate = Carbon::parse($trainingData->start_date);
                $endDate = Carbon::parse($trainingData->end_date);

                $rawStartTime = $trainingData->start_time;
                $rawEndTime = $trainingData->end_time;

                $color = $colors[$colorIndex % count($colors)];
                $icon = $typeIcons[$trainingData->type] ?? '❓';

                while ($startDate <= $endDate) {
                    // Determine final start and end time for this day
                    $startDateTime = ($rawStartTime && $rawStartTime !== '00:00:00')
                        ? Carbon::parse($startDate->toDateString() . ' ' . $rawStartTime)
                        : $startDate->copy()->setTime(9, 0, 0);

                    $endDateTime = ($rawEndTime && $rawEndTime !== '00:00:00')
                        ? Carbon::parse($startDate->toDateString() . ' ' . $rawEndTime)
                        : $startDate->copy()->setTime(17, 0, 0);

                    $events[] = [
                        'title' => $trainingData->title,
                        'start' => $startDateTime->format('Y-m-d H:i:s'),
                        'end' => $endDateTime->format('Y-m-d H:i:s'),
                        'backgroundColor' => $color['bg'],
                        'textColor' => $color['text'],
                        'borderColor' => $color['bg'],
                        'description' => $trainingData->description,
                        'type' => $trainingData->type,
                    ];

                    // Check for upcoming events
                    if ($startDateTime->greaterThanOrEqualTo($currentDate) && $startDateTime->lessThanOrEqualTo($currentDate->copy()->addDays(2))) {
                        $dayLabel = $startDate->isToday() ? 'Today' : ($startDate->isTomorrow() ? 'Tomorrow' : $startDate->format('l'));

                        $recentEvents[] = [
                            'title' => $trainingData->title,
                            'date' => $startDate->format('m/d/Y'),
                            'day' => $dayLabel,
                            'time' => $startDateTime->format('g:i A') . ' - ' . $endDateTime->format('g:i A'),
                            'description' => $trainingData->description,
                            'type' => $trainingData->type,
                            'icon' => $icon,
                        ];
                    }

                    $startDate->addDay(); // Go to next day
                }

                $colorIndex++;
            }
            // dd($recentEvents, $currentDate);

            // Sort recent events by day and date
            usort($recentEvents, function ($a, $b) {
                $dayOrder = ['Today' => 0, 'Tomorrow' => 1] + array_flip(["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"]);
                $dayComparison = $dayOrder[$a['day']] <=> $dayOrder[$b['day']];
                return $dayComparison === 0 ? strtotime($a['date']) <=> strtotime($b['date']) : $dayComparison;
            });

            $this->data['events'] = $events;
            $this->data['recentEvents'] = $recentEvents;
            // dd( count($this->data['events']), $this->data['events']);  
            $this->data['today'] = $today = now()->startOfDay();


            return view('staff.training.training_calendar')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function upcomingtraining(Request $request)
    {
        try {


            $user_id = Auth::id();

            $this->data['company'] = $request->tenant;
            // $inprogress_status_id = Status::getId('in-progress');
            $this->data['colors'] = $colors = [
                ['bg' => '#FF9F2D', 'text' => '#FFFFFF'],
                ['bg' => '#FFFFFF', 'text' => '#00ba34'],
                ['bg' => '#E8E8E8', 'text' => '#585757'],
                ['bg' => '#FF961B1A', 'text' => '#FF9F2D'],
                ['bg' => '#00BA341A', 'text' => '#FFFFFF'],
            ];

            $trainingStaff = TrainingCalenderStaff::where('user_id', $user_id)->with('users', 'trainingCalender.training', 'training')->get();

            $events = [];
            $colorIndex = 0; // Initialize a color index

            foreach ($trainingStaff as $training) {
                foreach ($training->trainingCalender->training as $train) {
                    $color = $colors[$colorIndex % count($colors)]; // Cycle through the colors array
                    $events[] = [
                        'title' => $train->title . ' (' . $training->trainingCalender->title . ')',
                        'start' => $train->start_date,
                        'end' => $train->end_date, // Add the end date here
                        'backgroundColor' => $color['bg'],
                        'textColor' => $color['text'],
                        'borderColor' => $color['bg'],
                        'description' => $train->description,
                    ];
                    $colorIndex++; // Increment the color index
                }
            }

            $this->data['events'] = $events;
            // dd( $this->data['events']);
            $this->data['today'] = $today = now()->startOfDay();
            $this->data['tomorrow'] = $tomorrow = now()->addDay()->startOfDay();

            // $this->data['eventsDisplay'] = $eventsDisplay = TrainingCalenderStaff::where('user_id', $user_id)
            //     ->with(['training' => function ($query) {
            //         $today = now()->startOfDay();
            //         $query->whereDate('start_date', '>=', $today);
            //         $query->orderBy('start_date');
            //     }])
            //     ->get();

            // $this->data['groupedEvents'] = $eventsDisplay->groupBy(function ($event) {
            //     if (!is_null($event->training)) {
            //         return Carbon::parse($event->training->start_date)->format('Y-m-d');
            //     } else {
            //         return [];
            //     }
            // });

            $this->data['eventsDisplay'] = $eventsDisplay = TrainingCalenderStaff::where('user_id', $user_id)
                ->with(['training' => function ($query) {
                    $today = now()->startOfDay(); // Today's date at 00:00:00
                    $twoWeeksLater = $today->copy()->addDays(14)->endOfDay(); // 14 days ahead at 23:59:59

                    $query->whereBetween('start_date', [$today, $twoWeeksLater]); // Filter within 2 weeks
                    $query->orderBy('start_date');
                }])
                ->get();

            $this->data['groupedEvents'] = $eventsDisplay->groupBy(function ($event) {
                if (!is_null($event->training)) {
                    return Carbon::parse($event->training->start_date)->format('Y-m-d'); // Group by date
                } else {
                    return [];
                }
            });


            // dd($eventsDisplay); 
            // $this->data['nottyDisplay'] = $nottyDisplay = TrainingCalenderStaff::where('user_id', $user_id)
            //     ->with(['training' => function ($query) use ($today, $tomorrow) {
            //         $query->whereBetween('start_date', [$today, $tomorrow->endOfDay()]);
            //         $query->orderBy('start_date');
            //     }])
            //     ->get();
            $this->data['nottyDisplay'] = $nottyDisplay = TrainingCalenderStaff::where('user_id', $user_id)
                ->with(['training' => function ($query) use ($today) {
                    $query->whereBetween('start_date', [$today, $today->copy()->addDays(14)->endOfDay()]);
                    $query->orderBy('start_date');
                }])
                ->get();
            // dd($nottyDisplay);


            return view('staff.training.upcomin_training')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
