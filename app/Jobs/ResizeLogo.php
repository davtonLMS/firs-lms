<?php

namespace App\Jobs;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Intervention\Image\Facades\Image;
use mysql_xdevapi\Exception;

class ResizeLogo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    protected $company;

    public function __construct(Company $company)
    {
        //
        $this->company = $company;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $company = $this->company;

        $logo_path = $company->temp_logo;

        try {
            $height = Image::make(public_path($logo_path))->height();
            $width = Image::make(public_path($logo_path))->width();

            if(($height == 250) && ($width == 40))
            {
                $company->logo = $logo_path;
                $company->save();
                exit();
            }

            $img = Image::make(public_path($logo_path));
            // now you are able to resize the instance
            $img->resize(250, 40);
            // finally we save the image as a new file
            $img->save(public_path($logo_path));

            $company->logo = $logo_path;
            $company->save();
        } catch (\Intervention\Image\Exception\NotReadableException $e){
            //do nothing
        }

    }
}
