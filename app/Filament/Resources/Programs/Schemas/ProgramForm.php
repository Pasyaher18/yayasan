<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // 🔥 Nama Program
            Forms\Components\TextInput::make('title')
                ->label('Nama Program')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => 
                    $set('slug', Str::slug($state))
                ),

            // 🔗 Slug (auto)
            Forms\Components\TextInput::make('slug')
                ->required()
                ->disabled()
                ->dehydrated(),

            // 🖼️ Gambar
           Forms\Components\FileUpload::make('image')
                ->label('Gambar Program')
                ->image()
                ->disk('public')
                ->directory('programs')
                ->visibility('public')
                ->imageEditor()
                ->imagePreviewHeight('150')
                ->panelAspectRatio('16:9')
                ->panelLayout('integrated')
                ->loadingIndicatorPosition('left')
                ->required(),
                
            Forms\Components\RichEditor::make('description')
                ->label('Deskripsi')
                ->required()
                ->columnSpanFull(),

            // 💰 Target Donasi
            Forms\Components\TextInput::make('target_donasi')
                ->label('Target Donasi')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            // 💰 Dana Terkumpul
            Forms\Components\TextInput::make('dana_terkumpul')
                ->label('Dana Terkumpul')
                ->numeric()
                ->prefix('Rp')
                ->default(0),

            // 📅 Tanggal Mulai
            Forms\Components\DatePicker::make('tanggal_mulai')
                ->label('Tanggal Mulai'),

            // 📅 Tanggal Selesai
            Forms\Components\DatePicker::make('tanggal_selesai')
                ->label('Tanggal Selesai'),

            // ⚡ Status
            Forms\Components\Select::make('status')
                ->options([
                    'aktif' => 'Aktif',
                    'selesai' => 'Selesai',
                ])
                ->default('aktif')
                ->required(),

        ])->columns(2);
    }
}