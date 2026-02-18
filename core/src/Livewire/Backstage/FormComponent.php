<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Component;

abstract class FormComponent extends Component
{
    use AuthorizesRequests;

    protected $listeners = ['deleteMedia'];

    public function render(): Factory|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\View|View|Application
    {
        return view('core::livewire.backstage.form', [
            'form' => $this->form(),
            'basePath' => $this->basePath()
        ]);
    }

    public function basePath(): string
    {
        return 'backstage.';
    }

    public function deleteMedia($field, $resource): void
    {
        $key = $field . '_id';

        if (isset($this->$resource->$key) && isset($this->$resource->$field)) {
            $path = $this->$resource->$field->path;
            if (Storage::disk('s3')->exists($path)) {
                Storage::disk('s3')->delete($path);
            }
            $this->$resource->$field->delete();
            unset($this->$resource->$field);
            $this->$resource->$key = null;
            $this->$resource->update([$key => null]);

            $this->dispatch('showMessage', 'success', 'Media "' . $field . '" deleted successfully.');
        }
    }

    protected function rules(): array
    {
        return [];
    }

    abstract public function form(): string;

    abstract public function submit();
}
