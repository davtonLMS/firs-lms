<?php

namespace App\Http\Controllers;

use App\Exceptions\PageException;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Content;
use App\Models\Plan;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['title'] = 'Davton LMS';
    }


    public function info()
    {
        phpinfo();
        exit;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try
        {
//            dd($request->company);
            $this->data['clients'] = Content::where('type','client')->get();
            $this->data['reasons'] = Content::where('type','whydavton')->orderBy('order','asc')->get();
            $this->data['testimony'] = Content::where('type','testimony')->orderBy('order','asc')->get();

            $this->data['learner_count'] = '50,000';
            return view('site.home')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function partner()
    {
        try
        {
            $this->data['testimony'] = Content::where('type','testimony')->orderBy('order','asc')->get();


            return view('site.partner')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function pricing()
    {
        try
        {
            $this->data['testimony'] = Content::where('type','testimony')->orderBy('order','asc')->get();
            $this->data['pricingpage'] = 'yes';

            $plan = Plan::all();
            $plan_array = [];

            foreach ($plan as $item)
            {
                if( $item->annual_cost == 0)
                {
                    $annual_cost = $item->annual_cost;
                    $biannual_cost = $item->annual_cost;
                    $quarter_cost = $item->annual_cost;
                } else {
                    $annual_cost = $item->annual_cost;
                    $biannual_cost = $item->annual_cost / 2;
                    $quarter_cost = $item->annual_cost / 4;
                }

                $array['id'] = $item->id;
                $array['min'] = $item->min_staff;
                $array['max'] = $item->max_staff;
                $array['annual'] = $annual_cost;
                $array['biannual'] = $biannual_cost;
                $array['quarter'] = $quarter_cost;

                array_push($plan_array, $array);
            }

            $this->data['plan'] = json_encode($plan_array);

            return view('site.pricing')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function about()
    {
        try
        {
            return view('site.about')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function team()
    {
        try
        {
            $this->data['team'] = Content::where('type','team')->orderBy('order','asc')->get();

            return view('site.team')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function become()
    {
        try
        {
            return view('site.become')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function terms()
    {
        try
        {
            return view('site.terms')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function corporate()
    {
        try
        {
            return view('site.corporate')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function contact()
    {
        try
        {
            return view('site.contact')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function content()
    {
        try
        {
            $this->data['contentpage'] = 'yes';

            return view('site.content')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function companies()
    {
        try
        {
            $this->data['testimony'] = Content::where('type','testimony')->orderBy('order','asc')->get();

            return view('site.companies')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function blog()
    {
        try
        {
            $this->data['blogs'] = Blog::orderBy('id','desc')->has('category')->paginate($this->page_count);
            $this->data['featured'] = Blog::where('featured','1')->has('category')->first();
            $this->data['category'] = Category::where('group','blog')->get();

            return view('site.blog')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function blogdetail($slug)
    {
        try
        {
            $this->data['blog'] = $blog = Blog::where('slug',$slug)->has('category')->first();

            if(is_object($this->data['blog'] ))
            {
                $this->data['allblogs'] = Blog::where('slug','!=',$slug)->where('category_id',$blog->category_id)->orderBy('id','desc')->has('category')->paginate(2);
                $this->data['videos'] = $blog->videos;
                $this->data['blog_id'] = $blog->id;

            } else {
                session(['error'=>'Blog does not exist']);
                return back();
            }

            $this->data['blogpage'] = 'yes';


            return view('site.blogdetail')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }
}
