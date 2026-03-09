<?php

namespace App\Http\Controllers;

use App\Models\TransactionIn;
use App\Models\TransactionOut;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan ini di-import

class ReportController extends Controller
{
    public function index()
    {
        // Ambil data buat ditampilin di web dulu
        $ins = TransactionIn::with(['product', 'user', 'supplier'])->latest()->get();
        $outs = TransactionOut::with(['product', 'user'])->latest()->get();

        return view('reports.index', compact('ins', 'outs'));
    }

    public function downloadPdf()
    {
        $ins = TransactionIn::with(['product', 'supplier'])->get();
        $outs = TransactionOut::with(['product', 'user'])->get();

        // Kita bikin view khusus buat layout kertas PDF
        $pdf = Pdf::loadView('reports.pdf', compact('ins', 'outs'));
        
        // Download filenya dengan nama otomatis
        return $pdf->download('Laporan_Inventaris_'.date('d-m-Y').'.pdf');
    }
}