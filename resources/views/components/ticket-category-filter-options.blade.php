@props(['type' => 'category'])

{{-- Opsi filter kategori: kategori baru + kategori lama agar tiket lama tetap bisa difilter --}}
@if ($type === 'sub_category')
    @foreach (\App\Models\Tickets::CATEGORIES as $categoryName => $subs)
        <optgroup label="{{ $categoryName }}">
            @foreach (array_keys($subs) as $subName)
                <option value="{{ $subName }}">{{ $subName }}</option>
            @endforeach
        </optgroup>
    @endforeach
    <optgroup label="Legacy">
        @foreach (\App\Models\Tickets::LEGACY_SUB_CATEGORIES as $subName)
            <option value="{{ $subName }}">{{ $subName }}</option>
        @endforeach
    </optgroup>
@else
    @foreach (\App\Models\Tickets::categoryNames() as $categoryName)
        <option value="{{ $categoryName }}">{{ $categoryName }}</option>
    @endforeach
    <optgroup label="Legacy">
        @foreach (\App\Models\Tickets::LEGACY_CATEGORIES as $categoryName)
            <option value="{{ $categoryName }}">{{ $categoryName }}</option>
        @endforeach
    </optgroup>
@endif
