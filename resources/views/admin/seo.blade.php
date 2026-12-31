@extends('admin.layout')

@section('title', 'Pengaturan SEO')

@push('styles')
    @vite(['resources/css/admin-seo.css'])
@endpush

@section('content')
    @php
        $isIndexChecked = (string) old('is_index', $selected['is_index'] ? '1' : '0') === '1';
    @endphp

    <div class="seo-page">
        <header class="seo-head">
            <h1 class="seo-title">Pengaturan SEO</h1>
            <p class="seo-sub">Atur judul dan deskripsi meta untuk halaman utama Medilab.</p>
        </header>

        <div class="seo-stats">
            <article class="seo-stat">
                <div>
                    <p class="seo-stat-label">Halaman Terdaftar</p>
                    <p class="seo-stat-value">{{ $stats['total'] }}</p>
                    <p class="seo-stat-note">Halaman inti landing page</p>
                </div>
                <span class="seo-stat-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.5 4 5.5 4 9s-1.4 6.5-4 9c-2.6-2.5-4-5.5-4-9s1.4-6.5 4-9Z"/></svg>
                </span>
            </article>

            <article class="seo-stat">
                <div>
                    <p class="seo-stat-label">Index Aktif</p>
                    <p class="seo-stat-value">{{ $stats['index'] }}</p>
                    <p class="seo-stat-note">Konfigurasi mengizinkan indeks</p>
                </div>
                <span class="seo-stat-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                </span>
            </article>

            <article class="seo-stat">
                <div>
                    <p class="seo-stat-label">Metadata Lengkap</p>
                    <p class="seo-stat-value">{{ $stats['complete'] }}</p>
                    <p class="seo-stat-note">Memiliki title dan description</p>
                </div>
                <span class="seo-stat-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.3 4.3L19 7"/></svg>
                </span>
            </article>
        </div>

        <div class="seo-layout">
            <section class="seo-card seo-list-card" aria-labelledby="seo-list-title">
                <div class="seo-card-head">
                    <h2 class="seo-card-title" id="seo-list-title">Daftar Halaman SEO</h2>
                    <p class="seo-card-sub">{{ count($configs) }} konfigurasi</p>
                </div>

                <div class="seo-table-wrap">
                    <table class="seo-table">
                        <thead>
                            <tr>
                                <th>Halaman &amp; Rute</th>
                                <th>Judul Meta</th>
                                <th>Deskripsi Meta</th>
                                <th>Indeks</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($configs as $key => $cfg)
                                <tr class="{{ $key === $selectedKey ? 'is-selected' : '' }}">
                                    <td class="seo-page-cell">
                                        <a href="{{ route('admin.seo', ['page' => $key]) }}">
                                            <strong>{{ $cfg['name'] }}</strong>
                                            <small>{{ $cfg['path'] }}</small>
                                        </a>
                                    </td>
                                    <td class="seo-meta-title" title="{{ $cfg['title'] }}">{{ $cfg['title'] !== '' ? $cfg['title'] : '—' }}</td>
                                    <td class="seo-meta-desc" title="{{ $cfg['description'] }}">{{ $cfg['description'] !== '' ? $cfg['description'] : '—' }}</td>
                                    <td>
                                        <span class="seo-badge{{ $cfg['is_index'] ? '' : ' is-noindex' }}">{{ $cfg['is_index'] ? 'Index' : 'Noindex' }}</span>
                                    </td>
                                    <td>
                                        <a class="seo-edit-btn" href="{{ route('admin.seo', ['page' => $key]) }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3Z"/><path d="m13.5 6.5 4 4"/></svg>
                                            <span>Edit</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <aside class="seo-card seo-form-card" aria-labelledby="seo-form-title">
                <p class="seo-kicker">Edit Halaman</p>
                <h2 class="seo-form-page" id="seo-form-title">{{ $selected['name'] }}</h2>
                <p class="seo-form-route">{{ $selected['path'] }}</p>

                @if ($errors->any())
                    <div class="hb-alert seo-alert" role="alert">
                        <strong>Periksa kembali data berikut:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="seo-form" method="POST" action="{{ route('admin.seo.save') }}" novalidate>
                    @csrf
                    <input type="hidden" name="page_key" value="{{ $selectedKey }}">

                    <div class="seo-field">
                        <label for="seoTitle">Judul Meta</label>
                        <input id="seoTitle" name="title" type="text" maxlength="255" value="{{ old('title', $selected['title']) }}" placeholder="Masukkan judul meta" autocomplete="off">
                    </div>

                    <div class="seo-field">
                        <label for="seoDescription">Deskripsi Meta</label>
                        <textarea id="seoDescription" name="description" rows="4" maxlength="1000" placeholder="Masukkan deskripsi meta">{{ old('description', $selected['description']) }}</textarea>
                    </div>

                    <div class="seo-field">
                        <label for="seoCanonical">Canonical URL</label>
                        <input id="seoCanonical" name="canonical" type="text" maxlength="500" value="{{ old('canonical', $selected['canonical']) }}" placeholder="{{ $selected['url'] }}" autocomplete="off">
                    </div>

                    <label class="seo-check">
                        <input type="hidden" name="is_index" value="0">
                        <input type="checkbox" name="is_index" value="1" @checked($isIndexChecked)>
                        <span>
                            <strong>Izinkan mesin pencari mengindeks halaman</strong>
                            <small>Nonaktifkan untuk menambahkan noindex.</small>
                        </span>
                    </label>

                    <button class="seo-submit" type="submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.3 4.3L19 7"/></svg>
                        <span>Simpan Pengaturan SEO</span>
                    </button>
                </form>
            </aside>
        </div>
    </div>
@endsection
