<?php

namespace SaiAshirwadInformatia\Core\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Form;
use SaiAshirwadInformatia\Core\Models\Mime;

class MimeFormData extends Form
{
    public array $data = [];
    public ?int $mime_id = null;

    public function setData(Mime $mime): void
    {
        $this->data = [
            'extension' => $mime->extension,
            'description' => $mime->description,
            'mime' => $mime->mime
        ];
        $this->mime_id = $mime->id;
    }

    protected function rules(): array
    {
        return [
            'data.extension' => 'required',
            'data.description' => 'nullable',
            'data.mime' => 'required'
        ];
    }

    public function submit(): Mime
    {
        $data = $this->validate();
        if ($this->mime_id) {
            $mime = Mime::find($this->mime_id);
        } else {
            $mime = new Mime();
        }
        $mime->fill($data['data']);
        $mime->save();

        return $mime;
    }
}
