<form method="GET" class="d-flex flex-wrap gap-2 p-3 border-bottom no-print">
  @isset($search)
  <div class="input-group" style="max-width: 340px"><span class="input-group-text bg-white"><i class="bi bi-search"></i></span><input name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ $search }}"></div>
  @endisset
  <select name="{{ $name }}" class="form-select w-auto" onchange="this.form.submit()">
    <option value="">{{ $placeholder }}</option>
    @foreach ($options as $value => $text)
    <option value="{{ $value }}" @selected(request($name) == $value)>{{ $text }}</option>
    @endforeach
  </select>
  @isset($search)<button class="btn btn-outline-secondary">Search</button>@endisset
  @if (request()->query())<a href="{{ url()->current() }}" class="btn btn-link text-secondary">Reset</a>@endif
</form>
