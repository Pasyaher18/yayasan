<?php

namespace App\Filament\Resources\Penguruses\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

class PengurusesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('foto')
                    ->label('Foto')
                    ->getStateUsing(fn ($record) => asset('storage/' . $record->foto))
                    ->circular()
                    ->size(50),

                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Ketua' => 'success',
                        'Sekretaris' => 'info',
                        'Bendahara' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('kontak')
                    ->label('Kontak')
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),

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