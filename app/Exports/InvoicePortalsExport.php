<?php

namespace App\Exports;



use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class InvoicePortalsExport implements FromView, WithEvents,ShouldAutoSize,WithColumnWidths
{
    use Exportable;

    public function __construct($invoicePortals)
    {
        $this->invoicePortals = $invoicePortals;
    }

    public function collection()
    {
        return $this->invoicePortals;
    }

    public function view(): View
    {
         $invoicePortals = $this->invoicePortals;

        return view('excel_exports.invoicePortals',
            compact(
                'invoicePortals'
            )
        );
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getDelegate()->setRightToLeft(true);
            },
        ];
    }

    public function columnWidths():array
    {
        return [
            'A' => 20,
            'B' => 30,
            'C' => 30,
            'D' => 30,
            'E' => 30,
            'F' => 30,
            'G' => 30,
            'H' => 40,
            'I' => 40,
            'J' => 40,
            'K' => 50,
        ];
    }
}
