<?php

namespace App\Filament\Resources\Galeris\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class GaleriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // 🏷️ Judul
            Forms\Components\TextInput::make('title')
                ->label('Judul')
                ->required(),

            // 🖼️ Gambar
            Forms\Components\FileUpload::make('image')
                ->label('Gambar')
                ->image()
                ->disk('public')
                ->directory('galeri')
                ->visibility('public')

                // 🔥 EDITOR
                ->imageEditor()
                ->imageResizeMode('cover')
                ->imageResizeTargetWidth(800)
                ->imageResizeTargetHeight(600)

                ->imagePreviewHeight('150')
                ->panelAspectRatio('4:3')
                ->panelLayout('integrated')
                ->required(),

            // 📂 Kategori
            Forms\Components\Select::make('category')
                ->options([
                    'kegiatan' => 'Kegiatan',
                    'event' => 'Event',
                    'donasi' => 'Donasi',
                ])
                ->searchable(),

            // 📝 DESKRIPSI (🔥 TAMBAHAN)
            Forms\Components\RichEditor::make('deskripsi')
                ->label('Deskripsi')
                ->placeholder('Ceritakan tentang gambar ini...')
                ->columnSpanFull(),

        ])->columns(2);
    }
}