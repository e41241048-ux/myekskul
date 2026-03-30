<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Support\ActivityLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ActivityLogObserver
{
    public function created(Model $model): void
    {
        $this->log('created', $model);
    }

    public function updated(Model $model): void
    {
        $this->log('updated', $model);
    }

    public function deleted(Model $model): void
    {
        $this->log('deleted', $model);
    }

    private function log(string $action, Model $model): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        if (Auth::id() === null) {
            return;
        }

        if ($model instanceof ActivityLog) {
            return;
        }

        $label = $this->labelFor($model);
        $display = $this->displayFor($model);

        $prefix = match ($action) {
            'created' => 'Tambah',
            'updated' => 'Update',
            'deleted' => 'Hapus',
            default => ucfirst($action),
        };

        $description = $prefix . ' ' . $label;
        if ($display !== null && $display !== '') {
            $description .= ': ' . $display;
        }

        $meta = [
            'table' => $model->getTable(),
        ];

        if ($action === 'updated') {
            $changes = Arr::except($model->getChanges(), ['updated_at', 'created_at']);
            if (empty($changes)) {
                return;
            }
            if (! empty($changes)) {
                $meta['changes'] = $changes;
            }
        }

        ActivityLogger::log($action, $description, $model, $meta);
    }

    private function labelFor(Model $model): string
    {
        $base = class_basename($model);

        // Convert CamelCase to spaced words (SuratMasuk -> Surat Masuk)
        $spaced = preg_replace('/(?<!^)[A-Z]/', ' $0', (string) $base);

        return trim((string) $spaced);
    }

    private function displayFor(Model $model): ?string
    {
        $candidates = [
            'nama',
            'name',
            'judul',
            'title',
            'perihal',
            'keterangan',
            'no_surat',
            'nomor_surat',
            'kode',
            'nis',
        ];

        foreach ($candidates as $attribute) {
            if (! $model->offsetExists($attribute)) {
                continue;
            }

            $value = $model->getAttribute($attribute);

            if (is_string($value)) {
                $value = trim($value);
            }

            if ($value !== null && $value !== '') {
                return is_scalar($value) ? (string) $value : null;
            }
        }

        $key = $model->getKey();

        return $key !== null ? ('#' . $key) : null;
    }
}
