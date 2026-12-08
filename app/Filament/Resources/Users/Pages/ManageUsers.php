<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Support\AdminAccess;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUsers extends ManageRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->using(function (array $data) {
                    $role = $data['role'] ?? array_key_first(AdminAccess::roleOptions());
                    unset($data['role']);
                    $user = User::query()->create($data);
                    $user->syncRoles([$role]);

                    return $user;
                }),
        ];
    }
}
