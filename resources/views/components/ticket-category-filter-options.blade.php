@props(['type' => 'category'])

{{-- Opsi filter: kategori aktif dari master + nilai lain yang masih tersimpan di tiket (kategori lama/nonaktif) --}}
@php
    $tree   = \App\Models\Tickets::categoryTree();
    $column = $type === 'sub_category' ? 'sub_category' : 'category';
    $known  = $column === 'category'
        ? array_keys($tree)
        : array_merge([], ...array_map(fn ($c) => array_keys($c['subs']), array_values($tree)));
    $others = \App\Models\Tickets::query()
        ->whereNotNull($column)
        ->whereNotIn($column, $known ?: [''])
        ->distinct()
        ->orderBy($column)
        ->pluck($column);
@endphp

@if ($column === 'sub_category')
    @foreach ($tree as $categoryName => $category)
        <optgroup label="{{ $categoryName }}">
            @foreach (array_keys($category['subs']) as $subName)
                <option value="{{ $subName }}">{{ $subName }}</option>
            @endforeach
        </optgroup>
    @endforeach
@else
    @foreach (array_keys($tree) as $categoryName)
        <option value="{{ $categoryName }}">{{ $categoryName }}</option>
    @endforeach
@endif

@if ($others->isNotEmpty())
    <optgroup label="Lama / Nonaktif">
        @foreach ($others as $value)
            <option value="{{ $value }}">{{ $value }}</option>
        @endforeach
    </optgroup>
@endif
