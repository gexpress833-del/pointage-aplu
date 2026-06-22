<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pointage Biométrique · Assemblée Provinciale du Lualaba</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: {} }
        };
    </script>
    <style>
        /* Force Roboto for all text */
        html, body { font-family: 'Roboto', system-ui, -apple-system, 'Segoe UI', sans-serif !important; -webkit-font-smoothing: antialiased !important; -moz-osx-font-smoothing: grayscale !important; }
        /* Ensure headings use Roboto with strong weights */
        h1, h1 * , .max-w-3xl, .text-5xl, .text-6xl, .text-7xl, .font-black, .bg-clip-text { font-family: 'Roboto', system-ui, -apple-system, 'Segoe UI', sans-serif !important; font-weight: 900 !important; }
        .bg-clip-text { -webkit-font-smoothing: antialiased !important; letter-spacing: -0.01em !important; }
        @keyframes floatFlag {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(1deg); }
        }
        @keyframes scan {
            0% { transform: translateY(-30%); opacity:.15; }
            50% { opacity:.65; }
            100% { transform: translateY(170%); opacity:.15; }
        }
        .flag-float { animation: floatFlag 6s ease-in-out infinite; }
        
        /* Carousel styles */
        .carousel-slide {
            transition: opacity 700ms ease-in-out;
        }

        .carousel-slide.active img {
            animation: softZoom 5s ease-in-out forwards;
        }

        @keyframes softZoom {
            from { transform: scale(1); }
            to { transform: scale(1.04); }
        }
        
        .carousel-dot {
            transition: background-color 300ms ease-in-out;
        }
        
        .carousel-dot.!bg-white {
            background-color: rgb(255, 255, 255) !important;
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.6);
        }
        
        /* Logo animations */
        @keyframes logoFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(1deg); }
        }
        @keyframes logoGlow {
            0%, 100% { 
                filter: drop-shadow(0 0 0px rgba(250, 204, 21, 0));
            }
            50% { 
                filter: drop-shadow(0 0 20px rgba(250, 204, 21, 0.6));
            }
        }
        @keyframes logoAppear {
            0% {
                opacity: 0;
                transform: scale(0.3) rotate(-10deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }
        .logo-animate {
            animation: logoAppear 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards,
                       logoFloat 3.5s ease-in-out infinite 0.8s,
                       logoGlow 3.5s ease-in-out infinite 0.8s;
        }

        /* Status bar animations */
        @keyframes statusPulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7); }
            50% { transform: scale(1.15); box-shadow: 0 0 0 6px rgba(52, 211, 153, 0); }
        }
        @keyframes statusGlow {
            0%, 100% { opacity: 0.75; }
            50% { opacity: 1; text-shadow: 0 0 12px rgba(52, 211, 153, 0.65); }
        }
        @keyframes ledBlink {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.35; transform: scale(0.85); }
        }
        .status-dot { animation: statusPulse 2s ease-in-out infinite; }
        .status-label { animation: statusGlow 2.4s ease-in-out infinite; }
        .led-dot { animation: ledBlink 1.6s ease-in-out infinite; }
        .led-dot:nth-child(1) { animation-delay: 0s; }
        .led-dot:nth-child(2) { animation-delay: 0.25s; }
        .led-dot:nth-child(3) { animation-delay: 0.5s; }
        @media (prefers-reduced-motion: reduce) {
            .status-dot, .status-label, .led-dot { animation: none; }
        }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden bg-[#071b58] text-white">
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_18%_15%,rgba(250,204,21,.26),transparent_28%),radial-gradient(circle_at_85%_20%,rgba(14,165,233,.28),transparent_34%),linear-gradient(135deg,#071b58_0%,#173aa8_48%,#07143d_100%)]"></div>
        <div class="absolute inset-0 opacity-[.08]" style="background-image: linear-gradient(rgba(255,255,255,.55) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.55) 1px, transparent 1px); background-size: 42px 42px;"></div>
        <div class="absolute -left-24 top-28 h-72 w-72 rounded-full bg-yellow-300/20 blur-3xl"></div>
        <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-cyan-300/20 blur-3xl"></div>
    </div>

    <header class="relative z-20 mx-auto flex w-full max-w-7xl items-center justify-between px-5 py-5 md:px-8">
        <div class="flex items-center gap-3">
            <div class="rounded-2xl border border-white/15 bg-white/10 p-1 shadow-xl backdrop-blur">
                <img src="{{ asset('drapeau_rdc.png') }}" alt="RDC" class="h-11 w-14 rounded-xl object-cover">
            </div>
            <div>
                <div class="text-xs font-black uppercase tracking-[.28em] text-yellow-300">Rép. Dém. du Congo</div>
                <div class="mt-1 text-xs text-blue-100/75">Province du Lualaba</div>
            </div>
        </div>
        <div class="hidden rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-medium text-blue-100 shadow-lg backdrop-blur md:block">
            Assemblée Provinciale du Lualaba
        </div>
        <div class="rounded-2xl border border-white/15 bg-white/10 p-1 shadow-xl backdrop-blur">
            <img src="{{ asset('Logo province lualaba.png') }}" alt="APLU" class="h-14 w-auto rounded-xl object-contain">
        </div>
    </header>

    <main class="relative z-10">
        <section class="mx-auto grid min-h-[calc(100vh-92px)] w-full max-w-7xl items-center gap-10 px-5 pb-10 pt-6 md:px-8 lg:grid-cols-[1.05fr_.95fr]">
            <div>
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-yellow-300/35 bg-yellow-300/15 px-4 py-2 text-sm font-bold text-yellow-200 shadow-lg shadow-yellow-900/20 backdrop-blur">
                    <span class="grid h-7 w-7 place-items-center rounded-full bg-yellow-300 text-blue-950">🏛️</span>
                    Pointage officiel sécurisé
                </div>

                <h1 class="max-w-3xl text-5xl font-black leading-[.95] tracking-tight md:text-6xl lg:text-7xl" style="font-family:'Roboto', system-ui, -apple-system, 'Segoe UI', sans-serif !important; font-weight:900 !important;">
                    Système de
                    <span class="block bg-gradient-to-r from-yellow-200 via-yellow-300 to-amber-400 bg-clip-text text-transparent" style="font-family:'Roboto', system-ui, -apple-system, 'Segoe UI', sans-serif !important; font-weight:900 !important;">Pointage</span>
                    Biométrique
                </h1>

                <p class="mt-6 max-w-2xl text-lg leading-8 text-blue-50/85 md:text-xl">
                    Reconnaissance faciale en temps réel pour enregistrer les présences avec rapidité, sécurité et fiabilité au sein de l'Assemblée Provinciale.
                </p>

                <div class="mt-7 grid max-w-2xl grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <div class="text-2xl">🔒</div>
                        <div class="mt-2 text-sm font-bold">Sécurisé</div>
                        <div class="mt-1 text-xs text-blue-100/65">Accès contrôlé</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <div class="text-2xl">⚡</div>
                        <div class="mt-2 text-sm font-bold">Instantané</div>
                        <div class="mt-1 text-xs text-blue-100/65">Pointage rapide</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <div class="text-2xl">👁️</div>
                        <div class="mt-2 text-sm font-bold">Anti-fraude</div>
                        <div class="mt-1 text-xs text-blue-100/65">Clignement requis</div>
                    </div>
                </div>

                <div class="mt-9 flex flex-col gap-4 sm:flex-row">
                    <a href="{{ route('pointage') }}" class="group inline-flex items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-yellow-300 to-amber-400 px-8 py-4 text-base font-black text-blue-950 shadow-2xl shadow-yellow-500/25 transition hover:-translate-y-1 hover:shadow-yellow-400/40">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-blue-950 text-yellow-300 transition group-hover:scale-110">📸</span>
                        Pointer ma présence
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-3 rounded-2xl border border-white/20 bg-white/10 px-8 py-4 text-base font-bold text-white shadow-xl backdrop-blur transition hover:-translate-y-1 hover:bg-white/15">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/15">🔐</span>
                        Administration
                    </a>
                    <a href="{{ route('creator') }}" class="inline-flex items-center justify-center gap-3 rounded-2xl border border-cyan-200/30 bg-cyan-300/15 px-8 py-4 text-base font-bold text-cyan-50 shadow-xl backdrop-blur transition hover:-translate-y-1 hover:bg-cyan-300/25">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-cyan-100/20">👨‍💻</span>
                        Créateur
                    </a>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-[520px] lg:mr-0">
                <div class="absolute -inset-6 rounded-[2.5rem] bg-gradient-to-br from-yellow-300/25 via-cyan-300/10 to-white/10 blur-2xl"></div>
                <div class="relative overflow-hidden rounded-[2rem] border border-white/15 bg-white/10 p-4 shadow-2xl backdrop-blur-xl">
                    <div class="rounded-[1.5rem] border border-white/10 bg-blue-950/45 p-4">
                        <div class="mb-4 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="status-dot h-2.5 w-2.5 rounded-full bg-emerald-300 shadow-lg shadow-emerald-300/60"></span>
                                <div>
                                    <div class="text-xs font-bold text-emerald-200">Statut</div>
                                    <div class="status-label text-sm font-black text-emerald-300">Opérationnel</div>
                                </div>
                            </div>
                            <div class="flex gap-1.5">
                                <span class="led-dot h-3 w-3 rounded-full bg-rose-400"></span>
                                <span class="led-dot h-3 w-3 rounded-full bg-yellow-300"></span>
                                <span class="led-dot h-3 w-3 rounded-full bg-emerald-400"></span>
                            </div>
                        </div>

                        <div class="relative overflow-hidden rounded-2xl" id="carousel-container">
                            <div class="relative h-64 w-full md:h-72">
                                <!-- Carousel slides -->
                                <div class="carousel-slides relative h-full w-full">
                                    <div class="carousel-slide active absolute inset-0 transition-opacity duration-700 opacity-100">
                                        <img src="{{ asset('images/' . rawurlencode('batiment assemblée.jpeg')) }}" alt="Bâtiment Assemblée" class="h-full w-full rounded-2xl object-cover shadow-2xl">
                                    </div>
                                    <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0">
                                        <img src="{{ asset('images/' . rawurlencode('gouvernement.jpg')) }}" alt="Gouvernement" class="h-full w-full rounded-2xl object-cover shadow-2xl">
                                    </div>
                                    <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0">
                                        <img src="{{ asset('images/' . rawurlencode('HON.président et le gouv.jpg')) }}" alt="Honorable Président et Gouvernement" class="h-full w-full rounded-2xl object-cover shadow-2xl">
                                    </div>
                                    <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0">
                                        <img src="{{ asset('images/' . rawurlencode('honorable président.jpg')) }}" alt="Honorable Président" class="h-full w-full rounded-2xl object-cover shadow-2xl">
                                    </div>
                                    <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0">
                                        <img src="{{ asset('images/' . rawurlencode('Les Memebres du bureaux.jpeg')) }}" alt="Les Membres du Bureau" class="h-full w-full rounded-2xl object-cover shadow-2xl">
                                    </div>
                                    <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0">
                                        <img src="{{ asset('images/' . rawurlencode('présiden et gouv.jpeg')) }}" alt="Président et Gouvernement" class="h-full w-full rounded-2xl object-cover shadow-2xl">
                                    </div>
                                    <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0">
                                        <img src="{{ asset('images/' . rawurlencode('Hon.Rapp.jpeg')) }}" alt="Honorable Rapporteur" class="h-full w-full rounded-2xl object-cover shadow-2xl">
                                    </div>
                                    <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0">
                                        <img src="{{ asset('images/' . rawurlencode('PRESIDENT DE LA REPUBLIQUE.jpg')) }}" alt="Président de la République" class="h-full w-full rounded-2xl object-cover shadow-2xl">
                                    </div>
                                    <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0">
                                        <img src="{{ asset('images/' . rawurlencode('les memebre du bureau.webp')) }}" alt="Les Membres du Bureau" class="h-full w-full rounded-2xl object-cover shadow-2xl">
                                    </div>
                                </div>
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-blue-950/45 via-transparent to-transparent"></div>
                                
                                <!-- Navigation buttons -->
                                <button onclick="previousSlide()" class="carousel-prev absolute left-4 top-1/2 z-20 -translate-y-1/2 rounded-full border border-white/30 bg-white/15 p-3 text-white transition hover:bg-white/25 hover:border-white/50">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                <button onclick="nextSlide()" class="carousel-next absolute right-4 top-1/2 z-20 -translate-y-1/2 rounded-full border border-white/30 bg-white/15 p-3 text-white transition hover:bg-white/25 hover:border-white/50">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>



                                <!-- Carousel indicators -->
                                <div class="absolute bottom-4 right-4 flex gap-2">
                                    <button onclick="goToSlide(0)" class="carousel-dot h-3 w-3 rounded-full bg-white/40 transition hover:bg-white/60 ring-2 ring-white/10" data-slide="0"></button>
                                    <button onclick="goToSlide(1)" class="carousel-dot h-3 w-3 rounded-full bg-white/40 transition hover:bg-white/60 ring-2 ring-white/10" data-slide="1"></button>
                                    <button onclick="goToSlide(2)" class="carousel-dot h-3 w-3 rounded-full bg-white/40 transition hover:bg-white/60 ring-2 ring-white/10" data-slide="2"></button>
                                    <button onclick="goToSlide(3)" class="carousel-dot h-3 w-3 rounded-full bg-white/40 transition hover:bg-white/60 ring-2 ring-white/10" data-slide="3"></button>
                                    <button onclick="goToSlide(4)" class="carousel-dot h-3 w-3 rounded-full bg-white/40 transition hover:bg-white/60 ring-2 ring-white/10" data-slide="4"></button>
                                    <button onclick="goToSlide(5)" class="carousel-dot h-3 w-3 rounded-full bg-white/40 transition hover:bg-white/60 ring-2 ring-white/10" data-slide="5"></button>
                                    <button onclick="goToSlide(6)" class="carousel-dot h-3 w-3 rounded-full bg-white/40 transition hover:bg-white/60 ring-2 ring-white/10" data-slide="6"></button>
                                    <button onclick="goToSlide(7)" class="carousel-dot h-3 w-3 rounded-full bg-white/40 transition hover:bg-white/60 ring-2 ring-white/10" data-slide="7"></button>
                                    <button onclick="goToSlide(8)" class="carousel-dot h-3 w-3 rounded-full bg-white/40 transition hover:bg-white/60 ring-2 ring-white/10" data-slide="8"></button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-center">
                            <img src="{{ asset('LOGO APLU.png') }}" alt="Logo APLU" class="logo-animate h-20 w-auto rounded-lg shadow-lg">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="relative z-10 mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-3 border-t border-white/10 px-5 py-5 text-sm text-blue-100/65 md:flex-row md:px-8">
        <span>© {{ date('Y') }} · Assemblée Provinciale du Lualaba</span>
        <span class="font-semibold text-yellow-200">République Démocratique du Congo</span>
    </footer>

    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.carousel-dot');
        const totalSlides = slides.length;
        let autoPlayInterval;

        function updateCarousel() {
            // Update slides visibility
            slides.forEach((slide, index) => {
                if (index === currentSlide) {
                    slide.classList.add('active');
                    slide.classList.remove('opacity-0');
                    slide.classList.add('opacity-100');
                } else {
                    slide.classList.remove('active');
                    slide.classList.add('opacity-0');
                    slide.classList.remove('opacity-100');
                }
            });

            // Update dots
            dots.forEach((dot, index) => {
                if (index === currentSlide) {
                    dot.classList.add('!bg-white');
                    dot.classList.remove('bg-white/40');
                } else {
                    dot.classList.remove('!bg-white');
                    dot.classList.add('bg-white/40');
                }
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateCarousel();
            resetAutoPlay();
        }

        function previousSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateCarousel();
            resetAutoPlay();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateCarousel();
            resetAutoPlay();
        }

        function autoPlay() {
            nextSlide();
        }

        function resetAutoPlay() {
            clearInterval(autoPlayInterval);
            autoPlayInterval = setInterval(autoPlay, 5000); // Change slide every 5 seconds
        }

        // Initialize
        updateCarousel();
        autoPlayInterval = setInterval(autoPlay, 5000);

        // Optional: pause autoplay on hover
        const carouselContainer = document.getElementById('carousel-container');
        if (carouselContainer) {
            carouselContainer.addEventListener('mouseenter', () => clearInterval(autoPlayInterval));
            carouselContainer.addEventListener('mouseleave', () => resetAutoPlay());
        }
    </script>

</body>
</html>
