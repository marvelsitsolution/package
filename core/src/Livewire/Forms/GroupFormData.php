<?php

namespace SaiAshirwadInformatia\Core\Livewire\Forms;

use Livewire\Form;
use SaiAshirwadInformatia\Core\Models\Group;

class GroupFormData extends Form
{
    public array $data = [];
    public array $support = [];
    public array $wati = [];
    public ?int $group_id = null;

    public function setData(Group|\App\Models\Group $group): void
    {
        $this->data = [
            'name' => $group->name,
            'start_date' => $group->start_date,
        ];
        $this->support = [
            'name' => $group->support['name'] ?? '',
            'email' => $group->support['email'] ?? '',
            'mobile' => $group->support['mobile'] ?? '',
            'types' => $group->support['types'] ?? [],
        ];
        $this->wati = [
            'endpoint' => $group->wati['endpoint'] ?? '',
            'tenant_id' => $group->wati['tenant_id'] ?? '',
            'token' => $group->wati['token'] ?? '',
            'activate_account_template' => $group->wati['activate_account_template'] ?? '',
            'account_activation_complete_template' => $group->wati['account_activation_complete_template'] ?? '',
            'daily_report_template' => $group->wati['daily_report_template'] ?? '',
            'weekly_report_template' => $group->wati['weekly_report_template'] ?? '',
        ];
        $this->group_id = $group->id;
    }

    protected function rules(): array
    {
        return [
            'data.name' => ['required'],
            'data.start_date' => 'nullable|date:Y-m-d',
            'support.name' => 'nullable|min:3',
            'support.email' => 'nullable|email',
            'support.mobile' => 'nullable|min_digits:10|max_digits:10',
            'support.types' => 'nullable|array',
            'wati.endpoint' => 'nullable|url',
            'wati.tenant_id' => 'nullable',
            'wati.token' => 'nullable',
            'wati.activate_account_template' => 'nullable',
            'wati.account_activation_complete_template' => 'nullable',
            'wati.daily_report_template' => 'nullable',
            'wati.weekly_report_template' => 'nullable',
        ];
    }

    public function submit(): Group
    {
        $data = $this->validate();
        if ($this->group_id) {
            $group = Group::find($this->group_id);
        } else {
            $group = new Group();
        }
        $group->fill($data['data']);
        $group->support = $data['support'];
        $group->wati = $data['wati'];
        $group->save();

        return $group;
    }
}
