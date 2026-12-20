<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <h1 class="h3 page-title mb-1">{{ $title }}</h1>
    @isset($subtitle)<p class="text-secondary mb-0">{{ $subtitle }}</p>@endisset
  </div>
  @isset($actions)<div class="d-flex gap-2 no-print">{!! $actions !!}</div>@endisset
</div>
