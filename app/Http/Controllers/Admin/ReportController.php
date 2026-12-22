<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PurchaseItem;
use App\Models\PurchaseItemBook;
use Illuminate\Support\Facades\DB;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ReportController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view reports', only: ['courseSales', 'bookSales']),
        ];
    }
    /**
     * Show Course Sales Report
     */
    public function courseSales(Request $request)
    {
        $query = PurchaseItem::query()
            ->select(
                'item_id',
                'item_title',
                DB::raw('COUNT(*) as total_sales'),
                DB::raw('SUM(price) as total_revenue')
            )
            ->whereIn('item_type', ['course', 'course-item']) // course or anything representing course
            ->whereHas('purchase', function ($q) use ($request) {
                $q->where('payment_status', 'completed');

                // Apply date filters if available
                if ($request->has('start_date') && $request->start_date) {
                    $q->whereDate('purchased_at', '>=', $request->start_date);
                }
                if ($request->has('end_date') && $request->end_date) {
                    $q->whereDate('purchased_at', '<=', $request->end_date);
                }
            })
            ->groupBy('item_id', 'item_title')
            ->orderBy('total_sales', 'desc');

        if ($request->has('search') && $request->search) {
            $query->where('item_title', 'like', '%' . $request->search . '%');
        }

        $records = $query->paginate(20)->withQueryString();

        return view('admin.reports.course-sales', compact('records'));
    }

    /**
     * Show Book Sales Report (with versions)
     */
    public function bookSales(Request $request)
    {
        $query = PurchaseItemBook::query()
            ->with(['subject', 'handnote']) // to get names if they don't have book_name stored, though we can just select book_name
            ->select(
                'subject_id',
                'handnote_id',
                'book_version',

                DB::raw('COUNT(*) as total_sales'),
                DB::raw('SUM(book_price) as total_revenue')
            )
            ->where('book_version', '!=', 'No Book')
            ->whereHas('purchaseItem.purchase', function ($q) use ($request) {
                $q->where('payment_status', 'completed');

                // Apply date filters
                if ($request->has('start_date') && $request->start_date) {
                    $q->whereDate('purchased_at', '>=', $request->start_date);
                }
                if ($request->has('end_date') && $request->end_date) {
                    $q->whereDate('purchased_at', '<=', $request->end_date);
                }
            })
            ->groupBy('subject_id', 'handnote_id', 'book_version', 'book_name')
            ->orderBy('total_sales', 'desc');

        if ($request->has('search') && $request->search) {
            $query->where('like', '%' . $request->search . '%')
                ->orWhereHas('subject', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                })
                ->orWhereHas('handnote', function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%');
                });
        }

        $records = $query->paginate(20)->withQueryString();

        return view('admin.reports.book-sales', compact('records'));
    }
}
