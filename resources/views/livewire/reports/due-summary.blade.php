<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <h1 class="text-xl font-semibold text-gray-900">{{ __('Due Amounts') }}</h1>

        <x-input
            type="search"
            wire:model.live.debounce.300ms="search"
            class="w-full md:w-80"
            placeholder="{{ __('Search members...') }}"
        />
    </div>

    <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Member') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Contact') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Share Count') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Due Months') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Total Due') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-4 py-4 text-sm text-gray-800">
                                <div class="font-semibold text-gray-900">{{ $item['member']->full_name }}</div>
                                <div class="text-xs text-gray-500">{{ $item['member']->nid }}</div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                <div>{{ $item['member']->email }}</div>
                                <div class="text-xs text-gray-500">{{ $item['member']->mobile_number }}</div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                {{ number_format($item['member']->share) }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                {{ $item['due_months'] }}
                            </td>
                            <td class="px-4 py-4 text-sm font-semibold text-rose-600">
                                {{ number_format($item['due_total'], 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">
                                {{ __('All dues are cleared!') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-4 py-3">
            {{ $items->links() }}
        </div>
    </div>
</div>
