<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Blogvideo;
use App\Models\Category;
use App\Models\Content;
use http\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        $this->data['i'] = setRow($this->page_count);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function clients()
    {
        try
        {
            $this->data['title'] = 'Manage Clients';

            $this->data['pagename'] = 'clients';

            $this->data['clients'] = Content::where('type','client')->get();

            return view('admin.content.client')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addClient(Request $request)
    {
        try
        {
            $this->data['title'] = 'Add Clients';
            $this->data['pagename'] = 'clients';
            if(isset($_POST) && !empty($_POST))
            {
                $client = new Content();

                $client->name = $request->input('name');
                $client->link = $request->input('link');
                $client->type = 'client';

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');
                        $client->image = 'images/'.$path;
                    }
                }


                $client->save();

                if($client){
                    session(['success'=>'Record saved!']);
                    return redirect('clients');
                }
            }

            $this->data['clients'] = Blog::all();

            return view('admin.content.addclient')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function editClient(Request $request, $id)
    {
        try
        {
            $this->data['title'] = 'Edit Client';
            $this->data['pagename'] = 'clients';
            $this->data['client'] = $client = Content::find($id);

            if(isset($_POST) && !empty($_POST))
            {

                $client->name = $request->input('name');
                $client->link = $request->input('link');
//                $client->type = 'client';

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');
                        $client->image = 'images/'.$path;
                    }
                }


                $client->save();

                if($client){
                    session(['success'=>'Record saved!']);
                    return redirect('clients');
                }
            }


            return view('admin.content.editclient')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function whydavton()
    {
        try
        {
            $this->data['title'] = 'Manage Reasons';
            $this->data['pagename'] = 'whydavton';
            $this->data['clients'] = Content::where('type','whydavton')->get();

            return view('admin.content.whydavton')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addWhyDavton(Request $request)
    {
        try
        {
            $this->data['title'] = 'Add Reason';
            $this->data['pagename'] = 'whydavton';
            if(isset($_POST) && !empty($_POST))
            {
                $client = new Content();

                $client->name = $request->input('name');
                $client->link = $request->input('link');
                $client->order = $request->input('order');
                $client->description = $request->input('description');
                $client->type = 'whydavton';

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');

                        $client->image = 'images/'.$path;
//                        $project->save();
                    }
                }


                $client->save();

                if($client){
                    session(['success'=>'Record saved!']);
                    return redirect('whydavton');
                }
            }

//            $this->data['clients'] = Content::all();

            return view('admin.content.addwhydavton')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function editWhyDavton(Request $request, $id)
    {
        try
        {
            $this->data['title'] = 'Edit Reason';
            $this->data['pagename'] = 'whydavton';
            $this->data['record'] = $model = Content::find($id);

            if(isset($_POST) && !empty($_POST))
            {

                $model->name = $request->input('name');
                $model->link = $request->input('link');
                $model->order = $request->input('order');
                $model->description = $request->input('description');

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');
                        $model->image = 'images/'.$path;
                    }
                }

                $model->save();

                if($model){
                    session(['success'=>'Record saved!']);
                    return redirect('whydavton');
                }
            }


            return view('admin.content.editwhydavton')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function testimony()
    {
        try
        {
            $this->data['title'] = 'Manage Testimony';
            $this->data['pagename'] = 'testimony';
            $this->data['testimony'] = Content::where('type','testimony')->get();

            return view('admin.content.testimony')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addTestimony(Request $request)
    {
        try
        {
            $this->data['title'] = 'Add Testimony';
            $this->data['pagename'] = 'testimony';
            if(isset($_POST) && !empty($_POST))
            {
                $client = new Content();

                $client->name = $request->input('name');
                $client->link = $request->input('position');
                $client->order = $request->input('order');
                $client->description = $request->input('description');
                $client->type = 'testimony';

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');
                        $client->image = 'images/'.$path;
                    }
                }


                $client->save();

                if($client){
                    session(['success'=>'Record saved!']);
                    return redirect('testimony');
                }
            }

            return view('admin.content.addtestimony')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function editTestimony(Request $request, $id)
    {
        try
        {
            $this->data['title'] = 'Edit Testimony';
            $this->data['pagename'] = 'testimony';
            $this->data['content'] = $content = Content::find($id);

            if(isset($_POST) && !empty($_POST))
            {
                $content->name = $request->input('name');
                $content->link = $request->input('position');
                $content->order = $request->input('order');
                $content->description = $request->input('description');

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');
                        $content->image = 'images/'.$path;
                    }
                }


                $content->save();

                if($content){
                    session(['success'=>'Record saved!']);
                    return redirect('testimony');
                }
            }

            return view('admin.content.edittestimony')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function team()
    {
        try
        {
            $this->data['title'] = 'Manage Teams';
            $this->data['pagename'] = 'cmsteam';
            $this->data['team'] = Content::where('type','team')->get();

            return view('admin.content.team')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addTeam(Request $request)
    {
        try
        {
            $this->data['title'] = 'Add Team Member';
            $this->data['pagename'] = 'cmsteam';
            if(isset($_POST) && !empty($_POST))
            {
                $client = new Content();

                $client->name = $request->input('name');
                $client->link = $request->input('position');
                $client->order = $request->input('order');
                $client->description = $request->input('description');
                $client->type = 'team';

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');
                        $client->image = 'images/'.$path;
                    }
                }


                $client->save();

                if($client){
                    session(['success'=>'Record saved!']);
                    return redirect('cmsteam');
                }
            }

            return view('admin.content.addteam')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function editTeam(Request $request, $id)
    {
        try
        {
            $this->data['title'] = 'Edit Team';
            $this->data['pagename'] = 'cmsteam';
            $this->data['content'] = $content = Content::find($id);

            if(isset($_POST) && !empty($_POST))
            {
                $content->name = $request->input('name');
                $content->link = $request->input('position');
                $content->order = $request->input('order');
                $content->description = $request->input('description');

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');
                        $content->image = 'images/'.$path;
                    }
                }


                $content->save();

                if($content){
                    session(['success'=>'Record saved!']);
                    return redirect('cmsteam');
                }
            }

            return view('admin.content.editteam')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function blog()
    {
        try
        {
            $this->data['title'] = 'Manage Blogs';
            $this->data['pagename'] = 'blog';
            $this->data['blog'] = Blog::orderBy('id','desc')->has('category')->paginate($this->page_count);

            return view('admin.content.blog')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addBlog(Request $request)
    {
        try
        {
            $this->data['title'] = 'Add Blog';
            $this->data['pagename'] = 'blog';
            $this->data['category'] = Category::where('group','blog')->get();

            if(isset($_POST) && !empty($_POST))
            {

                $blog = new Blog();
                $blog->name = $request->input('name');
                $blog->slug = Str::slug($request->input('name'));
                $blog->category_id = $request->input('category_id');
                $blog->excerpt = $request->input('excerpt');
                $blog->content = $request->input('content');

                if ($request->hasFile('thumbnail')) {
                    if ($request->file('thumbnail')->isValid()) {
                        $path = $request->file('thumbnail')->store('');
                        $blog->thumbnail = 'images/'.$path;
                    }
                }

                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $blog->image = 'images/'.$path;
                    }
                }


                $blog->save();

                if($blog){
                    session(['success'=>'Record saved!']);
                    return redirect('blog');
                }
            }

            return view('admin.content.addblog')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function editBlog(Request $request, $id)
    {
        try
        {
            $this->data['title'] = 'Edit Blog';
            $this->data['pagename'] = 'blog';
            $this->data['blog'] = $blog = Blog::find($id);

            $this->data['category'] = Category::where('group','blog')->get();

            if(isset($_POST) && !empty($_POST))
            {
//                $blog = new Blog();

                $blog->name = $request->input('name');
                $blog->slug = Str::slug($request->input('name'));
                $blog->category_id = $request->input('category_id');
                $blog->excerpt = $request->input('excerpt');
                $blog->content = $request->input('content');

                if ($request->hasFile('thumbnail')) {
                    if ($request->file('thumbnail')->isValid()) {
                        $path = $request->file('thumbnail')->store('');
                        $blog->thumbnail = 'images/'.$path;
                    }
                }

                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $blog->image = 'images/'.$path;
                    }
                }


                $blog->save();

                if($blog){
                    session(['success'=>'Record saved!']);
                    return redirect('blog');
                }
            }

            return view('admin.content.editblog')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function featureBlog($id)
    {
        try
        {

            $blog = Blog::find($id);
            $blog->featured = 1;
            $blog->save();

            Blog::where('id', '!=', $id)->update(['featured' => NULL]);

            session(['success'=>'record updated!']);
            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function blogVideos($id)
    {
        try
        {
            $this->data['title'] = 'Manage Blog Videos';
            $this->data['pagename'] = 'blog';
            $this->data['blog_id'] = $id;

            $this->data['videos'] = Blogvideo::has('blog')->where('blog_id',$id)->get();

            return view('admin.content.blog_videos')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addBlogVideo(Request $request, $id)
    {
        try
        {
            $this->data['title'] = 'Add Video';
            $this->data['pagename'] = 'blog';
            $this->data['blog'] = $blog = Blog::find($id);

            $this->data['category'] = Category::where('group','blog')->get();

            if(isset($_POST) && !empty($_POST))
            {

                $url = $request->input('link');

                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
                $youtube_id = $match[1];

                $blog = new Blogvideo();
                $blog->blog_id = $id;
                $blog->link = $url;
                $blog->youtube_id = $youtube_id;
                $blog->save();

                if($blog){
                    session(['success'=>'Record saved!']);
                    return redirect('blogvideos/'.$id);
                }
            }

            return view('admin.content.addblogvideo')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
