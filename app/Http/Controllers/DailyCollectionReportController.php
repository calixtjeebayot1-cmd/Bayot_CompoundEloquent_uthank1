<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DailyCollectionReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
        ]);

        $date = $request->date;
        $payments = collect();

        if ($date) {
            $payments = Payment::with([
                'paidPaymentSchedules.paymentSchedule.loan.debtor',
                'paidPaymentSchedules.paymentSchedule.paidPaymentSchedules.payment',
            ])
            ->whereDate('paid_at', $date)
            ->orderBy('paid_at')
            ->get();
        }

        $reports = $payments->map(function ($payment) {
            $allocations = [];
            $debtorNames = [];

            foreach ($payment->paidPaymentSchedules as $paid) {
                $schedule = $paid->paymentSchedule;

                if (!$schedule) {
                    continue;
                }

                $debtor = $schedule->loan?->debtor;

                if ($debtor) {
                    $debtorNames[] = $debtor->lname . ', ' . $debtor->fname;
                }

                $paidToDate = $schedule->paidPaymentSchedules
                    ->filter(function ($item) use ($payment) {
                        return $item->payment &&
                            $item->payment->paid_at <= $payment->paid_at;
                    })
                    ->sum('amount');

                $balance = max(
                    0,
                    (float) $schedule->payable - (float) $paidToDate
                );

                $allocations[] = Carbon::parse($schedule->date)->format('M Y')
                    . ' ' . number_format($paid->amount, 2)
                    . ' Bal: ' . number_format($balance, 2);
            }

            return [
                'time' => Carbon::parse($payment->paid_at)->format('g:i A'),
                'debtor' => implode(', ', array_unique($debtorNames)) ?: $payment->payor,
                'amount' => $payment->amount,
                'allocation' => implode('; ', $allocations),
            ];
        });

        return view('reports.daily-collection', compact('date', 'reports'));
    }
}
