<?php

    namespace App\Filament\Resources;

    use App\Filament\Resources\ShortLinkResource\Pages;
    use App\Filament\Resources\ShortLinkResource\RelationManagers;
    use App\Filament\Resources\ShortLinkResource\RelationManagers\ClicksRelationManager;
    use App\Models\ShortLink;
    use Filament\Forms;
    use Filament\Forms\Form;
    use Filament\Infolists\Components\Section;
    use Filament\Infolists\Components\TextEntry;
    use Filament\Infolists\Infolist;
    use Filament\Resources\Resource;
    use Filament\Tables;
    use Filament\Tables\Table;
    use Illuminate\Database\Eloquent\Builder;
    use Illuminate\Database\Eloquent\SoftDeletingScope;

    class ShortLinkResource extends Resource {
        protected static ?string $model = ShortLink::class;

        protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

        public static function form(Form $form): Form {
            return $form->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('original_url')
                        ->label('Оригинальный URL')
                        ->placeholder('Введите ссылку, которую нужно сократить')
                        ->required()
                        ->url()
                        ->rules(['starts_with:http://,https://'])
                        ->suffixIcon('heroicon-m-globe-alt')
                        ->maxLength(2048)
                        ->columnSpanFull()
                        ->disabledOn('edit'),

                    Forms\Components\TextInput::make('code')
                        ->label('Код короткой ссылки')
                        ->disabled()
                        ->dehydrated(false)
                        ->visibleOn('edit'),

                    Forms\Components\TextInput::make('short_url')
                        ->label('Короткая ссылка')
                        ->disabled()
                        ->dehydrated(false)
                        ->formatStateUsing(fn(?string $state, ?ShortLink $record) => $record?->short_url)
                        ->visibleOn('edit'),
                ]),

            ]);
        }

        public static function table(Table $table): Table {
            return $table->columns([
                Tables\Columns\TextColumn::make('original_url')->label('Оригинальный URL')->limit(60)->searchable(),

                Tables\Columns\TextColumn::make('short_url')
                    ->label('Короткая ссылка')
                    ->getStateUsing(fn(ShortLink $record): string => $record->short_url)
                    ->copyable()
                    ->copyMessage('Ссылка скопирована')
                    ->copyMessageDuration(1500),


                Tables\Columns\TextColumn::make('clicks_count')->label('Клики')->sortable(),

                Tables\Columns\TextColumn::make('created_at')->label('Создана')->dateTime('d.m.Y H:i')->sortable(),
            ])->filters([//
            ])->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
        }

        public static function infolist(Infolist $infolist): Infolist {
            return $infolist->schema([
                Section::make()->schema([
                    TextEntry::make('original_url')
                        ->label('Оригинальный URL')
                        ->icon('heroicon-m-globe-alt')
                        ->url(fn(ShortLink $record): string => $record->original_url, true),

                    TextEntry::make('short_url')
                        ->label('Короткая ссылка')
                        ->icon('heroicon-o-link')
                        ->state(fn(ShortLink $record): string => $record->short_url)
                        ->copyable()
                        ->copyMessage('Ссылка скопирована')
                        ->copyMessageDuration(1500),

                    TextEntry::make('clicks_count')
                        ->label('Всего переходов')
                        ->icon('heroicon-o-rocket-launch')
                        ->state(fn (ShortLink $record): int => $record->clicks()->count()),

                    TextEntry::make('created_at')->label('Создана')->icon('heroicon-o-calendar')->dateTime('d.m.Y H:i'),
                ]),

            ]);
        }

        public static function getEloquentQuery(): Builder {
            return parent::getEloquentQuery()->where('user_id', auth()->id())->withCount('clicks');
        }

        public static function getRelations(): array {
            return [
                ClicksRelationManager::class,
            ];
        }

        public static function getPages(): array {
            return [
                'index' => Pages\ListShortLinks::route('/'),
                'create' => Pages\CreateShortLink::route('/create'),
                'view' => Pages\ViewShortLink::route('/{record}'),
                'edit' => Pages\EditShortLink::route('/{record}/edit'),
            ];
        }
    }
