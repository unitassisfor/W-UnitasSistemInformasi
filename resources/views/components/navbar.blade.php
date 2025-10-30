<nav class="navbar navbar-expand-lg navbar-light bg-white shadow py-0">
    <div class="container">
        {{-- Logo --}}
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/LogoUnitasSistemInformasi.png') }}" alt="Logo" width="60" height="60" class="me-2 rounded-circle">
        </a>

        {{-- Tombol toggle untuk mode mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu navigasi --}}
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav fw-semibold align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active text-primary' : 'text-primary' }}" href="{{ url('/') }}">
                        Beranda
                        @if (request()->is('/')) <span class="underline"></span> @endif
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link {{ request()->is('tentang') ? 'active text-primary' : 'text-primary' }}" href="{{ url('/tentang') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('devisi') ? 'active text-primary' : 'text-primary' }}" href="{{ url('/devisi') }}">Devisi</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('kegiatan') ? 'active text-primary' : 'text-primary' }}" href="{{ url('/kegiatan') }}">Kegiatan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('galeri') ? 'active text-primary' : 'text-primary' }}" href="{{ url('/galeri') }}">Galeri</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('bergabung') ? 'active text-primary' : 'text-primary' }}" href="{{ url('/bergabung') }}">Bergabung</a></li>
            </ul>
        </div>
    </div>
</nav>
