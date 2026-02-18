<?php

namespace SaiAshirwadInformatia\Core\Services;

use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use SaiAshirwadInformatia\Core\Models\Group;

class WatiService
{
    protected ?Group $group = null;

    private function prepareHttp(): \Illuminate\Http\Client\PendingRequest
    {
        $baseUrl = str(config('core.wati_endpoint'))->finish('/') . config('core.wati_tenant_id');
        $token = config('core.wati_token');

        if ($this->group && !empty($this->group->wati['endpoint'])) {
            $baseUrl = str($this->group->wati['endpoint'])->finish('/') . $this->group->wati['tenant_id'];
            $token = $this->group->wati['token'];
            $this->group = null;
        }
        return Http::baseUrl($baseUrl)
            ->withToken($token);
    }

    public function group(Group $group): self
    {
        $this->group = $group;
        return $this;
    }

    public function prepareParameters(array $parameters): array
    {
        return collect($parameters)->map(fn($value, $name) => ['name' => $name, 'value' => $value])
            ->values()
            ->toArray();
    }

    public function prepareBulkData(array $parameters): array
    {
        return collect($parameters)->map(fn($data, $whatsAppNumber) => [
            'whatsappNumber' => strlen($whatsAppNumber) === 10 ? '91' . $whatsAppNumber : $whatsAppNumber,
            'customParams' => $this->prepareParameters($data)
        ])->values()->toArray();
    }

    public function sendTemplate(string $template_name, string $mobile, array $data = [], string $broadcast_name = 'Sai Ashirwad Informatia'): PromiseInterface|Response
    {
        if (strlen($mobile) === 10) {
            $mobile = '91' . $mobile;
        }

        return $this->prepareHttp()->post('/api/v1/sendTemplateMessage?whatsappNumber=' . $mobile, [
            'template_name' => $template_name,
            'broadcast_name' => $broadcast_name,
            'parameters' => $this->prepareParameters($data)
        ]);
    }

    public function sendBulkTemplates(string $template_name, array $data, string $broadcast_name = 'Sai Ashirwad Informatia'): PromiseInterface|Response
    {
        return $this->prepareHttp()->post('/api/v1/sendBulkTemplateMessages', [
            'template_name' => $template_name,
            'broadcast_name' => $broadcast_name,
            'receivers' => $this->prepareBulkData($data)
        ]);
    }

    public function addContact(string $mobile, string $name, array $data = []): PromiseInterface|Response
    {
        return $this->prepareHttp()->post('/api/v1/addContact/' . $mobile, [
            'name' => $name,
            'customParams' => $data
        ]);
    }

}
