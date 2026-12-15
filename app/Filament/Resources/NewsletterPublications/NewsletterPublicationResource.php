<?php

namespace App\Filament\Resources\NewsletterPublications;

use App\Filament\Resources\NewsletterPublications\Pages\CreateNewsletterPublication;
use App\Filament\Resources\NewsletterPublications\Pages\EditNewsletterPublication;
use App\Filament\Resources\NewsletterPublications\Pages\ListNewsletterPublications;
use App\Filament\Resources\NewsletterPublications\Schemas\NewsletterPublicationForm;
use App\Filament\Resources\NewsletterPublications\Tables\NewsletterPublicationsTable;
use App\Models\NewsletterPublication;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NewsletterPublicationResource extends Resource
{
    protected static ?string $model = NewsletterPublication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowUp;

    protected static ?string $navigationLabel = 'Newsletter Uploads';

    protected static ?string $modelLabel = 'Newsletter';

    protected static ?string $pluralModelLabel = 'Newsletter Uploads';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return NewsletterPublicationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NewsletterPublicationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNewsletterPublications::route('/'),
            'create' => CreateNewsletterPublication::route('/create'),
            'edit' => EditNewsletterPublication::route('/{record}/edit'),
        ];
    }
}
