<?php

namespace App\Filament\Resources\Recruitments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RecruitmentApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('surname')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('full_name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(100),
                        Select::make('sex')
                            ->options(['male' => 'Male', 'female' => 'Female'])
                            ->required(),
                        Select::make('marital_status')
                            ->options([
                                'single' => 'Single',
                                'married' => 'Married',
                                'divorced' => 'Divorced',
                                'widowed' => 'Widowed',
                            ])
                            ->required(),
                        DatePicker::make('date_of_birth')
                            ->required(),
                        TextInput::make('phone_number')
                            ->tel()
                            ->required()
                            ->maxLength(20),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->required()
                            ->maxLength(100),
                        TextInput::make('state_of_origin')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('local_government_area')
                            ->required()
                            ->maxLength(100),
                        Textarea::make('permanent_home_address')
                            ->label('Permanent Home Address')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Next of Kin')
                    ->columns(2)
                    ->schema([
                        TextInput::make('next_of_kin_name')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('next_of_kin_relationship')
                            ->required()
                            ->maxLength(50),
                        TextInput::make('next_of_kin_phone')
                            ->tel()
                            ->required()
                            ->maxLength(20),
                        Textarea::make('next_of_kin_address')
                            ->label('Next of Kin Address')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Position Applied For')
                    ->columns(2)
                    ->schema([
                        Select::make('staff_category')
                            ->options([
                                'academic' => 'Academic',
                                'non_academic' => 'Non-Academic',
                                'ad_hoc' => 'Ad-Hoc / Temporary',
                            ])
                            ->required(),
                        TextInput::make('position_applied')
                            ->label('Position Applied For')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('department_or_school')
                            ->label('Department / School')
                            ->maxLength(150),
                        Select::make('employment_type')
                            ->options([
                                'full_time' => 'Full-Time',
                                'part_time' => 'Part-Time',
                                'contract' => 'Contract',
                            ]),
                    ]),

                Section::make('Qualifications & Experience')
                    ->columns(1)
                    ->schema([
                        Repeater::make('education_history')
                            ->label('Education History')
                            ->schema([
                                TextInput::make('institution')
                                    ->label('Institution')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('qualification')
                                    ->label('Qualification')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('e.g. B.Sc Computer Science'),
                                TextInput::make('year')
                                    ->label('Year Obtained')
                                    ->maxLength(10)
                                    ->placeholder('e.g. 2019'),
                            ])
                            ->columns(3)
                            ->addActionLabel('Add Education')
                            ->columnSpanFull()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['qualification'] ?? null),

                        Repeater::make('professional_certificates')
                            ->label('Professional Certificates')
                            ->schema([
                                TextInput::make('certificate')
                                    ->label('Certificate')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('issuing_body')
                                    ->label('Issuing Body')
                                    ->maxLength(255),
                                TextInput::make('year')
                                    ->label('Year')
                                    ->maxLength(10),
                            ])
                            ->columns(3)
                            ->addActionLabel('Add Certificate')
                            ->columnSpanFull()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['certificate'] ?? null),

                        Repeater::make('work_experience')
                            ->label('Work Experience')
                            ->schema([
                                TextInput::make('organisation')
                                    ->label('Organisation')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('role')
                                    ->label('Role / Title')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('duration')
                                    ->label('Duration')
                                    ->maxLength(100)
                                    ->placeholder('e.g. 2018 - 2022'),
                                Textarea::make('responsibilities')
                                    ->label('Responsibilities')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ])
                            ->columns(3)
                            ->addActionLabel('Add Experience')
                            ->columnSpanFull()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['role'] ?? null),

                        Textarea::make('skills')
                            ->label('Skills')
                            ->rows(3)
                            ->columnSpanFull(),

                        Textarea::make('publications')
                            ->label('Publications (Academic applicants)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Documents')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('passport_photo_path')
                            ->label('Passport Photo')
                            ->disk('public')
                            ->directory('recruitment/passports')
                            ->image()
                            ->maxSize(2048)
                            ->nullable(),
                        FileUpload::make('cv_path')
                            ->label('CV / Resume')
                            ->disk('public')
                            ->directory('recruitment/cvs')
                            ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->maxSize(5120)
                            ->nullable(),
                        FileUpload::make('credentials_path')
                            ->label('Credentials / Certificates')
                            ->disk('public')
                            ->directory('recruitment/credentials')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                            ->maxSize(10240)
                            ->nullable(),
                        FileUpload::make('id_document_path')
                            ->label('ID Document')
                            ->disk('public')
                            ->directory('recruitment/ids')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                            ->maxSize(5120)
                            ->nullable(),
                    ]),

                Section::make('Review')
                    ->columns(2)
                    ->schema([
                        TextInput::make('application_id')
                            ->label('Application ID')
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('application_status')
                            ->options(\App\Models\RecruitmentApplication::statusOptions())
                            ->default('submitted')
                            ->required(),
                        Textarea::make('admin_remarks')
                            ->label('Admin Remarks')
                            ->rows(3)
                            ->columnSpanFull(),
                        DateTimePicker::make('reviewed_at')
                            ->label('Reviewed At')
                            ->nullable(),
                    ]),

                Section::make('Confirmation Email')
                    ->schema([
                        Toggle::make('send_confirmation_email')
                            ->label('Send confirmation email to applicant')
                            ->helperText('Off by default: set this when the applicant should get their application number by email.')
                            ->default(false)
                            ->visible(fn (string $operation): bool => $operation === 'create'),
                    ]),
            ]);
    }
}
