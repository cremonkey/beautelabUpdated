<?php

namespace App\Filament\Resources\Homes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HomeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Tabs::make('Homepage Content')
                    ->tabs([
                        Tab::make('Hero Section')
                            ->schema([
                                TextInput::make('h_title_en')
                                    ->label('Title (English)')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                
                                TextInput::make('h_title_fr')
                                    ->label('Title (French)')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                
                                Textarea::make('h_description_en')
                                    ->label('Description (English)')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                
                                Textarea::make('h_description_fr')
                                    ->label('Description (French)')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                
                                FileUpload::make('hero_image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('homes')
                                    ->imageEditor()
                                    ->columnSpanFull(),
                            ]),
                        
                        Tab::make('About Section')
                            ->schema([
                                Textarea::make('About_en')
                                    ->label('About Us (English)')
                                    ->rows(5)
                                    ->columnSpanFull(),
                                
                                Textarea::make('About_fr')
                                    ->label('About Us (French)')
                                    ->rows(5)
                                    ->columnSpanFull(),
                                
                                FileUpload::make('about_image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('homes')
                                    ->imageEditor()
                                    ->columnSpanFull(),
                            ]),
                        
                        Tab::make('Vision & Mission')
                            ->schema([
                                Textarea::make('Vision_en')
                                    ->label('Vision (English)')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                
                                Textarea::make('Vision_fr')
                                    ->label('Vision (French)')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                
                                FileUpload::make('Vision_image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('homes')
                                    ->imageEditor()
                                    ->columnSpanFull(),
                                
                                Textarea::make('Mission_en')
                                    ->label('Mission (English)')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                
                                Textarea::make('Mission_fr')
                                    ->label('Mission (French)')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                
                                FileUpload::make('Mission_image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('homes')
                                    ->imageEditor()
                                    ->columnSpanFull(),
                            ]),
                        
                        Tab::make('Values & History')
                            ->schema([
                                Textarea::make('Values_en')
                                    ->label('Values (English)')
                                    ->rows(3),
                                Textarea::make('Values_fr')
                                    ->label('Valeurs (Français)')
                                    ->rows(3),
                                Textarea::make('History_en')
                                    ->label('History (English)')
                                    ->rows(3),
                                Textarea::make('History_fr')
                                    ->label('Histoire (Français)')
                                    ->rows(3),
                            ]),

                        Tab::make('Why BeautéLab')
                            ->schema([
                                TextInput::make('why_title_en')
                                    ->label('Title (English)'),
                                TextInput::make('why_title_fr')
                                    ->label('Titre (Français)'),
                                Textarea::make('why_description_en')
                                    ->label('Description (English)')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Textarea::make('why_description_fr')
                                    ->label('Description (Français)')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Repeater::make('why_cards')
                                    ->label('Cards')
                                    ->schema([
                                        Select::make('icon')
                                            ->options([
                                                'microscope' => 'Microscope',
                                                'flask-conical' => 'Flask',
                                                'award' => 'Award/Medal',
                                                'shield-check' => 'Shield Check',
                                                'sparkles' => 'Sparkles',
                                                'star' => 'Star',
                                            ])
                                            ->required(),
                                        TextInput::make('title_en')->label('Title (EN)')->required(),
                                        TextInput::make('title_fr')->label('Title (FR)'),
                                        Textarea::make('desc_en')->label('Description (EN)')->rows(2),
                                        Textarea::make('desc_fr')->label('Description (FR)')->rows(2),
                                    ])
                                    ->columns(2)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Scientific Research')
                            ->schema([
                                TextInput::make('sci_title_en')
                                    ->label('Title (English)'),
                                TextInput::make('sci_title_fr')
                                    ->label('Titre (Français)'),
                                Textarea::make('sci_description_en')
                                    ->label('Description (English)')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                Textarea::make('sci_description_fr')
                                    ->label('Description (Français)')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                FileUpload::make('sci_image')
                                    ->label('Background/Side Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('homes')
                                    ->columnSpanFull(),
                                Repeater::make('sci_features')
                                    ->label('Key Features (Checkmarks)')
                                    ->schema([
                                        TextInput::make('title_en')->label('Title (EN)')->required(),
                                        TextInput::make('title_fr')->label('Title (FR)'),
                                        Textarea::make('desc_en')->label('Description (EN)')->rows(2),
                                        Textarea::make('desc_fr')->label('Description (FR)')->rows(2),
                                    ])
                                    ->columns(2)
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
