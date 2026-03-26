<?php

namespace App\Filament\Resources\Donasis\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use App\Models\Program;

class DonasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // 👤 Nama Donatur
            Forms\Components\TextInput::make('nama_donatur')
                ->label('Nama Donatur')
                ->required(),

            // 💰 Nominal
            Forms\Components\TextInput::make('nominal')
                ->label('Nominal Donasi')
                ->numeric()
                ->prefix('Rp')
                ->required(),

            // 🎯 Pilih Program
            Forms\Components\Select::make('program_id')
                ->label('Program Tujuan')
                ->options(Program::pluck('title', 'id'))
                ->searchable()
                ->required(),

            // 📝 Pesan
            Forms\Components\Textarea::make('pesan')
                ->label('Pesan')
                ->rows(3)
                ->columnSpanFull(),

            // 📅 Tanggal Donasi
            Forms\Components\DatePicker::make('tanggal')
                ->label('Tanggal Donasi')
                ->default(now())
                ->required(),

            // ⚡ Status
            Forms\Components\Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'berhasil' => 'Berhasil',
                    'gagal' => 'Gagal',
                ])
                ->default('pending')
                ->required(),

        ])->columns(2);
    }
}