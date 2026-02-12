<?php
namespace App\Exports;

use App\Models\OrderModel;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class OrderExport implements FromView
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('admin.orders.export', [
            'orders' => $this->data
        ]);
    }
}
