<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TanggapanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggapans;

    public function __construct($tanggapans)
    {
        $this->tanggapans = $tanggapans;
    }

    public function collection()
    {
        return $this->tanggapans;
    }


    public function headings(): array
    {
        return ['ID', 'Nama Pengadu', 'Petugas', 'Tanggapan', 'Tanggal'];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->pengaduan->nama ??'-',
            $row->petugas->name??'-',
            $row->tanggapan,
            $row->tgl_tanggapan,
        ];
    }
}
