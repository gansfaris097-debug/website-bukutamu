<?php

namespace App\Exports;

use App\Models\Tamu;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TamuExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filter = [])
    {
    }

    public function query()
    {
        return Tamu::query()->filter($this->filter)->orderByDesc('check_in_at');
    }

    public function headings(): array
    {
        return ['Kode', 'Nama', 'Telepon', 'Email', 'Instansi', 'Tujuan', 'Keperluan', 'Check-in', 'Check-out', 'Status'];
    }

    public function map($t): array
    {
        return [
            $t->kode, $t->nama, $t->telepon, $t->email, $t->instansi, $t->tujuan, $t->keperluan,
            $t->check_in_at->format('d/m/Y H:i'),
            $t->check_out_at?->format('d/m/Y H:i'),
            $t->status === 'pulang' ? 'Sudah pulang' : 'Masih di tempat',
        ];
    }
}
