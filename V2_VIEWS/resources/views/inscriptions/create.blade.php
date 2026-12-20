@extends('layouts.app')
@section('title', 'Create Inscription')

@section('content')
@include('partials.header', ['title' => 'Create Inscription', 'subtitle' => 'A filiere cannot take more students than its capacity.'])
<form action="{{ route('inscriptions.store') }}" method="POST" class="card" style="max-width: 720px">
  @include('inscriptions._form', ['inscription' => new \App\Models\Inscription()])
</form>
@endsection
