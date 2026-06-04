<?php

namespace App\Filament\Pages;

use App\Models\Setting;

// 🛠️ PERBAIKAN FINAL: Pisahkan rumah untuk Layout dan Input
use Filament\Schemas\Components\Section; // Layout menggunakan Schemas
use Filament\Forms\Components\TextInput; // Input form tetap menggunakan Forms

use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Actions\Action;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $title = 'Pengaturan Kafe';
    protected static ?string $navigationLabel = 'Pengaturan Kafe';
    protected string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'whatsapp' => Setting::where('key', 'whatsapp')->first()?->value,
            'instagram' => Setting::where('key', 'instagram')->first()?->value,
            'jam_buka' => Setting::where('key', 'jam_buka')->first()?->value,
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make('Informasi Kontak & Sosial Media')
                    ->schema([
                        TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp Kafe')
                            ->placeholder('Contoh: 628123456789')
                            ->required(),
                        TextInput::make('instagram')
                            ->label('Link Instagram Kafe')
                            ->placeholder('Contoh: https://instagram.com/waroenkabahawak')
                            ->required(),
                    ])->columns(2),

                Section::make('Jam Operasional')
                    ->schema([
                        TextInput::make('jam_buka')
                            ->label('Jam Buka - Tutup')
                            ->placeholder('Contoh: Setiap Hari (10.00 - 22.00)')
                            ->required(),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Notification::make()
            ->title('Pengaturan berhasil diperbarui!')
            ->success()
            ->send();
    }
}
