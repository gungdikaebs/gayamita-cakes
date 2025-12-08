<?php
require_once  'method/function.php';

// Konfigurasi pagination
$per_page = 8;
$page = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$offset = ($page - 1) * $per_page;

// Ambil data & total produk
$total_products = get_products_total();
$total_pages = ceil($total_products / $per_page);
$products = get_products_paginated($per_page, $offset);
?>

<main>
    <section>
        <div class="relative w-full h-screen bg-fixed bg-cover bg-center overflow-hidden flex items-center justify-center" style="background-image:url('assets/images/cake-bg-3.png');">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="relative z-10 text-center px-4">
                <h1 class="text-3xl sm:text-4xl md:text-6xl leading-tight font-extrabold text-white mb-4">Ayo Lihat Lihat Produk Yang Ada Di <br> GAYAMITA</h1>
            </div>
        </div>
    </section>
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8 py-20">
        <h2 class="text-3xl font-bold mb-8 text-center">Produk Gayamita Cake</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php foreach ($products as $product): ?>
                <a href="index.php?page=detail-produk&id=<?php echo $product['id']; ?>" class="block bg-white rounded-lg shadow-lg overflow-hidden hover:scale-105 transition-all">
                    <!-- Media Carousel -->
                    <div class="relative bg-gray-100 h-48">
                        <div class="product-carousel" data-product-id="<?php echo $product['id']; ?>">
                            <?php
                            $image_src = (strpos($product['image'], 'http') === 0) ? $product['image'] : 'assets/' . $product['image'];
                            ?>
                            <!-- Image Slide -->
                            <div class="carousel-slide active">
                                <img src="<?php echo $image_src; ?>"
                                    alt="<?php echo htmlspecialchars($product['nama']); ?>"
                                    class="w-full h-48 object-cover">
                            </div>

                            <!-- Video Slide (if exists) -->
                            <?php if (!empty($product['video'])): ?>
                                <div class="carousel-slide">
                                    <video class="w-full h-48 object-cover"
                                        muted
                                        playsinline
                                        preload="metadata"
                                        loop>
                                        <source src="assets/<?php echo htmlspecialchars($product['video']); ?>" type="video/mp4">
                                    </video>
                                </div>

                                <!-- Navigation Buttons -->
                                <button type="button" class="carousel-btn prev-btn absolute left-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full w-8 h-8 flex items-center justify-center shadow-lg z-10 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <button type="button" class="carousel-btn next-btn absolute right-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full w-8 h-8 flex items-center justify-center shadow-lg z-10 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>

                                <!-- Slide Indicators -->
                                <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-1.5 z-10">
                                    <span class="indicator active w-2 h-2 rounded-full bg-white shadow-sm"></span>
                                    <span class="indicator w-2 h-2 rounded-full bg-white/50 shadow-sm"></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($product['nama']); ?></h3>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($product['deskripsi']); ?></p>
                        <span class="text-gray-800 font-bold text-lg">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                        <div class="text-yellow-400 mt-2">
                            <?php
                            $stars = floor($product['rating']);
                            for ($i = 0; $i < $stars; $i++) echo '★';
                            for ($i = $stars; $i < 5; $i++) echo '☆';
                            echo ' (' . $product['rating'] . ')';
                            ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center items-center mt-8 space-x-2">
            <?php if ($page > 1): ?>
                <a href="index.php?page=produk&p=<?php echo $page - 1; ?>" class="px-3 py-2 bg-gray-200 rounded hover:bg-gray-300">&laquo; Prev</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="index.php?page=produk&p=<?php echo $i; ?>" class="px-3 py-2 rounded <?php echo ($i == $page) ? 'bg-primary text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
                <a href="index.php?page=produk&p=<?php echo $page + 1; ?>" class="px-3 py-2 bg-gray-200 rounded hover:bg-gray-300">Next &raquo;</a>
            <?php endif; ?>
        </div>
    </div>
</main>

<style>
    .product-carousel {
        position: relative;
        overflow: hidden;
    }

    .product-carousel .carousel-slide {
        display: none;
    }

    .product-carousel .carousel-slide.active {
        display: block;
    }

    .product-carousel:hover .carousel-btn {
        opacity: 1 !important;
    }

    .indicator {
        transition: all 0.3s ease;
    }

    .indicator.active {
        background-color: white;
        transform: scale(1.2);
    }
</style>

<script>
    // Product Carousel - Tokopedia/Shopee Style
    document.addEventListener('DOMContentLoaded', function() {
        const carousels = document.querySelectorAll('.product-carousel');

        carousels.forEach(carousel => {
            const slides = carousel.querySelectorAll('.carousel-slide');
            const indicators = carousel.querySelectorAll('.indicator');
            const prevBtn = carousel.querySelector('.prev-btn');
            const nextBtn = carousel.querySelector('.next-btn');

            if (slides.length <= 1) return; // Skip if no video

            let currentIndex = 0;
            let autoplayInterval = null;

            function showSlide(index) {
                // Hide all slides
                slides.forEach(slide => {
                    slide.classList.remove('active');
                    const video = slide.querySelector('video');
                    if (video) {
                        video.pause();
                        video.currentTime = 0;
                    }
                });

                // Update indicators
                indicators.forEach(ind => ind.classList.remove('active'));

                // Show current slide
                slides[index].classList.add('active');
                if (indicators[index]) {
                    indicators[index].classList.add('active');
                }

                // Play video if current slide has video
                const currentVideo = slides[index].querySelector('video');
                if (currentVideo) {
                    currentVideo.play().catch(() => {});
                }

                currentIndex = index;
            }

            function nextSlide() {
                const next = (currentIndex + 1) % slides.length;
                showSlide(next);
            }

            function prevSlide() {
                const prev = (currentIndex - 1 + slides.length) % slides.length;
                showSlide(prev);
            }

            // Button handlers
            if (nextBtn) {
                nextBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    nextSlide();
                    resetAutoplay();
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    prevSlide();
                    resetAutoplay();
                });
            }

            // Hover to play video/autoplay
            carousel.addEventListener('mouseenter', () => {
                const currentVideo = slides[currentIndex].querySelector('video');
                if (currentVideo) {
                    currentVideo.play().catch(() => {});
                } else {
                    // Auto-advance images
                    autoplayInterval = setInterval(nextSlide, 3000);
                }
            });

            carousel.addEventListener('mouseleave', () => {
                // Pause all videos
                slides.forEach(slide => {
                    const video = slide.querySelector('video');
                    if (video) video.pause();
                });

                // Clear autoplay
                if (autoplayInterval) {
                    clearInterval(autoplayInterval);
                    autoplayInterval = null;
                }

                // Reset to first slide
                showSlide(0);
            });

            function resetAutoplay() {
                if (autoplayInterval) {
                    clearInterval(autoplayInterval);
                    const currentVideo = slides[currentIndex].querySelector('video');
                    if (!currentVideo) {
                        autoplayInterval = setInterval(nextSlide, 3000);
                    }
                }
            }
        });
    });
</script>