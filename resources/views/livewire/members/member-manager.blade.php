<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div class="flex items-center gap-2">
            <x-button wire:click="createMember" type="button">
                {{ __('Create Member') }}
            </x-button>

            <a
                href="{{ route('members.reports.pdf-all') }}"
                class="inline-flex items-center rounded-lg bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-200"
            >
                {{ __('All Members PDF') }}
            </a>

            <a
                href="{{ route('members.reports.excel-all') }}"
                class="inline-flex items-center rounded-lg bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-200"
            >
                {{ __('All Members Excel') }}
            </a>
        </div>

        <div class="flex items-center">
            <x-input
                type="search"
                wire:model.live.debounce.300ms="search"
                class="w-full md:w-72"
                placeholder="{{ __('Search members...') }}"
            />
        </div>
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
                            {{ __('Share') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Contacts') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                            {{ __('Deposits') }}
                        </th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($members as $member)
                        <tr>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($member->image)
                                        <img
                                            src="{{ asset('storage/' . $member->image) }}"
                                            alt="{{ $member->full_name }}"
                                            class="h-12 w-12 rounded-full object-cover"
                                        >
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                                            {{ \Illuminate\Support\Str::of($member->full_name)->squish()->substr(0, 2)->upper() }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900">{{ $member->full_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $member->nid }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                {{ number_format($member->share) }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                <div class="space-y-1">
                                    <div>{{ $member->email }}</div>
                                    <div>{{ $member->mobile_number }}</div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                <div class="space-y-1">
                                    <div>
                                        <span class="font-semibold">{{ $member->deposits_count }}</span>
                                        {{ \Illuminate\Support\Str::plural('entry', $member->deposits_count) }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ __('Total:') }}
                                        {{ number_format((float) ($member->total_deposited ?? 0), 2) }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <x-secondary-button
                                        type="button"
                                        wire:click="editMember({{ $member->id }})"
                                    >
                                        {{ __('Edit') }}
                                    </x-secondary-button>

                                    <x-danger-button
                                        type="button"
                                        wire:click="confirmDeletion({{ $member->id }})"
                                    >
                                        {{ __('Delete') }}
                                    </x-danger-button>

                                    <a
                                        href="{{ route('members.reports.pdf', $member) }}"
                                        class="inline-flex items-center rounded-md border border-transparent bg-emerald-100 px-3 py-2 text-xs font-medium text-emerald-700 transition hover:bg-emerald-200"
                                    >
                                        {{ __('PDF') }}
                                    </a>

                                    <a
                                        href="{{ route('members.reports.excel', $member) }}"
                                        class="inline-flex items-center rounded-md border border-transparent bg-blue-100 px-3 py-2 text-xs font-medium text-blue-700 transition hover:bg-blue-200"
                                    >
                                        {{ __('Excel') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
                                {{ __('No members found. Create the first member to get started.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-4 py-3">
            {{ $members->links() }}
        </div>
    </div>

    <x-dialog-modal wire:model="showModal">
        <x-slot name="title">
            {{ $memberId ? __('Update Member') : __('Create Member') }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-label value="{{ __('Full Name') }}" />
                    <x-input type="text" wire:model.defer="full_name" class="mt-1 w-full" />
                    <x-input-error for="full_name" class="mt-1" />
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-label value="{{ __('NID') }}" />
                        <x-input type="text" wire:model.defer="nid" class="mt-1 w-full" />
                        <x-input-error for="nid" class="mt-1" />
                    </div>
                    <div>
                        <x-label value="{{ __('Email') }}" />
                        <x-input type="email" wire:model.defer="email" class="mt-1 w-full" />
                        <x-input-error for="email" class="mt-1" />
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-label value="{{ __('Mobile Number') }}" />
                        <x-input type="text" wire:model.defer="mobile_number" class="mt-1 w-full" />
                        <x-input-error for="mobile_number" class="mt-1" />
                    </div>
                    <div>
                        <x-label value="{{ __('Share Count') }}" />
                        <x-input type="number" min="1" wire:model.defer="share" class="mt-1 w-full" />
                        <x-input-error for="share" class="mt-1" />
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-label value="{{ $memberId ? __('New Password (Optional)') : __('Password') }}" />
                        <x-input type="password" wire:model.defer="password" class="mt-1 w-full" />
                        <x-input-error for="password" class="mt-1" />
                        @if ($memberId)
                            <p class="mt-1 text-xs text-gray-500">{{ __('Leave empty to keep current password.') }}</p>
                        @endif
                    </div>
                    <div>
                        <x-label value="{{ __('Confirm Password') }}" />
                        <x-input type="password" wire:model.defer="password_confirmation" class="mt-1 w-full" />
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-label value="{{ __('Nominee Name') }}" />
                        <x-input type="text" wire:model.defer="nominee_name" class="mt-1 w-full" />
                        <x-input-error for="nominee_name" class="mt-1" />
                    </div>
                    <div>
                        <x-label value="{{ __('Nominee NID') }}" />
                        <x-input type="text" wire:model.defer="nominee_nid" class="mt-1 w-full" />
                        <x-input-error for="nominee_nid" class="mt-1" />
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-label value="{{ __('Member Photo (JPG)') }}" />
                        <input type="file" wire:model="imageFile" accept="image/jpeg" class="mt-1 w-full text-sm text-gray-600" />
                        <x-input-error for="imageFile" class="mt-1" />

                        @if ($imagePath)
                            <img src="{{ asset('storage/' . $imagePath) }}" alt="{{ $full_name }}" class="mt-3 h-20 w-20 rounded-md object-cover">
                        @endif
                    </div>

                    <div>
                        <x-label value="{{ __('Nominee Photo (JPG)') }}" />
                        <input type="file" wire:model="nomineePhotoFile" accept="image/jpeg" class="mt-1 w-full text-sm text-gray-600" />
                        <x-input-error for="nomineePhotoFile" class="mt-1" />

                        @if ($nomineePhotoPath)
                            <img src="{{ asset('storage/' . $nomineePhotoPath) }}" alt="{{ $nominee_name }}" class="mt-3 h-20 w-20 rounded-md object-cover">
                        @endif
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showModal', false)" class="mr-3">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button wire:click="saveMember">
                {{ $memberId ? __('Save Changes') : __('Create Member') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>

    <x-confirmation-modal wire:model="showDeleteModal">
        <x-slot name="title">
            {{ __('Delete Member') }}
        </x-slot>

        <x-slot name="content">
            {{ __('Are you sure you want to delete this member? All deposits will be removed permanently.') }}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showDeleteModal', false)">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-danger-button wire:click="deleteMember" class="ml-3">
                {{ __('Delete') }}
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
