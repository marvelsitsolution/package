<?php

namespace SaiAshirwadInformatia\Core\Livewire;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Livewire\Component;
use SaiAshirwadInformatia\Core\Livewire\Forms\SupportFormData;
use SaiAshirwadInformatia\Core\Models\Group;
use SaiAshirwadInformatia\Core\Models\Support;

class SupportForm extends Component
{
    public SupportFormData $formData;
    public Support $support;
    public ?Group $group;
    public array $extras = [];
    public array $types = [];

    public function mount()
    {
        $this->support = new Support();
        $supportTypes = config('core.enums.support_type');
        $this->types = $supportTypes::toArray();
        $supportExtras = config('core.enums.support_extras');
        $this->extras = $supportExtras::toArray();
    }

    public function render(): Factory|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\View|View|Application
    {
        return view('core::livewire.support-form');
    }

    public function submit(): void
    {
        $this->formData->submit();

        $this->dispatch('showMessage', 'success', 'Your message was received successfully. We will get back to you soon.');
    }
}
