<div class="space-y-6">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg">
        <div class="flex flex-col gap-4 p-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ $member->full_name }}
                </h2>
                <p class="text-sm text-gray-500">
                    {{ __('Share Count:') }} {{ number_format($member->share) }}
                </p>
            </div>

            <div class="flex flex-col items-start gap-4 md:flex-row md:items-center">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-600">{{ __('Select Year') }}</span>
                    <select
                        wire:model.live="selectedYear"
                        class="block rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        @forelse ($years as $yearOption)
                            <option value="{{ $yearOption }}">{{ $yearOption }}</option>
                        @empty
                            <option value="{{ $selectedYear }}">{{ $selectedYear }}</option>
                        @endforelse
                    </select>
                </div>

                <div class="rounded-lg bg-indigo-50 px-4 py-3 text-sm text-indigo-700">
                    {{ __('All-time total deposits:') }}
                    <span class="font-semibold">{{ number_format($lifetimeTotal, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg">
        <div class="flex flex-col gap-4 px-6 py-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h3 class="text-base font-semibold text-gray-900">{{ __('Due Summary for :year', ['year' => $selectedYear]) }}</h3>
                <p class="text-sm text-gray-500">{{ __('Outstanding amounts for months without deposits (share adjusted).') }}</p>
            </div>
            <div class="rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-700">
                {{ __('Total Due:') }} <span class="font-semibold">{{ number_format($dueSummary['total'], 2) }}</span>
            </div>
        </div>

        <div class="border-t border-gray-100 px-6 py-4">
            @if (! empty($dueSummary['months']))
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-rose-100 text-rose-700">
                            <tr>
                                <th class="px-4 py-2 text-left font-semibold">{{ __('Month') }}</th>
                                <th class="px-4 py-2 text-left font-semibold">{{ __('Base Amount') }}</th>
                                <th class="px-4 py-2 text-left font-semibold">{{ __('Share Count') }}</th>
                                <th class="px-4 py-2 text-left font-semibold">{{ __('Due Total') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($dueSummary['months'] as $due)
                                <tr>
                                    <td class="px-4 py-2 text-gray-700">{{ $this->monthLabel($due['month']) }} {{ $due['year'] }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ number_format($due['base_amount'], 2) }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ number_format($member->share) }}</td>
                                    <td class="px-4 py-2 font-semibold text-rose-600">{{ number_format($due['amount'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-gray-500">{{ __('No outstanding dues recorded for this year.') }}</p>
            @endif
        </div>
    </div>

    <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
            <h3 class="text-base font-semibold text-gray-900">
                {{ __('Ledger for :year', ['year' => $selectedYear]) }}
            </h3>
            <span class="rounded-full bg-emerald-100 px-4 py-1 text-sm font-semibold text-emerald-700">
                {{ __('Total:') }} {{ number_format($yearTotal, 2) }}
            </span>
        </div>

        <div class="divide-y divide-gray-200">
            @forelse ($monthlyData as $data)
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">{{ $data['label'] }}</h4>
                            <p class="text-xs text-gray-500">
                                {{ __('Entries: :count', ['count' => count($data['entries'])]) }}
                            </p>
                        </div>
                        <div class="text-sm font-semibold text-gray-900">
                            {{ number_format($data['total'], 2) }}
                        </div>
                    </div>

                    @if (! empty($data['entries']))
                        <div class="mt-3 space-y-2 rounded-md bg-gray-50 p-3 text-sm text-gray-700">
                            @foreach ($data['entries'] as $entry)
                                <div class="flex flex-col gap-1 md:flex-row md:items-center md:justify-between">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded bg-white px-2 py-1 text-xs font-medium text-gray-600">
                                            {{ __('Base:') }} {{ number_format($entry['base_amount'], 2) }}
                                        </span>
                                        <span class="rounded bg-white px-2 py-1 text-xs font-medium text-gray-600">
                                            {{ __('Total:') }} {{ number_format($entry['total_amount'], 2) }}
                                        </span>
                                        <span class="rounded bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-700">
                                            {{ ucfirst($entry['type']) }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ __('Logged at:') }} {{ $entry['deposited_at'] ?? __('N/A') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="px-6 py-8 text-center text-sm text-gray-500">
                    {{ __('No deposits were recorded for :year.', ['year' => $selectedYear]) }}
                </div>
            @endforelse
        </div>
    </div>
</div>
