@props([
  'title' => '',
  'link'  => null,    // URL opcional "ver todos"
  'linkText' => 'Ver todos',
])

<div class="bg-white rounded-xl p-5 shadow-sm border border-blue-200">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-semibold text-gray-800">{{ $title }}</h3>
        @if($link)
            <a href="{{ $link }}" class="text-xs text-blue-600 hover:underline">{{ $linkText }}</a>
        @endif
    </div>
    {{ $slot }}
</div>
