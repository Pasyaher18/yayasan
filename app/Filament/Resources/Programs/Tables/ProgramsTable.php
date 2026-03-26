<?php

namespace App\Filament\Resources\Programs\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

class ProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // 🖼️ Gambar
                ImageColumn::make('image')
                    ->label('Gambar')
                    ->getStateUsing(fn ($record) => asset('storage/' . $record->image))
                    ->height(60)
                    ->width(60)
                    ->square(),
                // 📦 Nama Program
                TextColumn::make('title')
                    ->label('Nama Program')
                    ->searchable()
                    ->sortable(),

                // 💰 Target Donasi
                TextColumn::make('target_donasi')
                    ->label('Target')
                    ->money('IDR', true),

                // 💰 Dana Terkumpul
                TextColumn::make('dana_terkumpul')
                    ->label('Terkumpul')
                    ->money('IDR', true),

                // ⚡ Status
                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => $state === 'aktif' ? 'success' : 'danger'),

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