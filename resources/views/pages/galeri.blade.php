@extends('layouts.app')

@section('title', 'Galeri Project | Psikologi UC')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">
@endpush

@section('content')

    <section aria-labelledby="gl">
        <header class="page-head">
            <h1 id="gl">Galeri Project Mahasiswa</h1>
            <p class="lead">Kumpulan karya mahasiswa Fakultas Psikologi Universitas Ciputra, dari aplikasi, produk, sampai kegiatan sosial.</p>
        </header>

        {{-- Filter (sementara belum berfungsi, nanti dihubungkan ke query) --}}
        <form class="filter-bar" action="{{ route('galeri') }}" method="GET">
            <div class="field grow">
                <label for="search">Cari project</label>
                <input id="search" type="text" name="search" value="{{ request('search') }}" placeholder="Judul, nama mahasiswa...">
            </div>

            <div class="field">
                <label for="matkul">Mata kuliah</label>
                <select id="matkul" name="matkul">
                    <option value="">Semua</option>
                </select>
            </div>

            <div class="field">
                <label for="angkatan">Angkatan</label>
                <select id="angkatan" name="angkatan">
                    <option value="">Semua</option>
                </select>
            </div>

            <div class="field">
                <label for="periode">Periode</label>
                <select id="periode" name="periode">
                    <option value="">Semua</option>
                </select>
            </div>

            <button class="btn btn-primary" type="submit">Cari</button>
        </form>

        {{-- Chip kategori --}}
        <div class="chips">
            <a class="chip {{ request('kategori') ? '' : 'active' }}" href="{{ route('galeri') }}">Semua</a>
            @foreach ($categories as $category)
                <a class="chip {{ request('kategori') == $category ? 'active' : '' }}"
                   href="{{ route('galeri', ['kategori' => $category]) }}">{{ $category }}</a>
            @endforeach
        </div>

        <div class="card-grid">
            @forelse ($projects as $project)
                <a class="project-card" href="#">
                    <div class="thumb">
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->judul }}">
                        @else
                            <span class="thumb-empty" aria-hidden="true">No image</span>
                        @endif

                        <span class="badge left">{{ $project->kategori }}</span>

                        @if ($project->ada_video)
                            <span class="badge right">▶ Video</span>
                        @endif
                    </div>

                    <div class="card-body">
                        <h3>{{ $project->judul }}</h3>

                        @if ($project->matkul)
                            <p class="meta">{{ $project->matkul }} · {{ $project->tugas }}</p>
                        @else
                            <p class="meta">Di luar tugas kuliah</p>
                        @endif

                        <p class="meta small">{{ $project->periode }}</p>

                        <div class="members">
                            <div class="avatars" aria-hidden="true">
                                @foreach ($project->anggota as $nama)
                                    <span class="avatar">{{ strtoupper(substr($nama, 0, 1)) }}</span>
                                @endforeach
                            </div>
                            <span class="names">{{ implode(', ', $project->anggota) }}</span>
                        </div>
                    </div>
                </a>
            @empty
                <p class="lead">Belum ada project yang ditampilkan.</p>
            @endforelse
        </div>

        {{-- Pagination nanti pakai {{ $projects->links() }} setelah data dari database --}}
    </section>

@endsection
