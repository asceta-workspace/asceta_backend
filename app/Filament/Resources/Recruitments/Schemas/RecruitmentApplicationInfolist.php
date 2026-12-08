<?php

namespace App\Filament\Resources\Recruitments\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RecruitmentApplicationInfolist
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
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'gray',
                                'shortlisted' => 'info',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                default => 'gray',
                            }),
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
                        TextEntry::make('full_name'),
                        TextEntry::make('sex')->badge(),
                        TextEntry::make('marital_status')->badge(),
                        TextEntry::make('date_of_birth')->date(),
                        TextEntry::make('phone_number'),
                        TextEntry::make('email')
                            ->label('Email address'),
                        TextEntry::make('state_of_origin'),
                        TextEntry::make('local_government_area'),
                        TextEntry::make('permanent_home_address')
                            ->columnSpanFull(),
                    ]),

                Section::make('Next of Kin')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('next_of_kin_name'),
                        TextEntry::make('next_of_kin_relationship'),
                        TextEntry::make('next_of_kin_phone'),
                        TextEntry::make('next_of_kin_address')
                            ->columnSpanFull(),
                    ]),

                Section::make('Position Applied For')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('staff_category')->badge(),
                        TextEntry::make('position_applied'),
                        TextEntry::make('position_id')
                            ->label('Position ID')
                            ->placeholder('-'),
                        TextEntry::make('salary_scale')
                            ->label('Salary Scale')
                            ->placeholder('-'),
                        TextEntry::make('department_or_school')
                            ->placeholder('-'),
                        TextEntry::make('employment_type')
                            ->placeholder('-'),
                        TextEntry::make('nysc_status')
                            ->label('NYSC Status')
                            ->placeholder('-'),
                        TextEntry::make('nysc_certificate_no')
                            ->label('NYSC Certificate No.')
                            ->placeholder('-'),
                    ]),

                Section::make('Qualifications & Experience')
                    ->columns(1)
                    ->schema([
                        RepeatableEntry::make('education_history')
                            ->label('Education History')
                            ->schema([
                                TextEntry::make('institution'),
                                TextEntry::make('qualification'),
                                TextEntry::make('year'),
                            ])
                            ->columns(3)
                            ->placeholder('-'),
                        RepeatableEntry::make('professional_certificates')
                            ->label('Professional Certificates')
                            ->schema([
                                TextEntry::make('certificate'),
                                TextEntry::make('issuing_body'),
                                TextEntry::make('year'),
                            ])
                            ->columns(3)
                            ->placeholder('-'),
                        RepeatableEntry::make('work_experience')
                            ->label('Work Experience')
                            ->schema([
                                TextEntry::make('organisation'),
                                TextEntry::make('role'),
                                TextEntry::make('duration'),
                                TextEntry::make('responsibilities')
                                    ->columnSpanFull(),
                            ])
                            ->columns(3)
                            ->placeholder('-'),
                        TextEntry::make('skills')
                            ->columnSpanFull()
                            ->placeholder('-'),
                        TextEntry::make('publications')
                            ->label('Publications')
                            ->columnSpanFull()
                            ->placeholder('-'),
                    ]),

                Section::make('Documents')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('passport_photo_path')
                            ->label('Passport Photo')
                            ->disk('public')
                            ->placeholder('-'),
                        TextEntry::make('cv_path')
                            ->label('CV / Resume')
                            ->url(fn ($state) => $state ? asset('storage/' . $state) : null)
                            ->openUrlInNewTab()
                            ->placeholder('-'),
                        TextEntry::make('credentials_path')
                            ->label('Credentials / Certificates')
                            ->url(fn ($state) => $state ? asset('storage/' . $state) : null)
                            ->openUrlInNewTab()
                            ->placeholder('-'),
                        TextEntry::make('id_document_path')
                            ->label('ID Document')
                            ->url(fn ($state) => $state ? asset('storage/' . $state) : null)
                            ->openUrlInNewTab()
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
