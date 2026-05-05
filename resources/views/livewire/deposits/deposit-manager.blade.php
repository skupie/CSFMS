<div class="space-y-6">
    <div class="flex items-center justify-end">
        <div class="inline-flex items-center rounded-lg bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 shadow-sm">
            <span class="mr-2">💰</span>
            {{ __('Total Deposits: BDT :amount', ['amount' => number_format((float) $totalDeposits, 2)]) }}
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div>
            <x-label value="{{ __('Member') }}" />
            <select
                wire:model.live="memberId"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="">{{ __('Select member') }}</option>
                @foreach ($members as $member)
                    <option value="{{ $member->id }}">
                        {{ $member->full_name }} ({{ __('Share:') }} {{ number_format($member->share) }})
                    </option>
                @endforeach
            </select>
            <x-input-error for="memberId" class="mt-1" />
        </div>

        <div>
            <x-label value="{{ __('Filter by Year') }}" />
            <select
                wire:model.live="filterYear"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="">{{ __('All years') }}</option>
                @foreach ($availableYears as $yearOption)
                    <option value="{{ $yearOption }}">{{ $yearOption }}</option>
                @endforeach
            </select>
        </div>

        @if ($memberId)
            <div class="flex flex-col justify-center rounded-md bg-indigo-50 p-4 text-sm text-indigo-700">
                {{ __('Monthly total will equal base amount multiplied by share count automatically.') }}
            </div>
        @endif
    </div>

    <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg">
        <form wire:submit.prevent="saveDeposit" class="space-y-4 p-6">
            <div class="grid gap-4 md:grid-cols-3">
                <div>
                    <x-label value="{{ __('Year') }}" />
                    <x-input type="number" wire:model.defer="year" class="mt-1 w-full" />
                    <x-input-error for="year" class="mt-1" />
                </div>

                <div>
                    <x-label value="{{ __('Month') }}" />
                    <select
                        wire:model="month"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">{{ __('Select month') }}</option>
                        @php
                            $standardMonths = collect(range(1, 12))->map(fn ($m) => [
                                'value' => $m,
                                'label' => \Carbon\Carbon::create(null, $m, 1)->format('F'),
                            ]);

                            $premiumMonths = collect([
                                ['value' => 13, 'label' => __('Yearly Premium 1')],
                                ['value' => 14, 'label' => __('Yearly Premium 2')],
                            ]);

                            $monthOptions = $standardMonths->concat($premiumMonths);
                        @endphp

                        @foreach ($monthOptions as $option)
                            <option value="{{ $option['value'] }}">
                                {{ $option['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error for="month" class="mt-1" />
                </div>

                <div>
                    <x-label value="{{ __('Base Amount') }}" />
                    <x-input type="number" step="0.01" wire:model.defer="base_amount" class="mt-1 w-full" />
                    <x-input-error for="base_amount" class="mt-1" />
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div>
                    <x-label value="{{ __('Deposit Type') }}" />
                    <select
                        wire:model.defer="type"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        @foreach ($types as $option)
                            <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="type" class="mt-1" />
                </div>

                <div>
                    <x-label value="{{ __('Deposited At') }}" />
                    <x-input type="datetime-local" wire:model.defer="deposited_at" class="mt-1 w-full" />
                    <x-input-error for="deposited_at" class="mt-1" />
                </div>

                <div>
                    <x-label value="{{ __('Notes') }}" />
                    <x-input type="text" wire:model.defer="notes" class="mt-1 w-full" />
                    <x-input-error for="notes" class="mt-1" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <x-secondary-button type="button" wire:click="resetForm">
                    {{ __('Reset') }}
                </x-secondary-button>

                <x-button type="submit" :disabled="! $memberId">
                    {{ $depositId ? __('Update Deposit') : __('Add Deposit') }}
                </x-button>
            </div>
        </form>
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
                            {{ __('Period') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Base Amount') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Total Amount') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Type') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Logged At') }}
                        </th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($deposits as $deposit)
                        <tr>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                {{ $deposit->member->full_name }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                {{ $this->monthLabel($deposit->month) }} {{ $deposit->year }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                {{ number_format((float) $deposit->base_amount, 2) }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                {{ number_format((float) $deposit->total_amount, 2) }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                <span class="inline-flex rounded-full bg-indigo-100 px-2 py-1 text-xs font-medium text-indigo-700">
                                    {{ ucfirst($deposit->type) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                {{ optional($deposit->deposited_at)->timezone('Asia/Dhaka')->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-4 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <x-secondary-button type="button" wire:click="editDeposit({{ $deposit->id }})">
                                        {{ __('Edit') }}
                                    </x-secondary-button>
                                    <x-danger-button type="button" wire:click="confirmDeletion({{ $deposit->id }})">
                                        {{ __('Delete') }}
                                    </x-danger-button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">
                                {{ __('No deposits found. Select a member and add the first deposit entry.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-4 py-3">
            {{ $deposits->links() }}
        </div>
    </div>

    <x-confirmation-modal wire:model="showDeleteModal">
        <x-slot name="title">
            {{ __('Delete Deposit') }}
        </x-slot>

        <x-slot name="content">
            {{ __('Are you sure you want to delete this deposit entry? This action cannot be undone.') }}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showDeleteModal', false)">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-danger-button wire:click="deleteDeposit" class="ml-3">
                {{ __('Delete') }}
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
