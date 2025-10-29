<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Klinik Utama Rawat Inap Hans Louis</title>
  <!-- Include Google Fonts for Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <!-- Include Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Include @tailwindplus/elements for dialog functionality -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
  <!-- Include Swiper CSS and JS for carousel -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <!-- Custom CSS for enhanced styling and interactivity -->
  <style>
    /* Enhanced styles for elegance and reduced white space */
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(to bottom, #f0f9ff, #e0f2fe);
      transition: background 0.3s ease;
    }
    .dark body {
      background: linear-gradient(to bottom, #1f2937, #0f172a);
    }

    /* Navigation enhancements */
    nav a {
      transition: color 0.2s ease, transform 0.2s ease;
    }
    nav a:hover {
      color: #3b82f6;
      transform: translateY(-1px);
    }

    /* Hero section animations */
    .hero-text {
      animation: fadeInUp 0.6s ease-out;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Image hover effects */
    .hover-zoom img {
      transition: transform 0.3s ease;
    }
    .hover-zoom:hover img {
      transform: scale(1.03);
    }

    /* Team member cards */
    .team-member {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .team-member:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .team-member img {
      transition: filter 0.3s ease, transform 0.3s ease;
    }
    .team-member:hover img {
      filter: brightness(1.05);
      transform: scale(1.05);
    }

    /* Button styles */
    .btn-primary {
      background: linear-gradient(to right, #3b82f6, #1d4ed8);
      transition: background 0.2s ease, transform 0.2s ease;
    }
    .btn-primary:hover {
      background: linear-gradient(to right, #1d4ed8, #1e40af);
      transform: scale(1.03);
    }

    /* Blog article hover */
    article {
      transition: transform 0.3s ease;
    }
    article:hover {
      transform: translateY(-5px);
    }

    /* Footer social icons */
    footer a svg {
      transition: transform 0.2s ease, color 0.2s ease;
    }
    footer a:hover svg {
      transform: scale(1.1);
      color: #3b82f6;
    }

    /* Smooth scrolling */
    html {
      scroll-behavior: smooth;
    }

    /* Hero Section Background */
    .hero-parallax {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      transform: scale(1);
      will-change: transform;
    }
    @media (prefers-reduced-motion: no-preference) {
      .hero-parallax {
        animation: subtleScale 30s ease-in-out infinite alternate;
      }
    }
    @keyframes subtleScale {
      0% { transform: scale(1); }
      100% { transform: scale(1.02); }
    }

    /* Hero Text Animation */
    .hero-text > * {
      opacity: 0;
      transform: translateY(10px);
      animation: fadeInUp 0.6s ease-out forwards;
    }
    .hero-text h1 { animation-delay: 0.1s; }
    .hero-text p:nth-child(2) { animation-delay: 0.2s; }
    .hero-text p:nth-child(3) { animation-delay: 0.3s; }
    .hero-text .btn-primary { animation-delay: 0.4s; }

    /* Hero Images Animation */
    .hero-zoom img {
      opacity: 0;
      transform: scale(0.95);
      animation: zoomIn 0.6s ease-out forwards;
    }
    .hero-zoom:nth-child(1) img { animation-delay: 0.2s; }
    .hero-zoom:nth-child(2) img { animation-delay: 0.3s; }
    .hero-zoom:nth-child(3) img { animation-delay: 0.4s; }
    @keyframes zoomIn {
      to { opacity: 1; transform: scale(1); }
    }

    /* Service Card Flip */
    .service-card {
      perspective: 1000px;
      height: 180px;
    }
    .service-card-inner {
      position: relative;
      width: 100%;
      height: 100%;
      transition: transform 0.4s;
      transform-style: preserve-3d;
    }
    .service-card:hover .service-card-inner {
      transform: rotateY(180deg);
    }
    .service-card-front, .service-card-back {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
      padding: 0.75rem;
      border-radius: 0.375rem;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .service-card-back {
      transform: rotateY(180deg);
      background: linear-gradient(to right, #3b82f6, #1e40af);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    /* Team Slide-In */
    .team-member {
      opacity: 0;
      transform: translateX(-20px);
      transition: opacity 0.4s ease, transform 0.4s ease;
    }
    .team-member.visible {
      opacity: 1;
      transform: translateX(0);
    }
    .team-member:hover {
      transform: translateY(-3px) scale(1.03);
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    /* Blog Staggered Fade */
    .blog-article {
      opacity: 0;
      transform: translateY(10px);
      transition: opacity 0.4s ease, transform 0.4s ease;
    }
    .blog-article.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* Footer Pulse and Fade-In */
    .footer-icon {
      transition: transform 0.2s ease;
    }
    .footer-icon:hover {
      animation: pulse 0.8s infinite;
    }
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }
    footer {
      opacity: 0;
      transition: opacity 0.4s ease;
    }
    footer.visible {
      opacity: 1;
    }

    /* Swiper Styles */
    .swiper-button-prev,
    .swiper-button-next {
      opacity: 0;
      transition: opacity 0.2s ease;
      width: 1.25rem; /* Ukuran lebih kecil: 20px */
      height: 1.25rem;
      background-size: contain;
      --swiper-navigation-size: 0.75rem; /* Ukuran panah lebih kecil */
    }
    .swiper:hover .swiper-button-prev,
    .swiper:hover .swiper-button-next,
    .swiper-button-prev:hover,
    .swiper-button-next:hover {
      opacity: 1;
    }
    .swiper-button-prev {
      left: 0.5rem; /* Jarak dari tepi */
    }
    .swiper-button-next {
      right: 0.5rem; /* Jarak dari tepi */
    }
    @media (max-width: 640px) {
      .swiper-button-prev,
      .swiper-button-next {
        width: 1rem; /* Lebih kecil di layar kecil */
        height: 1rem;
        --swiper-navigation-size: 0.6rem;
      }
      .swiper-button-prev {
        left: 0.25rem;
      }
      .swiper-button-next {
        right: 0.25rem;
      }
    }
    .swiper {
      padding-bottom: 1rem; /* Kurangi padding untuk ruang yang lebih ringkas */
    }

    /* Accessibility: Reduce Motion */
    @media (prefers-reduced-motion: reduce) {
      .hero-parallax, .service-card-inner, .team-member, .blog-article, .footer-icon, footer {
        animation: none !important;
        transition: none !important;
        transform: none !important;
        opacity: 1 !important;
      }
    }
  </style>
  <!-- Dark mode toggle script -->
  <script>
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>
  <!-- Swiper initialization script -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const swiperConfig = {
        slidesPerView: 1,
        spaceBetween: 16,
        loop: true,
        autoplay: {
          delay: 4000,
          disableOnInteraction: false,
        },
        navigation: {},
        breakpoints: {
          640: {
            slidesPerView: 2,
            spaceBetween: 12,
          },
          1024: {
            slidesPerView: 4,
            spaceBetween: 16,
          },
        },
      };

      new Swiper('.swiper-medis', {
        ...swiperConfig,
        navigation: { nextEl: '.swiper-button-next-medis', prevEl: '.swiper-button-prev-medis' },
      });

      new Swiper('.swiper-farmasi', {
        ...swiperConfig,
        navigation: { nextEl: '.swiper-button-next-farmasi', prevEl: '.swiper-button-prev-farmasi' },
      });

      new Swiper('.swiper-admin-penunjang', {
        ...swiperConfig,
        navigation: { nextEl: '.swiper-button-next-admin-penunjang', prevEl: '.swiper-button-prev-admin-penunjang' },
      });
    });
  </script>
  <!-- JavaScript for Animations -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const teamMembers = document.querySelectorAll('.team-member');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.classList.add('visible');
            }, index * 100);
          }
        });
      }, { threshold: 0.1 });
      teamMembers.forEach(member => observer.observe(member));

      const blogArticles = document.querySelectorAll('.blog-article');
      const blogObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.classList.add('visible');
            }, index * 200);
          }
        });
      }, { threshold: 0.1 });
      blogArticles.forEach(article => blogObserver.observe(article));

      const footer = document.querySelector('footer');
      const footerObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
          }
        });
      }, { threshold: 0.1 });
      footerObserver.observe(footer);
    });
  </script>
</head>
<body class="bg-blue dark:bg-gray-900">
  <!-- Header -->
  <header class="absolute inset-x-0 top-0 z-50">
    <nav aria-label="Global" class="mx-auto flex max-w-7xl items-center justify-between p-4 lg:px-8">
      <div class="flex lg:flex-1">
        <a href="#" class="-m-1.5 p-1.5">
          <span class="sr-only">Klinik Utama Rawat Inap Hans Louis</span>
          <img src="images/LogoKlinik.png" alt="Hans Louis Logo" class="h-12 w-auto dark:hidden" />
          <img src="images/LogoKlinik.png" alt="Hans Louis Logo" class="h-12 w-auto hidden dark:block" />
        </a>
      </div>
      <div class="flex lg:hidden">
        <button type="button" command="show-modal" commandfor="mobile-menu" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700 dark:text-gray-200">
          <span class="sr-only">Open main menu</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </button>
      </div>
      <div class="hidden lg:flex lg:gap-x-12">
        <a href="#services" class="text-sm font-semibold text-gray-900 dark:text-white">Layanan</a>
        <a href="#about" class="text-sm font-semibold text-gray-900 dark:text-white">Tentang Kami</a>
        <a href="#team" class="text-sm font-semibold text-gray-900 dark:text-white">Tim Kami</a>
        <a href="#contact" class="text-sm font-semibold text-gray-900 dark:text-white">Kontak</a>
      </div>
      <div class="hidden lg:flex lg:flex-1 lg:justify-end">
        <a href="#appointment" class="text-sm font-semibold text-gray-900 dark:text-white">Buat Janji Temu <span aria-hidden="true">&rarr;</span></a>
      </div>
    </nav>
    <el-dialog>
      <dialog id="mobile-menu" class="backdrop:bg-transparent lg:hidden">
        <div tabindex="0" class="fixed inset-0 focus:outline-none">
          <el-dialog-panel class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white p-4 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10 dark:bg-gray-900 dark:sm:ring-gray-100/10">
            <div class="flex items-center justify-between">
              <a href="#" class="-m-1.5 p-1.5">
                <span class="sr-only">Klinik Utama Rawat Inap Hans Louis</span>
                <img src="images/LogoKlinik.png" alt="Hans Louis Logo" class="h-12 w-auto dark:hidden" />
                <img src="images/LogoKlinik.png" alt="Hans Louis Logo" class="h-12 w-auto hidden dark:block" />
              </a>
              <button type="button" command="close" commandfor="mobile-menu" class="-m-2.5 rounded-md p-2.5 text-gray-700 dark:text-gray-200">
                <span class="sr-only">Close menu</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                  <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="mt-6 flow-root">
              <div class="-my-6 divide-y divide-gray-500/10 dark:divide-white/10">
                <div class="space-y-2 py-6">
                  <a href="#services" class="-mx-3 block rounded-lg px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50 dark:text-white dark:hover:bg-white/5">Layanan</a>
                  <a href="#about" class="-mx-3 block rounded-lg px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50 dark:text-white dark:hover:bg-white/5">Tentang Kami</a>
                  <a href="#team" class="-mx-3 block rounded-lg px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50 dark:text-white dark:hover:bg-white/5">Tim Kami</a>
                  <a href="#contact" class="-mx-3 block rounded-lg px-3 py-2 text-base font-semibold text-gray-900 hover:bg-gray-50 dark:text-white dark:hover:bg-white/5">Kontak</a>
                </div>
                <div class="py-6">
                  <a href="#appointment" class="-mx-3 block rounded-lg px-3 py-2.5 text-base font-semibold text-gray-900 hover:bg-gray-50 dark:text-white dark:hover:bg-white/5">Buat Janji Temu</a>
                </div>
              </div>
            </div>
          </el-dialog-panel>
        </div>
      </dialog>
    </el-dialog>
  </header>

  <main class="isolate">
    <!-- Hero section -->
    <div class="relative isolate -z-10">
      <svg aria-hidden="true" class="hero-parallax absolute inset-x-0 top-0 -z-10 h-64 w-full stroke-gray-200 dark:stroke-white/10">
        <defs>
          <pattern id="grid-pattern" width="200" height="200" x="50%" y="-1" patternUnits="userSpaceOnUse">
            <path d="M.5 200V.5H200" fill="none" />
          </pattern>
        </defs>
        <svg x="50%" y="-1" class="overflow-visible fill-gray-50 dark:fill-gray-800">
          <path d="M-200 0h201v201h-201Z M600 0h201v201h-201Z M-400 600h201v201h-201Z M200 800h201v201h-201Z" stroke-width="0" />
        </svg>
        <rect width="100%" height="100%" fill="url(#grid-pattern)" stroke-width="0" />
      </svg>
      <div aria-hidden="true" class="absolute top-0 right-0 left-1/2 -z-10 -ml-24 transform-gpu overflow-hidden blur-3xl lg:ml-24 xl:ml-48">
        <div class="aspect-801/1036 w-200 bg-gradient-to-tr from-blue-400 to-teal-400 opacity-30"></div>
      </div>
      <div class="overflow-hidden">
        <div class="mx-auto max-w-7xl px-4 pt-24 pb-16 sm:pt-40 lg:px-8 lg:pt-24">
          <div class="mx-auto max-w-2xl gap-x-14 lg:mx-0 lg:flex lg:max-w-none lg:items-center">
            <div class="relative w-full lg:max-w-xl lg:shrink-0 xl:max-w-2xl hero-text">
              <h1 class="text-4xl font-semibold tracking-tight text-gray-900 sm:text-6xl dark:text-white">Klinik Utama Rawat Inap Hans Louis</h1>
              <p class="mt-6 text-lg font-medium text-gray-500 sm:max-w-md sm:text-xl lg:max-w-none dark:text-gray-400">"Melayani dengan hati, solusi lengkap untuk kesehatan keluarga anda"</p>
              <p class="mt-4 text-base leading-7 text-gray-700 dark:text-gray-400">Klinik Utama Rawat Inap Hans Louis merupakan fasilitas layanan kesehatan yang berkomitmen memberikan pelayanan medis profesional, aman, dan terjangkau bagi masyarakat, khususnya kelas menengah ke bawah.</p>
              <a href="#contact" class="mt-6 inline-block px-6 py-3 text-white font-semibold rounded-md shadow-md btn-primary">Buat Janji Sekarang</a>
            </div>
            <div class="mt-12 flex justify-end gap-6 sm:-mt-44 sm:justify-start sm:pl-20 lg:mt-0 lg:pl-0">
              <div class="ml-auto w-36 flex-none space-y-6 pt-24 sm:ml-0 sm:pt-64 lg:order-last lg:pt-28 xl:pt-64 hero-zoom">
                <div class="relative hover-zoom">
                  <img src="images/memeriksa.webp" alt="Dokter memeriksa pasien" class="aspect-2/3 w-full rounded-md bg-gray-900/5 object-cover shadow-lg dark:bg-gray-700/5" />
                  <div class="pointer-events-none absolute inset-0 rounded-md ring-1 ring-gray-900/10 ring-inset dark:ring-white/10"></div>
                </div>
              </div>
              <div class="mr-auto w-36 flex-none space-y-6 sm:mr-0 sm:pt-40 lg:pt-28 hero-zoom">
                <div class="relative hover-zoom">
                  <img src="images/ruangrawat.jpg" alt="Ruang rawat inap" class="aspect-2/3 w-full rounded-md bg-gray-900/5 object-cover shadow-lg dark:bg-gray-700/5" />
                  <div class="pointer-events-none absolute inset-0 rounded-md ring-1 ring-gray-900/10 ring-inset dark:ring-white/10"></div>
                </div>
                <div class="relative hover-zoom">
                  <img src="images/laboratoriumklinik.jpg" alt="Laboratorium" class="aspect-2/3 w-full rounded-md bg-gray-900/5 object-cover shadow-lg dark:bg-gray-700/5" />
                  <div class="pointer-events-none absolute inset-0 rounded-md ring-1 ring-gray-900/10 ring-inset dark:ring-white/10"></div>
                </div>
              </div>
              <div class="w-36 flex-none space-y-6 pt-24 sm:pt-0 hero-zoom">
                <div class="relative hover-zoom">
                  <img src="images/medis.jpg" alt="Tim medis" class="aspect-2/3 w-full rounded-md bg-gray-900/5 object-cover shadow-lg dark:bg-gray-700/5" />
                  <div class="pointer-events-none absolute inset-0 rounded-md ring-1 ring-gray-900/10 ring-inset dark:ring-white/10"></div>
                </div>
                <div class="relative hover-zoom">
                  <img src="images/apotek.jpg" alt="Apotek" class="aspect-2/3 w-full rounded-md bg-gray-900/5 object-cover shadow-lg dark:bg-gray-700/5" />
                  <div class="pointer-events-none absolute inset-0 rounded-md ring-1 ring-gray-900/10 ring-inset dark:ring-white/10"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content section (Misi) -->
    <div id="about" class="mx-auto mt-16 max-w-7xl px-4 sm:mt-24 lg:px-8 xl:-mt-4">
      <div class="mx-auto max-w-2xl lg:mx-0 lg:max-w-none">
        <h2 class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl dark:text-white">Visi dan Misi Kami</h2>
        <div class="mt-6 flex flex-col gap-x-6 gap-y-12 lg:flex-row">
          <div class="lg:w-full lg:max-w-2xl lg:flex-auto">
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Visi</h3>
            <p class="mt-2 text-base leading-7 text-gray-700 dark:text-gray-400">Menjadikan Klinik Utama Rawat Inap Hans Louis sebagai pusat pelayanan kesehatan secara profesional, bermutu tinggi, berkarakter, dan mampu bersaing secara global. Menjadikan klinik sebagai pelayanan yang dapat membantu masyarakat mengatasi masalah kesehatan secara profesional, berkarakter, dan kompetitif.</p>
            <h3 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">Misi</h3>
            <ul class="mt-2 list-disc pl-5 text-base leading-7 text-gray-700 dark:text-gray-400">
              <li>Menyelenggarakan pelayanan kesehatan yang bermutu tinggi dan terjangkau bagi masyarakat.</li>
              <li>Menyelenggarakan pelayanan kesehatan sesuai dengan kebutuhan umat dan berkarakter.</li>
              <li>Mengembangkan profesionalisme sumber daya karyawan sesuai kebutuhan pelayanan, serta membekali nilai-nilai etos kerja dan beretika dalam pelayanan.</li>
            </ul>
          </div>
          <div class="lg:flex lg:flex-auto lg:justify-center">
            <dl class="w-64 space-y-6 xl:w-80">
              <div class="flex flex-col-reverse gap-y-4">
                <dt class="text-base leading-7 text-gray-600 dark:text-gray-400">Pasien yang Dilayani Setiap Tahun</dt>
                <dd class="text-4xl font-semibold tracking-tight text-gray-900 dark:text-white">10,000+</dd>
              </div>
              <div class="flex flex-col-reverse gap-y-4">
                <dt class="text-base leading-7 text-gray-600 dark:text-gray-400">Dokter Spesialis</dt>
                <dd class="text-4xl font-semibold tracking-tight text-gray-900 dark:text-white">50+</dd>
              </div>
              <div class="flex flex-col-reverse gap-y-4">
                <dt class="text-base leading-7 text-gray-600 dark:text-gray-400">Tahun Beroperasi</dt>
                <dd class="text-4xl font-semibold tracking-tight text-gray-900 dark:text-white">15+</dd>
              </div>
            </dl>
          </div>
        </div>
      </div>
    </div>

    <!-- Image section -->
    <div class="mt-16 sm:mt-24 xl:mx-auto xl:max-w-7xl xl:px-8 hover-zoom">
      <img src="images/depanklinik.jpg" alt="Fasilitas Klinik" class="aspect-5/2 w-full object-cover outline-1 -outline-offset-1 outline-black/5 xl:rounded-md dark:outline-white/10 shadow-lg" />
    </div>

    <!-- Feature section (Nilai-nilai / Layanan) -->
    <div id="services" class="mx-auto mt-16 max-w-7xl px-4 sm:mt-24 lg:px-8">
      <div class="mx-auto max-w-2xl lg:mx-0">
        <h2 class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl dark:text-white">Layanan Kami</h2>
        <p class="mt-4 text-base leading-7 text-gray-700 dark:text-gray-300">Kami menyediakan berbagai layanan kesehatan berkualitas untuk memenuhi kebutuhan Anda.</p>
      </div>
      <dl class="mx-auto mt-12 grid max-w-2xl grid-cols-1 gap-x-6 gap-y-12 text-base sm:grid-cols-2 lg:mx-0 lg:max-w-none lg:grid-cols-3">
        <div class="service-card">
          <div class="service-card-inner">
            <div class="service-card-front bg-white dark:bg-gray-800">
              <dt class="font-semibold text-gray-900 dark:text-white">Spesialis Kandungan dan Kebidanan (Obgyn)</dt>
              <dd class="mt-1 text-gray-600 dark:text-gray-400">Konsultasi kehamilan, pemeriksaan USG, program kehamilan, dan penanganan keluhan sistem reproduksi wanita.</dd>
            </div>
            <div class="service-card-back">
              <p>Hubungi kami untuk konsultasi kehamilan yang aman dan nyaman!</p>
            </div>
          </div>
        </div>
        <div class="service-card">
          <div class="service-card-inner">
            <div class="service-card-front bg-white dark:bg-gray-800">
              <dt class="font-semibold text-gray-900 dark:text-white">Spesialis Penyakit Dalam</dt>
              <dd class="mt-1 text-gray-600 dark:text-gray-400">Penanganan penyakit kronis seperti diabetes, hipertensi, asma, kolesterol, serta konsultasi pengobatan lanjutan.</dd>
            </div>
            <div class="service-card-back">
              <p>Atasi penyakit kronis dengan pengobatan profesional dari kami!</p>
            </div>
          </div>
        </div>
        <div class="service-card">
          <div class="service-card-inner">
            <div class="service-card-front bg-white dark:bg-gray-800">
              <dt class="font-semibold text-gray-900 dark:text-white">Dokter Gigi</dt>
              <dd class="mt-1 text-gray-600 dark:text-gray-400">Pemeriksaan gigi dan mulut, penambalan, pembersihan karang gigi, cabut gigi, serta perawatan gigi lainnya.</dd>
            </div>
            <div class="service-card-back">
              <p>Senyum sehat dimulai dari perawatan gigi kami!</p>
            </div>
          </div>
        </div>
        <div class="service-card">
          <div class="service-card-inner">
            <div class="service-card-front bg-white dark:bg-gray-800">
              <dt class="font-semibold text-gray-900 dark:text-white">Pelayanan Gawat Darurat (IGD) 24 Jam</dt>
              <dd class="mt-1 text-gray-600 dark:text-gray-400">Penanganan kasus gawat darurat medis, pertolongan pertama pada kecelakaan, dan rujukan jika diperlukan.</dd>
            </div>
            <div class="service-card-back">
              <p>Layanan darurat 24 jam siap membantu Anda kapan saja!</p>
            </div>
          </div>
        </div>
        <div class="service-card">
          <div class="service-card-inner">
            <div class="service-card-front bg-white dark:bg-gray-800">
              <dt class="font-semibold text-gray-900 dark:text-white">Rawat Inap</dt>
              <dd class="mt-1 text-gray-600 dark:text-gray-400">Ruangan perawatan nyaman, monitoring oleh tenaga medis profesional, perawatan pasca tindakan.</dd>
            </div>
            <div class="service-card-back">
              <p>Rawat inap nyaman dengan pemantauan profesional!</p>
            </div>
          </div>
        </div>
        <div class="service-card">
          <div class="service-card-inner">
            <div class="service-card-front bg-white dark:bg-gray-800">
              <dt class="font-semibold text-gray-900 dark:text-white">Laboratorium dan Apotek</dt>
              <dd class="mt-1 text-gray-600 dark:text-gray-400">Pemeriksaan darah, urine, kolesterol, dll. Fasilitas obat-obatan lengkap termasuk obat narkotik dengan pemantauan.</dd>
            </div>
            <div class="service-card-back">
              <p>Laboratorium lengkap dan apotek terpercaya untuk kebutuhan kesehatan Anda!</p>
            </div>
          </div>
        </div>
      </dl>
    </div>

    <!-- Logo cloud -->
    <div class="relative isolate -z-10 mt-16 sm:mt-24">
      <div class="absolute inset-x-0 top-1/2 -z-10 flex -translate-y-1/2 justify-center overflow-hidden">
        <svg aria-hidden="true" class="h-160 w-full flex-none stroke-gray-200 dark:stroke-white/10">
          <defs>
            <pattern id="logo-grid-pattern" width="200" height="200" x="50%" y="50%" patternUnits="userSpaceOnUse" patternTransform="translate(-100 0)">
              <path d="M.5 200V.5H200" fill="none" />
            </pattern>
          </defs>
          <svg x="50%" y="50%" class="overflow-visible fill-gray-50 dark:fill-gray-800">
            <path d="M-300 0h201v201h-201Z M300 200h201v201h-201Z" stroke-width="0" />
          </svg>
          <rect width="100%" height="100%" fill="url(#logo-grid-pattern)" stroke-width="0" />
        </svg>
      </div>
    </div>

    <!-- Team section -->
    <div id="team" class="mx-auto mt-16 max-w-7xl px-4 sm:mt-24 lg:px-8">
      <div class="mx-auto max-w-2xl lg:mx-0">
        <h2 class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl dark:text-white">Tim Kami</h2>
        <p class="mt-4 text-base leading-7 text-gray-600 dark:text-gray-400">Temui profesional kami yang berdedikasi untuk kesehatan dan kesejahteraan Anda.</p>
      </div>

      <!-- Manajemen - Direktur -->
      <div class="mt-16 text-center">
        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Direktur</h3>
        <ul role="list" class="mx-auto mt-6 grid max-w-2xl grid-cols-1 gap-x-6 gap-y-12 text-center sm:grid-cols-1 md:grid-cols-1 lg:mx-0 lg:max-w-none lg:grid-cols-1">
          <li class="group team-member">
            <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
              <img src="images/1.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
              <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
            </div>
            <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Humala Sofyan Sitanggang, S.T</h4>
            <p class="text-sm text-gray-600 dark:text-gray-400">Direktur</p>
          </li>
        </ul>
      </div>

      <!-- Tenaga Medis -->
      <div class="mt-16 text-center">
        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Tenaga Medis</h3>
        <h4 class="mt-6 text-lg font-medium text-gray-900 dark:text-white">Dokter (Umum & Spesialis)</h4>
        <div class="swiper swiper-medis mt-6">
          <div class="swiper-wrapper">
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/3.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">dr. Hendrik Sabungan Tambunan</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Penanggung Jawab Operasional</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/2.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">dr. Clara Amanda Schram, Sp.OG</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Dokter Spesialis OBGYN</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/4.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">dr. Annisa Nidya Rahmatika Sitepu, M.Ked(PD), Sp.PD</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Dokter Spesialis Penyakit Dalam</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/5.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">drg. Indah Fatika Sari S</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Dokter Gigi</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/6.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">dr. Kristin Monika S Butarbutar</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Dokter Umum</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/7.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">dr. Meuthia Ritzvilia</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Dokter Umum</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/8.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">dr. Yiska Indira</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Dokter Umum</p>
            </div>
          </div>
          <div class="swiper-button-prev swiper-button-prev-medis text-gray-600 dark:text-gray-400"></div>
          <div class="swiper-button-next swiper-button-next-medis text-gray-600 dark:text-gray-400"></div>
        </div>
      </div>

      <!-- Tenaga Farmasi & Laboratorium -->
      <div class="mt-16 text-center">
        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Tenaga Farmasi & Laboratorium</h3>
        <div class="swiper swiper-farmasi mt-6">
          <div class="swiper-wrapper">
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/9.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Ajeng Sastri Mulista, A.Md.Keb</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Bidan</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/10.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Bdn. Indah Elestisah Harahap, S.Tr.Keb</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Bidan</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/11.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Hartatina Lase, S.Kep.,Ns</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Perawat</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/12.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Abdul Hakim Azli, S.Tr.Kep</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Perawat</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/13.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Sri Susianti Hasibuan, A.Md.Kes</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Analis Laboratorium</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/14.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">apt. Oloan Purba, S.Farm</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Apoteker</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/15.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Wahdaula Dalimunthe, S.Farm</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Asisten Apoteker</p>
            </div>
          </div>
          <div class="swiper-button-prev swiper-button-prev-farmasi text-gray-600 dark:text-gray-400"></div>
          <div class="swiper-button-next swiper-button-next-farmasi text-gray-600 dark:text-gray-400"></div>
        </div>
      </div>

      <!-- Administrasi & Penunjang -->
      <div class="mt-16 text-center">
        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Administrasi & Penunjang</h3>
        <div class="swiper swiper-admin-penunjang mt-6">
          <div class="swiper-wrapper">
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/16.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Sheila Natasya, A.Md.Par</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Administrasi</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/17.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Silfani Fauziah, S.M</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Administrasi</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/18.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Natasya Duthy Marettha Siboro, S.K.M</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Administrasi</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/19.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Farida Ariani</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Cleaning Service</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/20.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Tri Putra Anggara</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Satpam</p>
            </div>
            <div class="swiper-slide flex flex-col items-center group team-member">
              <div class="relative mx-auto size-20 overflow-hidden rounded-full outline-1 -outline-offset-1 outline-black/5 dark:outline-white/10">
                <img src="images/21.jpg" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" style="transform-origin: center;" />
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent dark:from-black/50"></div>
              </div>
              <h4 class="mt-6 text-base font-semibold tracking-tight text-gray-900 dark:text-white">Wisnu Kumbara</h4>
              <p class="text-sm text-gray-600 dark:text-gray-400">Satpam</p>
            </div>
          </div>
          <div class="swiper-button-prev swiper-button-prev-admin-penunjang text-gray-600 dark:text-gray-400"></div>
          <div class="swiper-button-next swiper-button-next-admin-penunjang text-gray-600 dark:text-gray-400"></div>
        </div>
      </div>
    </div>

    <!-- Blog section -->
    <div class="mx-auto mt-16 max-w-7xl px-4 sm:mt-24 lg:px-8">
      <div class="mx-auto max-w-2xl lg:mx-0 lg:max-w-none">
        <h2 class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl dark:text-white">Jadwal Praktek</h2>
        <p class="mt-2 text-base leading-7 text-gray-600 dark:text-gray-400">Lihat jadwal dokter terkini dan waktu layanan yang tersedia.</p>
      </div>
      <div class="mx-auto mt-12 grid max-w-2xl auto-rows-fr grid-cols-1 gap-6 sm:mt-16 lg:mx-0 lg:max-w-none lg:grid-cols-3">
        <article class="blog-article relative isolate flex flex-col justify-end overflow-hidden rounded-md bg-gray-900 px-6 pt-64 pb-6 sm:pt-40 lg:pt-64 dark:bg-gray-800">
          <img src="images/Dokter Gigi.jpg" alt="" class="absolute inset-0 -z-10 size-full object-cover" />
          <div class="absolute inset-0 -z-10 bg-gradient-to-t from-gray-900 via-gray-900/40 dark:from-black/80 dark:via-black/40"></div>
          <div class="absolute inset-0 -z-10 rounded-md ring-1 ring-inset ring-gray-900/10 dark:ring-white/10"></div>
          <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm text-gray-300">
            <div class="-ml-4 flex items-center gap-x-4">
              <svg viewBox="0 0 2 2" class="-ml-0.5 size-0.5 flex-none fill-white/50 dark:fill-gray-300/50">
                <circle r="1" cx="1" cy="1" />
              </svg>
            </div>
          </div>
          <h3 class="mt-3 text-lg font-semibold text-white">
            <a href="#">
              <span class="absolute inset-0"></span>
              Praktek Dokter Gigi
            </a>
          </h3>
        </article>
        <article class="blog-article relative isolate flex flex-col justify-end overflow-hidden rounded-md bg-gray-900 px-6 pt-64 pb-6 sm:pt-40 lg:pt-64 dark:bg-gray-800">
          <img src="images/Dokter Spesialis Dalam.jpg" alt="" class="absolute inset-0 -z-10 size-full object-cover" />
          <div class="absolute inset-0 -z-10 bg-gradient-to-t from-gray-900 via-gray-900/40 dark:from-black/80 dark:via-black/40"></div>
          <div class="absolute inset-0 -z-10 rounded-md ring-1 ring-inset ring-gray-900/10 dark:ring-white/10"></div>
          <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm text-gray-300">
            <div class="-ml-4 flex items-center gap-x-4">
              <svg viewBox="0 0 2 2" class="-ml-0.5 size-0.5 flex-none fill-white/50 dark:fill-gray-300/50">
                <circle r="1" cx="1" cy="1" />
              </svg>

            </div>
          </div>
          <h3 class="mt-3 text-lg font-semibold text-white">
            <a href="#">
              <span class="absolute inset-0"></span>
              Praktek Dokter Spesialis Penyakit Dalam
            </a>
          </h3>
        </article>
        <article class="blog-article relative isolate flex flex-col justify-end overflow-hidden rounded-md bg-gray-900 px-6 pt-64 pb-6 sm:pt-40 lg:pt-64 dark:bg-gray-800">
          <img src="images/Dokter Spesialis Obygn.jpg" alt="" class="absolute inset-0 -z-10 size-full object-cover" />
          <div class="absolute inset-0 -z-10 bg-gradient-to-t from-gray-900 via-gray-900/40 dark:from-black/80 dark:via-black/40"></div>
          <div class="absolute inset-0 -z-10 rounded-md ring-1 ring-inset ring-gray-900/10 dark:ring-white/10"></div>
          <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm text-gray-300">
            <div class="-ml-4 flex items-center gap-x-4">
              <svg viewBox="0 0 2 2" class="-ml-0.5 size-0.5 flex-none fill-white/50 dark:fill-gray-300/50">
                <circle r="1" cx="1" cy="1" />
              </svg>
            </div>
          </div>
          <h3 class="mt-3 text-lg font-semibold text-white">
            <a href="#">
              <span class="absolute inset-0"></span>
              Praktek Dokter Spesialis Obgyn
            </a>
          </h3>
        </article>
      </div>
    </div>

    <!-- Contact section -->
    <div id="contact" class="mx-auto mt-16 max-w-7xl px-4 sm:mt-24 lg:px-8">
      <div class="mx-auto max-w-2xl lg:mx-0">
        <h2 class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl dark:text-white">Hubungi Kami</h2>
        <p class="mt-4 text-base leading-7 text-gray-600 dark:text-gray-400">Kami siap membantu Anda dengan kebutuhan kesehatan Anda.</p>
      </div>
      <div class="mt-8">
        <p class="text-base leading-7 text-gray-700 dark:text-gray-400">Alamat: Jl. Sei Mencirim No. 3, Dusun 1 Sunggal Kanan, Desa Paya Geli, Kec. Sunggal, Kab. Deli Serdang</p>
        <p class="text-base leading-7 text-gray-700 dark:text-gray-400">Email: hansfarma85@gmail.com</p>
        <div class="mt-6 hover-zoom">
          <div class="relative w-full h-0 pb-[56.25%]">
            <iframe 
              class="absolute top-0 left-0 w-full h-full" 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.970862053512!2d98.60321!3d3.59897!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zM8KwMzUnNTYuMyJOIDk4wrAzNicxMi4zIkU!5e0!3m2!1sen!2sus!4v1727600000000!5m2!1sen!2sus" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="mt-16 sm:mt-32">
      <div class="mx-auto max-w-7xl overflow-hidden px-6 py-20 sm:py-24 lg:px-8">
        <nav aria-label="Footer" class="-mb-6 flex flex-wrap justify-center gap-x-12 gap-y-3 text-sm">
          <a href="#about" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Tentang Kami</a>
          <a href="#services" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Layanan</a>
          <a href="#team" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Tim Kami</a>
          <a href="#contact" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Kontak</a>
          <a href="#" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Kebijakan Privasi</a>
          <a href="#" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Dukungan</a>
        </nav>
        <div class="mt-16 flex justify-center gap-x-10">
          <a href="https://web.facebook.com/people/Klinik-Utama-Hans-Louis/pfbid02cJ1ySED5CxAGC2FR4o8LX9rJJKadpQdo8jfaPTcWGy1tUBVkgPttkyzcqyVfVMA7l/" class="footer-icon text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">
            <span class="sr-only">Facebook</span>
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-6">
              <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" fill-rule="evenodd" />
            </svg>
          </a>
          <a href="#" class="footer-icon text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">
            <span class="sr-only">Instagram</span>
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-6">
              <path d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" fill-rule="evenodd" />
            </svg>
          </a>
          <a href="#" class="footer-icon text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">
            <span class="sr-only">X</span>
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-6">
              <path d="M13.6823 10.6218L20.2391 3H18.6854L12.9921 9.61788L8.44486 3H3.2002L10.0765 13.0074L3.2002 21H4.75404L10.7663 14.0113L15.5685 21H20.8131L13.6819 10.6218H13.6823ZM11.5541 13.0956L10.8574 12.0991L5.31391 4.16971H7.70053L12.1742 10.5689L12.8709 11.5655L18.6861 19.8835H16.2995L11.5541 13.096V13.0956Z" />
            </svg>
          </a>
          <a href="#" class="footer-icon text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">
            <span class="sr-only">YouTube</span>
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-6">
              <path d="M19.812 5.418c.861.23 1.538.907 1.768 1.768C21.998 8.746 22 12 22 12s0 3.255-.418 4.814a2.504 2.504 0 0 1-1.768 1.768c-1.56.419-7.814.419-7.814.419s-6.255 0-7.814-.419a2.505 2.505 0 0 1-1.768-1.768C2 15.255 2 12 2 12s0-3.255.417-4.814a2.507 2.507 0 0 1 1.768-1.768C5.744 5 11.998 5 11.998 5s6.255 0 7.814.418ZM15.194 12 10 15V9l5.194 3Z" clip-rule="evenodd" fill-rule="evenodd" />
            </svg>
          </a>
        </div>
        <p class="mt-10 text-center text-sm text-gray-600 dark:text-gray-400">&copy; 2025 Klinik Utama Rawat Inap Hans Louis. Semua hak dilindungi.</p>
      </div>
    </footer>
  </main>
</body>
</html>