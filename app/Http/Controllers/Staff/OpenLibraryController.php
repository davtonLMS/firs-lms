<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OpenLibrary;
use Illuminate\Http\Request;

class OpenLibraryController extends Controller
{
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['pagename'] = 'dashboard';
    }

    public function index(Request $request)
    {
        try {
            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;
            $this->data['pagename'] = 'library';
            $this->data['libraries'] = $libraries = OpenLibrary::with('category')
                ->where('company_id', $company->id)
                ->orderBy('id', 'desc')
                ->get();

            // Extract unique categories from the libraries collection
            $this->data['categories'] = $categories = $libraries->pluck('category')->unique('id')->filter();

            return view('staff.library.index', $this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function showLibrary(Request $request, $id)
    {
        try {
            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;
            $this->data['pagename'] = 'library';
            $this->data['library'] = $libraries = OpenLibrary::with('category')
                ->where('company_id', $company->id)
                ->where('id', $id)
                ->first();


            return view('staff.library.show', $this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function like($id)
    {
        $library = OpenLibrary::findOrFail($id);

        // You can customize this logic, maybe store user likes in pivot table
        $library->increment('likes'); // if you have a 'likes' column

        return back()->with('success', 'You liked this library!');
    }
}
