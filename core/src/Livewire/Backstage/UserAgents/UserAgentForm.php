<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\UserAgents;

use SaiAshirwadInformatia\Core\Livewire\Backstage\FormComponent;
use SaiAshirwadInformatia\Core\Models\UserAgent;

class UserAgentForm extends FormComponent
{

    public UserAgent $userAgent;

    public function form(): string
    {
        return 'user-agents.form';
    }

    public function basePath(): string
    {
        return 'core::backstage.';
    }

    public function submit()
    {
        $this->validate();


        $this->userAgent->save();

        if (method_exists($this, 'dispatch')) {
            $this->dispatch('showMessage', 'success', 'User Agent Details Saved!');
        } else {
            $this->emit('showMessage', 'success', 'User Agent Details Saved!');
        }

        $this->redirectRoute('backstage.user-agents.index');
    }
}
