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
                ['bg' => '#e3e3e3', 'text' => '#b42f1e'],
                ['bg' => '#e3e3e3', 'text' => '#F44336'],
                ['bg' => '#e3e3e3', 'text' => '#FF8000'],
                ['bg' => '#e3e3e3', 'text' => '#8000FF'],
                ['bg' => '#e3e3e3', 'text' => '#0000FF'],
                ['bg' => '#e3e3e3', 'text' => '#4424D6'],
                ['bg' => '#e3e3e3', 'text' => '#0247FE'],
                ['bg' => '#e3e3e3', 'text' => '#347C98'],
                ['bg' => '#e3e3e3', 'text' => '#C21460'],
                ['bg' => '#e3e3e3', 'text' => '#0000FF'],
   
              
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

            $this->data['eventsDisplay'] = $eventsDisplay = TrainingCalenderStaff::where('user_id', $user_id)
                ->with(['training' => function ($query) {
                    $today = now()->startOfDay();
                    $query->whereDate('start_date', '>=', $today);
                    $query->orderBy('start_date');
                }])
                ->get();

            $this->data['groupedEvents'] = $eventsDisplay->groupBy(function ($event) {
                if (!is_null($event->training)) {
                    return Carbon::parse($event->training->start_date)->format('Y-m-d');
                } else {
                    return [];
                }
            });

            // dd($eventsDisplay);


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
                ['bg' => '#e3e3e3', 'text' => '#b42f1e'],
                ['bg' => '#e3e3e3', 'text' => '#F44336'],
                ['bg' => '#e3e3e3', 'text' => '#FF8000'],
                ['bg' => '#e3e3e3', 'text' => '#8000FF'],
                ['bg' => '#e3e3e3', 'text' => '#0000FF'],
                ['bg' => '#e3e3e3', 'text' => '#4424D6'],
                ['bg' => '#e3e3e3', 'text' => '#0247FE'],
                ['bg' => '#e3e3e3', 'text' => '#347C98'],
                ['bg' => '#e3e3e3', 'text' => '#C21460'],
                ['bg' => '#e3e3e3', 'text' => '#0000FF'],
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
