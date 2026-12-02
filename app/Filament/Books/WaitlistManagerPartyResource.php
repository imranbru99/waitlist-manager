<?php

namespace App\Filament\Books;

use App\Filament\Books\WaitlistManagerPartyResource\Pages;
use App\Models\WaitlistManagerParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WaitlistManagerPartyResource extends Resource
{
    protected static ?string $model = WaitlistManagerParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Waitlist Manager';

    protected static ?string $modelLabel = 'Accounts · Waitlist Manager';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('guest_name')->label('Guest')->required()->maxLength(180),
                Forms\Components\TextInput::make('favourite_dish')->label('Favourite dish')->required()->maxLength(180),
                Forms\Components\TextInput::make('cover_count')->label('Usual covers')->numeric(),
                Forms\Components\Textarea::make('guest_note')->label('Guest note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('window_end')->label('Window end'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('guest_name')->label('Guest')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('favourite_dish')->label('Favourite dish')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cover_count')->label('Usual covers')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('guest_note')->label('Guest note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('window_end')->label('Window end')->date()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
