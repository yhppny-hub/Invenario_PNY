<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ProductsExport implements FromQuery, WithHeadings, WithMapping,
    ShouldAutoSize, WithColumnFormatting, WithEvents
{
    protected array $filters;

    public function __construct(array $filters = []) { $this->filters = $filters; }

    public function query()
    {
        $q         = $this->filters['q'] ?? null;
        $category  = $this->filters['category'] ?? null;
        $warehouse = $this->filters['warehouse'] ?? null;
        $sort      = $this->filters['sort'] ?? 'date_products';
        $dir       = strtolower($this->filters['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['date_products','code','description','stock','categories','warehouse'];
        if (!in_array($sort, $allowedSorts, true)) $sort = 'date_products';

        return Product::query()
            ->when($q, fn($qb) => $qb->where(fn($w) =>
                $w->where('code','like',"%{$q}%")
                  ->orWhere('description','like',"%{$q}%")))
            ->when($category,  fn($qb) => $qb->where('categories', $category))
            ->when($warehouse, fn($qb) => $qb->where('warehouse',  $warehouse))
            ->orderBy($sort, $dir)
            ->select('id','code','description','stock','extent','categories','warehouse','date_products','created_at');
    }

    public function headings(): array
    {
        return ['ID','Código','Descripción','Stock','Unidad','Categoría','Almacén','Fecha (Acta)','Creado'];
    }

    public function map($p): array
    {
        return [
            $p->id,
            $p->code,
            $p->description,
            $p->stock,
            $p->extent,
            $p->categories,
            $p->warehouse,
            optional($p->date_products)->format('Y-m-d') ?? $p->date_products,
            optional($p->created_at)->format('Y-m-d H:i'),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_NUMBER, // ID
            'B' => NumberFormat::FORMAT_NUMBER, // Código
            'D' => NumberFormat::FORMAT_NUMBER, // Stock
            'H' => NumberFormat::FORMAT_DATE_YYYYMMDD2, // Fecha (Acta)
            'I' => NumberFormat::FORMAT_DATE_DATETIME,  // Creado
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Rango usado
                $lastCol = $sheet->getHighestColumn();     // ej: 'I'
                $lastRow = $sheet->getHighestRow();        // incluye encabezado

                // 1) Congelar encabezado
                $sheet->freezePane('A2');

                // 2) AutoFilter para TODAS las columnas con datos
                $sheet->setAutoFilter("A1:{$lastCol}{$lastRow}");

                // 3) Estilo de encabezado
                $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F81BD']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'borders' => ['bottom' => ['style' => Border::BORDER_THIN, 'color' => ['rgb' => 'DDDDDD']]],
                ]);

                // 4) Ajustes suaves de cuerpo (líneas finas + alineaciones)
                if ($lastRow > 1) {
                    $sheet->getStyle("A2:{$lastCol}{$lastRow}")->applyFromArray([
                        'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                        'borders' => ['allBorders' => ['style' => Border::BORDER_HAIR, 'color' => ['rgb' => 'EEEEEE']]],
                    ]);
                }

                // 5) Descripción con wrap text (mejor lectura)
                $sheet->getStyle('C:C')->getAlignment()->setWrapText(true);
                // Altura de fila por defecto un poco mayor
                $sheet->getDefaultRowDimension()->setRowHeight(18);
            },
        ];
    }
}
