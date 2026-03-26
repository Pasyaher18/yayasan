<?php

namespace App\Filament\Resources\Penguruses\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class PengurusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // 🧑 Nama
            Forms\Components\TextInput::make('nama')
                ->label('Nama')
                ->required(),

            // 🏷️ Jabatan
            Forms\Components\Select::make('jabatan')
                ->options([
                    'Ketua' => 'Ketua',
                    'Sekretaris' => 'Sekretaris',
                    'Bendahara' => 'Bendahara',
                ])
                ->required(),

            // 🖼️ Foto
            Forms\Components\FileUpload::make('foto')
                ->label('Foto Pengurus')
                ->image()
                ->disk('public')
                ->directory('pengurus')
                ->visibility('public')
                ->imageEditor()
                ->imageResizeMode('cover')
                ->imageResizeTargetWidth(500)
                ->imageResizeTargetHeight(500)
                ->imageCropAspectRatio('1:1')
                ->required()
                ->imagePreviewHeight('120')
                ->panelAspectRatio('1:1')
                ->panelLayout('integrated'),

            // 📝 Deskripsi ✅ FIX
            Forms\Components\RichEditor::make('deskripsi')
                ->label('Deskripsi')
                ->required()
                ->columnSpanFull(),

            // 📞 Kontak
            Forms\Components\TextInput::make('kontak')
                ->label('Kontak (WA / Email)')
                ->placeholder('08xxxx atau email@gmail.com')
                ->required(),

        ])->columns(2);
    }
}