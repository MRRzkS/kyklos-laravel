@extends('layouts.app')

@section('title', 'Peran & Hak Akses')

@section('content')
    <div class="flex items-center justify-end">
        @can('role.manage')
            <a href="{{ route('roles.create') }}" class="btn btn-primary">Tambah Peran</a>
        @endcan
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Peran</th>
                    <th>Keterangan</th>
                    <th class="text-right">Hak Akses</th>
                    <th class="text-right">Pengguna</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roles as $role)
                    <tr>
                        <td>{{ $role->role_name }}</td>
                        <td class="text-slate-400">{{ $role->description ?: '—' }}</td>
                        <td class="text-right">{{ $role->permissions_count }}</td>
                        <td class="text-right">{{ $role->users_count }}</td>
                        <td>@include('partials.status-badge', ['status' => $role->status])</td>
                        <td class="text-right">
                            @can('role.manage')
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-ghost">Ubah</a>
                                    <form method="POST" action="{{ route('roles.destroy', $role) }}"
                                          onsubmit="return confirm('Arsipkan peran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Arsipkan</button>
                                    </form>
                                </div>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-slate-500">Belum ada peran.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $roles->links() }}</div>
    </div>
@endsection
