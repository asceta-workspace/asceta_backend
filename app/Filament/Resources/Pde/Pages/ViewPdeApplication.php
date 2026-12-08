<?php

namespace App\Filament\Resources\Pde\Pages;

use App\Filament\Resources\Pde\Actions\DownloadPdeApplications;
use App\Filament\Resources\Pde\PdeApplicationResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

class ViewPdeApplication extends ViewRecord
{
    protected static string $resource = PdeApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadRecord')
                ->label('Download application (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn () => DownloadPdeApplications::single($this->getRecord())),
            Action::make('downloadCertificate')
                ->label('Degree certificate')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->degree_certificate_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->degree_certificate_path)),
            Action::make('downloadTranscript')
                ->label('Transcript')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->transcript_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->transcript_path)),
            Action::make('downloadLgaId')
                ->label('LGA identification')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->visible(fn () => filled($this->getRecord()->lga_identification_path))
                ->action(fn () => Storage::disk('public')->download($this->getRecord()->lga_identification_path)),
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
