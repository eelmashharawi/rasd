<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PriceReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PriceReportReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status', 'pending');

        $query = PriceReport::with(['product.category', 'reporter:id,name', 'reviewer:id,name'])
            ->latest();

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $reports = $query->paginate(15)->withQueryString();

        return view('admin.reports.index', compact('reports', 'status'));
    }

    public function approve(Request $request, PriceReport $report): RedirectResponse
    {
        DB::transaction(function () use ($request, $report) {
            $report->update([
                'status' => 'approved',
                'reviewed_by_admin_id' => $request->user()?->id,
                'reviewed_at' => now(),
            ]);

            $report->product()->update([
                'current_price' => $report->reported_price,
            ]);
        });

        return back()->with('status', 'تم اعتماد البلاغ وتحديث السعر المرجعي للسلعة.');
    }

    public function reject(Request $request, PriceReport $report): RedirectResponse
    {
        $report->update([
            'status' => 'rejected',
            'reviewed_by_admin_id' => $request->user()?->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'تم رفض البلاغ.');
    }
}