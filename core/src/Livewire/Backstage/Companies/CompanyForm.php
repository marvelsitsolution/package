<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Companies;

use Illuminate\Validation\Rule;
use Livewire\WithFileUploads;
use SaiAshirwadInformatia\Core\Livewire\Backstage\FormComponent;
use SaiAshirwadInformatia\Core\Livewire\Forms\CompanyFormData;
use SaiAshirwadInformatia\Core\Models\Company;

class CompanyForm extends FormComponent
{
    use WithFileUploads;

    public CompanyFormData $formData;
    public Company $company;
    public $image;

    public array $industries = [];

    public function mount(): void
    {
        $industryModelClass = config('core.models.industry');
        $this->industries = $industryModelClass::pluck('name', 'id')->toArray();
        $this->formData->setData($this->company);
    }

    protected function rules(): array
    {
        return [
            'image' => 'nullable|image'
        ];
    }

    public function form(): string
    {
        return 'companies.form';
    }

    public function basePath(): string
    {
        return 'core::backstage.';
    }

    public function submit()
    {
        $company = $this->formData->submit();

        if ($this->image) {
            $media = app()->make(config('core.services.media'))->store($this->image);
            $company->logo_id = $media->id;
        }

        $company->save();

        $this->dispatch('showMessage', 'success', 'Company Details Saved!');

        $this->redirectRoute('backstage.companies.index');
    }
}
