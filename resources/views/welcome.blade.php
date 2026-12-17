<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta name="google-site-verification" content="R1tkPz5CF0Xb-bd3fgUac5rBqP7PEqy86dF_PnJ3gBg" /> --}}
    <title>MWLA — Penilaian Beban Mental Belajar Mahasiswa</title>

    <!-- Font Poppins (Standar Filament) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/png" href="{{ asset('/logo/ODF.jpg') }}">

    <!-- Tailwind CSS CDN untuk merender palet warna bawaan Filament -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    {{-- Title & Meta Description --}}
    {{-- Title & Meta Description --}}
    <title>MWLA - Sistem Evaluasi Beban Kerja Mental Mahasiswa (NASA-TLX)</title>
    <meta name="description" content="Sistem evaluasi proses pembelajaran berkelanjutan melalui pengukuran beban kerja mental mahasiswa berbasis metode NASA-TLX dikembangkan oleh S1 Teknik Industri UNMAHA.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/') }}">

    {{-- Open Graph (Tampilan saat tautan dibagikan ke WhatsApp, LinkedIn, Facebook) --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="MWLA - Sistem Evaluasi Beban Kerja Mental Mahasiswa (NASA-TLX) oleh S1 Teknik Industri UNMAHA">
    <meta property="og:description" content="Evaluasi proses pembelajaran berkelanjutan melalui pengukuran beban kerja mental mahasiswa secara spesifik menggunakan metode NASA-TLX.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('logo/ODF.jpg') }}">

    {{-- Twitter / X Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="MWLA - Sistem Evaluasi Beban Kerja Mental Mahasiswa (NASA-TLX) oleh S1 Teknik Industri UNMAHA">
    <meta name="twitter:description" content="Evaluasi proses pembelajaran berkelanjutan melalui pengukuran beban kerja mental mahasiswa secara spesifik menggunakan metode NASA-TLX.">
    <meta name="twitter:image" content="{{ asset('logo/ODF.jpg') }}">
</head>
<body class="bg-white text-gray-950 antialiased selection:bg-blue-100 selection:text-blue-900 min-h-screen flex flex-col justify-between">

    <!-- Top Navigation / Header -->
    {{-- <header class="w-full border-b border-gray-100 bg-white/80 backdrop-blur-md sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-gray-950 text-white flex items-center justify-center font-bold text-sm tracking-tight shadow-sm">
                    MW
                </div>
                <div class="w-40 shadow-sm">
                    <img src="{{ asset('logo/logo_UNMAHA.png')}}" alt="">
                </div>
                <div>
                    <span class="font-bold text-gray-950 tracking-tight text-base block leading-none">MWLA System</span>
                    <span class="text-xs text-gray-500 font-medium">NASA-TLX Evaluation</span>
                </div>
            </div>
            <div class="text-xs font-medium text-gray-500 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-full">
                Evaluasi Beban Kerja Mental Mahasiswa
            </div>
        </div>
    </header> --}}

    <!-- Main Hero & Panel Selection -->
    <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl w-full">

            <div class="text-center max-w-2xl mx-auto mb-12 w-40">
                <img src="{{ asset('logo/logo_UNMAHA.png')}}" alt="">
            </div>
            <!-- Judul & Deskripsi -->
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Sistem Pemantauan Proses Pembelajaran Berkelanjutan
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-950 tracking-tight mb-4">
                    Selamat Datang di Portal <span class="text-red-600">Asesmen</span> Beban Belajar Mahasiswa
                </h1>
                <p class="text-base text-gray-600 leading-relaxed">
                    Silakan pilih panel akses sesuai dengan peran Anda untuk melakukan pengisian kuesioner <strong class="font-semibold text-gray-800">NASA-TLX</strong> atau mengelola hasil evaluasi beban kerja mental dalam menjalani perkuliahan.
                </p>
            </div>

            <!-- 2 Pilihan Card Panel -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">

                <!-- CARD 1: STUDENT PANEL (Nuansa Filament Red) -->
                <a href="{{ url('/student') }}"
                   class="group relative flex flex-col justify-between rounded-2xl bg-white p-7 sm:p-8 border-2 border-red-100 shadow-sm hover:border-red-500 hover:shadow-xl hover:shadow-red-500/10 transition-all duration-300">

                    <div>
                        <!-- Badge & Icon -->
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-12 h-12 rounded-xl bg-red-50 border border-red-100 text-red-600 flex items-center justify-center group-hover:bg-red-600 group-hover:text-white transition-colors duration-300">
                                <!-- Heroicon: Academic Cap -->
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                                </svg>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-red-50 text-red-700 border border-red-200/70">
                                Student Panel
                            </span>
                        </div>

                        <!-- Content -->
                        <h2 class="text-xl font-bold text-gray-950 mb-2 group-hover:text-red-600 transition-colors">
                            Portal Mahasiswa
                        </h2>
                        <p class="text-sm text-gray-600 leading-relaxed mb-6">
                            Masuk untuk mengisi instrumen perbandingan berpasangan (15 pasangan dimensi) dan penilaian skor beban kerja mental perkuliahan serta melihat riwayat skor WWL Anda.
                        </p>
                    </div>

                    <!-- CTA Button -->
                    <div class="pt-4 border-t border-red-50 flex items-center justify-between">
                        <span class="text-sm font-semibold text-red-600 group-hover:text-red-700">
                            Masuk sebagai Mahasiswa
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-red-600 text-white flex items-center justify-center group-hover:translate-x-1 transition-transform">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </span>
                    </div>
                </a>

                <!-- CARD 2: ADMIN / DOSEN PANEL (Nuansa Filament Blue) -->
                <a href="{{ url('/admin') }}"
                   class="group relative flex flex-col justify-between rounded-2xl bg-white p-7 sm:p-8 border-2 border-blue-100 shadow-sm hover:border-blue-500 hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300">

                    <div>
                        <!-- Badge & Icon -->
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                <!-- Heroicon: Shield Check / Chart Bar -->
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                </svg>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/70">
                                Admin &amp; Dosen Panel
                            </span>
                        </div>

                        <!-- Content -->
                        <h2 class="text-xl font-bold text-gray-950 mb-2 group-hover:text-blue-600 transition-colors">
                            Portal Admin / Dosen
                        </h2>
                        <p class="text-sm text-gray-600 leading-relaxed mb-6">
                            Masuk untuk mengelola data mata kuliah, peserta kelas, memantau distribusi beban kerja mental mahasiswa, dan mengekspor laporan analisis NASA-TLX.
                        </p>
                    </div>

                    <!-- CTA Button -->
                    <div class="pt-4 border-t border-blue-50 flex items-center justify-between">
                        <span class="text-sm font-semibold text-blue-600 group-hover:text-blue-700">
                            Masuk sebagai Admin / Dosen
                        </span>
                        <span class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center group-hover:translate-x-1 transition-transform">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </span>
                    </div>
                </a>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-gray-100 py-6 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
            <p>&copy; {{ date('Y') }} Student Workload Assessment (MWLA) - Developed by S1 Teknik Industri UNMAHA.</p>
            <p>Metode Pengukuran: <span class="font-medium text-gray-700">NASA Task Load Index (NASA-TLX)</span></p>
        </div>
    </footer>

</body>
</html>
