<?php

namespace SaiAshirwadInformatia\Core\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Form;
use SaiAshirwadInformatia\Core\Models\Company;

class CompanyFormData extends Form
{
    public array $data = [];
    public ?int $company_id = null;

    public function setData(Company|\App\Models\Company $company): void
    {
        $this->data = [
            'name' => $company->name,
            'domain' => $company->domain,
            'description' => $company->description,
            'industry_id' => $company->industry_id,
        ];
        $this->company_id = $company->id;
    }

    protected function rules(): array
    {
        return [
            'data.name' => ['required'],
            'data.domain' => [
                'required', Rule::unique('companies', 'domain')->ignore($this->company_id)
            ],
            'data.description' => 'nullable',
            'data.industry_id' => 'required|exists:industries,id',
        ];
    }

    public function submit(): Company|\App\Models\Company
    {
        $data = $this->validate();
        $companyClass = config('core.models.company');
        if ($this->company_id) {
            $company = $companyClass::find($this->company_id);
        } else {
            $company = new $companyClass();
        }
        $company->fill($data['data']);
        $company->save();

        return $company;
    }
}
