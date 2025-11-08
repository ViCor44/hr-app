@props([
  'label' => '',
  'value' => '',
])

<div class="bg-white rounded-xl p-5 shadow-sm border border-blue-200">
    <div class="flex items-center gap-4">
        {{-- Ícone via slot opcional --}}
        @isset($icon)
            <div class="h-10 w-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                {{ $icon }}
            </div>
        @endisset

        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ strtoupper($label) }}</p>
            <p class="text-xl font-semibold text-gray-900">{{ $value }}</p>
        </div>
    </div>
</div>
