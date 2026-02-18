<?php

namespace SaiAshirwadInformatia\Core\Services\Facades;

use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Response;
use SaiAshirwadInformatia\Core\Services\WatiService;

/**
 * @method static array prepareParameters(array $parameters)
 * @method static array prepareBulkData(array $parameters)
 * @method static PromiseInterface|Response sendTemplate(string $template_name, string $mobile, array $data = [], string $broadcast_name = 'Sai Ashirwad Informatia')
 * @method static PromiseInterface|Response sendBulkTemplates(string $template_name, array $data, string $broadcast_name = 'Sai Ashirwad Informatia')
 * @method static PromiseInterface|Response addContact(string $mobile, string $name, array $data = [])
 *
 * @mixin WatiService
 */
class Wati extends \Illuminate\Support\Facades\Facade
{
    protected static function getFacadeAccessor()
    {
        return 'wati';
    }
}
