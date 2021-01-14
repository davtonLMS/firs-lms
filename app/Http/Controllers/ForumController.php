<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Post;
use App\Models\Post_like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class ForumController extends Controller
{
    /**
     * Call the parent construct.
     */
    public function __construct()
    {
        //parent::__construct();
    }

    public function index()
    {

        $data['title'] = 'Community';
        $data['channel'] = Channel::all();

        $data['event_channels'] = Channel::where('channel_type','event')->orderBy('id','desc')->get();
        $data['community_channels'] = Channel::where('channel_type','community')->orderBy('id','desc')->get();
        $data['service_channels'] = Channel::where('channel_type','servicehub')->orderBy('id','desc')->get();


        $data['services'] = \App\Models\Service::all();

        return view('forum.forum')->with($data);//'SiteCommunity');
    }


    public function channel($slug){

        $data['channel'] = $channel = Channel::where('channel_slug',$slug)->first();

        if(is_null($channel)){
            session(['error'=>'Community not available yet!']);
            return back();
        }

        $data['channel_id'] = $channel_id = $channel->id;

        $data['title'] =  $channel->channel_title.' Community';

        // getActivity('Join Forum');

        if(Auth::check()){
            $is_exist = Channel_user::where(
                ['channel_user_channel_id'=>$channel->id,
                    'channel_user_user_id'=>Auth::id()])->first();

            if(is_null($is_exist)){
                //user does not belong to channel, add user to channel
                $channel_user_model = new Channel_user;
                $channel_user_model->channel_user_user_id = Auth::id();
                $channel_user_model->channel_user_channel_id = $channel->id;
                $channel_user_model->save();

                session(['success'=>'Welcome to the Forum']);
            }


            $data['user_id'] = Auth::id();
            $user = Auth::user();
            $data['auth_image'] = $user->user_image;


            $view_model = new Channelview;
            $view_model->channelview_channel_id = $channel_id;
            $view_model->channelview_user_id = Auth::id();
            $view_model->save();

        }



        $data['posts'] = Post::where('post_channel_id', $channel_id)->paginate(20);

        $data['allchannels'] = Channel::paginate(8);

        $data['services'] = Service::all();

        return view('forum.channel')->with($data);//'SiteCommunity');
    }


    public function thread($channel_slug, $thread_slug)
    {

        $data['thread'] = $thread = Thread::where('thread_slug',$thread_slug)->first();
        $data['user_id'] = Auth::id();

        if(is_null($thread)){
            $data['title'] = '';

            $data['posts'] = [];
        } else {
            $data['title'] = $thread->thread_title;

            $data['posts'] = Post::where('post_thread_id',$thread->id)->paginate();
        }
        // $data['title'] = $thread->thread_title;

        // echo 'yes';exit;



        return view('forum.thread')->with($data);//'Forum');
    }


    public function addthread(){


        if(isset($_POST) && !empty($_POST)){

            $thread_model = new Thread;


            $channel = Channel::find($request->input('channel_id'));
            $thread_slug = Url::generateSafeSlug($request->input('title'));

            $thread_model->thread_channel_id = $request->input('channel_id');
            $thread_model->thread_title = $request->input('title');
            $thread_model->thread_slug = $thread_slug;
            $thread_model->thread_description = $request->input('description');
            $thread_model->thread_user_id = Auth::id();
            $thread_model->thread_created = date('Y-m-d H:i:s');
            $thread_id = $thread_model->save();

            if($thread_id > 0){
                session('success','Conversation created successfully');
                return redirect('forum/'.$channel->channel_slug.'/'.$thread_slug);
            } else {
                session('error','Operation failed, Please try again!');
                Url::previous();
            }
        } else {
            session('error','Access denied');
            Url::previous();
        }
    }

    public function ajaxpost()
    {

        // if(isset($_POST) && !empty($_POST)){
        $post_model = new Post;

        $post_model->post_channel_id = $request->input('channel_id');
        // $post_model->post_thread_id = $request->input('thread_id');
        $post_model->post_user_id = $request->input('user_id');
        // $post_model->post_parent_id = $request->input('parent_id');
        $post_model->post_text = $request->input('text');
        $post_model->post_status = 1;
        $post_id = $post_model->save();

        if($post_id > 0){
            $timeago_object = new \Helpers\Timeago;
            $post = Post::getById($post_id);
            $user = $post->user_firstname.' '.$post->post_lastname;
            $text = $post->post_text;
            $timeAgo =  $timeago_object->inWords($post->post_created);

            // $user_image =
            if(is_file(PUBLIC_PATH.$post->user_image) && $post->user_image != ''){
                $image = $post->user_image;
            } else {
                $image = 'images/explore.png';
            }


            $return_array = array( 'image'=>$image, 'status'=>true, 'text'=>$text,
                'user'=>$user, 'timeago'=>$timeAgo);
        } else {
            $return_array = array('status'=>false);
        }

        echo json_encode($return_array);
        // }
    }


    //FORUM CHAT
    public function fetchcomment(Request $request)
    {

        $course_id = $request->input('id');

        $result = Post::where('course_id',$course_id)->get();

        $auth_user_id = Auth::id();

        $data = [];

        if(count($result) != 0)
        {
            $i = 0;   //"parent": 3,
            foreach ($result as $item) {
                $data[$i]['id'] = (int)$item->id;
                if($item->parent_id == 0 || $item->parent_id == ""){
                    $data[$i]['parent'] =  null;
                } else {
                    $data[$i]['parent'] = (int)$item->parent_id;
                }


                $data[$i]['created'] = date('o-m-d', strtotime($item->created_at));

                $data[$i]['modified'] = date('o-m-d', strtotime($item->created_at));

                $data[$i]['content'] = $item->content;

                // $pings_array = explode(',', $item->post_pings);
                $data[$i]['pings'] = [];//$pings_array;

                $data[$i]['creator'] = (int)$item->user_id;


                if($item->user_id == $auth_user_id){
                    $data[$i]['fullname'] = "You";
                } else {
                    if(is_object($item->user))
                        $data[$i]['fullname'] = $item->user->firstname;
                    else
                        $data[$i]['fullname'] = 'fullname';
                }

                if(is_object($item->user)){
                    if(is_file(public_path('/').$item->user->image)){
                        $data[$i]['profile_picture_url'] = asset($item->user->image);
                    } else {
                        $data[$i]['profile_picture_url'] = asset('img/avatar.jpg');
                    }
                } else {
                    $data[$i]['profile_picture_url'] = asset('img/avatar.jpg');
                }



                $data[$i]['created_by_admin'] = false;


                if($item->user_id == $auth_user_id){
                    $data[$i]['created_by_current_user'] = true;
                } else {
                    $data[$i]['created_by_current_user'] = false;
                }

                //get comment upvote_count
                $data[$i]['upvote_count'] = (int)Post_like::where('post_id',$item->id)->count();

                //check if current user has upvoted
                $like = Post_like::where('user_id',$auth_user_id)
                    ->where('post_id',$item->id)
                    ->first();
                // $like = post_like::where(['post_like_user_id'=>$auth_user_id,'post_like_post_id'=>$item->post_id]);

                if(is_null($like)){
                    $data[$i]['user_has_upvoted'] = false;
                } else {
                    $data[$i]['user_has_upvoted'] = true;
                }


                $i++;
            }
        }

        // echo $data;
        echo json_encode($data);

    }

    public function likecomment($post_id)
    {

        if(isset($_GET['jqcid']) && $_GET['jqcid']=='yes'){

            $comment = Post::where(
                array('raw_jqcid'=>$post_id,
                    'course_id'=>$_GET['eid'],
                    'raw_created'=>$_GET['time']))->get();

        } else {
            $comment = Post::find($post_id);
        }



        if(isset($_GET['down']) && !empty($_GET['down'])){
            $delete_array['post_like_post_id'] = $post_id;
            $delete_array['post_like_user_id'] = Auth::id();
            post_like::delete($delete_array);
        } else {

            $post_like_model = new Post_like;

            // $comment = post_like::create(array(
            $post_like_model->post_id = $comment->post_id;
            $post_like_model->user_id = Auth::id();
            $post_like_model->save();
            // = date('Y-m-d H:i:s');
            //     'user_id' => Auth::user()->id,
            //     'created_at' => date('Y-m-d H:i:s')
            // ));

        }

    }


    public function postcomment(Request $request)
    {
        // $input = Input::all();
        $content =  $request->input('content_pings');
        $channel = Course::find($request->input('course_id'));
        // $course  = Course::find($_POST['course_id']);
        // preg_match_all('/(?<!\w)@\S+/', $content, $matches);

        // if(is_array($matches) && array_key_exists(0, $matches)){
        //     $ids_string = '';
        //     $i=0;foreach ($matches[0] as $item) {
        //         # code...
        //         $ids_exp = explode('@', $item);
        //         if(is_array($ids_exp) && array_key_exists(1, $ids_exp)){
        //             if($i==0){
        //                 $ids_string = $ids_exp[1];
        //             } else {
        //                 $ids_string .=','.$ids_exp[1];
        //             }
        //         }

        //     $i++;}
        // }

        $post_model = new Post;
        $post_model->course_id = $request->input('course_id');
        $post_model->raw_jqcid = $request->input('jqcid');
        $post_model->parent_jqcid = $request->input('parent_jqcid');
        $post_model->raw_created = $request->input('raw_created');
        $post_model->user_id = Auth::id();
        $post_model->content =  $request->input('content');
        $post_model->pings =  '';
        $post_model->save();


        if(!empty($_POST['parent']) && !is_null($_POST['parent'])){
            // if(is_numeric($input['parent'])){
            // $post_model = new Post;

            if(isset($_GET['jqcid']) && $_GET['jqcid']=='yes'){
                $parent_comment = Post::where(
                    array('raw_jqcid'=>$request->input('parent_jqcid'),
                        'course_id'=>$request->input('course_id')))->first();

                if(is_object($parent_comment)){
                    $post_model->parent_id = $parent_comment->id;
                    $post_model->save();
                } else {

                }


            } else {
                $post_model->parent_id = $request->input('parent');
                $post_model->save();
            }
        }

    }


    public function post_comment_image()
    {
        $input = Input::all();

        if (Input::hasFile('file')) {  // upload image
            $name = uniqid(Auth::user()->id).microtime(true).'.'.Input::file('file')->getClientOriginalExtension();
            Input::file('file')->move(ROOT .'public/img/comments/', $name);

            $comment = Post::create(array(
                'event_id'=> $input['event_id'],
                'user_id' => Auth::user()->id,
                //'content' => $input['content'],
                'file_url' => $name,
                'mime' => $input['file_mime_type'],
            ));
            // if(is_numeric($input['parent'])){
            //     $comment->parent_id = $input['parent'];
            //     $comment->save();
            // }

        }
        $input['file_url'] = site_url('public/img/comments/'.$name);
        echo(json_encode($input));
    }

}
