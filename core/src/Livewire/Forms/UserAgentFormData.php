<?php

namespace SaiAshirwadInformatia\Core\Livewire\Forms;

use Illuminate\Validation\Rule;
use Livewire\Form;
use SaiAshirwadInformatia\Core\Models\UserAgent;

class UserAgentFormData extends Form
{
    public array $data = [];
    public ?int $user_agent_id = null;

    public function setData(UserAgent $user_agent): void
    {
        $this->data = [
            'user_agent' => $user_agent->user_agent,
            'browser' => $user_agent->browser,
            'browser_version' => $user_agent->browser_version,
            'platform' => $user_agent->platform,
            'platform_version' => $user_agent->platform_version,
        ];
        $this->user_agent_id = $user_agent->id;
    }

    protected function rules(): array
    {
        return [
            'data.user_agent' => ['required', Rule::unique('user_agents', 'user_agent')->ignore($this->user_agent_id)],
            'data.browser' => ['required'],
            'data.browser_version' => ['required'],
            'data.platform' => ['required'],
            'data.platform_version' => ['required'],
        ];
    }

    public function submit(): UserAgent
    {
        $data = $this->validate();
        $user_agent = new UserAgent();
        if (!blank($this->user_agent_id)) {
            $user_agent = UserAgent::find($this->user_agent_id);
        }
        $user_agent->fill($data['data']);
        $user_agent->save();

        return $user_agent;
    }
}
