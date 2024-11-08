<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HrTrainingCalenderController extends Controller
{
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['t'] = setRow($this->page_count);
        $this->data['pagename'] = 'Training Calendar';
    }

    /**
     * Show the application dashboard.
     *
     * @param Request $request
     * @return Renderable
     * @throws PageException
     */
    public function index(Request $request)
    {
        try {
            
            return view('hr.calender.index')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function modifyview($id)
    {
        try {
            
            return view('hr.calender.index')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
