@extends('layouts.app')
@section('title', 'Edit Module')

@section('content')
@include('partials.header', ['title' => 'Edit '.$module->codemodule])
<form action="{{ route('modules.update', $module) }}" method="POST" class="card" style="max-width: 720px">
  @method('PUT')
  @include('modules._form')
</form>
@endsection
