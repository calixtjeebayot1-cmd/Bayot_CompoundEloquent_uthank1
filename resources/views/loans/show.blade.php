<x-layouts.app title="Loan Details">
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                    Loan Details
                </h1>
                <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                    Loan #{{ $loan->id }}
                </p>
            </div>

            <a href="{{ route('loans.index') }}"
               class="rounded-md border border-stone-300 px-4 py-2 text-sm font-semibold hover:bg-stone-100 dark:border-stone-700 dark:hover:bg-stone-800">
                Back to Loans
            </a>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="mb-4 text-lg font-semibold">Loan Information</h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-stone-500">Debtor Name</p>
                    <p class="font-medium">
                        {{ $loan->debtor?->fname }} {{ $loan->debtor?->lname }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Loan Type</p>
                    <p class="font-medium">{{ $loan->type }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Terms</p>
                    <p class="font-medium">{{ $loan->terms }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Principal</p>
                    <p class="font-medium">
                        ₱{{ number_format($loan->principal, 2) }}
                    </p>
                </div>
            </div>
        </div>

        <div>
            <h2 class="mb-4 text-xl font-semibold">Payments</h2>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Date</th>
                            <th class="px-5 py-3 font-semibold">OR No.</th>
                            <th class="px-5 py-3 font-semibold">Payee</th>
                            <th class="px-5 py-3 text-right font-semibold">Amount</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @php $hasPayments = false; @endphp

                        @foreach ($loan->paymentSchedules as $schedule)
                            @foreach ($schedule->paidPaymentSchedules as $paid)
                                @php
                                    $hasPayments = true;
                                    $payment = $paid->payment;
                                @endphp

                                <tr>
                                    <td class="px-5 py-4">
                                        {{ $payment?->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y') : '—' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $payment?->receipt_no ?? '—' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $payment?->payor ?? '—' }}
                                    </td>

                                    <td class="px-5 py-4 text-right tabular-nums">
                                        ₱{{ number_format($paid->amount, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach

                        @unless ($hasPayments)
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-500">
                                    No payments recorded for this loan.
                                </td>
                            </tr>
                        @endunless
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
