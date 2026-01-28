<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\PageException;
use App\Models\Trainer;

class SfTrainerController extends Controller
{
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['t'] = setRow($this->page_count);
        $this->data['pagename'] = 'staff';
    }

    public function index(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $query = Trainer::query();

            if ($request->search_trainer) {
                $query->where('name', 'like', '%' . $request->search_trainer . '%');
            }

            if ($request->expertise) {
                $query->where('expertise', 'like', '%' . $request->expertise . '%');
            }

            if ($request->job_title) {
                $query->where('job_title', $request->job_title);
            }

            // Filter by date added
            if ($request->date_added) {
                $query->whereDate('created_at', $request->date_added);
            }

            $query->latest();

            $trainers = $query->paginate(16);

            $this->data['trainers'] = $trainers;

            return view('staff.trainers.index', $this->data);
        } catch (\Exception $e) {
            throw new PageException("An error occurred while loading the trainers page.", 0, $e);
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $trainer = Trainer::findOrFail($id);
            $this->data['trainer'] = $trainer;
            return view('staff.trainers.show', $this->data);
        } catch (\Exception $e) {
            throw new PageException("An error occurred while loading the trainer details page.", 0, $e);
        }
    }

}
