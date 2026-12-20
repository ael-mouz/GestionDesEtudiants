@if ($decision === 'Admis')
<span class="badge rounded-pill bg-success-subtle text-success-emphasis"><i class="bi bi-check-circle me-1"></i>Admis</span>
@elseif ($decision === 'Non admis')
<span class="badge rounded-pill bg-danger-subtle text-danger-emphasis"><i class="bi bi-x-circle me-1"></i>Non admis</span>
@else
<span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis">Pending</span>
@endif
