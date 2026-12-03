<x-layouts.app title="Loans">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Loans
            </h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                List of all loans
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th class="px-5 py-3 font-semibold">ID</th>
                        <th class="px-5 py-3 font-semibold">Debtor Name</th>
                        <th class="px-5 py-3 font-semibold">Type</th>
                        <th class="px-5 py-3 font-semibold">Terms</th>
                        <th class="px-5 py-3 text-right font-semibold">Principal</th>
                        <th class="px-5 py-3 text-center font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="px-5 py-4">{{ $loan->id }}</td>

                            <td class="px-5 py-4">
                                {{ $loan->debtor?->fname }} {{ $loan->debtor?->lname }}
                            </td>

                            <td class="px-5 py-4">{{ $loan->type }}</td>

                            <td class="px-5 py-4">{{ $loan->terms }}</td>

                            <td class="px-5 py-4 text-right">
                                ₱{{ number_format($loan->principal, 2) }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('loans.show', ['loan' => $loan->id]) }}"
                                   style="display:inline-block; background:#f5f5f4; color:#292524; border:1px solid #a8a29e; padding:8px 16px; border-radius:6px; font-weight:600; text-decoration:none;">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-stone-500">
                                No loans found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $loans->links() }}
        </div>
    </div>
</x-layouts.app>
