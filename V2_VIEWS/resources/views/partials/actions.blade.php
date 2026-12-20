<div class="d-flex justify-content-end gap-1">
  @isset($show)<a href="{{ $show }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>@endisset
  <a href="{{ $edit }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
  <form action="{{ $destroy }}" method="POST" data-confirm="Are you sure you want to delete {{ $label ?? 'this item' }}?">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
  </form>
</div>
