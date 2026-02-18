<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Users;

use App\Models\User;
use Livewire\Component;
use SaiAshirwadInformatia\Core\Notifications\ActivateAccount;

class UserInvite extends Component
{
    public User $user;
    public array $ccs = [];
    public array $bccs = [];

    protected array $rules = [
        'ccs.*' => 'nullable|email',
        'bccs.*' => 'nullable|email'
    ];

    protected array $messages = [
        'ccs.*' => 'Please enter valid email address',
        'bccs.*' => 'Please enter valid email address',
    ];

    public function render()
    {
        return view('core::livewire.backstage.user-invite');
    }

    public function submit()
    {
        $this->validate();
        $ccs = [];
        $bccs = [];
        foreach ($this->ccs as $cc) {
            $ccs[] = ['email' => $cc];
        }
        foreach ($this->bccs as $bcc) {
            $bccs[] = ['email' => $bcc];
        }

        $userActivationMail = config('core.mails.user_welcome');
        $this->user->notify(new ActivateAccount($ccs, $bccs, $this->user->ott));

        $this->ccs = [];
        $this->bccs = [];

        $this->dispatch('invited_' . $this->user->id, $this->user->id);
        $this->dispatch('showMessage', 'success', 'User Invited!');
    }
}
