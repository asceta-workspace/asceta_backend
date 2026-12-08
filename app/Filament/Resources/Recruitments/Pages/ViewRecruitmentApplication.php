<?php

namespace App\Filament\Resources\Recruitments\Pages;

use App\Filament\Resources\Recruitments\Actions\DownloadRecruitmentApplications;
use App\Filament\Resources\Recruitments\RecruitmentApplicationResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class ViewRecruitmentApplication extends ViewRecord
{
    protected static string $resource = RecruitmentApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadRecord')
                ->label('Download application (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn () => DownloadRecruitmentApplications::single($this->getRecord())),
            Action::make('downloadCv')
                ->label('CV')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->cv_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->cv_path)),
            Action::make('downloadCredentials')
                ->label('Credentials')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->credentials_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->credentials_path)),
            Action::make('downloadId')
                ->label('ID document')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->id_document_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->id_document_path)),
            Action::make('downloadPhoto')
                ->label('Passport photo')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->passport_photo_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->passport_photo_path)),
            EditAction::make(),
            DeleteAction::make(),
        ];
    }
}
