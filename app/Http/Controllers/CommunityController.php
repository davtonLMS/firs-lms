<?php

namespace App\Http\Controllers;

use App\Exceptions\PageException;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Community;
use App\Models\Community_groups;
use App\Models\Community_images;
use App\Models\Community_replies;
use App\Models\Like;
use App\Models\Reply;
use Illuminate\Http\Request;

use App\User;
use App\Models\Course;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class CommunityController extends Controller
{
    /**
     * Call the parent construct.
     */
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['pagename'] = 'community';

    }

    public function index(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['title'] = 'Community';
            $role_slug = Auth::user()->role->slug;

            $user = Auth::user();

            $this->data['userImage'] = showImg($user->image);


            $this->data['community_page'] = 'yes';
            $this->data['groups'] = Community_groups::where('company_id',$company->id)->get();
            $this->data['allcourses'] = Course::all();

            if(isset($_GET['ig']) && !empty($_GET['ig']))
            {
                $group = Community_groups::where('slug',$_GET['ig'])->first();
                if(is_object($group))
                {
                    if($role_slug == 'staff')
                    {
                        $url = 'sf/community?ig='.$group->slug;
                    } else {
                        $url = 'hr/community?ig='.$group->slug;
                    }

                    $this->data['posts'] = Community::orderBy('id','desc')
                        ->where('community_group_id',$group->id)
                        ->where('company_id',$company->id)
                        ->paginate($this->page_count);

                } else {


                    if($role_slug == 'staff')
                    {
                        $url = 'sf/community';
                    } else {
                        $url = 'hr/community';
                    }
                    $this->data['posts'] = Community::orderBy('id','desc')->where('company_id',$company->id)->paginate($this->page_count);
                }
            } else {
                if($role_slug == 'staff')
                {
                    $url = 'sf/community';
                } else {
                    $url = 'hr/community';
                }
                $this->data['posts'] = Community::orderBy('id','desc')->where('company_id',$company->id)->paginate($this->page_count);
            }


            $this->data['community'] = true;

            $this->data['user'] = Auth::user();
            $this->data['community_asset'] = true;


            $this->data['current_url'] = url($url);
            $this->data['interest_id'] = 0;

            $this->data['pagename'] = 'community';

            return view('community.community')->with($this->data);

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function groups(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['title'] = 'Manage Community Groups';
            $this->data['pagename'] = 'communitygroups';

            $this->data['comGroupPage'] = 'yes';
            $this->data['groups'] = Community_groups::where('company_id',$company->id)->get();

            if(isset($_POST) && !empty($_POST))
            {
                $name = $request->input('name');
                $slug = Str::slug($name);
                $is_exist = Community_groups::where('company_id',$company->id)
                    ->where('slug', $slug)
                    ->first();

                if(is_object($is_exist))
                {
                    return back()->with('error','group already exist!');
                }

                $group = new Community_groups();
                $group->company_id = $company->id;
                $group->name = $name;
                $group->slug = $slug;
                $group->save();

                return redirect('hr/community/groups')->with('success','group added successfully!');
            }


            return view('community.community_group')->with($this->data);

        } catch (\Exception $e){
            throw new PageException($e);
        }


    }

    public function editGroup(Request $request)
    {
        try {
            $company = $request->tenant;
            $this->data['pagename'] = 'communitygroups';
            //check if user is assigned
            $name = $request->input('name');
            $slug = Str::slug($name);

            $path = Community_groups::find($request->input('id'));
            $path->name = $name;
            $path->slug = $slug;
            $path->save();


            return redirect('hr/community/groups')->with('success','Interest group edited');

        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function individual()
    {

        $this->data['title'] = 'Community for Individuals';

        $this->data['cat'] = Cat::all();
        $this->data['allcourses'] = Course::all();

        return view('community.community_ind')->with($this->data);
    }

    public function savepost(Request $request)
    {
        $community = new Community();
        $role_slug = Auth::user()->role->slug;

        $community->user_id = Auth::id();
        if(isset($_GET['ig']) && !empty($_GET['ig']))
        {
            $group = Community_groups::where('slug',$_GET['ig'])->first();
            if(is_object($group))
            {
                $community->community_group_id =  $group->id;

                if($role_slug == 'staff')
                {
                    $url = 'sf/community?ig='.$group->slug;
                } else {
                    $url = 'hr/community?ig='.$group->slug;
                }

            } else {
//                $url = 'hr/community';

                if($role_slug == 'staff')
                {
                    $url = 'sf/community';
                } else {
                    $url = 'hr/community';
                }

            }
        } else {
//            $url = 'hr/community';

            if($role_slug == 'staff')
            {
                $url = 'sf/community';
            } else {
                $url = 'hr/community';
            }


        }
        $community->company_id = Auth::user()->company_id;
        $community->account_type_id = Auth::user()->account_type_id;
        $community->content = $request->input('content');
        $community->save();

        if($community){
            session(['success'=>'Post saved successfully!']);
            return redirect($url);
        }
    }

    public function deletePost(Request $request, $post_id)
    {
        $community = Community::find($post_id);
        $community->delete();
        return back()->with('success','Post deleted successfully!');
    }

    public function savepostmedia(Request $request)
    {

        $user = Auth::user();
        $role_slug = Auth::user()->role->slug;
        $community = new Community();

        if(isset($_GET['ig']) && !empty($_GET['ig']))
        {
            $group = Community_groups::where('slug',$_GET['ig'])->first();
            if(is_object($group))
            {
                $community->community_group_id =  $group->id;

                if($role_slug == 'staff')
                {
                    $url = 'sf/community?ig='.$group->slug;
                } else {
                    $url = 'hr/community?ig='.$group->slug;
                }

            } else {
                if($role_slug == 'staff')
                {
                    $url = 'sf/community';
                } else {
                    $url = 'hr/community';
                }

            }
        } else {
            if($role_slug == 'staff')
            {
                $url = 'sf/community';
            } else {
                $url = 'hr/community';
            }
        }

        $community->user_id = $user->id;
        $community->company_id = $user->company_id;
        $community->content = $request->input('content');
        $community->save();

        if ($request->has('files')) {
            foreach($request->input('files') as $file_data)
            {
                $name = uniqid().time();
//                $file_data = $image;
                $file_name = 'post_' .$name. '.png'; //generating unique file name;
                @list($type, $file_data) = explode(';', $file_data);
                @list(, $file_data) = explode(',', $file_data);
                if ($file_data != "") { // storing image in storage/app/public Folder
                    Storage::disk('local')->put($file_name, base64_decode($file_data));
                }

                $image_name = 'images/' . $file_name;
                $image_save = new Community_images();
                $image_save->community_id = $community->id;
                $image_save->image = $image_name;
                $image_save->save();
            }
        }

        if($community){
            $data['status'] = true;
            $data['message'] = 'Post saved successfully!';
            $data['url'] = url($url);
        }

        return response()->json($data, 200);
    }

    public function savereply(Request $request)
    {
        $reply = new Community_replies();

        $reply->user_id = Auth::id();
        $reply->community_id = $request->input('id');
        $reply->content = $request->input('content');
        $reply->save();

        $data['success'] ='Reply saved!';

        return response()->json($data, 200);
    }

    public function saverereply(Request $request)
    {
        $reply = new Reply();

        $reply->user_id = Auth::id();
        $reply->community_id = $request->input('id');
        $reply->community_replies_id = $request->input('comment_id');
        $reply->content = $request->input('content');
        $reply->save();

        $data['success'] ='Reply saved!';

        return response()->json($data, 200);
    }

    public function likepost(Request $request)
    {

        if($request->input('message') == '1'){
            $reply = new Like();

            $reply->user_id = Auth::id();
            $reply->community_id = $request->input('post_id');
            $reply->save();
        } else {
            $like = Like::where(['community_id'=>$request->input('post_id'),'user_id'=> Auth::id() ])->first();
//            $model = Like::getRow(['community_id'=>$request->input('post_id'),'user_id'=> Auth::id() ]);
//            $like = new Like();

            if(is_object($like)){
                $like->delete();
            }
//            $delete = $like->delete($model->id);
        }


        $data['success'] ='Liked!';

        return response()->json($data, 200);
    }

    public function sendmessage(Request $request)
    {
        $company = $request->tenant;
        $recipient_id = $request->input('recipient_id');
        //check if conversation exist
        $is_sent = Inbox::where(['recipient_id'=>$recipient_id,'sender_id'=>Auth::id()])
            ->first();

        $thread = 0;

        if(is_object($is_sent)){
            //get thread
            $thread = $is_sent->thread;
        } else {
            $is_received = Inbox::where(['recipient_id'=>Auth::id(),'sender_id'=>$recipient_id])
                ->first();

            if(is_object($is_received)) {
                //get thread
                $thread = $is_received->thread;
            }
        }

        if($thread == 0){
            //generate new one
            do {
                $thread = 'alph_'.time();
                $is_exist = Inbox::where('thread', $thread)->first();
            } while(!is_null($is_exist));
        }


        $recipient = User::find($request->input('recipient_id'));
        $user_name =  $recipient->firstname.' '.$recipient->lastname;

        $inbox = new Inbox();

        $inbox->sender_id = Auth::id();
        $inbox->recipient_id = $recipient_id;
        $inbox->recipient_name = $user_name;
        $inbox->sender_image = Auth::user()->image;
        $inbox->recipient_image = $recipient->image;
        $inbox->message = $request->input('message');
        $inbox->thread = $thread;
        $inbox->save();


        if($inbox){
            //send email to user
            $mailer = new Mailer;
            $mailer->subject = 'New Message on Alpherwoman';
            $mailer->to = $recipient->email;
            $mailer->company_id = $company->id;

            $sender = Auth::user()->firstname.' '.Auth::user()->lastname;

            $msg = "Hi ".$user_name.", <br> You have a new message on alpherwoman from ".$sender;
            $mailer->content = $msg;
            $mailer->save();

            SendEmail::dispatch($mailer);

        }

//        $data['success'] ='Message sent!';
        session(['success'=>'message sent']);

        return redirect('messages?t='.$thread);

//        return response()->json($data, 200);
    }

    public function replymessage(Request $request)
    {
        $company = $request->tenant;
        $recipient_id = $request->input('recipient_id');
        $msg_inbox = Inbox::where('thread',@$_GET['t'])->first();

        if(is_object($msg_inbox)){

            $recipient = User::find($recipient_id);
            $user_name =  $recipient->firstname.' '.$recipient->lastname;

            $inbox = new Inbox();
            $inbox->sender_id = Auth::id();
            $inbox->recipient_id = $recipient_id;
            $inbox->recipient_name = $user_name;
            $inbox->sender_image = Auth::user()->image;
            $inbox->recipient_image = $recipient->image;
            $inbox->message = $request->input('message');
            $inbox->thread = $msg_inbox->thread;
            $inbox->save();


            if($inbox){
                //send email to user
                $mailer = new Mailer;
                $mailer->subject = 'New Message';
                $mailer->to = $recipient->email;
                $mailer->company_id = $company->id;

                $sender = Auth::user()->firstname.' '.Auth::user()->lastname;

                $msg = "Hi ".$user_name.", <br> You have a new message on alpherwoman from ".$sender;
                $mailer->content = $msg;
                $mailer->save();

                SendEmail::dispatch($mailer);

            }

        } else {
            session(['error'=>'permission denied']);
            return redirect('messages');
        }


        session(['success'=>'message sent']);
        return redirect('messages?t='.$msg_inbox->thread);
    }

    public function getmessages(Request $request)
    {
        $other_user_id = $request->input('id');

        $chats1 = Inbox::where('sender_id',Auth::id())
            ->where('recipient_id',$other_user_id)
            ->orderBy('created_at','desc')
            ->get();


        $chats2 = Inbox::where('sender_id',$other_user_id)
            ->where('recipient_id',Auth::id())
            ->orderBy('created_at','desc')
            ->get();


        $chats = $chats1->merge($chats2);

        $data = array();
        for($i=0; $i<count($chats); $i++){

            if(Auth::id() == $chats[$i]->recipient_id){
                $type = 'recieve';
            } else {
                $type = 'sent';
            }

            array_push($data,[
                'time'=>date('h:i a', strtotime($chats[$i]->created_at)),
                'message'=>$chats[$i]->message,
                'type'=>$type]);

        }

        return response()->json($data, 200);
    }

    public function loan()
    {

        $data['title'] = 'Loan Calculator';

        $data['active_page'] = 'course';
        $data['cat'] = Cat::all();
        $data['expertise'] = true;
        $data['allcourses'] = Course::all();

        $data['cat'] = Cat::all();

        $data['services'] = Service::paginate(9);

        $data['loanpage'] = true;
        return view('community.loan')->with($data);
    }

    public function messages()
    {

        if(isset($_GET['u']) && !empty($_GET['u'])){
            //check if thread is valid
            $recip = User::where('uuid', $_GET['u'])->first();

            if(!is_object($recip)){
                session(['error'=>'User does not exist']);
                return redirect('community');
            }

            //check if conversation exist
            $conversation_exist = Inbox::where('sender_id',Auth::id())
                ->where('recipient_id',$recip->id)
                ->first();

            if(!is_object($conversation_exist)){
                //check other way
                $conversation_exist2 = Inbox::where('recipient_id',Auth::id())
                    ->where('sender_id',$recip->id)
                    ->first();

                if(!is_object($conversation_exist2)){
                    //start a thread
                    do {
                        $recip_thread = 'alph_'.time();
                        $is_texist = Inbox::where('thread', $recip_thread)->first();
                    } while(!is_null($is_texist));

                    //create a new conversation
                    $recip_name = $recip->firstname.' '.$recip->lastname;
                    $inbox = new Inbox();
                    $inbox->sender_id = Auth::id();
                    $inbox->recipient_id = $recip->id;
                    $inbox->recipient_name = $recip_name;
                    $inbox->message = 'Hi';
                    $inbox->thread = $recip_thread;
                    $inbox->save();

                    if($inbox){
                        //send email to user
                        $mailer = new Mailer;
                        $mailer->subject = 'New Message';
                        $mailer->to = $recip->email;
//                        $mailer->company_id = $company->id;
                        $sender = Auth::user()->firstname.' '.Auth::user()->lastname;
                        $msg = "Hi ".$recip_name.", <br> You have a new message on alpherwoman from ".$sender;
                        $mailer->content = $msg;
                        $mailer->save();
                        SendEmail::dispatch($mailer);
                    }

                    session(['success'=>'Send message here']);
                    return redirect('messages?t='.$recip_thread);
                } else {
                    //load conversation
                    session(['success'=>'Send message here']);
                    return redirect('messages?t='.$conversation_exist2->thread);
                }
            } else {
                session(['success'=>'Send message here']);
                return redirect('messages?t='.$conversation_exist->thread);
            }
        }

        $data['title'] = 'Messages';

        $data['allusers'] = User::where('id','!=',Auth::id())->get();


        $data['chats'] = DB::table('inbox as i')
            ->join('users as s','i.sender_id','=','s.id')
            ->join('users as r','i.recipient_id','=','r.id')
            ->select('i.*',
                's.firstname as sfname',
                's.lastname as slname',
                'r.firstname as rfname',
                'r.lastname as rlname',
                's.id as sid','r.id as rid')
            ->where('i.sender_id',Auth::id())
            ->orWhere('i.recipient_id',Auth::id())
            ->groupBy('i.thread')
            ->get();


        //check if thread is loaded
        if(isset($_GET['t']) && !empty($_GET['t'])){
            //check if thread is valid
            $thread = Inbox::where('thread', $_GET['t'])->first();

            if(!is_object($thread)){return redirect('messages');}

            if($thread->sender_id == Auth::id()){
                $data['recipient_id'] = $thread->recipient_id;
            } else {
                $data['recipient_id'] = $thread->sender_id;
            }

            $data['thread'] = Inbox::where('thread', $_GET['t'])->get();

            //on thread page
            //set is_read = 1 where current user is a recipient
            Inbox::where('thread',$_GET['t'])
                ->where('recipient_id',Auth::id())
                ->update(['is_read'=>1]);

            //set new unread
            $unread_count = Inbox::where('recipient_id',Auth::id())
                ->where('is_read',NULL)->count();
            session(['unread_inbox'=>$unread_count]);
        } else {
            $data['thread'] = [];
        }

        return view('community.mailbox')->with($data);
    }

    public function getuser(Request $request)
    {
        $user = User::find($request->input('user_id'));


        $data['name'] = $user->firstname.' '.$user->lastname;
        $data['business_title'] = $user->business_title;
        $data['business_name'] = $user->business_name;
        $data['jobtitle'] = $user->jobtitle;
        $data['organisation'] = $user->organization;

        $data['interest'] = '';
        if(is_object($user->userInterest)){
            $i=0; foreach($user->userInterest as $uit){
                if(is_object($uit->interest)){
                    if($i==0)
                        $data['interest'] = $uit->interest->name;
                    else
                        $data['interest'] .= ", ".$uit->interest->name;
                }

                $i++;
            }
        }
        $data['industry'] = is_object($user->industry) ? $user->industry->name : '';
        $data['about'] = $user->business_description;
        $data['image'] = showImg($user->image);

        $data['acctype'] = $user->acctype;

        return response()->json($data, 200);
    }

    public function receivedMessages()
    {

        $data['title'] = 'Recieved Messages';

        $data['allusers'] = User::where('id','!=',Auth::id())->paginate(50);

        $data['chats'] = DB::table('inbox as i')
            ->join('users as s','i.sender_id','=','s.id')
            ->join('users as r','i.recipient_id','=','r.id')
            ->select('i.*',
                's.firstname as sfname',
                's.lastname as slname',
                'r.firstname as rfname',
                'r.lastname as rlname',
                's.id as sid','r.id as rid')
            ->where('i.recipient_id',Auth::id())
            ->groupBy('i.thread')
            ->get();

        $data['thread'] = [];

        return view('community.mailbox')->with($data);
    }

    public function sentMessages()
    {

        $data['title'] = 'Sent Messages';

        $data['allusers'] = User::where('id','!=',Auth::id())->paginate(50);


        $data['chats'] = DB::table('inbox as i')
            ->join('users as s','i.sender_id','=','s.id')
            ->join('users as r','i.recipient_id','=','r.id')
            ->select('i.*',
                's.firstname as sfname',
                's.lastname as slname',
                'r.firstname as rfname',
                'r.lastname as rlname',
                's.id as sid','r.id as rid')
            ->where('i.sender_id',Auth::id())
            ->groupBy('i.thread')
            ->get();


        $data['thread'] = [];

        return view('community.mailbox')->with($data);
    }

    public function network()
    {
        $data['title'] = 'My Networks';

        $data['cat'] = Cat::all();
        $data['mynetwork'] = Network::where('user_id',Auth::id())->paginate(20);

        return view('community.network')->with($data);
    }

}
