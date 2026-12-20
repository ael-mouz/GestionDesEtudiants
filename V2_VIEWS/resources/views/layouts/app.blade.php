{{-- Picks the interface chosen with the switch in the navigation (modern by default). --}}
@extends(session('ui', config('app.ui')) === 'classic' ? 'layouts.classic' : 'layouts.modern')
