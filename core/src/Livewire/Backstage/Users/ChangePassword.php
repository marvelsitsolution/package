<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Users;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ChangePassword extends Component
{
    public bool $livewire_v3 = false;
    public User $user;
    public string $new_password = '';

    protected array $rules = [
        'new_password' => 'required',
    ];

    public function mount()
    {
        if (method_exists($this, 'dispatch')) {
            $this->livewire_v3 = true;
        }
    }

    public function render()
    {
        return view('core::livewire.backstage.change-password');
    }

    public function submit(): void
    {
        $this->validate();

        if (empty($this->new_password)) {
            $this->addError('new_password', 'Password cannot be empty!');
            return;
        }
        $this->user->password = bcrypt($this->new_password);
        $this->user->save();

        $passwordChangedMail = config('core.mails.password_changed');
        Mail::to($this->user)->send(new $passwordChangedMail($this->user));

        if (method_exists($this, 'dispatch')) {
            $this->dispatch('passwordChanged_' . $this->user->id, $this->user->id);
            $this->dispatch('showMessage', 'success', 'User Password Updated!');
        } else {
            $this->emit('passwordChanged_' . $this->user->id, $this->user->id);
            $this->emit('showMessage', 'success', 'User Password Updated!');
        }
    }

    public function autoGenerate(): void
    {
        $length = 10;
        $numLength = intdiv($length, 2);
        $letterLength = $length - $numLength;

        $numbers = '0123456789';
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

        $randomNumbers = substr(str_shuffle(str_repeat($numbers, $numLength)), 0, $numLength);
        $randomLetters = substr(str_shuffle(str_repeat($letters, $letterLength)), 0, $letterLength);


        $this->new_password = str_shuffle($randomNumbers . $randomLetters);
    }
}
