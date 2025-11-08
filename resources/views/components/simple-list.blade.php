@props([
  'items' => [],      // array de ['left' => ..., 'right' => ...]
  'empty' => 'Sem registos.',
])

<ul class="divide-y">
    @forelse($items as $row)
        <li class="py-2 text-sm flex justify-between">
            <span>{{ $row['left'] ?? '' }}</span>
            <span class="text-gray-500">{{ $row['right'] ?? '' }}</span>
        </li>
    @empty
        <li class="py-3 text-center text-gray-500 text-sm">{{ $empty }}</li>
    @endforelse
</ul>
