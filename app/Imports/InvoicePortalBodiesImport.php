<?php

namespace App\Imports;

use App\Models\General\InvoicePortal;
use App\Models\General\ProductPortal;
use App\Models\InvoiceBody;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class InvoicePortalBodiesImport implements ToCollection, WithBatchInserts, WithChunkReading, SkipsEmptyRows, WithHeadingRow, ShouldQueue
{
    use Importable;


    private InvoicePortal $invoicePortal;

    public function __construct(InvoicePortal $invoicePortal)
    {

        $this->invoicePortal = $invoicePortal;
    }

    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {

        foreach ($rows as $row) {
            $product = ProductPortal::withCode($row['kd_kala'])->firstOrFail();
            InvoiceBody::create([
                'invoice_portal_id' => $this->invoicePortal->id,
                'product_portal_id' => $product->id,
                'Am' => number_format(trim_price(to_english_numbers($row['taadad']) ?? '0'), 3, '.', ''),
                'Fee' => number_format(trim_price(to_english_numbers($row['mblgh_oahd']) ?? '0'), 3, '.', ''),
                'Vra' => number_format(trim_price(to_english_numbers($row['nrkh_malyat_br_arzsh_afzodh']) ?? '0'), 3, '.', ''),
                'Dis' => number_format(trim_price(to_english_numbers($row['mblgh_tkhfyf']) ?? '0'), 3, '.', ''),

                'Sstt' => $product->Sstt,
                'Sstid' => $product->Sstid,
                'Mu' => $product->Mu,
            ]);
        }


    }


    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
