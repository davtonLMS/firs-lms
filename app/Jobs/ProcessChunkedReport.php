<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessChunkedReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    protected $chunk;
    protected $company_id;
    protected $filePath;

    public function __construct($chunk, $company_id, $filePath)
    {
        $this->chunk = $chunk;
        $this->company_id = $company_id;
        $this->filePath = $filePath;
    }


    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $tz = 'Africa/Lagos';

        $rows = [];
        foreach ($this->chunk as $i => $item) {
            $array = [
                'i' => $i + 1,
                'staffid' => optional($item->user)->staffid,
                'staff_name' => optional($item->user)->firstname . ' ' . optional($item->user)->lastname,
                'staff_email' => optional($item->user)->email,
                'staff_level' => optional($item->user)->stafflevel,
                'department' => optional(optional($item->user)->department)->name,
                'division' => optional(optional($item->user)->division)->name,
                'subsidiary' => optional(optional($item->user)->subsidiary)->name,
                'course_mode' => optional($item->courseMode)->name,
                'course_name' => optional($item->course)->name,
                'course_score' => $item->score,
                'date_assigned' => $item->assigned_date ? (new \DateTime($item->assigned_date, new \DateTimeZone('UTC')))->setTimezone(new \DateTimeZone($tz))->format('Y-m-d g:ia') : '',
                'date_completed' => $item->completed_date ? (new \DateTime($item->completed_date, new \DateTimeZone('UTC')))->setTimezone(new \DateTimeZone($tz))->format('Y-m-d g:ia') : '',
                'gender' => optional(optional($item->user)->gender)->name,
                'course_status' => optional($item->status)->name,
            ];

            $rows[] = $array;
        }

        // Append to file
        $handle = fopen($this->filePath, 'a');
        foreach ($rows as $row) {
            fputcsv($handle, [
                $row['i'],
                $row['staffid'],
                $row['staff_name'],
                $row['staff_email'],
                $row['staff_level'],
                $row['department'],
                $row['division'],
                $row['subsidiary'],
                $row['course_mode'],
                $row['course_name'],
                $row['course_score'],
                $row['date_assigned'],
                $row['date_completed'],
                $row['gender'],
                $row['course_status'],
            ]);
        }
        fclose($handle);
    }
}
