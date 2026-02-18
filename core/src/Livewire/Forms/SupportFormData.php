<?php

namespace SaiAshirwadInformatia\Core\Livewire\Forms;


use Illuminate\Support\Facades\Mail;
use Livewire\Form;
use SaiAshirwadInformatia\Core\Models\Support;

class SupportFormData extends Form
{
    public string $name = '';
    public string $email = '';
    public string $mobile = '';
    public string $message = '';
    public ?string $type = null;
    public array $extras = [];
    public ?int $group_id = null;

    public function rules(): array
    {
        $supportType = config('core.enums.support_type');
        return [
            'name' => 'required',
            'email' => 'required|email:rfc,dns',
            'mobile' => 'required|digits:10',
            'message' => 'required|min:10|max:500',
            'type' => 'nullable|in:' . implode(',', array_keys($supportType::toArray())),
            'extras' => 'nullable|array'
        ];
    }

    public function submit(): void
    {
        $data = $this->validate();

        $support = new Support();
        $support->fill($data);
        $support->group_id = $this->group_id;
        $support->save();

        $supportMail = config('core.mails.support_message_received');

        $to = [
            [
                'name' => $support->name,
                'email' => $support->email
            ]
        ];

        $cc = [];
        if ($this->group_id) {
            $to[] = [
                'name' => $support->group->name,
                'email' => $support->group->email
            ];
        } else {
            $cc = [
                [
                    'name' => 'Sai Ashirwad Informatia Support',
                    'email' => 'support@saiashirwad.com'
                ]
            ];
        }

        Mail::to($to)->cc($cc)->send(new $supportMail($support));

        $this->reset();
    }
}
