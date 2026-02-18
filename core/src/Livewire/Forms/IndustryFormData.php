<?php

namespace SaiAshirwadInformatia\Core\Livewire\Forms;

use Livewire\Form;
use SaiAshirwadInformatia\Core\Models\Industry;

class IndustryFormData extends Form
{
    public array $data = [];
    public ?int $industry_id = null;

    public function setData(Industry|\App\Models\Industry $industry): void
    {
        $this->data = [
            'name' => $industry->name,
            'description' => $industry->description,
        ];
        $this->industry_id = $industry->id;
    }

    protected function rules(): array
    {
        return [
            'data.name' => ['required'],
            'data.description' => ['required'],
        ];
    }

    public function submit(): Industry|\App\Models\Industry
    {
        $data = $this->validate();
        $industryClass = config('core.models.industry');
        if ($this->industry_id) {
            $industry = $industryClass::find($this->industry_id);
        } else {
            $industry = new $industryClass();
        }
        $industry->fill($data['data']);
        $industry->save();

        return $industry;
    }
}
