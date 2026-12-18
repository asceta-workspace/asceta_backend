<?php

namespace App\Support;

use App\Models\RecruitmentApplication;
use Illuminate\Database\QueryException;

/**
 * Yearly application reference numbers: RECRUIT/{CATEGORY}/{YEAR}/00001.
 *
 * The next number is derived from the highest existing reference for the
 * category/year (not from a row count, which drifts whenever a row is
 * deleted) and is retried if two submissions race for the same number.
 */
class RecruitmentApplicationId
{
    public static function next(string $staffCategory): string
    {
        $year = date('Y');
        $prefix = self::prefix($staffCategory);

        $last = RecruitmentApplication::where('staff_category', $staffCategory)
            ->where('application_id', 'like', "RECRUIT/{$prefix}/{$year}/%")
            ->orderByDesc('application_id')
            ->value('application_id');

        $seq = $last ? (int) substr($last, strrpos($last, '/') + 1) : 0;

        return sprintf('RECRUIT/%s/%s/%05d', $prefix, $year, $seq + 1);
    }

    /**
     * Create a model with a fresh unique reference, retrying on collision.
     */
    public static function create(array $data, string $staffCategory): RecruitmentApplication
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $data['application_id'] = self::next($staffCategory);

            try {
                return RecruitmentApplication::create($data);
            } catch (QueryException $e) {
                $isClash = ($e->errorInfo[1] ?? null) === 1062
                    && str_contains($e->getMessage(), 'application_id');

                if (! $isClash || $attempt === 5) {
                    throw $e;
                }

                usleep(100000 * $attempt);
            }
        }

        throw new \RuntimeException('Could not generate a unique application id');
    }

    public static function prefix(string $staffCategory): string
    {
        return match ($staffCategory) {
            'academic' => 'ACAD',
            'non_academic' => 'NONACAD',
            'ad_hoc' => 'ADHOC',
            default => 'GEN',
        };
    }
}
