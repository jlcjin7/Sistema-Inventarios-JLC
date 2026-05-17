@extends('layouts.dashboard')

@section('title', 'Gestión de Usuarios - LabInventory')

@section('content')
    <div class="content-header">
        <div class="title-area">
            <h1>Usuarios</h1>
            <p>Administración de accesos y roles del personal.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn-primary">
            <i class="fas fa-user-plus"></i> Nuevo Usuario
        </a>
    </div>

    <div class="card table-card" style="padding: 0;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 1.5rem;">Usuario</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th style="padding-right: 1.5rem;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="td-name" style="padding-left: 1.5rem;">
                            <div style="width: 36px; height: 36px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem; color: var(--primary-color); border: 1px solid var(--border-color); flex-shrink: 0;">
                                <i class="fas fa-user"></i>
                            </div>
                            <strong style="color: var(--primary-color);">{{ $user->name }}</strong>
                        </td>
                        <td><span style="font-family: monospace; font-size: 0.85rem; background: var(--bg-light); padding: 0.2rem 0.4rem; border-radius: 4px;">{{ $user->username }}</span></td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.25rem;">
                                @foreach($user->roles as $role)
                                    <span class="badge" style="background: var(--primary-color)10; color: var(--primary-color); border: 1px solid var(--primary-color)20;">
                                        {{ $role->nombre }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td style="padding-right: 1.5rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem;" title="Editar"><i class="fas fa-edit"></i></a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; color: #ef4444; border: none; cursor: pointer;" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div style="padding: 1.5rem; border-top: 1px solid var(--border-color);">
            {{ $users->links() }}
        </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Eliminar usuario?',
                    text: "Este usuario perderá acceso al sistema inmediatamente.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#064e3b',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    });
</script>
@endpush
