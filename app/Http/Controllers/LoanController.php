<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::with('debtor')
            ->orderByDesc('id')
            ->paginate(25);

        return view('loans.index', compact('loans'));
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor', 'paymentSchedules.paidPaymentSchedules.payment');

        return view('loans.show', compact('loan'));
    }
}
