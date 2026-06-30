<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\FieldReport;
use Illuminate\Http\Request;

class FieldReportController extends Controller
{
    public function index()
    {
        $reports = FieldReport::with(['reporter', 'project', 'verifier'])
            ->orderBy('report_date', 'desc')
            ->paginate(20);
        
        return view('direktur.field-reports.index', compact('reports'));
    }

    public function show(FieldReport $fieldReport)
    {
        $fieldReport->load(['reporter', 'project', 'photos', 'verifier']);
        return view('direktur.field-reports.show', compact('fieldReport'));
    }
}