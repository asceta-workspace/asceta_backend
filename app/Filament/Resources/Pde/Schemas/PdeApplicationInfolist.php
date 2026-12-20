<?php

namespace App\Filament\Resources\Pde\Schemas;

use App\Models\PdeApplication;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PdeApplicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Application')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('application_id')
                            ->label('Application ID')
                            ->copyable(),
                        TextEntry::make('application_status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => PdeApplication::statusOptions()[$state] ?? $state)
                            ->color(fn (string $state): string => PdeApplication::statusColor($state)),
                        TextEntry::make('paid')
                            ->label('Paid')
                            ->formatStateUsing(fn ($state): string => $state ? 'Paid' : 'Not paid')
                            ->badge()
                            ->color(fn ($state): string => $state ? 'success' : 'gray'),
                        TextEntry::make('paid_at')
                            ->label('Paid At')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('admin_remarks')
                            ->label('Admin Remarks')
                            ->columnSpanFull()
                            ->placeholder('-'),
                        TextEntry::make('reviewed_at')
                            ->label('Reviewed At')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->label('Submitted At')
                            ->dateTime(),
                    ]),

                Section::make('Personal Information')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('surname'),
                        TextEntry::make('first_name'),
                        TextEntry::make('other_names')->placeholder('-'),
                        TextEntry::make('sex')->badge(),
                        TextEntry::make('date_of_birth')->date(),
                        TextEntry::make('marital_status')->badge()->placeholder('-'),
                        TextEntry::make('phone_number'),
                        TextEntry::make('email'),
                        TextEntry::make('state_of_origin'),
                        TextEntry::make('local_government_area')->label('LGA'),
                        TextEntry::make('contact_address')->columnSpanFull(),
                    ]),

                Section::make('Next of Kin')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('next_of_kin_name')->placeholder('-'),
                        TextEntry::make('next_of_kin_relationship')->placeholder('-'),
                        TextEntry::make('next_of_kin_phone')->placeholder('-'),
                    ]),

                Section::make('Entry Qualification')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('highest_qualification')
                            ->formatStateUsing(fn (string $state): string => PdeApplication::qualificationOptions()[$state] ?? $state),
                        TextEntry::make('qualification_other')->placeholder('-'),
                        TextEntry::make('course_of_study'),
                        TextEntry::make('institution_attended'),
                        TextEntry::make('year_of_graduation'),
                        TextEntry::make('nysc_status')->placeholder('-'),
                    ]),

                Section::make('Programme Preference')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('applicant_category')
                            ->formatStateUsing(fn (string $state): string => PdeApplication::applicantCategoryOptions()[$state] ?? $state),
                        TextEntry::make('study_mode')
                            ->formatStateUsing(fn (string $state): string => PdeApplication::studyModeOptions()[$state] ?? $state),
                        TextEntry::make('study_centre')->placeholder('-'),
                        TextEntry::make('employer')->placeholder('-'),
                        TextEntry::make('teaching_subject_area')->placeholder('-'),
                    ]),

                Section::make('Documents')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('passport_photo_path')
                            ->label('Passport Photo')
                            ->disk('public')
                            ->placeholder('-'),
                        TextEntry::make('degree_certificate_path')
                            ->label('Degree / HND Certificate')
                            ->placeholder('-'),
                        TextEntry::make('transcript_path')
                            ->label('Transcript')
                            ->placeholder('-'),
                        TextEntry::make('lga_identification_path')
                            ->label('LGA Identification')
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
