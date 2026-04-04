<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use UnitEnum;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?int $navigationSort = 61;
    protected static string | UnitEnum | null $navigationGroup = 'Pengaturan';
    protected static string | BackedEnum | null $navigationIcon = Heroicon::Cog6Tooth;
    protected string $view = 'filament.pages.settings';

    protected static ?string $modelLabel = 'Umum';
    protected static ?string $pluralModelLabel = 'Umum';

    protected static ?string $navigationLabel = 'Umum';
    protected static ?string $title = 'Pengaturan Umum';

    public array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::all()->keyBy('key');
        $this->form->fill(
            $settings->mapWithKeys(fn ($s) => [$s->key => $s->value])->toArray()
        );
    }

    public function form(Schema $form): Schema
    {
        $groups = SiteSetting::query()
            ->select(['id', 'key', 'type', 'group', 'label', 'sort_order'])
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group')
            ->map(function ($items, $group) {
                return Section::make(Str::title($group))
                    ->schema(
                        $items->map(function ($item) {
                            return $this->resolveField($item)->inlineLabel();
                        })->toArray()
                    )
                    ->compact()
                    ->collapsible();
            })
            ->values()
            ->toArray();

        return $form->schema($groups)->statePath('data');
    }

    protected function resolveField($item)
    {
        return match($item->type) {
            'image'    => FileUpload::make($item->key)->label($item->label)->imageEditor(),
            'boolean'  => Toggle::make($item->key)->label($item->label),
            'textarea' => Textarea::make($item->key)->label($item->label),
            default    => TextInput::make($item->key)->label($item->label),
        };
    }

    public function save(): void
    {
        $state = $this->form->getState();
        foreach ($state as $key => $value) {
            SiteSetting::where('key', $key)->update(['value' => $value]);
        }
        Notification::make()->title('Tersimpan')->success()->send();
    }
}