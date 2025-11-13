@extends('layouts.app')

@section('title', 'Tentang Unitas | UNITAS')

@section('content')
<!-- Header Section -->
<section class="hero-section text-center text-white" style="background: url('../images/background/bacgrkoundunindra.png') center/cover no-repeat; padding: 50px 0;">
    <div class="Scontainer">
        <h1 class="fw-bold display-5">Sejarah</h1>
    </div>
</section>

<!-- Sejarah Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <h3 class="fw-bold mb-3">Sejarah UNITAS</h3>
                <p>UNITAS (Unit Aktivitas Sistem Informasi) didirikan pada tahun 2018 sebagai wadah bagi mahasiswa Sistem Informasi untuk mengembangkan potensi akademik dan non-akademik.</p>
                <p>Berawal dari inisiatif sekelompok mahasiswa yang ingin menciptakan komunitas yang solid dan saling mendukung, UNITAS kini telah berkembang menjadi organisasi yang aktif dalam berbagai kegiatan kampus.</p>
                <p>Dengan lebih dari 200 anggota aktif, UNITAS terus berkomitmen untuk menjadi jembatan antara dunia akademik dan industri teknologi informasi.</p>
                <div class="d-flex mt-4 gap-5">
                    <div class="text-center">
                        <h5 class="fw-bold text-primary">6+</h5>
                        <small>Tahun Berdiri</small>
                    </div>
                    <div class="text-center">
                        <h5 class="fw-bold text-success">200+</h5>
                        <small>Anggota Aktif</small>
                    </div>
                    <div class="text-center">
                        <h5 class="fw-bold text-warning">50+</h5>
                        <small>Event Tahunan</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-center position-relative">
                <img src="/assets/img/unitas-team.jpg" class="img-fluid rounded shadow" alt="Sejarah UNITAS">
                <div class="position-absolute bg-primary text-white rounded px-3 py-2" style="bottom: 10px; right: 20px;">2018 <br> Tahun Berdiri</div>
            </div>
        </div>
    </div>
</section>

<!-- Visi & Misi Section -->
<section class="bg-light py-5">
    <div class="container text-center">
        <h3 class="fw-bold mb-4">Visi & Misi</h3>
        <p class="text-muted mb-5">Komitmen kami dalam mengembangkan mahasiswa Sistem Informasi yang berkualitas</p>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-start">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-eye-fill text-primary fs-3 me-2"></i>
                            <h5 class="fw-bold mb-0">Visi</h5>
                        </div>
                        <p class="mb-0">Menjadi organisasi mahasiswa terdepan dalam mengembangkan potensi akademik dan non-akademik mahasiswa Sistem Informasi yang berintegritas, inovatif, dan berdaya saing tinggi di era digital.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-start">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-bullseye text-success fs-3 me-2"></i>
                            <h5 class="fw-bold mb-0">Misi</h5>
                        </div>
                        <ul class="list-unstyled mb-0">
                            <li><i class="bi bi-check2-circle text-success me-2"></i> Menyelenggarakan kegiatan akademik yang relevan dan berkualitas.</li>
                            <li><i class="bi bi-check2-circle text-success me-2"></i> Mengembangkan soft skills dan leadership mahasiswa.</li>
                            <li><i class="bi bi-check2-circle text-success me-2"></i> Membangun jaringan dengan industri teknologi informasi.</li>
                            <li><i class="bi bi-check2-circle text-success me-2"></i> Menciptakan lingkungan belajar yang kolaboratif dan inovatif.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nilai & Budaya Organisasi -->
<section class="py-5">
    <div class="container text-center">
        <h3 class="fw-bold mb-4">Nilai & Budaya Organisasi</h3>
        <p class="text-muted mb-5">Nilai-nilai fundamental yang menjadi landasan dalam setiap aktivitas UNITAS</p>
        <div class="row g-4">
            @php
                $values = [
                    ['icon' => 'lightbulb-fill', 'title' => 'Inovasi', 'desc' => 'Selalu mencari cara baru dan kreatif dalam menyelesaikan masalah dan mengembangkan ide-ide segar.'],
                    ['icon' => 'people-fill', 'title' => 'Kolaborasi', 'desc' => 'Bekerja sama dengan semangat tim yang solid untuk mencapai tujuan bersama.'],
                    ['icon' => 'shield-check', 'title' => 'Integritas', 'desc' => 'Menjunjung tinggi kejujuran, transparansi, dan tanggung jawab dalam setiap tindakan.'],
                    ['icon' => 'award-fill', 'title' => 'Ekselen', 'desc' => 'Berkomitmen untuk memberikan yang terbaik dalam setiap kegiatan dan pencapaian.'],
                    ['icon' => 'heart-fill', 'title' => 'Empati', 'desc' => 'Memahami dan peduli terhadap kebutuhan serta perkembangan setiap anggota.'],
                    ['icon' => 'book-half', 'title' => 'Pembelajaran', 'desc' => 'Terus belajar dan berkembang untuk menghadapi tantangan di masa depan.'],
                ];
            @endphp

            @foreach ($values as $val)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-start">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-{{ $val['icon'] }} text-primary fs-3 me-2"></i>
                                <h6 class="fw-bold mb-0">{{ $val['title'] }}</h6>
                            </div>
                            <p class="text-muted small mb-0">{{ $val['desc'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Galeri Kegiatan -->
<section class="bg-light py-5">
    <div class="container text-center">
        <h3 class="fw-bold mb-4">Galeri Kegiatan</h3>
        <p class="text-muted mb-4">Dokumentasi berbagai kegiatan dan pencapaian anggota UNITAS</p>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <img src="/assets/img/galeri1.jpg" class="card-img-top" alt="Galeri UNITAS">
                    <div class="card-body text-start">
                        <p class="small mb-0">Berkomitmen untuk memberikan yang terbaik dalam setiap kegiatan dan pencapaian.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <img src="/assets/img/galeri2.jpg" class="card-img-top" alt="Galeri UNITAS">
                    <div class="card-body text-start">
                        <p class="small mb-0">Memahami dan peduli terhadap kebutuhan serta perkembangan setiap anggota.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <img src="/assets/img/galeri3.jpg" class="card-img-top" alt="Galeri UNITAS">
                    <div class="card-body text-start">
                        <p class="small mb-0">Terus belajar dan berkembang untuk menghadapi tantangan di masa depan.</p>
                    </div>
                </div>
            </div>
        </div>
        <a href="#" class="btn btn-primary mt-4 px-4">Lihat Galeri Lengkap</a>
    </div>
</section>
@endsection
