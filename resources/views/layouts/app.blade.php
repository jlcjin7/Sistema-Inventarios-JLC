@extends('layouts.base')

@section('base_content')
    @include('partials.landing.header')

    <main>
        @yield('content')
    </main>

    @include('partials.landing.footer')
@endsection
