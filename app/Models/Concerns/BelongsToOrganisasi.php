<?php

namespace App\Models\Concerns;

use App\Models\Scopes\OrganisasiScope;
use App\Support\OrganisasiContext;

trait BelongsToOrganisasi
{
    protected static function bootBelongsToOrganisasi(): void
    {
        static::addGlobalScope(new OrganisasiScope());

        static::creating(function ($model) {
            if (isset($model->organisasi_id) && $model->organisasi_id) {
                return;
            }

            $organisasiId = OrganisasiContext::activeOrganisasiId();
            if ($organisasiId) {
                $model->organisasi_id = $organisasiId;
            }
        });
    }
}
