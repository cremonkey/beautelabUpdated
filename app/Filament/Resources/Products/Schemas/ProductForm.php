<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $state, callable $set) => $set('slug', Str::slug($state)))
                    ->columnSpanFull(),
                
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->columnSpanFull(),
                
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        TextInput::make('slug')->required(),
                    ]),
                
                Select::make('tag_id')
                    ->relationship('tag', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        TextInput::make('slug')->required(),
                        TextInput::make('order')->numeric(),
                    ]),
                
                TextInput::make('order')
                    ->numeric()
                    ->default(0)
                    ->label('Display Order'),
                
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('products')
                    ->imageEditor()
                    ->columnSpanFull(),
                
                FileUpload::make('images')
                    ->image()
                    ->disk('public')
                    ->directory('products')
                    ->multiple()
                    ->maxFiles(5)
                    ->imageEditor()
                    ->columnSpanFull(),
                
                \Filament\Schemas\Components\Tabs::make('Content')
                    ->tabs([
                        \Filament\Schemas\Components\Tabs\Tab::make('English')
                            ->schema([
                                Textarea::make('description_en')
                                    ->label('Description')
                                    ->rows(5)
                                    ->columnSpanFull(),
                                
                                Textarea::make('ingrediant_en')
                                    ->label('Ingredients')
                                    ->rows(5)
                                    ->columnSpanFull(),
                                
                                Textarea::make('use_en')
                                    ->label('Usage Instructions')
                                    ->rows(5)
                                    ->columnSpanFull(),
                            ]),
                        
                        \Filament\Schemas\Components\Tabs\Tab::make('French')
                            ->schema([
                                Textarea::make('description_fr')
                                    ->label('Description (Français)')
                                    ->rows(5)
                                    ->columnSpanFull(),
                                
                                Textarea::make('ingrediant_fr')
                                    ->label('Ingrédients')
                                    ->rows(5)
                                    ->columnSpanFull(),
                                
                                Textarea::make('use_fr')
                                    ->label('Instructions d\'utilisation')
                                    ->rows(5)
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
