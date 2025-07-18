<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\Course_user;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Report;
use App\User;
use DateTime;
use DateTimeZone;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Exceptions\PageException;

class GenerateMasterReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $report;
    protected $company;
    protected $mailto;

    public function __construct(Company $company, $mailto)
    {
        $this->company = $company;
        $this->mailto = $mailto;
    }
    // public function __construct(Report $report)
    // {
    //     $this->report = $report;
    // }

    /**
     * Execute the job.
     *
     * @return void
     */
    // public function handle()
    // {

    //     $company_id = $this->company->id;

    //     // $report = Report::find($this->report->id);
    //     Log::info('Job started');
    //     try {
    //         Log::info('Fetching course user records');
    //         $courseUserRecords = Course_user::where('company_id', $company_id)
    //             ->has('courseMode')
    //             ->has('course')
    //             ->has('user')
    //             ->orderBy('id', 'desc')
    //             ->get();
    //         Log::info('Fetched count: ' . $courseUserRecords->count());
    //         // Log::info($courseUserRecords);

    //         $tz = 'Africa/Lagos';

    //         $courseStaffs = array();
    //         for ($i = 0; $i < count($courseUserRecords); $i++) {
    //             $item = $courseUserRecords[$i];

    //             $array['i'] = $i + 1;
    //             $array['id'] = $item->id;
    //             $array['staffid'] = is_object($item->user) ? $item->user->staffid : '';
    //             $array['staff_name'] = is_object($item->user) ? $item->user->firstname . ' ' . $item->user->lastname : '';
    //             $array['staff_email'] = is_object($item->user) ? $item->user->email : '';
    //             $array['staff_level'] = is_object($item->user) ? $item->user->stafflevel : '';
    //             $array['department'] = '';
    //             Log::info('Fetched count inside loop: ' . $i);
    //             if (is_object($item->user)) {
    //                 if (is_object($item->user->department)) {
    //                     $array['department'] = $item->user->department->name;
    //                 }
    //             }

    //             $array['division'] = '';
    //             if (is_object($item->user)) {
    //                 if (is_object($item->user->division)) {
    //                     $array['division'] = $item->user->division->name;
    //                 }
    //             }

    //             $array['subsidiary'] = '';
    //             if (is_object($item->user)) {
    //                 if (is_object($item->user->subsidiary)) {
    //                     $array['subsidiary'] = $item->user->subsidiary->name;
    //                 }
    //             }

    //             $array['course_mode'] = is_object($item->courseMode) ? $item->courseMode->name : '';
    //             $array['course_name'] = is_object($item->course) ? $item->course->name : '';

    //             $array['course_score'] = $item->score;

    //             $date_assigned = date('Y m d', strtotime($item->assigned_date));
    //             $date_completed = date('Y m d', strtotime($item->completed_date));

    //             if ($date_assigned == "1970 01 01") {
    //                 $date_assigned = "";
    //             } else {

    //                 try {
    //                     $dt = new DateTime($item->assigned_date, new DateTimeZone('UTC'));
    //                 } catch (\Exception $e) {
    //                 }
    //                 $dt->setTimezone(new DateTimeZone($tz)); //adjust the object to correct timestamp
    //                 $date_assigned = $dt->format('Y-m-d g:ia');
    //             }

    //             if ($date_completed == "1970 01 01") {
    //                 $date_completed = "";
    //             } else {
    //                 try {
    //                     $dt = new DateTime($item->completed_date, new DateTimeZone('UTC'));
    //                 } catch (\Exception $e) {
    //                 }
    //                 $dt->setTimezone(new DateTimeZone($tz)); //adjust the object to correct timestamp
    //                 $date_completed = $dt->format('Y-m-d g:ia');
    //             }



    //             $array['date_assigned']  = $date_assigned;
    //             $array['date_completed'] = $date_completed;

    //             $array['gender'] = '';
    //             if (is_object($item->user)) {
    //                 if (is_object($item->user->gender)) {
    //                     $array['gender'] = $item->user->gender->name;
    //                 }
    //             }

    //             $array['course_status'] = '';
    //             if (is_object($item->status)) {
    //                 $array['course_status'] = $item->status->name;
    //             }

    //             array_push($courseStaffs, $array);
    //              Log::info('Fetched count inside end end loop 151: ' . count($courseStaffs));
    //         }

    //         Log::info('Writing CSV');
    //         $path = base_path('public/report_exports/');
    //         $filename = $path . uniqid() . 'master_reports.csv';
    //         $filename = 'master_reports.csv';
    //         $now = gmdate("D, d M Y H:i:s");

    //         // header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
    //         // header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
    //         // header("Last-Modified: {$now} GMT");

    //         // force download
    //         //        header("Content-Type: application/force-download");
    //         //        header("Content-Type: application/octet-stream");
    //         //        header("Content-Type: application/download");

    //         // disposition / encoding on response body
    //         // header("Content-Disposition: attachment;filename={$filename}");
    //         // header("Content-Transfer-Encoding: binary");

    //         // create a file pointer connected to the output stream
    //         // $output = fopen('php://output', 'w');
    //         // $output = fopen('php://temp', 'r+');

    //         $publicPath = public_path('report_exports');

    //         // Create the directory if it doesn't exist
    //         if (!file_exists($publicPath)) {
    //             mkdir($publicPath, 0755, true);
    //         }

    //         // Use static filename
    //         $filename = 'master_report.csv';
    //         $fullPath = $publicPath . '/' . $filename;

    //         $output = fopen($fullPath, 'w');
    //         // output the column headings
    //         fputcsv(
    //             $output,
    //             array(
    //                 'S/No',
    //                 'Staff ID',
    //                 'Staff Name',
    //                 'Staff Email Address',
    //                 'Staff Level/Grade',
    //                 'Department',
    //                 'Division',
    //                 'Subsidiary',
    //                 'Course Mode',
    //                 'Course Name',
    //                 'Course Score',
    //                 'Date Assigned',
    //                 'Date Completed',
    //                 'Gender',
    //                 'Course Status',
    //             )
    //         );

    //         $i = 1;
    //         foreach ($courseStaffs as $item) {
    //             fputcsv(
    //                 $output,
    //                 array(
    //                     $i,
    //                     $item['staffid'],
    //                     $item['staff_name'],
    //                     $item['staff_email'],
    //                     $item['staff_level'],
    //                     $item['department'],
    //                     $item['division'],
    //                     $item['subsidiary'],
    //                     $item['course_mode'],
    //                     $item['course_name'],
    //                     $item['course_score'],
    //                     $item['date_assigned'],
    //                     $item['date_completed'],
    //                     $item['gender'],
    //                     $item['course_status'],
    //                 )
    //             );
    //             $i++;
    //         }
    //         Log::info('CSV saved to: ' . $fullPath);
    //         // rewind($output);
    //         // $csvContent = stream_get_contents($output);
    //         fclose($output);

    //         // $report->filepath = $filename;
    //         // $report->save();

    //         Log::info('Dispatching SendAttachment');
    //         $mail = new Mail;
    //         $mail->subject = 'Master Report';
    //         $mail->to = $this->mailto;
    //         $mail->company_id = $company_id;
    //         $mail->content = "Hello HR, Your report has been generated. Find File attached";
    //         $mail->template = $fullPath;
    //         $mail->save();

    //         SendAttachment::dispatch($mail);
    //         // exit;
    //         Log::info('Job completed');
    //     } catch (\Throwable $e) {
    //         Log::error('GenerateMasterReport failed: ' . $e->getMessage());
    //         throw new PageException($e);
    //     }
    // }



    public function handle()
    {
        $company_id = $this->company->id;
        Log::info('GenerateMasterReport: Started for company ID ' . $company_id);

        try {
            $courseUserRecords = Course_user::with([
                'user.department',
                'user.division',
                'user.subsidiary',
                'user.gender',
                'courseMode',
                'course',
                'status'
            ])
                ->where('company_id', $company_id)
                ->has('courseMode')
                ->has('course')
                ->has('user')
                ->orderBy('id', 'desc')
                ->get();

            Log::info('GenerateMasterReport: Fetched ' . $courseUserRecords->count() . ' records');

            $publicPath = public_path('report_exports');
            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0755, true);
            }

            $filename = 'master_report_' . $company_id . '_' . now()->timestamp . '.csv';
            $fullPath = $publicPath . '/' . $filename;

            // Write headers once
            $output = fopen($fullPath, 'w');
            fputcsv($output, [
                'S/No',
                'Staff ID',
                'Staff Name',
                'Staff Email Address',
                'Staff Level/Grade',
                'Department',
                'Division',
                'Subsidiary',
                'Course Mode',
                'Course Name',
                'Course Score',
                'Date Assigned',
                'Date Completed',
                'Gender',
                'Course Status'
            ]);
            fclose($output);

            // Chunk & dispatch for parallel processing
            $chunks = $courseUserRecords->chunk(1000);
            $chunkIndex = 0;
            foreach ($chunks as $chunk) {
                ProcessChunkedReport::dispatch($chunk->values(), $company_id, $fullPath, $chunkIndex++);
            }

            Log::info('GenerateMasterReport: Dispatched ' . $chunkIndex . ' chunked jobs.');

            // Dispatch mail sending as a separate job AFTER processing is complete
            // Optional: You could also add a delayed chained job or event to wait till all chunks are done

            $mail = new Mail;
            $mail->subject = 'Master Report';
            $mail->to = $this->mailto;
            $mail->company_id = $company_id;
            $mail->content = "Hello HR, your report has been generated. Find the file attached.";
            $mail->template = $fullPath;
            $mail->save();

            SendAttachment::dispatch($mail);
            Log::info('GenerateMasterReport: Completed successfully. Email job dispatched.');
        } catch (\Throwable $e) {
            Log::error('GenerateMasterReport failed: ' . $e->getMessage());
            throw new PageException($e);
        }
    }
}
