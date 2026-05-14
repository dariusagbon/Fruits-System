<?php

namespace App\Http\Controllers;

use App\Models\Fruits;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportsController extends Controller
{
    //

    public function index()
    {
        $fruits = Fruits::all();
        $totalQuantity = $fruits->sum('quantity');
        $totalValue = $fruits->sum(function ($fruit) {
            return $fruit->quantity * $fruit->price;
        });
        return view('reports.index', compact('fruits', 'totalQuantity', 'totalValue'));
    }

    public function view($id)
    {
        $fruit = Fruits::findOrFail($id);
        return view('reports.view', compact('fruit'));
    }

    public function export()
    {
        $fruits = Fruits::all();
        $totalQuantity = $fruits->sum('quantity');
        $totalValue = $fruits->sum(function ($fruit) {
            return $fruit->quantity * $fruit->price;
        });

        $data = [
            'title' => 'Fruits Report',
            'fruits' => $fruits,
            'totalQuantity' => $totalQuantity,
            'totalValue' => $totalValue,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'portrait');
        return $pdf->download('fruits-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
