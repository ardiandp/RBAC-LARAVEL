
@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
<div class="container-fluid">

    <div class="mb-3">
        <h3>Edit Role</h3>
    </div>

    <div class="card card-warning card-outline">

        <div class="card-header">
            <h3 class="card-title">
                Edit: {{ $role->name }}
            </h3>
        </div>

        <form action="{{ route('roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama Role</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $role->name) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text"
                           name="slug"
                           class="form-control"
                           value="{{ old('slug', $role->slug) }}"
                           {{ $role->slug === 'super-admin' ? 'readonly' : '' }}
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description', $role->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>

                    @if($role->slug === 'super-admin')
                        <input type="hidden" name="is_active" value="1">
                        <input type="text"
                               class="form-control"
                               value="Aktif (wajib)"
                               readonly>
                    @else
                        <select name="is_active" class="form-select" required>
                            <option value="1"
                                {{ old('is_active', $role->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0"
                                {{ old('is_active', $role->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    @endif
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save"></i> Perbarui
                </button>

                <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
