<?php

namespace App\Exports;

use App\Models\Grant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GrantsExport implements FromCollection, WithHeadings
{
    // Excelga ma'lumotlarni olish
    public function collection()
    {
        return Grant::select('name', 'email', 'grant_type')->get();
    }

    // Header sarlavhalari
    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Grant Type',
        ];
    }
}
