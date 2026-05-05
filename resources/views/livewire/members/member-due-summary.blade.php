<div class="space-y-6">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg">
        <div class="flex flex-col gap-4 px-6 py-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ __('Outstanding Due Amounts') }}</h2>
                <p class="text-sm text-gray-500">{{ __('Review the months where no deposits were recorded.') }}</p>
            </div>
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-4">
                <div class="flex flex-col text-sm text-gray-600">
                    <label for="due-year" class="font-medium text-gray-700">{{ __('Filter by Year') }}</label>
                    <select
                        id="due-year"
                        wire:model.live="selectedYear"
                        class="mt-1 rounded-md border-gray-300 text-sm shadow-sm focus:border-rose-500 focus:ring-rose-500"
                    >
                        <option value="">{{ __('All Years') }}</option>
                        @foreach ($availableYears as $yearOption)
                            <option value="{{ $yearOption }}">{{ $yearOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ __('Total Due:') }} <span class="font-semibold">{{ number_format($dueSummary['total'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-rose-100 text-rose-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">{{ __('Month') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">{{ __('Base Amount') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">{{ __('Share Count') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">{{ __('Due Amount') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($dueSummary['months'] as $due)
                        <tr>
                            <td class="px-4 py-4 text-sm text-gray-700">{{ $this->monthLabel($due['month']) }} {{ $due['year'] }}</td>
                            <td class="px-4 py-4 text-sm text-gray-700">{{ number_format($due['base_amount'], 2) }}</td>
                            <td class="px-4 py-4 text-sm text-gray-700">{{ number_format($member->share) }}</td>
                            <td class="px-4 py-4 text-sm font-semibold text-rose-600">{{ number_format($due['amount'], 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                {{ __('Hooray! You have no pending dues.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
