<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class Settings extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.pages.settings';
    protected static ?string $navigationGroup = 'System';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = DB::table('settings')->pluck('setting_value', 'setting_key')->toArray();
        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('General')
                            ->schema([
                                Forms\Components\Select::make('currency')
                                    ->options(['USD' => 'USD', 'EUR' => 'EUR', 'GBP' => 'GBP', 'INR' => 'INR'])
                                    ->default('USD'),
                                Forms\Components\Select::make('date_format')
                                    ->options(['Y-m-d' => 'YYYY-MM-DD', 'd/m/Y' => 'DD/MM/YYYY', 'm/d/Y' => 'MM/DD/YYYY'])
                                    ->default('Y-m-d'),
                                Forms\Components\Select::make('timezone')
                                    ->options([
                                        'UTC' => 'UTC',
                                        'America/New_York' => 'America/New York',
                                        'America/Los_Angeles' => 'America/Los Angeles',
                                        'Europe/London' => 'Europe/London',
                                        'Asia/Kolkata' => 'Asia/Kolkata',
                                    ])
                                    ->searchable()
                                    ->default('UTC'),
                            ]),
                        Forms\Components\Tabs\Tab::make('Tracking Codes')
                            ->schema([
                                Forms\Components\Textarea::make('google_analytics')
                                    ->label('Google Analytics Code')
                                    ->rows(3),
                                Forms\Components\Textarea::make('google_search_console')
                                    ->label('Google Search Console Verification')
                                    ->rows(2),
                                Forms\Components\Textarea::make('facebook_pixel')
                                    ->label('Facebook Pixel Code')
                                    ->rows(3),
                                Forms\Components\Textarea::make('retargeting_code')
                                    ->label('Retargeting Code')
                                    ->rows(3),
                            ]),
                        Forms\Components\Tabs\Tab::make('Conversion Tracking')
                            ->schema([
                                Forms\Components\Textarea::make('google_conversion_code')
                                    ->label('Google Conversion Code (Thank You Page)')
                                    ->rows(3),
                                Forms\Components\Textarea::make('facebook_conversion_code')
                                    ->label('Facebook Conversion Code (Thank You Page)')
                                    ->rows(3),
                            ]),
                        Forms\Components\Tabs\Tab::make('Social Media')
                            ->schema([
                                Forms\Components\TextInput::make('facebook_url')->url(),
                                Forms\Components\TextInput::make('twitter_url')->url(),
                                Forms\Components\TextInput::make('linkedin_url')->url(),
                                Forms\Components\TextInput::make('instagram_url')->url(),
                                Forms\Components\TextInput::make('youtube_url')->url(),
                            ]),
                        Forms\Components\Tabs\Tab::make('Contact Details')
                            ->schema([
                                Forms\Components\TextInput::make('contact_email')->email(),
                                Forms\Components\TextInput::make('contact_phone'),
                                Forms\Components\Textarea::make('contact_address')->rows(3),
                            ]),
                        Forms\Components\Tabs\Tab::make('Branding')
                            ->schema([
                                Forms\Components\FileUpload::make('header_logo')
                                    ->image()
                                    ->directory('logos'),
                                Forms\Components\FileUpload::make('footer_logo')
                                    ->image()
                                    ->directory('logos'),
                            ]),
                    ])
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['setting_key' => $key],
                ['setting_value' => $value, 'updated_at' => now()]
            );
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
