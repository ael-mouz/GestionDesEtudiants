@extends('layouts.app')
@section('title', 'Create Module')

@section('content')
@include('partials.header', ['title' => 'Create Module'])
<form action="{{ route('modules.store') }}" method="POST" class="card" style="max-width: 720px">
  @include('modules._form', ['module' => new \App\Models\Module()])
</form>
@endsection
