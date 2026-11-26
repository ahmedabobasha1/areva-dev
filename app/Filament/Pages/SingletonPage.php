<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Support\Exceptions\Halt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Concerns\HasActiveLocaleSwitcher;
use Livewire\Attributes\Locked;

/**
 * Base page for editing a singleton model (HasSingleton::current()) with
 * translatable attributes, a locale switcher, media uploads and SEO support.
 *
 * @property-read Schema $form
 */
abstract class SingletonPage extends Page
{
    use HasActiveLocaleSwitcher;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    /**
     * Translatable values of the locales that are not currently being edited.
     *
     * @var array<string, array<string, mixed>>
     */
    #[Locked]
    public array $otherLocaleData = [];

    /**
     * @return class-string<Model>
     */
    abstract protected static function modelClass(): string;

    public function mount(): void
    {
        $this->activeLocale ??= $this->getStoredActiveLocale() ?? $this->getDefaultLocale();

        $this->fillForm();
    }

    public function getRecord(): Model
    {
        /** @var class-string<Model> $model */
        $model = static::modelClass();

        return $model::current();
    }

    /**
     * @return array<int, string>
     */
    public function getTranslatableLocales(): array
    {
        return filament('spatie-translatable')->getDefaultLocales() ?: [app()->getLocale()];
    }

    protected function getDefaultLocale(): string
    {
        return $this->getTranslatableLocales()[0];
    }

    /**
     * @return array<int, string>
     */
    protected function getTranslatableAttributes(): array
    {
        $model = app(static::modelClass());

        return method_exists($model, 'getTranslatableAttributes') ? $model->getTranslatableAttributes() : [];
    }

    protected function fillForm(): void
    {
        $record = $this->getRecord();
        $attributes = $this->getTranslatableAttributes();

        foreach ($this->getTranslatableLocales() as $locale) {
            $translated = [];

            foreach ($attributes as $attribute) {
                $translated[$attribute] = $record->getTranslation($attribute, $locale, useFallbackLocale: false);
            }

            if ($locale !== $this->activeLocale) {
                $this->otherLocaleData[$locale] = $translated;

                continue;
            }

            $this->form->fill([
                ...$record->attributesToArray(),
                ...$translated,
            ]);
        }
    }

    public function updatingActiveLocale(): void
    {
        $this->oldActiveLocale = $this->activeLocale;
    }

    #[Unexposed]
    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->model($this->getRecord())
            ->operation('edit')
            ->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            $record = $this->getRecord();
            $attributes = $this->getTranslatableAttributes();

            $record->fill(Arr::except($data, $attributes));

            foreach (Arr::only($data, $attributes) as $attribute => $value) {
                $this->writeTranslation($record, $attribute, $this->activeLocale, $value);
            }

            foreach ($this->otherLocaleData as $locale => $values) {
                if ($locale === $this->activeLocale) {
                    continue;
                }

                foreach (Arr::only($values, $attributes) as $attribute => $value) {
                    $this->writeTranslation($record, $attribute, $locale, $value);
                }
            }

            $record->save();
        } catch (Halt) {
            return;
        }

        Notification::make()
            ->success()
            ->title(__('filament-panels::resources/pages/edit-record.notifications.saved.title'))
            ->send();
    }

    protected function writeTranslation(Model $record, string $attribute, string $locale, mixed $value): void
    {
        if (blank($value)) {
            $record->forgetTranslation($attribute, $locale);

            return;
        }

        $record->setTranslation($attribute, $locale, $value);
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            LocaleSwitcher::make(),
        ];
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    #[Unexposed]
    public function content(Schema $schema): Schema
    {
        return $schema->components([
            $this->getFormContentComponent(),
        ]);
    }

    #[Unexposed]
    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->sticky()
                    ->key('form-actions'),
            ]);
    }
}
