@extends('admin.layout')

@section('title', 'Manajemen User')

@push('styles')
    @vite(['resources/css/admin-users.css'])
@endpush

@section('content')
    <div class="usr-page">
        <header class="usr-head">
            <p class="usr-crumb">CMS / Pengaturan Sistem / Manajemen User</p>
            <h1 class="usr-title">Manajemen User</h1>
            <p class="usr-sub">Daftar akun yang memiliki akses ke panel admin CMS Medilab.</p>
        </header>

        <section class="usr-card" aria-labelledby="usr-list-title">
            <div class="usr-card-head">
                <h2 class="usr-card-title" id="usr-list-title">Daftar Pengguna</h2>
                <span class="usr-count">{{ $total }} pengguna</span>
            </div>

            <div class="usr-table-wrap">
                <table class="usr-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="usr-user-cell">
                                    <div class="usr-user-inner">
                                        <span class="usr-avatar" aria-hidden="true">{{ $user['initial'] }}</span>
                                        <div class="usr-user-text">
                                            <strong>{{ $user['name'] }}</strong>
                                            <small>{{ $user['email'] }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="usr-email">{{ $user['email'] }}</td>
                                <td>
                                    <span class="usr-role">{{ $user['role'] }}</span>
                                </td>
                                <td class="usr-date">{{ $user['registered'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="usr-empty">Belum ada pengguna terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
