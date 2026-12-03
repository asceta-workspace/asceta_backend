<?php

namespace App\Filament\Resources\Inbox;

use App\Filament\Resources\Inbox\Pages\CreateContactMessage;
use App\Filament\Resources\Inbox\Pages\EditContactMessage;
use App\Filament\Resources\Inbox\Pages\ListContactMessages;
use App\Filament\Resources\Inbox\Pages\ViewContactMessage;
use App\Filament\Resources\Inbox\Schemas\ContactMessageForm;
use App\Filament\Resources\Inbox\Schemas\ContactMessageInfolist;
use App\Filament\Resources\Inbox\Tables\ContactMessagesTable;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Messages';

    protected static ?string $pluralModelLabel = 'Contact Messages';

    protected static ?string $recordTitleAttribute = 'subject';

    public static function form(Schema $schema): Schema
    {
        return ContactMessageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContactMessageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContactMessagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactMessages::route('/'),
            'create' => CreateContactMessage::route('/create'),
            'edit' => EditContactMessage::route('/{record}/edit'),
            'view' => ViewContactMessage::route('/{record}'),
        ];
    }
}
