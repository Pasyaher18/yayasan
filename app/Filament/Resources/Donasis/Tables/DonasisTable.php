<?php

namespace App\Filament\Resources\Donasis\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

class DonasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // 👤 Nama Donatur
                TextColumn::make('nama_donatur')
                    ->label('Donatur')
                    ->searchable()
                    ->sortable(),

                // 🎯 Program (relasi)
                TextColumn::make('program.title')
                    ->label('Program')
                    ->searchable(),

                // 💰 Nominal
                TextColumn::make('nominal')
                    ->label('Nominal')
                    ->money('IDR', true)
                    ->sortable(),

                // 📝 Pesan
                TextColumn::make('pesan')
                    ->label('Pesan')
                    ->limit(30)
                    ->toggleable(),

                // 📅 Tanggal
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}