<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Industries;

use Livewire\WithFileUploads;
use SaiAshirwadInformatia\Core\Livewire\Backstage\FormComponent;
use SaiAshirwadInformatia\Core\Livewire\Forms\IndustryFormData;
use SaiAshirwadInformatia\Core\Models\Industry;

class IndustryForm extends FormComponent
{
    use WithFileUploads;

    public IndustryFormData $formData;
    public Industry $industry;
    public $image;

    public function mount()
    {
        $this->formData->setData($this->industry);
    }

    protected function rules(): array
    {
        return [
            'image' => 'nullable|image'
        ];
    }

    public function form(): string
    {
        return 'industries.form';
    }

    public function basePath(): string
    {
        return 'core::backstage.';
    }

    public function submit(): void
    {
        $industry = $this->formData->submit();

        if ($this->image) {
            $media = app()->make(config('core.services.media'))->store($this->image);
            $industry->logo_id = $media->id;
        }

        $industry->save();

        $this->dispatch('showMessage', 'success', 'Industry Details Saved!');
        $this->redirectRoute('backstage.industries.index');
    }
}
