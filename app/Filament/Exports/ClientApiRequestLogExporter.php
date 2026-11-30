<?php

namespace App\Filament\Exports;

/**
 * Customer portal "API usage & logs" export: the same as the admin export without the network,
 * location and client fields (IP, country, city, ISP, browser, OS, user agent …), which only
 * admins see.
 */
class ClientApiRequestLogExporter extends ApiRequestLogExporter
{
    public const ADMIN_ONLY = [
        'ip', 'ip_allowed', 'x_forwarded_for', 'host', 'country_code', 'country', 'region', 'city', 'isp', 'asn',
        'browser', 'os', 'device_type', 'client_tool', 'is_bot', 'user_agent', 'referer', 'origin', 'accept_language',
    ];

    public static function getColumns(): array
    {
        return array_values(array_filter(
            parent::getColumns(),
            fn ($column) => ! in_array($column->getName(), self::ADMIN_ONLY, true),
        ));
    }
}
