<?php

namespace App\Jobs;

use App\Models\Webinar;
use App\ThirdParty\Zoom;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CreateWebinarZoom implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $webinar;

    public function __construct(Webinar $webinar)
    {
        $this->webinar = $webinar;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $webinar = Webinar::find($this->webinar->id);
        $zoom = new Zoom();
        $response = $zoom->createWebinar($webinar);

        dd($response);

        $webinar->link = $response->join_url;
        $webinar->join_url = $response->join_url;
        $webinar->registration_url = $response->registration_url;
        $webinar->response = serialize($response);
        $webinar->save();

    }
}
