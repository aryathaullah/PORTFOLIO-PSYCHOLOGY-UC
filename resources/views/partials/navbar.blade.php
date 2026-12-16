<nav class="nav" aria-label="Menu utama">
    <div class="nav-bar">
        <a class="brand" href="{{ route('galeri') }}">
            <span class="brand-logo">PSY</span>
            Portofolio Psikologi UC
        </a>

        <div class="menu">
            {{-- Menu PENGUNJUNG, nanti ditambah @auth untuk mahasiswa/dosen/superadmin --}}
            <a class="btn btn-light" href="#">Login Akun UC</a>
        </div>
    </div>
</nav>
