@extends('layouts.app')

@section('title', 'Beranda | UNITAS')

@section('content')
    {{-- Hero Section --}}
    <section class="hero text-white">
        <div class="position-relative hero-content text-start">
            <h1 class="fw-semibold title">UNITAS</h1>
            <h2 class="fw-normal mb-0 subtitle">UNIT AKTIVITAS MAHASISWA</h2>
            <p class="lead tagline mb-0">Kesatuan, Persatuan, Atau Keutuhan.</p>
        </div>
    </section>

    {{-- Tentang Unitas --}}
    <section class="about-unitas py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h3 class="fw-semibold mb-3 text-primary">Tentang Unitas</h3>
                    <p class="text-muted mb-4">
                        UNITAS (Unit Aktivitas Sistem Informasi) adalah organisasi mahasiswa yang berfokus pada
                        pengembangan potensi dan keterampilan mahasiswa Sistem Informasi melalui berbagai kegiatan dan program unggulan.
                    </p>
                    <p class="text-muted">
                        Kami berkomitmen menciptakan lingkungan yang mendukung pertumbuhan akademik, profesional,
                        dan personal setiap anggota melalui kolaborasi, pembelajaran, dan pengembangan teknologi terdepan.
                    </p>

                    <div class="d-flex align-items-center mt-4">
                        <div class="me-4 text-center">
                            <h4 class="text-primary mb-0 fw-bold">42+</h4>
                            <small class="text-muted">Anggota Aktif</small>
                        </div>
                        <div class="text-center">
                            <h4 class="text-success mb-0 fw-bold">22+</h4>
                            <small class="text-muted">Event Pertahun</small>
                        </div>
                    </div>

                    <a href="#" class="btn btn-outline-primary mt-4">
                        → Pelajari Lebih Lanjut
                    </a>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="{{ asset('images/about/students.jpg') }}" alt="Mahasiswa UNITAS" class="img-fluid rounded-4 shadow">
                </div>
            </div>
        </div>
    </section>

    {{-- Kegiatan Terbaru --}}
    <section class="latest-activities py-5 bg-light">
        <div class="container text-start">
            <h3 class="fw-semibold mb-2 text-primary text-center">Kegiatan Terbaru</h3>
            <p class="text-muted mb-5 text-center">Ikuti berbagai kegiatan menarik yang dirancang untuk mengembangkan kemampuan dan memperluas jaringan profesional Anda</p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ asset('images/events/workshop.jpg') }}" class="card-img-top" alt="Workshop">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">Workshop</span>
                            <h5 class="card-title">Workshop Machine Learning</h5>
                            <p class="card-text text-muted small">Pelajari dasar machine learning dan penerapannya dalam sistem informasi.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ asset('images/events/seminar.jpg') }}" class="card-img-top" alt="Seminar">
                        <div class="card-body">
                            <span class="badge bg-info mb-2">Seminar</span>
                            <h5 class="card-title">Seminar Cyber Security</h5>
                            <p class="card-text text-muted small">Pahami pentingnya keamanan siber dalam era digital saat ini.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ asset('images/events/uiux.jpg') }}" class="card-img-top" alt="Kompetisi UI/UX">
                        <div class="card-body">
                            <span class="badge bg-success mb-2">Kompetisi</span>
                            <h5 class="card-title">Kompetisi UI/UX Design</h5>
                            <p class="card-text text-muted small">Tunjukkan kreativitas dalam menciptakan desain antarmuka yang menarik dan fungsional.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>

            <a href="#" class="btn btn-primary mt-4 px-4">
                <i class="bi bi-grid"></i> Lihat Semua Kegiatan
            </a>
        </div>
    </section>
        {{-- Apa Kata Mereka --}}
    <section class="testimoni py-5">
        <div class="container text-center">
            <h3 class="fw-semibold text-primary mb-2">Apa Kata Mereka</h3>
            <p class="text-muted mb-5">
                Dengarkan pengalaman dan testimoni dari anggota dan alumni UNITAS yang telah merasakan manfaat bergabung dengan organisasi kami
            </p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ asset('images/testimoni/user1.jpg') }}" alt="Sarah Putri" class="rounded-circle me-3" width="55" height="55">
                            <div class="text-start">
                                <h6 class="mb-0 fw-semibold">Sarah Putri</h6>
                                <small class="text-muted">Alumni UNITAS 2023</small>
                            </div>
                        </div>
                        <div class="text-start">
                            <div class="mb-2 text-warning">
                                ★★★★★
                            </div>
                            <p class="text-muted mb-0">"UNITAS memberikan saya kesempatan untuk mengembangkan kemampuan leadership dan technical skills. Pengalaman di sini sangat berharga untuk karir saya di industri teknologi."</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ asset('images/testimoni/user2.jpg') }}" alt="Ahmad Rizki" class="rounded-circle me-3" width="55" height="55">
                            <div class="text-start">
                                <h6 class="mb-0 fw-semibold">Ahmad Rizki</h6>
                                <small class="text-muted">Ketua UNITAS 2024</small>
                            </div>
                        </div>
                        <div class="text-start">
                            <div class="mb-2 text-warning">
                                ★★★★★
                            </div>
                            <p class="text-muted mb-0">"Menjadi bagian dari UNITAS adalah keputusan terbaik selama kuliah. Organisasi ini tidak hanya mengajarkan teknologi, tapi juga nilai-nilai kepemimpinan dan kerjasama tim."</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 p-4 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ asset('images/testimoni/user3.jpg') }}" alt="Dina Maharani" class="rounded-circle me-3" width="55" height="55">
                            <div class="text-start">
                                <h6 class="mb-0 fw-semibold">Dina Maharani</h6>
                                <small class="text-muted">Anggota Divisi Riset</small>
                            </div>
                        </div>
                        <div class="text-start">
                            <div class="mb-2 text-warning">
                                ★★★★★
                            </div>
                            <p class="text-muted mb-0">"Program riset di UNITAS membuka wawasan saya tentang perkembangan teknologi terkini. Saya bisa berkontribusi dalam proyek-proyek inovatif yang berdampak nyata."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Siap Bergabung --}}
    <section class="join-unitas text-white py-5">
        <div class="container text-center">
            <h3 class="fw-semibold mb-2">Siap Bergabung dengan UNITAS?</h3>
            <p class="text-light mb-4">
                Jadilah bagian dari komunitas mahasiswa Sistem Informasi yang dinamis dan inovatif.<br>
                Kembangkan potensi diri dan raih kesuksesan bersama kami!
            </p>
            <div class="d-flex justify-content-center gap-3 mb-5 flex-wrap">
                <a href="#" class="btn btn-success px-4 py-2 rounded-pill fw-medium">Daftar Sekarang</a>
                <a href="#" class="btn btn-outline-light px-4 py-2 rounded-pill fw-medium">Pelajari Lebih Lanjut</a>
            </div>

            <div class="row text-center text-light">
                <div class="col-md-4 mb-3">
                    <i class="bi bi-people-fill fs-2 text-success"></i>
                    <h6 class="fw-semibold mt-2">Komunitas Solid</h6>
                    <small class="text-light">Bergabung dengan 500+ mahasiswa SI terbaik</small>
                </div>
                <div class="col-md-4 mb-3">
                    <i class="bi bi-cpu-fill fs-2 text-warning"></i>
                    <h6 class="fw-semibold mt-2">Inovasi Teknologi</h6>
                    <small class="text-light">Akses ke teknologi dan trend terdepan</small>
                </div>
                <div class="col-md-4 mb-3">
                    <i class="bi bi-award-fill fs-2 text-info"></i>
                    <h6 class="fw-semibold mt-2">Prestasi Gemilang</h6>
                    <small class="text-light">Raih pencapaian dan pengakuan</small>
                </div>
            </div>
        </div>
    </section>
@endsection
