@php
    $record = $getRecord();
    $modalId = 'detail-modal-' . $record->getKey();


<div x-data="{}">
    <button type="button" 
        @click="$dispatch('open-modal', { id: '{{ $modalId }}' })"
        class="inline-flex items-center px-3 py-1 text-sm font-medium text-white bg-blue-500 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
    >
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
        Lihat
    </button>

    <x-filament::modal :id="$modalId" width="4xl">
        <x-slot name="heading">
            Detail: {{ $record->nama }}
        </x-slot>

        <div class="space-y-4">
            @include('filament.partials.detail_modal', ['record' => $record])
        </div>

        <x-slot name="footer">
            <x-filament::button x-on:click="$dispatch('close')">
                Tutup
            </x-filament::button>
        </x-slot>
    </x-filament::modal>
</div>
@endphp