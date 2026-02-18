<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Users;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\WithFileUploads;
use SaiAshirwadInformatia\Core\Events\UserActivationMailSent;
use SaiAshirwadInformatia\Core\Livewire\Backstage\FormComponent;
use SaiAshirwadInformatia\Core\Livewire\Forms\UserFormData;
use SaiAshirwadInformatia\Core\Models\Group;
use SaiAshirwadInformatia\Core\Notifications\ActivateAccount;

class UserForm extends FormComponent
{
    use WithFileUploads;

    public UserFormData $formData;
    public User $user;
    public $image;
    public array $projects = [];
    public array $roles = [];
    public array $groups = [];


    public function mount()
    {
        if (config('core.modules.projects')) {
            $projectModelClass = config('core.models.project');
            $query = $projectModelClass::query();
            if (config('core.modules.companies')) {
                $query->with('company:id,name');
            }

            $query->get()->each(function ($project) {
                $name = $project->name;
                if (config('core.modules.companies')) {
                    $name .= ' (' . $project->company->name . ')';
                }
                $this->projects[$project->id] = $name;
            });

            $this->groups = Group::query()->pluck('name', 'id')->toArray();
        }
        $roleEnumClass = config('core.enums.role');
        $this->roles = $roleEnumClass::toArray();
        $this->formData->setData($this->user);
    }

    protected function rules(): array
    {
        return [
            'image' => 'nullable|image'
        ];
    }

    public function form(): string
    {
        return 'users.form';
    }

    public function basePath(): string
    {
        return 'core::backstage.';
    }

    public function submit(): void
    {
        $this->formData->submit();

        $this->dispatch('showMessage', 'success', 'User Details Saved!');

        $this->redirectRoute('backstage.users.index');
    }
}
