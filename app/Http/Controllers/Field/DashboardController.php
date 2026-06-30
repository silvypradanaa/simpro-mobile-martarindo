<?php

namespace App\Http\Controllers\Field;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\FieldReport;
use App\Models\FundRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Assigned projects
        $assignedProjects = $user->projects()
            ->where('status', '!=', 'closed')
            ->with('creator')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Field reports statistics
        $totalReports = FieldReport::where('reported_by', $user->id)->count();
        $verifiedReports = FieldReport::where('reported_by', $user->id)
            ->whereNotNull('verified_by')
            ->count();
        $pendingReports = FieldReport::where('reported_by', $user->id)
            ->whereNull('verified_by')
            ->count();
        
        // Recent field reports
        $recentReports = FieldReport::where('reported_by', $user->id)
            ->with(['project', 'verifier'])
            ->orderBy('report_date', 'desc')
            ->take(5)
            ->get();
        
        // 👇 TAMBAHKAN INI - Fund Requests Statistics
        $fundRequestStats = [
            'total' => FundRequest::where('requested_by', $user->id)->count(),
            'pending' => FundRequest::where('requested_by', $user->id)->where('status', 'pending')->count(),
            'approved' => FundRequest::where('requested_by', $user->id)->where('status', 'approved')->count(),
            'rejected' => FundRequest::where('requested_by', $user->id)->where('status', 'rejected')->count(),
            'total_amount_approved' => FundRequest::where('requested_by', $user->id)
                ->where('status', 'approved')
                ->sum('amount'),
        ];
        
        // 👇 TAMBAHKAN INI - Recent Fund Requests (last 5)
        $recentFundRequests = FundRequest::where('requested_by', $user->id)
            ->with(['project', 'category'])
            ->orderBy('request_date', 'desc')
            ->take(5)
            ->get();
        
        // 👇 TAMBAHKAN INI - New Approved Requests (last 7 days, not viewed)
        $newApprovedCount = FundRequest::where('requested_by', $user->id)
            ->where('status', 'approved')
            ->where('approved_at', '>=', now()->subDays(7))
            ->count();
        
        return view('field.dashboard', compact(
            'assignedProjects',
            'totalReports',
            'verifiedReports',
            'pendingReports',
            'recentReports',
            'fundRequestStats',
            'recentFundRequests',
            'newApprovedCount'
        ));
    }
}