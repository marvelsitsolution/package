<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Groups;

use Livewire\WithFileUploads;
use SaiAshirwadInformatia\Core\Livewire\Backstage\FormComponent;
use SaiAshirwadInformatia\Core\Livewire\Forms\GroupFormData;

class GroupForm extends FormComponent
{
    use WithFileUploads;

    public GroupFormData $formData;
    public $group;
    public $logo;

    public function mount(): void
    {
        $this->formData->setData($this->group);
    }

    protected function rules(): array
    {
        return [
            'logo' => 'nullable|image'
        ];
    }

    public function form(): string
    {
        return 'groups.form';
    }

    public function basePath(): string
    {
        return 'core::backstage.';
    }

    public function submit(): void
    {
        $group = $this->formData->submit();

        if ($this->logo) {
            $media = app()->make(config('core.services.media'))->store($this->logo);
            $group->logo_id = $media->id;
        }
        $group->save();

        $this->dispatch('showMessage', 'success', 'Group Details Saved!');

        $this->redirectRoute('backstage.groups.index');
    }
}
