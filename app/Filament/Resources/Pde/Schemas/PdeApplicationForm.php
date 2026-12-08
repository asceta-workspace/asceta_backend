<?php

namespace App\Filament\Resources\Pde\Schemas;

use App\Models\PdeApplication;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PdeApplicationForm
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
                        TextInput::make('first_name')
                            ->label('First Name')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('other_names')
                            ->label('Other Names')
                            ->maxLength(100),
                        Select::make('sex')
                            ->options(['male' => 'Male', 'female' => 'Female'])
                            ->required(),
                        DatePicker::make('date_of_birth')
                            ->required(),
                        Select::make('marital_status')
                            ->options([
                                'single' => 'Single',
                                'married' => 'Married',
                                'divorced' => 'Divorced',
                                'widowed' => 'Widowed',
                            ]),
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
                        Textarea::make('contact_address')
                            ->label('Contact Address')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Next of Kin')
                    ->columns(3)
                    ->collapsible()
                    ->schema([
                        TextInput::make('next_of_kin_name')
                            ->maxLength(100),
                        TextInput::make('next_of_kin_relationship')
                            ->maxLength(50),
                        TextInput::make('next_of_kin_phone')
                            ->tel()
                            ->maxLength(20),
                    ]),

                Section::make('Entry Qualification')
                    ->columns(2)
                    ->schema([
                        Select::make('highest_qualification')
                            ->label('Highest Qualification')
                            ->options(PdeApplication::qualificationOptions())
                            ->required(),
                        TextInput::make('qualification_other')
                            ->label('If other, specify')
                            ->maxLength(150),
                        TextInput::make('course_of_study')
                            ->label('Course of Study')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('institution_attended')
                            ->label('Institution Attended')
                            ->required()
                            ->maxLength(200),
                        TextInput::make('year_of_graduation')
                            ->label('Year of Graduation')
                            ->required()
                            ->maxLength(10),
                        TextInput::make('nysc_status')
                            ->label('NYSC Status')
                            ->maxLength(30),
                    ]),

                Section::make('Programme Preference')
                    ->columns(2)
                    ->schema([
                        Select::make('applicant_category')
                            ->label('Applicant Category')
                            ->options(PdeApplication::applicantCategoryOptions())
                            ->required(),
                        Select::make('study_mode')
                            ->label('Preferred Study Mode')
                            ->options(PdeApplication::studyModeOptions())
                            ->required(),
                        TextInput::make('study_centre')
                            ->label('Preferred Study Centre')
                            ->maxLength(150),
                        TextInput::make('employer')
                            ->label('Employer (serving teachers)')
                            ->maxLength(200),
                        TextInput::make('teaching_subject_area')
                            ->label('Teaching Subject Area')
                            ->maxLength(150),
                    ]),

                Section::make('Documents')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('passport_photo_path')
                            ->label('Passport Photo')
                            ->disk('public')
                            ->directory('pde/passports')
                            ->image()
                            ->maxSize(2048)
                            ->nullable(),
                        FileUpload::make('degree_certificate_path')
                            ->label('Degree / HND Certificate')
                            ->disk('public')
                            ->directory('pde/certificates')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                            ->maxSize(10240)
                            ->nullable(),
                        FileUpload::make('transcript_path')
                            ->label('Transcript')
                            ->disk('public')
                            ->directory('pde/transcripts')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                            ->maxSize(10240)
                            ->nullable(),
                        FileUpload::make('lga_identification_path')
                            ->label('LGA Identification')
                            ->disk('public')
                            ->directory('pde/ids')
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
                            ->options(PdeApplication::statusOptions())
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
            ]);
    }
}
