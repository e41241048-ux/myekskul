<?php

namespace App\Models\Scopes;

use App\Support\OrganisasiContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class OrganisasiScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $organisasiId = OrganisasiContext::activeOrganisasiId();

        if ($organisasiId) {
            $from = $builder->getQuery()->from;
            $table = null;
            if (is_string($from) && $from !== '') {
                $from = trim($from);

                // Handle optional table alias: "table as t" or "table t" => use alias (t)
                $parts = preg_split('/\s+as\s+|\s+/i', $from);
                $last = is_array($parts) ? end($parts) : null;
                $table = is_string($last) && $last !== '' ? $last : $from;
            }

            $builder->where(($table ? ($table . '.') : '') . 'organisasi_id', $organisasiId);
        }
    }
}
