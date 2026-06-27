<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index()
    {
        return view('backup.index');
    }
    
    public function export()
    {
        $tables = ['kategoris', 'barangs', 'stoks', 'transaksis', 'users', 'permintaan_pembelian'];
        
        $zip = new \ZipArchive();
        $zipName = 'backup_database_' . date('Y-m-d_H-i-s') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipName);
        
        if (!is_dir(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0777, true);
        }
        
        $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        
        foreach ($tables as $table) {
            $data = DB::table($table)->get();
            $csv = $this->arrayToCsv($data->toArray());
            $zip->addFromString($table . '.csv', $csv);
        }
        
        $zip->close();
        
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
    
    private function arrayToCsv($data)
    {
        if (empty($data)) return "Tidak ada data\n";
        
        $firstItem = (array) $data[0];
        $headers = array_keys($firstItem);
        
        $output = fopen('php://temp', 'r+');
        fputcsv($output, $headers);
        
        foreach ($data as $row) {
            fputcsv($output, (array) $row);
        }
        
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        
        return $csv;
    }
}