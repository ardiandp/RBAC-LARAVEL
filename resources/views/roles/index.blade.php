
@extends('layouts.app')

@section('title', 'Manajemen Role')

@section('content')
<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-sm-6">
            <h3>Manajemen Role</h3>
        </div>

        <div class="col-sm-6 text-end">
            @canany(['roles.create'])
                <a href="{{ route('roles.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Role
                </a>
            @endcanany
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Role Pengguna</h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Role</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th class="text-center">User</th>
                        <th class="text-center">Permission</th>
                        <th class="text-center">Status</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>{{ $roles->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $role->name }}</strong>
                            </td>

                            <td>
                                <code>{{ $role->slug }}</code>
                            </td>

                            <td>{{ $role->description ?? '-' }}</td>

                            <td class="text-center">
                                <span class="badge bg-info">
                                    {{ $role->users_count }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-primary">
                                    {{ $role->permissions_count }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if($role->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td class="text-center">
                                @can('roles.edit')
                                    <a href="{{ route('roles.edit', $role->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endcan

                                @can('roles.delete')
                                    @if($role->slug !== 'super-admin')
                                        <form action="{{ route('roles.destroy', $role->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus role ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada data role.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $roles->links() }}
        </div>
    </div>
</div>
@endsection
