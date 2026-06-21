<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromQuery, WithHeadings, WithMapping
{
    protected $query;

    // Menerima query yang sudah difilter dari Controller
    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    // Menentukan Judul Kolom di Excel
    public function headings(): array
    {
        return [
            'Tanggal',
            'Waktu',
            'No. Invoice',
            'Nama Kasir',
            'Total Item (Pcs)',
            'Total Nominal (Rp)'
        ];
    }

    // Memetakan isi data per baris
    public function map($row): array
    {
        return [
            $row->created_at->format('d/m/Y'),
            $row->created_at->format('H:i'),
            $row->invoice,
            strtoupper($row->user->name),
            $row->details->sum('qty'),
            'Rp ' . number_format($row->total_harga, 0, ',', '.')
        ];
    }
}