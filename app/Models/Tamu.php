<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Tamu extends Model
{
    protected $table = 'tamu';

    protected $fillable = [
        'kode', 'nama', 'telepon', 'email', 'instansi', 'tujuan', 'keperluan',
        'foto_path', 'tanda_tangan_path', 'check_in_at', 'check_out_at',
    ];

    protected $casts = [
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
    ];

    public function getStatusAttribute(): string
    {
        return $this->check_out_at ? 'pulang' : 'di_tempat';
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto_path ? Storage::disk('public')->url($this->foto_path) : null;
    }

    public function getTandaTanganUrlAttribute(): ?string
    {
        return $this->tanda_tangan_path ? Storage::disk('public')->url($this->tanda_tangan_path) : null;
    }

    public function getDurasiAttribute(): ?string
    {
        return $this->check_out_at
            ? $this->check_in_at->diffForHumans($this->check_out_at, true)
            : null;
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $kata) {
                $q->where(fn ($w) => $w
                    ->where('nama', 'like', "%{$kata}%")
                    ->orWhere('instansi', 'like', "%{$kata}%")
                    ->orWhere('tujuan', 'like', "%{$kata}%")
                    ->orWhere('kode', 'like', "%{$kata}%"));
            })
            ->when($f['dari'] ?? null, fn ($q, $d) => $q->whereDate('check_in_at', '>=', $d))
            ->when($f['sampai'] ?? null, fn ($q, $d) => $q->whereDate('check_in_at', '<=', $d))
            ->when($f['status'] ?? null, function ($q, $s) {
                $s === 'pulang' ? $q->whereNotNull('check_out_at') : $q->whereNull('check_out_at');
            });
    }
}
