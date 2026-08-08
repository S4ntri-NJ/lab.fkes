    <!-- GALERI -->
    <section id="galeri" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Galeri Kegiatan</h2>

            <!-- TAB MENU -->
            <ul class="nav nav-tabs justify-content-center mb-4">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-foto">
                        Foto Kegiatan
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-video">
                        Video Kegiatan
                    </button>
                </li>
            </ul>

            <!-- TAB CONTENT -->
            <div class="tab-content">

                <!-- TAB FOTO -->
                <div class="tab-pane fade show active" id="tab-foto">
                    <div class="row g-3">
                        @foreach ($galeri->where('tipe', 'foto') as $g)
                            <div class="col-md-4">
                                <div class="galeri-item"
                                    onclick="showGalleryImage('{{ asset('storage/' . $g->foto) }}', '{{ $g->judul }}')">

                                    <img src="{{ asset('storage/' . $g->foto) }}" alt="{{ $g->judul }}"
                                        class="img-fluid">

                                    <div class="galeri-caption">{{ $g->judul }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- TAB VIDEO -->
                <div class="tab-pane fade" id="tab-video">
                    <div class="row g-3">
                        @foreach ($galeri->where('tipe', 'video') as $g)
                            <div class="col-md-6">
                                <div class="video-item">
                                    <div class="ratio ratio-16x9">
                                        <div class="ratio ratio-16x9">
                                            <iframe src="https://www.youtube.com/embed/{{ $g->link_video }}"
                                                frameborder="0" allowfullscreen>
                                            </iframe>
                                        </div>
                                    </div>
                                    <div class="video-caption mt-2">{{ $g->judul }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
