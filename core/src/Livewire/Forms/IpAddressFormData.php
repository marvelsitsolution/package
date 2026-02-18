<?php

namespace SaiAshirwadInformatia\Core\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Form;
use SaiAshirwadInformatia\Core\Models\IpAddress;

class IpAddressFormData extends Form
{
    public array $data = [];
    public ?int $ip_address_id = null;

    public function setData(IpAddress $ip_address): void
    {
        $this->data = [
            'ip' => $ip_address->ip,
            'latitude' => $ip_address->latitude,
            'longitude' => $ip_address->longitude,
            'postal_code' => $ip_address->postal_code,
            'city' => $ip_address->city,
            'state' => $ip_address->state,
            'region' => $ip_address->region,
            'country' => $ip_address->country,
        ];
        $this->ip_address_id = $ip_address->id;
    }

    protected function rules(): array
    {
        return [
            'data.ip' => 'required',
            'data.latitude' => 'nullable',
            'data.longitude' => 'nullable',
            'data.postal_code' => 'nullable',
            'data.city' => 'nullable',
            'data.state' => 'nullable',
            'data.region' => 'nullable',
            'data.country' => 'nullable',
        ];
    }

    public function submit(): IpAddress
    {
        $data = $this->validate();
        if ($this->ip_address_id) {
            $ip_address = IpAddress::find($this->ip_address_id);
        } else {
            $ip_address = new IpAddress();
        }
        $ip_address->fill($data['data']);
        $ip_address->save();

        return $ip_address;
    }
}
