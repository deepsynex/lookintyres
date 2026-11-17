<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;

// use App\Providers\Filament\PortalPanelProvider; // client portal switched off (see routes/web.php)

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    // PortalPanelProvider::class, // client portal switched off: "/" goes to the admin login
];
