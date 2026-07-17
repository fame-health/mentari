<?php

namespace App\Filament\Resources\RiskAlerts\Pages;

use App\Filament\Resources\RiskAlerts\RiskAlertResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewRiskAlert extends ViewRecord
{
    protected static string $resource = RiskAlertResource::class;

    public function getTitle(): string
    {
        return 'Detail Alert Risiko';
    }

    public function getSubheading(): ?string
    {
        return 'Ringkasan risiko, konteks siswa, hasil screening, dan rekomendasi tindak lanjut.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('markAsRead')
                ->label('Tandai dibaca')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Tandai alert telah dibaca?')
                ->modalDescription('Status alert akan berubah menjadi telah dibaca.')
                ->visible(fn (): bool => auth()->user()?->role === 'admin' && $this->record->dismissed_at === null)
                ->action(function (): void {
                    abort_unless(auth()->user()?->role === 'admin', 403);

                    $this->record->update(['dismissed_at' => now()]);

                    Notification::make()
                        ->title('Alert ditandai telah dibaca')
                        ->success()
                        ->send();
                }),
            Action::make('markAsUnread')
                ->label('Tandai belum dibaca')
                ->icon('heroicon-o-envelope')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Kembalikan status menjadi belum dibaca?')
                ->modalDescription('Alert akan kembali muncul sebagai alert yang belum dibaca.')
                ->visible(fn (): bool => auth()->user()?->role === 'admin' && $this->record->dismissed_at !== null)
                ->action(function (): void {
                    abort_unless(auth()->user()?->role === 'admin', 403);

                    $this->record->update(['dismissed_at' => null]);

                    Notification::make()
                        ->title('Alert dikembalikan menjadi belum dibaca')
                        ->success()
                        ->send();
                }),
            EditAction::make()
                ->label('Ubah alert'),
        ];
    }
}
