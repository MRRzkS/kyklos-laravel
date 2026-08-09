@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    <div class="flex items-center justify-end">
        @can('user.manage')
            <a href="{{ route('users.create') }}" class="btn btn-primary">Tambah Pengguna</a>
        @endcan
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->full_name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role?->role_name ?? 'Tanpa peran' }}</td>
                        <td>@include('partials.status-badge', ['status' => $user->status])</td>
                        <td class="text-right">
                            @can('user.manage')
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-ghost">Ubah</a>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                          onsubmit="return confirm('Arsipkan pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Arsipkan</button>
                                    </form>
                                </div>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-slate-500">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
@endsection
