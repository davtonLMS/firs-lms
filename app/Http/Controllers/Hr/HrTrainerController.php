<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\PageException;
use App\Models\Trainer;

class HrTrainerController extends Controller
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

            return view('hr.trainers.index', $this->data);
        } catch (\Exception $e) {
            throw new PageException("An error occurred while loading the trainers page.", 0, $e);
        }
    }
    public function add(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            return view('hr.trainers.add', $this->data);
        } catch (\Exception $e) {
            throw new PageException("An error occurred while loading the trainers page.", 0, $e);
        }
    }

    public function store(Request $request)
    {

        // dd($request->all());
        $this->data['company'] = $company = $request->tenant;
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'expertise' => 'required|string|max:255',
            'bio' => 'required|string|max:3000',
            'email' => 'required|email|unique:trainers,email',
            'phone' => 'nullable|string|max:20',
            'linkedin' => 'nullable|url',
            'image' => 'nullable|image|max:2048'
        ]);

        // if ($request->hasFile('photo')) {
        //     $data['photo'] = $request->file('photo')->store('trainers', 'public');
        // }

        if ($request->hasFile('image')) {
            if ($request->file('image')->isValid()) {
                $path = $request->file('image')->store('');
                $data['photo'] = 'images/' . $path;
            }
        }
        $data['company_id'] = $company->id;
        Trainer::create($data);
        return redirect('hr/trainers')->with('success', 'Trainer record added!');
    }

    public function show(Request $request, $id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $trainer = Trainer::findOrFail($id);
            $this->data['trainer'] = $trainer;
            return view('hr.trainers.show', $this->data);
        } catch (\Exception $e) {
            throw new PageException("An error occurred while loading the trainer details page.", 0, $e);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $trainer = Trainer::findOrFail($id);

            $data = $request->validate([
                'name' => 'required|string|max:255',
                'job_title' => 'required|string|max:255',
                'expertise' => 'required|string|max:255',
                'bio' => 'required|string|max:3000',
                'email' => 'required|email|unique:trainers,email,' . $trainer->id,
                'phone' => 'nullable|string|max:20',
                'linkedin' => 'nullable|url',
                'image' => 'nullable|image|max:2048'
            ]);

            if ($request->hasFile('image')) {
                if ($request->file('image')->isValid()) {
                    $path = $request->file('image')->store('');
                    $data['photo'] = 'images/' . $path;
                }
            }

            $trainer->update($data);
            return redirect('hr/trainers/' . $trainer->id)->with('success', 'Trainer record updated!');
        } catch (\Exception $e) {
            throw new PageException("An error occurred while loading the trainer details page.", 0, $e);
        }
    }

    public function destroy(Request $request, Trainer $trainer)
    {
        try {
            $company = $request->tenant;

            if ($trainer->photo) {
                $photoPath = str_replace('images/', '', $trainer->photo);

                if (file_exists(storage_path('app/' . $photoPath))) {
                    unlink(storage_path('app/' . $photoPath));
                }
            }

            $trainer->delete();

            return redirect('hr/trainers')
                ->with('success', 'Trainer record deleted!');
        } catch (\Exception $e) {
            throw new PageException(
                "An error occurred while deleting the trainer.",
                0,
                $e
            );
        }
    }
}
