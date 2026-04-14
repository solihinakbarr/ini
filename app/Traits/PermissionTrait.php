<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait PermissionTrait
{
    protected function checkPermission($permission)
    {
        if (!Auth::user()->can($permission)) {
            abort(403, 'Tidak memiliki akses ke: ' . $permission);
        }
    }
}
