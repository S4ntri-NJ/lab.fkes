<!-- BERITA & INFORMASI -->
<section id="berita" class="section-padding">
    <div class="container">

        <h2 class="text-center mb-4">Berita & Informasi</h2>

        <!-- TAB MENU -->
        <ul class="nav nav-tabs justify-content-center mb-4" id="beritaTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-berita" type="button">
                    <i class="far fa-newspaper"></i> Berita
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pengumuman" type="button">
                    <i class="fas fa-bullhorn"></i> Pengumuman
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-agenda" type="button">
                    <i class="fas fa-calendar-alt"></i> Agenda
                </button>
            </li>
        </ul>

        <!-- TAB CONTENT -->
        <div class="tab-content">

            <!-- TAB BERITA -->
            <div class="tab-pane fade show active" id="tab-berita">
                <div class="card shadow-sm p-4">

                    <div class="news-grid">

                        @forelse ($beritas->where('kategori', 'news') as $item)
                            <div class="news-card">

                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                                    class="news-image">

                                <div class="news-content">

                                    <span class="news-category category-news">
                                        {{ $item->kategori }}
                                    </span>

                                    <h3>{{ $item->judul }}</h3>

                                    <p>{{ \Illuminate\Support\Str::limit($item->deskripsi, 100) }}</p>

                                    <div class="news-meta">
                                        <div class="news-date">
                                            <i class="far fa-calendar"></i>
                                            {{ $item->tanggal }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <p class="text-center">Belum ada berita</p>
                        @endforelse

                    </div>
                </div>
            </div>

            <!-- TAB PENGUMUMAN -->
            <div class="tab-pane fade" id="tab-pengumuman">
                <div class="card shadow-sm p-4">
                    <div class="announcement-list">

                        @forelse ($beritas->where('kategori', 'announcement') as $item)
                            <div class="announcement-item">

                                <div class="announcement-header">
                                    <h4>{{ $item->judul }}</h4>

                                    <!-- Badge otomatis -->
                                    <span class="announcement-badge">
                                        PENGUMUMAN
                                    </span>
                                </div>

                                <p>{{ $item->deskripsi }}</p>

                                <div class="news-date mt-2">
                                    <i class="far fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                </div>

                            </div>
                        @empty
                            <p>Tidak ada pengumuman</p>
                        @endforelse

                    </div>
                </div>
            </div>

            <!-- TAB AGENDA -->
            <div class="tab-pane fade" id="tab-agenda">
                <div class="card shadow-sm p-4">
                    <div class="agenda-section">
                        <div class="agenda-timeline">

                            @forelse ($beritas->where('kategori', 'agenda') as $item)
                                <div class="agenda-item">

                                    <div class="agenda-date">
                                        <div class="date-day">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d') }}
                                        </div>
                                        <div class="date-month">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->format('M') }}
                                        </div>
                                    </div>

                                    <div class="agenda-content">
                                        <h4>{{ $item->judul }}</h4>
                                        <p>{{ $item->deskripsi }}</p>

                                        <div class="agenda-time">
                                            <i class="far fa-clock"></i>
                                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                        </div>
                                    </div>

                                </div>
                            @empty
                                <p>Tidak ada agenda</p>
                            @endforelse

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
