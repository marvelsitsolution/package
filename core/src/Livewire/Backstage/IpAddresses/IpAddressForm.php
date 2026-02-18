<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\IpAddresses;

use SaiAshirwadInformatia\Core\Livewire\Backstage\FormComponent;
use SaiAshirwadInformatia\Core\Livewire\Forms\IpAddressFormData;
use SaiAshirwadInformatia\Core\Models\IpAddress;

class IpAddressForm extends FormComponent
{

    public IpAddressFormData $formData;
    public IpAddress $ip_address;

    public function mount(): void
    {
        $this->formData->setData($this->ip_address);
    }

    public function form(): string
    {
        return 'ip-addresses.form';
    }

    public function basePath(): string
    {
        return 'core::backstage.';
    }

    public function submit()
    {
        $ip_address = $this->formData->submit();

        $this->dispatch('showMessage', 'success', 'Ip Address Details Saved!');
        $this->redirectRoute('backstage.inp-addresses.index');
    }
}
