<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;

class ProductoController extends BaseController
{
    public function index()
    {
        //  Filtros de búsqueda
        $search     = $this->request->getGet('search');
        $categoria  = $this->request->getGet('categoria');
        $precio_min = $this->request->getGet('precio_min');
        $precio_max = $this->request->getGet('precio_max');

        // Construimos consulta
        $builder = $this->db->table('maquillaje');

        if ($search) {
            $builder->like('nombre', $search)
                    ->orLike('descripcion', $search);
        }

        if ($categoria) {
            $builder->where('categoria', $categoria);
        }

        if ($precio_min) {
            $builder->where('precio >=', $precio_min);
        }

        if ($precio_max) {
            $builder->where('precio <=', $precio_max);
        }

        $query = $builder->get();
        $data['productos'] = $query->getResultArray();

        return view('productos/index', $data);
    }

    // Exportar a Excel
    public function exportExcel()
    {
        $productoModel = new ProductoModel();
        $productos = $productoModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Encabezados
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nombre');
        $sheet->setCellValue('C1', 'Categoría');
        $sheet->setCellValue('D1', 'Precio');
        $sheet->setCellValue('E1', 'Stock');
        $sheet->setCellValue('F1', 'Descripción');

        $row = 2;
        foreach ($productos as $producto) {
            $sheet->setCellValue('A' . $row, $producto['id']);
            $sheet->setCellValue('B' . $row, $producto['nombre']);
            $sheet->setCellValue('C' . $row, $producto['categoria']);
            $sheet->setCellValue('D' . $row, $producto['precio']);
            $sheet->setCellValue('E' . $row, $producto['stock']);
            $sheet->setCellValue('F' . $row, $producto['descripcion']);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'productos.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        $writer->save("php://output");
        exit;
    }

    // Exportar a PDF
    public function exportPDF()
    {
        $productoModel = new ProductoModel();
        $productos = $productoModel->findAll();

        $html = "<h2>Lista de Productos</h2>
                 <table border='1' width='100%' cellpadding='5' cellspacing='0'>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>";
        foreach ($productos as $p) {
            $html .= "<tr>
                        <td>{$p['id']}</td>
                        <td>{$p['nombre']}</td>
                        <td>{$p['categoria']}</td>
                        <td>{$p['precio']}</td>
                        <td>{$p['stock']}</td>
                        <td>{$p['descripcion']}</td>
                      </tr>";
        }
        $html .= "</tbody></table>";

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("productos.pdf", ["Attachment" => true]);
    }
}

