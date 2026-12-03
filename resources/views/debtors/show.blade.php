
<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-5">

        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Debtor Details
            </h1>
            <a href="{{ route('debtors.index') }}"
                class="mt-2 inline-block text-sm font-semibold text-teal-700 hover:underline">
                ← Back to Debtors
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-xl font-semibold">Debtor Info</h2>
                <hr class="my-3 border-stone-200 dark:border-stone-800">

                <div class="space-y-3 text-sm">
                    <p><strong>ID:</strong> {{ $debtor->id }}</p>
                    <p><strong>Name:</strong> {{ $debtor->fname }} {{ $debtor->lname }}</p>
                    <p><strong>Location:</strong> {{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</p>
                    <p><strong>Occupation:</strong> {{ $debtor->occupation }}</p>
                    <p><strong>Email:</strong> {{ $debtor->email }}</p>
                    <p><strong>Contact:</strong> {{ $debtor->cell_no }}</p>
                    <p><strong>Credit Limit:</strong> ₱{{ number_format($debtor->credit_limit, 2) }}</p>
                </div>
            </div>

            <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-xl font-semibold">Loans</h2>
                <hr class="my-3 border-stone-200 dark:border-stone-800">

                @forelse ($debtor->loans as $loan)
                    @php
                        $balance = $loan->paymentSchedules->sum('balance');
                    @endphp

                    <div class="mb-4 rounded-lg border border-stone-200 p-4 dark:border-stone-700">
                        <div class="space-y-3 text-sm">
                            <p><strong>Loan ID:</strong> {{ $loan->id }}</p>
                            <p><strong>Type:</strong> <span class="capitalize">{{ $loan->type }}</span></p>
                            <p><strong>Terms:</strong> {{ $loan->terms }}</p>
                            <p><strong>Principal:</strong> ₱{{ number_format($loan->principal, 2) }}</p>
                            <p><strong>Interest Rate:</strong> {{ $loan->interest_rate }}%</p>
                            <p><strong>Start Date:</strong> {{ $loan->start_date }}</p>
                            <p><strong>End Date:</strong> {{ $loan->end_date }}</p>
                            <p><strong>Status:</strong> {{ ucfirst($loan->status) }}</p>
                            <p><strong>Balance:</strong> ₱{{ number_format($balance, 2) }}</p>
                        </div>

                        <h3 class="mt-5 mb-2 font-semibold">Payment Schedule</h3>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-stone-50 dark:bg-stone-800">
                                    <tr>
                                        <th class="p-2">Due Date</th>
                                        <th class="p-2">Payable</th>
                                        <th class="p-2">Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($loan->paymentSchedules as $schedule)
                                        <tr class="border-t border-stone-200 dark:border-stone-700">
                                            <td class="p-2">{{ $schedule->date }}</td>
                                            <td class="p-2">₱{{ number_format($schedule->payable, 2) }}</td>
                                            <td class="p-2">₱{{ number_format($schedule->balance, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No loans available.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-layouts.app>
