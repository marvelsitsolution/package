<?php

namespace SaiAshirwadInformatia\Core\Livewire\Forms;

use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Form;
use SaiAshirwadInformatia\Core\Events\UserActivationMailSent;
use SaiAshirwadInformatia\Core\Mails\AccountActivatedMail;
use SaiAshirwadInformatia\Core\Mails\AccountActivationMail;
use SaiAshirwadInformatia\Core\Notifications\ActivateAccount;

class UserFormData extends Form
{
    public array $data = [];
    public array $cc = [];

    public array $selected_projects = [];
    public ?int $user_id = null;

    public function setData(User $user): void
    {
        $roleEnumClass = config('core.enums.role');
        $this->data = [
            'name' => $user->name,
            'email' => $user->email,
            'whatsapp_opt_in' => $user->whatsapp_opt_in,
            'role' => $user->role?->value ?? $roleEnumClass::Readonly->value,
            'group_id' => $user->group_id,
        ];
        $this->user_id = $user->id;
        if ($user->id && config('core.modules.projects')) {
            $this->selected_projects = $user->projects->pluck('id')->toArray();
        }
    }

    protected function rules(): array
    {
        return [
            'data.name' => ['required'],
            'data.email' => ['required', 'email', 'unique:users,email,' . $this->user_id],
            'data.password' => ['nullable', 'min:8'],
            'data.password_confirmation' => ['nullable', 'same:data.password'],
            'data.whatsapp_opt_in' => ['nullable', 'boolean'],
            'data.role' => ['required', 'in:' . implode(',', array_keys(config('core.enums.role')::toArray()))],
            'data.group_id' => ['nullable', 'exists:groups,id'],
            'selected_projects' => ['nullable', 'array'],
            'cc' => ['nullable', 'array']
        ];
    }

    public function submit(): User
    {
        $data = $this->validate();
        if ($this->user_id) {
            $user = User::find($this->user_id);
        } else {
            $user = new User();
            $user->password = bcrypt(Str::random(16));
            $user->ott = Str::random(128);
        }
        $user->fill($data['data']);

        if (empty($user->group_id)) {
            $user->group_id = null;
        }

        if (isset($data['data']['password'])) {
            $user->password = $data['data']['password'];
        }
        $user->save();
        if (config('core.modules.projects')) {
            $user->projects()->sync($data['selected_projects']);
        }

        if ($user->wasRecentlyCreated) {
            $accountActivationMail = config('core.mails.account_activation');
            if (!$accountActivationMail) {
                $accountActivationMail = AccountActivationMail::class;
            }
            // Define regex pattern to match common email address formats
            $pattern = '/^([a-zA-Z]+)(?:\.([a-zA-Z]+))?@/';

            $cc = [];
            foreach ($this->cc as $_cc) {
                // Match the pattern with the email address
                $matches = [];
                preg_match($pattern, $_cc, $matches);
                $name = null;
                if (!empty($matches)) {
                    // Extract matched groups
                    $firstName = $matches[1];
                    $lastName = $matches[2] ?? '';

                    if (!empty($lastName)) {
                        // Concatenate first and last name with space in between
                        $name = trim($firstName . ' ' . $lastName);
                    } else {
                        $name = $firstName;
                    }
                }

                $cc[] = [
                    'name' => $name,
                    'email' => $_cc
                ];
            }
            $user->notify(new ActivateAccount($cc, [], $user->ott));
            event(new UserActivationMailSent($user));
        }

        return $user;
    }
}
