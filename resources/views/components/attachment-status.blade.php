@props(['status'])

@if ($status === 'infected')
    <span class="text-xs text-red-500">(blocked: virus detected)</span>
@elseif ($status === 'failed')
    <span class="text-xs text-red-500">(upload failed)</span>
@else
    <span class="text-xs text-yellow-500">(processing...)</span>
@endif
