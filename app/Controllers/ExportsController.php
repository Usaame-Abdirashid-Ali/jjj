<?php

namespace App\Controllers;

use App\Models\SettingModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportsController extends BaseController
{
    // ---------------- PDF: Sales report ----------------
    public function salesPdf()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $settings = (new SettingModel())->getSettingsCached();

        $from = (string)($this->request->getGet('from') ?? date('Y-m-d', strtotime('-6 days')));
        $to   = (string)($this->request->getGet('to')   ?? date('Y-m-d'));
        $fromDT = $from . ' 00:00:00';
        $toDT   = $to   . ' 23:59:59';

        $db = db_connect();

        $rows = $db->table('sales s')
            ->select('s.id, s.total, s.payment_method, s.status, s.created_at, u.name as cashier')
            ->join('users u', 'u.id = s.user_id', 'left')
            ->where('s.created_at >=', $fromDT)
            ->where('s.created_at <=', $toDT)
            ->orderBy('s.created_at', 'DESC')
            ->get()->getResultArray();

        $summary = $db->table('sales')
            ->selectCount('id', 'orders')
            ->selectSum('total', 'revenue')
            ->where('created_at >=', $fromDT)
            ->where('created_at <=', $toDT)
            ->get()->getRowArray();

        $html = view('exports/sales_pdf', [
            'settings' => $settings,
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'orders' => (int)($summary['orders'] ?? 0),
            'revenue' => (float)($summary['revenue'] ?? 0),
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = "sales_report_{$from}_to_{$to}.pdf";
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->setBody($dompdf->output());
    }

    // ---------------- PDF: Low stock report ----------------
    public function lowStockPdf()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $settings = (new SettingModel())->getSettingsCached();
        $threshold = (int)($settings['low_stock_threshold'] ?? 5);

        $db = db_connect();

        $rows = $db->table('products p')
            ->select('p.id, p.name, p.sku, p.stock_qty, p.price, c.name as category_name')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.deleted_at', null)
            ->where('p.status', 'ACTIVE')
            ->where('p.stock_qty <', $threshold)
            ->orderBy('p.stock_qty', 'ASC')
            ->get()->getResultArray();

        $html = view('exports/low_stock_pdf', [
            'settings' => $settings,
            'threshold' => $threshold,
            'rows' => $rows,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = "low_stock_report_" . date('Y-m-d') . ".pdf";
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->setBody($dompdf->output());
    }

    // ---------------- EXCEL: Sales report ----------------
    public function salesExcel()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $settings = (new SettingModel())->getSettingsCached();

        $from = (string)($this->request->getGet('from') ?? date('Y-m-d', strtotime('-6 days')));
        $to   = (string)($this->request->getGet('to')   ?? date('Y-m-d'));
        $fromDT = $from . ' 00:00:00';
        $toDT   = $to   . ' 23:59:59';

        $db = db_connect();
        $rows = $db->table('sales s')
            ->select('s.id, u.name as cashier, s.total, s.payment_method, s.status, s.created_at')
            ->join('users u', 'u.id = s.user_id', 'left')
            ->where('s.created_at >=', $fromDT)
            ->where('s.created_at <=', $toDT)
            ->orderBy('s.created_at', 'DESC')
            ->get()->getResultArray();

        $sheet = new Spreadsheet();
        $ws = $sheet->getActiveSheet();
        $ws->setTitle('Sales');

        $ws->fromArray(
            ['Sale ID','Cashier','Total ('.$settings['currency'].')','Payment','Status','Created At'],
            null,
            'A1'
        );

        $r = 2;
        foreach ($rows as $row) {
            $ws->fromArray([
                (int)$row['id'],
                (string)($row['cashier'] ?? '-'),
                (float)$row['total'],
                (string)$row['payment_method'],
                (string)$row['status'],
                (string)$row['created_at'],
            ], null, 'A'.$r);
            $r++;
        }

        $writer = new Xlsx($sheet);

        $filename = "sales_report_{$from}_to_{$to}.xlsx";
        return $this->downloadExcel($writer, $filename);
    }

    // ---------------- EXCEL: Products list ----------------
    public function productsExcel()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $settings = (new SettingModel())->getSettingsCached();

        $db = db_connect();
        $rows = $db->table('products p')
            ->select('p.id, p.name, p.sku, p.barcode, c.name as category, p.price, p.stock_qty, p.status')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.deleted_at', null)
            ->orderBy('p.id', 'DESC')
            ->get()->getResultArray();

        $sheet = new Spreadsheet();
        $ws = $sheet->getActiveSheet();
        $ws->setTitle('Products');

        $ws->fromArray(
            ['ID','Name','SKU','Barcode','Category','Price ('.$settings['currency'].')','Stock','Status'],
            null,
            'A1'
        );

        $r = 2;
        foreach ($rows as $row) {
            $ws->fromArray([
                (int)$row['id'],
                (string)$row['name'],
                (string)$row['sku'],
                (string)($row['barcode'] ?? ''),
                (string)($row['category'] ?? '-'),
                (float)$row['price'],
                (int)$row['stock_qty'],
                (string)$row['status'],
            ], null, 'A'.$r);
            $r++;
        }

        $writer = new Xlsx($sheet);

        $filename = "products_" . date('Y-m-d') . ".xlsx";
        return $this->downloadExcel($writer, $filename);
    }

    // ---------------- EXCEL: Low stock list ----------------
    public function lowStockExcel()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $settings = (new SettingModel())->getSettingsCached();
        $threshold = (int)($settings['low_stock_threshold'] ?? 5);

        $db = db_connect();
        $rows = $db->table('products p')
            ->select('p.id, p.name, p.sku, c.name as category, p.stock_qty, p.price')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.deleted_at', null)
            ->where('p.status', 'ACTIVE')
            ->where('p.stock_qty <', $threshold)
            ->orderBy('p.stock_qty', 'ASC')
            ->get()->getResultArray();

        $sheet = new Spreadsheet();
        $ws = $sheet->getActiveSheet();
        $ws->setTitle('Low Stock');

        $ws->fromArray(
            ['ID','Name','SKU','Category','Stock Qty','Price ('.$settings['currency'].')','Threshold'],
            null,
            'A1'
        );

        $r = 2;
        foreach ($rows as $row) {
            $ws->fromArray([
                (int)$row['id'],
                (string)$row['name'],
                (string)$row['sku'],
                (string)($row['category'] ?? '-'),
                (int)$row['stock_qty'],
                (float)$row['price'],
                $threshold,
            ], null, 'A'.$r);
            $r++;
        }

        $writer = new Xlsx($sheet);

        $filename = "low_stock_" . date('Y-m-d') . ".xlsx";
        return $this->downloadExcel($writer, $filename);
    }

    // ---------------- helper: stream excel ----------------
    private function downloadExcel(Xlsx $writer, string $filename)
    {
        // write to temp
        $tmp = tempnam(sys_get_temp_dir(), 'xlsx_');
        $writer->save($tmp);

        $data = file_get_contents($tmp);
        @unlink($tmp);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->setBody($data);
    }
}
