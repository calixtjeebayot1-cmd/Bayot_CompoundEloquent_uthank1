<?php

namespace App\Http\Controllers;

use App\Models\Debtor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DebtorController extends Controller
{
    public function index(Request $request): View
    {
        $debtors = Debtor::with(['loans.paymentSchedules'])
            ->when($request->type, function ($query, $type) {
                $query->whereHas('loans', function ($loan) use ($type) {
                    $loan->where('type', $type);
                });
            })
            ->orderBy('lname')
            ->orderBy('fname')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('debtors.index', compact('debtors'));
    }

    public function show(Debtor $debtor): View
    {
        $debtor->load('loans.paymentSchedules.paidPaymentSchedules');

        return view('debtors.show', compact('debtor'));
    }
}
