@if ($note === null)
<span class="text-secondary">—</span>
@else
<span class="badge note {{ $note >= 14 ? 'text-bg-success' : ($note >= 10 ? 'text-bg-primary' : 'text-bg-danger') }} bg-opacity-75">{{ number_format($note, 2) }}</span>
@endif
