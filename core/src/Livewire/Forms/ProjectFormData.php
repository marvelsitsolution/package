<?php

namespace SaiAshirwadInformatia\Core\Livewire\Forms;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Form;
use SaiAshirwadInformatia\Core\Models\Feature;
use SaiAshirwadInformatia\Core\Models\Project;

class ProjectFormData extends Form
{
    public array $data = [];
    public ?int $project_id = null;
    public array $settings = [];
    public array $selected_features = [];

    public function setData(Project|\App\Models\Project $project): void
    {
        $this->data = [
            'group_id' => $project->group_id,
            'company_id' => $project->company_id,
            'name' => $project->name,
            'slug' => $project->slug,
            'expires_at' => $project->expires_at ? $project->expires_at->format('Y-m-d H:i:s') : ''
        ];
        $this->settings = [
            'landing_page' => $project->settings['landing_page'] ?? null,
            'form_title' => $project->settings['form_title'] ?? null,
            'seo_title' => $project->settings['seo_title'] ?? null,
            'seo_description' => $project->settings['seo_description'] ?? null,
            'default_reporting' => $project->settings['default_reporting'] ?? null,
            'css' => $project->settings['css'] ?? null,
            'primary_color' => $project->settings['primary_color'] ?? '#000000',
            'secondary_color' => $project->settings['secondary_color'] ?? '#000000',
            'accent_color' => $project->settings['accent_color'] ?? '#000000',
            'background_color' => $project->settings['background_color'] ?? '#ffffff',
            'text_color' => $project->settings['text_color'] ?? '#000000',
            'password' => $project->settings['password'] ?? null,
            'external_domain' => $project->settings['external_domain'] ?? null,
            'token' => $project->settings['token'] ?? Str::uuid()->toString(),
        ];
        if ($project->id) {
            $this->selected_features = $project->features->map(fn(\App\Models\Feature|Feature $feature) => $feature->type->value)->toArray();
        }
        $this->project_id = $project->id;
    }

    protected function rules(): array
    {
        $rules = [
            'data.group_id' => 'required|exists:groups,id',
            'data.company_id' => 'required|exists:companies,id',
            'data.name' => ['required'],
            'data.slug' => [
                'required', Rule::unique('projects', 'slug')
                    ->when($this->data['company_id'], fn($q) => $q->where('company_id', $this->data['company_id']))
                    ->ignore($this->project_id),
            ],
            'data.expires_at' => 'nullable',
            'settings.landing_page' => 'nullable',
            'settings.form_title' => 'nullable',
            'settings.seo_title' => 'nullable',
            'settings.seo_description' => 'nullable',
            'settings.default_reporting' => 'nullable',
            'settings.css' => 'nullable',
            'settings.primary_color' => 'nullable',
            'settings.secondary_color' => 'nullable',
            'settings.accent_color' => 'nullable',
            'settings.background_color' => 'nullable',
            'settings.text_color' => 'nullable',
            'settings.token' => 'nullable',
            'settings.external_domain' => 'nullable',
            'selected_features' => 'nullable|array',
        ];
        $projectClass = config('core.models.project');
        $project = $projectClass::find($this->project_id);
        if ($project && $project->hasFeature(\App\Enums\FeatureType::EmployeeLoginPassword)) {
            $rules['settings.password'] = 'required';
        }

        return $rules;
    }

    public function submit(): Project|\App\Models\Project
    {
        $data = $this->validate();
        $projectClass = config('core.models.project');
        if ($this->project_id) {
            $project = $projectClass::find($this->project_id);
        } else {
            $project = new $projectClass();
        }
        $project->fill($data['data']);
        $project->settings = $data['settings'];

        if (empty($data['data']['expires_at'])) {
            $project->expires_at = null;
        }
        $project->save();

        $project->features()->delete();

        $featureClass = config('core.models.feature');
        foreach ($this->selected_features as $feature) {
            $featureClass::insert([
                'project_id' => $project->id,
                'type' => $feature,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return $project;
    }
}
