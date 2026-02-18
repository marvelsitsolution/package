<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Mime;

use SaiAshirwadInformatia\Core\Livewire\Backstage\FormComponent;
use SaiAshirwadInformatia\Core\Livewire\Forms\MimeFormData;
use SaiAshirwadInformatia\Core\Models\Mime;

class MimeForm extends FormComponent
{
    public MimeFormData $formData;
    public Mime $mime;

    public function mount(): void
    {
        $this->formData->setData($this->mime);
    }

    public function form(): string
    {
        return 'mime.form';
    }

    public function basePath(): string
    {
        return 'core::backstage.';
    }

    public function submit(): void
    {
        $this->formData->submit();

        $this->dispatch('showMessage', 'success', 'Mime Details Saved!');
        $this->redirectRoute('backstage.mime.index');
    }
}
