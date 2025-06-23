<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class GeneralMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance...
     *
     * @return void
     */
    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        //get user
        if(isset($this->data['attachedfile'])){
            return $this->view('emails.default')
                ->attach($this->data['attachedfile'])
                ->subject($this->data['subject'])
                ->with([ 'msg' => $this->data['msg']]);
        } else {
            if(isset($this->data['company'])){

//
                if($this->data['company'] == 'fcmblms'){
                    return $this->view($this->data['template'])
                        ->from('training.academy@fcmb.com')
                        ->subject($this->data['subject'])
                        ->with([ 'msg' => $this->data['msg']]);
                } elseif($this->data['company'] == 'etranzactng') {
                    return $this->view($this->data['template'])
                        ->from('etzlms@etranzactng.com')
                        ->subject($this->data['subject'])
                        ->with(['msg' => $this->data['msg']]); 
                } elseif($this->data['company'] == 'learninghub') {
                    return $this->view($this->data['template'])
                        ->from('learninghub@accionmfb.com')
                        ->subject($this->data['subject'])
                        ->with([ 'msg' => $this->data['msg']]);
                } elseif($this->data['company'] == 'armacademy') {
                    return $this->view($this->data['template'])
//                        ->from('armacademy@arm.com.ng')
                        // ->from($address = 'armacademy@arm.com.ng', $name = 'ARM Academy')
                       ->from('noreply@davtonlms.com')
                        ->subject($this->data['subject'])
                        ->with([ 'msg' => $this->data['msg']]);

                }  elseif($this->data['company'] == 'firs') {
                    return $this->view($this->data['template'])
                    //    ->from('lms@firs.gov.ng')
                        ->from('noreply@davtonlms.com')
                        // ->from($address = 'armacademy@arm.com.ng', $name = 'ARM Academy')
                        ->subject($this->data['subject'])
                        ->with([ 'msg' => $this->data['msg']]);

                }
                elseif($this->data['company'] == 'providusacademy') {
                    return $this->view($this->data['template'])
                        ->from($address = 'hrm@providusbank.com', $name = 'PRODEMY')
                        ->subject($this->data['subject'])
                        ->with([ 'msg' => $this->data['msg']]);
                } else {
                    return $this->view($this->data['template'])
                        ->subject($this->data['subject'])
                        ->with([ 'msg' => $this->data['msg']]);
                }

            } else {
                return $this->view($this->data['template'])
                    ->from('noreply@davtonlms.com')
                    ->subject($this->data['subject'])
                    ->with([ 'msg' => $this->data['msg']]);
            }

        }

    }
}
