<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Quotation;
use App\Models\Invoice;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function dashboard()
    {
        $seller = auth()->user();
        $totalItems = $seller->items()->count();
        $totalQuotations = $seller->sellerQuotations()->count();
        $totalInvoices = $seller->sellerInvoices()->count();
        $pendingQuotations = $seller->sellerQuotations()->where('status', 'pending')->count();

        return view('seller.dashboard', compact('totalItems', 'totalQuotations', 'totalInvoices', 'pendingQuotations'));
    }
}
