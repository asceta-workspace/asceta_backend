<?php

namespace App\Filament\Resources\Recruitments\Pages;

use App\Filament\Resources\Recruitments\RecruitmentApplicationResource;
use App\Models\RecruitmentApplication;
use App\Support\RecruitmentApplicationId;
use Filament\Resources\Pages\CreateRecord;

class CreateRecruitmentApplication extends CreateRecord
{
    protected static string $resource = RecruitmentApplicationResource::class;

    /**
     * The reference is generated from the category/year sequence instead of
     * the (disabled, non-dehydrated) Application ID field on the form.
     */
    protected function handleRecordCreation(array $data): RecruitmentApplication
    {
        $staffCategory = $data['staff_category'] ?? 'academic';

        return RecruitmentApplicationId::create($data, $staffCategory);
    }
}
