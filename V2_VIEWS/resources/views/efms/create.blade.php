@extends('layouts.app')
@section('title', 'Create Efm')

@section('content')
@include('partials.header', ['title' => 'Create Efm', 'subtitle' => "The student must be enrolled in the module's filiere."])
<form action="{{ route('efms.store') }}" method="POST" class="card" style="max-width: 720px">
  @include('efms._form', ['efm' => new \App\Models\Efm()])
</form>
@endsection
