<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AdminOrdersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Order::select(
            'id',
            'user_id',
            'total_amount',
            'status',
            'created_at'
        )->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Order ID',
            'User ID',
            'Total Amount',
            'Status',
            'Order Date'
        ];
    }
}
