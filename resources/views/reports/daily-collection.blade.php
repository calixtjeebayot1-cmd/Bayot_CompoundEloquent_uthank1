<x-layouts.app title="Daily Collection Report">

    <div class="flex flex-col gap-5">

        <div>
            <h1 class="text-3xl font-semibold tracking-tight">
                Daily Collection Report
            </h1>
            <p class="mt-2 text-sm text-stone-600">
                View all payments collected on a selected date.
            </p>
        </div>

        <!-- DATE FILTER AND BUTTONS -->
        <form method="GET"
            action="{{ route('reports.daily-collection') }}"
            style="display:flex; flex-wrap:wrap; align-items:end; gap:12px; padding:20px; background:white; border:1px solid #ddd; border-radius:12px;">

            <div style="display:flex; flex-direction:column; gap:8px;">
                <label for="date" style="font-weight:bold;">
                    Select Date:
                </label>

                <input
                    type="date"
                    name="date"
                    id="date"
                    value="{{ $date }}"
                    required
                    style="padding:10px; border:1px solid #aaa; border-radius:6px;">
            </div>

            <button type="submit"
                style="display:inline-block; background:#0f766e; color:white; padding:12px 28px; border:0; border-radius:6px; font-weight:bold; cursor:pointer;">
                GO
            </button>

            <button type="submit"
                style="display:inline-block; background:#1d4ed8; color:white; padding:12px 28px; border:0; border-radius:6px; font-weight:bold; cursor:pointer;">
                GENERATE
            </button>

            <a href="{{ route('reports.daily-collection') }}"
                style="display:inline-block; background:#e5e7eb; color:#222; padding:12px 28px; border:1px solid #aaa; border-radius:6px; text-decoration:none; font-weight:bold;">
                CLEAR
            </a>

        </form>

        <!-- REPORT TABLE -->
        @if ($date)

            <div>
                <h2 class="text-lg font-semibold">
                    Collection for
                    {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
                </h2>

                <p class="mt-1 text-sm text-stone-600">
                    {{ $reports->count() }} payment(s) found
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white">

                <table class="w-full text-left text-sm">

                    <thead class="border-b bg-stone-100">
                        <tr>
                            <th class="px-5 py-3">TIME</th>
                            <th class="px-5 py-3">DEBTOR NAME</th>
                            <th class="px-5 py-3 text-right">AMOUNT</th>
                            <th class="px-5 py-3">PAYMENT ALLOCATION</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @forelse ($reports as $report)

                            <tr>
                                <td class="px-5 py-4">
                                    {{ $report['time'] }}
                                </td>

                                <td class="px-5 py-4 font-semibold">
                                    {{ strtoupper($report['debtor']) }}
                                </td>

                                <td class="px-5 py-4 text-right">
                                    ₱{{ number_format($report['amount'], 2) }}
                                </td>

                                <td class="px-5 py-4 whitespace-normal">
                                    {{ $report['allocation'] ?: '-' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center">
                                    No payments found for this date.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    @if ($reports->isNotEmpty())

                        <tfoot class="border-t bg-stone-100">
                            <tr>
                                <th colspan="2" class="px-5 py-4 text-right">
                                    TOTAL COLLECTION:
                                </th>

                                <th class="px-5 py-4 text-right">
                                    ₱{{ number_format($reports->sum('amount'), 2) }}
                                </th>

                                <td></td>
                            </tr>
                        </tfoot>

                    @endif

                </table>
            </div>

        @else

            <div class="rounded-xl border border-dashed border-stone-300 bg-white p-10 text-center">
                <p class="font-semibold">No date selected</p>

                <p class="mt-2 text-sm text-stone-600">
                    Select a date and click GO or GENERATE to view the report.
                </p>
            </div>

        @endif

    </div>

</x-layouts.app>
