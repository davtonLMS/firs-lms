<?php

namespace App\Console\Commands;

use App\Models\Certificate;
use App\Models\Certificate_user;
use App\Models\Company;
use App\Models\Course_user;
use App\Models\Status;
use Illuminate\Console\Command;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Support\Facades\File;

class GenerateCertificateCommand extends Command
{
    protected $signature = 'generate:certificate {slug}';
    protected $description = 'Generate certificates for completed courses under AccionMFB';

    public function handle(): int
    {
        $slug = $this->argument('slug');


        $company = Company::where('slug', $slug)->first();

        if (!$company) {
            $this->info('No company found with slug "eonsfleet".');
            return Command::FAILURE;
        }

        // $status = Status::where('slug', 'completed')->first();

        $completedCourses = Course_user::where('company_id', $company->id)
            ->where('status_id', Status::getId('completed', 'course'))
            ->whereNotNull('completed_date')
            //  ->whereHas('status', fn($query) => $query->where('slug', 'completed'))
            ->latest()
            ->get();

        if ($completedCourses->isEmpty()) {
            $this->info('No completed course records found.');
            return Command::SUCCESS;
        }

        foreach ($completedCourses as $courseUser) {
            $this->generateCertificate($company, $courseUser);
        }

        $this->info('Certificate generation completed.');
        return Command::SUCCESS;
    }

    private function generateCertificate(Company $company, Course_user $courseUser): void
    {
        $certificateTemplate = Certificate::find($company->certificate_id)
            ?? Certificate::where('slug', 'default')->first();

        if (!$certificateTemplate) {
            $this->warn('No certificate template found.');
            return;
        }

        $certificateUser = Certificate_user::with(['user', 'course', 'company'])
            ->where('user_id', $courseUser->user_id)
            ->where('course_id', $courseUser->course_id)
            ->latest()
            ->first();

        // dd($certificateUser);

        if (!$certificateUser || !$certificateUser->user || !$certificateUser->course || !$certificateUser->company) {
            $this->warn("Incomplete certificate user data for user ID: {$courseUser->id}");
            return;
        }

        $filePath = $certificateUser->filename;
        $url = $certificateUser->url;

        // Ensure file path starts with expected directory
        if (!str_starts_with($filePath, public_path('certs'))) {
            $this->warn("Invalid or insecure file path: {$filePath}");
            return;
        }

        // Delete existing file if it exists
        if (is_file($filePath)) {
            unlink($filePath);
        }


        try {
            $pdf = PDF::loadFile($certificateUser->url)
                ->setPaper('a4')
                ->setOrientation('landscape')
                ->setOption('encoding', 'UTF-8')
                ->setOption('margin-top', 0)
                ->setOption('margin-bottom', 0)
                ->setOption('viewport-size', '1280x1024')
                ->setOption('page-offset', 0);

            $pdf->save($filePath);
            chmod($filePath, 0777);
            $this->info("Generated certificate for user ID: {$courseUser->id}");
        } catch (\Throwable $e) {
            $this->error("Failed to generate certificate for user ID: {$courseUser->id} — {$e->getMessage()}");
        }
    }
}
