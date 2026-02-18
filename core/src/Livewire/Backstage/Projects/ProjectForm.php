<?php

namespace SaiAshirwadInformatia\Core\Livewire\Backstage\Projects;

use App\Enums\FeatureType;
use App\Models\Feature;
use Illuminate\Validation\Rule;
use Livewire\WithFileUploads;
use SaiAshirwadInformatia\Core\Livewire\Backstage\FormComponent;
use SaiAshirwadInformatia\Core\Livewire\Forms\ProjectFormData;
use SaiAshirwadInformatia\Core\Models\Project;
use SaiAshirwadInformatia\Core\Rules\Slug;

class ProjectForm extends FormComponent
{
    use WithFileUploads;

    public ProjectFormData $formData;
    public Project|\App\Models\Project $project;

    public $logo, $top_banner, $bottom_banner, $seo_image;
    public bool $disabled = false;
    public array $companies = [];
    public array $groups = [];
    public array $features = [];
    public array $landing_page_types = [];
    public array $default_reporting = [];

    public function mount()
    {
        if (config('core.modules.companies')) {
            $companyModelClass = config('core.models.company');
            $this->companies = $companyModelClass::pluck('name', 'id')->toArray();
        }
        $this->groups = config('core.models.group')::pluck('name', 'id')->toArray();
        $featureTypeClass = config('core.enums.feature_type');
        $this->features = $featureTypeClass::toArray();
        $defaultColumnTypeClass = config('core.enums.reporting_columns');
        $this->default_reporting = $defaultColumnTypeClass::toArray();
        if ($this->project->id) {
            $this->project->refresh();
        }

        $landingPageEnum = config('core.enums.landing_page_type');
        if (class_exists($landingPageEnum)) {
            $this->landing_page_types = $landingPageEnum::toArray();
        }

        $this->formData->setData($this->project);
    }

    protected function rules(): array
    {
        $featureTypesEnum = config('core.enums.feature_type');

        return [
            'logo' => 'nullable|image',
            'top_banner' => 'nullable|image',
            'bottom_banner' => 'nullable|image',
            'seo_image' => 'nullable|image',
            'selected_features' => ['nullable', 'array', Rule::in(array_keys($featureTypesEnum::toArray()))],
        ];
    }

    public function form(): string
    {
        return 'projects.form';
    }

    public function basePath(): string
    {
        return 'core::backstage.';
    }

    public function submit()
    {
        $project = $this->formData->submit();

        $mediaService = app()->make(config('core.services.media'));
        $images = ['logo', 'top_banner', 'bottom_banner'];
        foreach ($images as $image) {
            if ($this->$image) {
                if (isset($project->$image)) {
                    $mediaService->delete($project->$image);
                }
                $media = $mediaService->store($this->$image, project: $project->id, company: $project->company_id);
                $key = $image . '_id';
                $project->$key = $media->id;
            }
        }

        if ($this->seo_image) {
            if (isset($project->settings['seo_image'])) {
                $mediaService->delete($project->settings['seo_image']);
            }
            $media = $mediaService->store($this->seo_image, project: $project->id, company: $project->company_id);
            $project->settings['seo_image'] = $media->id;
        }

        $project->save();

        if ($project->wasRecentlyCreated && !str_ends_with(auth()->user()->email, '@saiashirwad.com')) {
            auth()->user()->projects()->attach([$project->id]);
        }

        $this->dispatch('showMessage', 'success', 'Project Details Saved!');
        $this->redirectRoute('backstage.projects.index');
        $this->project = $project;
    }
}
