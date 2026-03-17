<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Division;
use App\Models\Subsidiary;
use App\Models\User_direct_report;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NRSUserSyncService
{
    public function __construct(
        protected NRSSSOService $nrsSSOService
    ) {
    }

    /**
     * Fetch user info from NRS and update the user record.
     * Used on login and by the scheduled bulk sync job.
     */
    public function syncUserFromNRS(User $user): void
    {
        try {
            Log::info('Updating user from NRS', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            $nrsResult = $this->nrsSSOService->autoFetchUserInfoNew($user->email, true, true);
            // $nrsResult = $this->nrsSSOService->autoFetchUserInfo($user->email, true, true);

            if (!$nrsResult['success']) {
                Log::warning('Failed to fetch user info from NRS', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $nrsResult['error'] ?? 'Unknown error',
                ]);
                return;
            }

            $nrsData = $nrsResult['data'] ?? [];

            if (empty($nrsData)) {
                Log::warning('Empty NRS data received', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
                return;
            }

            // Log::info('NRS Data Received', [
            //     'nrs_data' => $nrsData,
            // ]);

            $updateData = $this->buildUpdateDataFromNRS($nrsData, $user);

            if (!empty($updateData)) {
                $user->update($updateData);

                // Log::info('User updated from NRS successfully', [
                //     'user_id' => $user->id,
                //     'email' => $user->email,
                //     'updated_fields' => array_keys($updateData),
                // ]);
            } else {
                Log::info('No user data to update from NRS', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
            }

            $this->syncDirectReportsFromNRS($user, $nrsData);
        } catch (\Exception $e) {
            Log::error('Error updating user from NRS', [
                'user_id' => $user->id,
                'email' => $user->email,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Build user update array from NRS API response.
     */
    protected function buildUpdateDataFromNRS(array $nrsData, User $user): array
    {
        $updateData = [];

        if (isset($nrsData['givenName'])) {
            $updateData['firstname'] = $nrsData['givenName'];
        }

        if (isset($nrsData['surname'])) {
            $updateData['lastname'] = $nrsData['surname'];
        }

        if (!empty($nrsData['mobile'] ?? null)) {
            $updateData['phone'] = $nrsData['mobile'];
        }

        if (!empty($nrsData['employeeId'] ?? null)) {
            $updateData['staffid'] = $nrsData['employeeId'];
        }

        if (!empty($nrsData['title'] ?? null)) {
            $updateData['stafflevel'] = $nrsData['title'];
        }

        if (!empty($nrsData['department'] ?? null) && $user->company_id) {
            $departmentName = $nrsData['department'];
            $departmentSlug = Str::slug($departmentName);
            $department = Department::where('slug', $departmentSlug)
                ->where('company_id', $user->company_id)
                ->first();

            if (!$department) {
                $department = new Department();
                $department->company_id = $user->company_id;
                $department->name = $departmentName;
                $department->slug = $departmentSlug;
                $department->save();
            }

            $updateData['department_id'] = $department->id;
        }

        if (!empty($nrsData['group'] ?? null) && $user->company_id) {
            $divisionName = $nrsData['group'];
            $divisionSlug = Str::slug($divisionName);
            $division = Division::where('slug', $divisionSlug)
                ->where('company_id', $user->company_id)
                ->first();

            if (!$division) {
                $division = new Division();
                $division->company_id = $user->company_id;
                $division->name = $divisionName;
                $division->slug = $divisionSlug;
                $division->save();
            }

            $updateData['division_id'] = $division->id;
        }

        if (!empty($nrsData['title'] ?? null) && $user->company_id) {
            $subsidiaryName = $nrsData['title'];
            $subsidiarySlug = Str::slug($subsidiaryName);
            $subsidiary = Subsidiary::where('slug', $subsidiarySlug)
                ->where('company_id', $user->company_id)
                ->first();

            if (!$subsidiary) {
                $subsidiary = new Subsidiary();
                $subsidiary->company_id = $user->company_id;
                $subsidiary->name = $subsidiaryName;
                $subsidiary->slug = $subsidiarySlug;
                $subsidiary->save();
            }

            $updateData['subsidiary_id'] = $subsidiary->id;
        }

        return $updateData;
    }

    /**
     * Sync direct reports from NRS into user_direct_reports.
     * Only links to users that already exist (matched by email). Replaces existing links for this manager.
     * Runs in a transaction so the replace is atomic (no empty state visible to readers).
     */
    protected function syncDirectReportsFromNRS(User $user, array $nrsData): void
    {
        $directReports = $nrsData['directReports'] ?? [];

        if (!is_array($directReports)) {
            return;
        }

        $linked = 0;
        $skipped = 0;

        DB::transaction(function () use ($user, $directReports, &$linked, &$skipped) {
            User_direct_report::where('user_id', $user->id)->delete();

            foreach ($directReports as $report) {
                $mail = $report['mail'] ?? null;
                if (empty($mail) || !is_string($mail)) {
                    $skipped++;
                    continue;
                }

                $reportUser = User::whereRaw('LOWER(email) = ?', [strtolower(trim($mail))])->first();
                if (!$reportUser) {
                    Log::debug('NRS director report user not found in users table, skipping', [
                        'manager_id' => $user->id,
                        'report_email' => $mail,
                    ]);
                    $skipped++;
                    continue;
                }

                if ($reportUser->id === $user->id) {
                    $skipped++;
                    continue;
                }

                User_direct_report::create([
                    'user_id' => $user->id,
                    'direct_report_user_id' => $reportUser->id,
                ]);
                $linked++;
            }
        });

        if ($linked > 0 || $skipped > 0) {
            Log::info('NRS direct reports synced', [
                'user_id' => $user->id,
                'email' => $user->email,
                'linked' => $linked,
                'skipped' => $skipped,
            ]);
        }
    }
}
