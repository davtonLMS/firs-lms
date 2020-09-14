<?php

namespace App\Http\Controllers;

use App\Exceptions\PageException;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Community;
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
    }

    public function index(Request $request, $domain)
    {
        try {
            $company = $request->tenant;

            $data['title'] = 'Community';

            $data['community_page'] = 'yes';
            $data['allcourses'] = Course::all();


//            $type = Type::where('slug','discount')->first();
//        $data['cat'] = Dat::all();
//            $data['discounted_services'] = Service::where('type_id', $type->id)
//                ->orderBy('id','desc')->paginate(4);

//            $data['blog'] = Blog::orderBy('id','desc')->paginate(2);
//            $data['event'] = Event::orderBy('startdate','desc')->first();
//            $data['courses'] = Course::where('featured','1')->paginate(2);
//        $data['blog'] = Blog::orderBy('id','desc')->paginate(2);



            $data['community'] = true;

            $data['user'] = Auth::user();
            $data['community_asset'] = true;

//            $data['interests'] = User_interest::where('user_id', Auth::id())->get();

//            if(is_null($slug))
//            {
//                $data['current_url'] = url('community');
//                $data['interest_id'] = 0;
//
//                $data['posts'] = Community::where('interest_id', 0)
//                    ->orderBy('id','desc')->paginate(10);
//
//                $data['pagename'] = 'Community';
//            } else {
//                $interest = $data['interest'] = Interest::where('slug',$slug)->first();
//                $data['interest_id'] = $interest->id;
//                $data['current_url'] = url('community/'.$slug);
//
//                $data['posts'] = Community::where('interest_id',$interest->id)
//                    ->orderBy('id','desc')
//                    ->paginate(10);
//
//                $data['pagename'] = $interest->name.' Community';
//            }


                $this->data['current_url'] = url('community');
            $this->data['interest_id'] = 0;
            $this->data['user'] = Auth::user();

                $this->data['posts'] = Community::orderBy('id','desc')->paginate($this->page_count);

                $this->data['pagename'] = 'Community';

            return view('community.community')->with($this->data);

        } catch (\Exception $e){
            throw new PageException($e);
        }


    }

    public function individual()
    {

        $data['title'] = 'Community for Individuals';

        $data['cat'] = Cat::all();
        $data['allcourses'] = Course::all();

        return view('community.community_ind')->with($data);
    }

    public function savepost(Request $request)
    {
        $community = new Community();

        $community->user_id = Auth::id();
        $community->account_type_id = Auth::user()->account_type_id;
        $community->content = $request->input('content');
        $community->save();

        if($community){
            session(['success'=>'Post saved successfully!']);
            return redirect('community');
        }
    }

    public function savepostmedia(Request $request)
    {

        $user = Auth::user();
        $community = new Community();

        $community->user_id = $user->id;
        $community->content = $request->input('content');
//        $community->interest_id = $request->input('interest_id');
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
            $data['url'] = url('community');
        } else {
//            session(['error'=>'Post saved successfully!']);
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

//        session(['success'=>'Reply saved!']);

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
                $mailer->subject = 'New Message on Alpherwoman';
                $mailer->to = $recipient->email;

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
                        $mailer->subject = 'New Message on Alpherwoman';
                        $mailer->to = $recip->email;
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
