<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                \Filament\Schemas\Components\Section::make('Site Information')
                    ->schema([
                        TextInput::make('site_name')
                            ->required()
                            ->maxLength(255),
                        
                        TextInput::make('site_title')
                            ->maxLength(255),
                        
                        Textarea::make('site_description')
                            ->rows(3)
                            ->columnSpanFull(),
                        
                        FileUpload::make('site_logo')
                            ->image()
                            ->disk('public')
                            ->directory('settings')
                            ->imageEditor(),
                        
                        FileUpload::make('site_favicon')
                            ->image()
                            ->disk('public')
                            ->directory('settings')
                            ->imageEditor(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                
                \Filament\Schemas\Components\Section::make('Contact Information')
                    ->schema([
                        TextInput::make('site_email')
                            ->email()
                            ->maxLength(255),
                        
                        TextInput::make('site_phone')
                            ->tel()
                            ->maxLength(255),
                        
                        Textarea::make('site_address')
                            ->rows(2)
                            ->columnSpanFull(),
                        
                        Textarea::make('site_location')
                            ->label('Map Location (Embed Code)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                
                \Filament\Schemas\Components\Section::make('Social Media')
                    ->schema([
                        TextInput::make('site_facebook')
                            ->url()
                            ->maxLength(255)
                            ->prefix('https://'),
                        
                        TextInput::make('site_twitter')
                            ->url()
                            ->maxLength(255)
                            ->prefix('https://'),
                        
                        TextInput::make('site_instagram')
                            ->url()
                            ->maxLength(255)
                            ->prefix('https://'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
