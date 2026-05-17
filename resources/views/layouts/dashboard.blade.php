@extends('layouts.base')

@section('body-class', 'dashboard-body')

@section('base_content')
    @include('partials.dashboard.sidebar')

    <div class="main-container">
        @include('partials.dashboard.topbar')

        <main class="content">
            @yield('content')
        </main>

        @include('partials.dashboard.footer')
    </div>

    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end',
                timerProgressBar: true
            });
        });
    </script>
    @endif
@endsection
