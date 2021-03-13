<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;

use App\Models\Community;

use SplFileInfo;
use ZipArchive;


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

    public function index()
    {

        try
        {
            $this->data['title'] = 'Manage Community';

            if(count($_GET) > 0) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];

                if(isset($_GET['s']) && !empty($_GET['s'])){
                    $tag = '%'.$_GET['s'].'%';
                    $this->data['community'] = Community::where('content','LIKE',$tag)->orderBy('id','desc')->paginate($this->page_count);
                } elseif(isset($_GET['sd']) && !empty($_GET['ed'])) {
                    $this->data['community'] = Community::orderBy('id','desc')
                        ->has('user')
                        ->whereBetween('created_at',[$fromDate, $toDate])
                        ->paginate($this->page_count);
                }


            } else {
                $this->data['community'] = Community::orderBy('id','desc')
                    ->has('user')
                    ->paginate($this->page_count);
            }


            return view('admin.community.community')->with($this->data);

        } catch (\Exception $e){
            throw new PageException($e);
        }


    }

    public function images($id)
    {
        try
        {
            $this->data['community'] = $community = Community::find($id);
            $this->data['title'] = 'View Community Images';

            $this->data['images'] = $community->images;


            return view('admin.community.community_images')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function replies($id)
    {
        try
        {
            $this->data['community'] = $community = Community::find($id);
            $this->data['title'] = 'View Community Replies';

            $this->data['replies'] = $community->replies()->paginate(20);


            return view('admin.community.replies')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function setzip($id)
    {
        try
        {
            $zip_file = 'images_'.$id.'.zip'; // Name of our archive to download

            $community = Community::find($id);

            // Initializing PHP class
            $zip = new ZipArchive();
            $images  = $community->images;

            if ($zip->open(public_path('/') . $zip_file, ZipArchive::CREATE) === TRUE)
            {
                // Add Multiple file
                for($i=0; $i<count($images); $i++) {
                    $info = new SplFileInfo(public_path('/').$images[$i]->image);
                    $ext = $info->getExtension();
                    $zip->addFile($images[$i]->image, 'image_'.$i.'.'.$ext);
                }
                $zip->close();
            }

            // We return the file immediately after download
            return response()->download($zip_file);
        } catch (\Exception $e){
            throw new PageException($e);
        }


    }


}
