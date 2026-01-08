<?php

namespace App\Filament\Resources\Research;

use App\Filament\Resources\Research\Pages;
use App\Models\Research;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class ResearchResource extends Resource
{
    protected static ?string $model = Research::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static string | \UnitEnum | null $navigationGroup = 'Content Management';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Tabs::make('Content')
                    ->tabs([
                        Tab::make('English')
                            ->schema([
                                TextInput::make('title_en')
                                    ->label('Title')
                                    ->maxLength(255)
                                    ->required(),
                                
                                Textarea::make('description_en')
                                    ->label('Description')
                                    ->rows(5)
                                    ->columnSpanFull(),
                            ]),
                        
                        Tab::make('French')
                            ->schema([
                                TextInput::make('title_fr')
                                    ->label('Titre (Français)')
                                    ->maxLength(255),
                                
                                Textarea::make('description_fr')
                                    ->label('Description (Français)')
                                    ->rows(5)
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
                
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('research')
                    ->imageEditor()
                    ->columnSpanFull(),
                    
                TextInput::make('order')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->circular(),
                
                TextColumn::make('title_en')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('title_fr')
                    ->label('Titre (Français)')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('order')
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResearch::route('/'),
            'create' => Pages\CreateResearch::route('/create'),
            'edit' => Pages\EditResearch::route('/{record}/edit'),
        ];
    }
}
