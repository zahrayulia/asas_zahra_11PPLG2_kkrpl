<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Jurusan PPLG</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #f4f7f9;
            --hero: #c9dbe5;
            --teks: #1c1c1c;
            --abu: #444;
            --kartu: #e9eef2;
        }

        body {
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            background: var(--bg);
            color: var(--teks);
        }

        .halaman {
            max-width: 720px;
            margin: 0 auto;
            background: #fff;
            min-height: 100vh;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--teks);
            font-size: 14px;
        }

        .brand svg {
            width: 26px;
            height: 29px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 18px;
            list-style: none;
        }

        .menu a {
            text-decoration: none;
            color: var(--teks);
            font-size: 13px;
            padding-bottom: 3px;
            border-bottom: 2px solid transparent;
        }

        .menu a.aktif,
        .menu a:hover {
            border-bottom-color: var(--teks);
        }

        .tombol-cari {
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
        }

        .tombol-cari svg {
            width: 18px;
            height: 18px;
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: var(--hero);
            border-radius: 6px;
            padding: 20px;
            margin: 0 10px;
        }

        .hero-teks {
            flex: 1;
            max-width: 240px;
        }

        .hero-teks h1 {
            font-size: 20px;
            line-height: 1.3;
            margin-bottom: 14px;
        }

        .hero-teks .sub {
            font-size: 13px;
            line-height: 1.5;
            color: var(--abu);
            margin-bottom: 12px;
        }

        .hero-teks .ajakan {
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .btn-selengkapnya {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff;
            color: var(--teks);
            text-decoration: none;
            font-size: 12px;
            padding: 7px 16px;
            border-radius: 999px;
            transition: background .2s;
        }

        .btn-selengkapnya:hover {
            background: #eef3f6;
        }

        .btn-selengkapnya svg {
            width: 14px;
            height: 14px;
        }

        .hero-gambar {
            flex: 1.2;
            display: flex;
            justify-content: flex-end;
        }

        .hero-gambar svg {
            width: 100%;
            max-width: 260px;
            height: auto;
        }

        .tentang {
            padding: 36px 24px 28px;
        }

        .tentang h2,
        .fasilitas h2 {
            font-size: 17px;
            margin-bottom: 14px;
        }

        .tentang p {
            max-width: 320px;
            font-size: 13px;
            line-height: 1.6;
            color: var(--abu);
        }

        .fasilitas {
            padding: 20px 24px 48px;
        }

        .daftar-fasilitas {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .kartu {
            background: var(--kartu);
            border-radius: 8px;
            padding: 16px 8px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .kartu svg {
            width: 34px;
            height: 34px;
        }

        .kartu span {
            font-size: 12px;
            line-height: 1.4;
        }

        @media (max-width: 520px) {
            .navbar {
                padding: 10px 12px;
            }

            .menu {
                gap: 12px;
            }

            .menu a {
                font-size: 12px;
            }

            .hero {
                padding: 16px 12px;
            }

            .hero-teks h1 {
                font-size: 17px;
            }

            .hero-teks .sub,
            .hero-teks .ajakan {
                font-size: 12px;
            }

            .tentang {
                padding: 28px 14px 20px;
            }

            .fasilitas {
                padding: 16px 14px 36px;
            }

            .daftar-fasilitas {
                gap: 8px;
            }

            .kartu span {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>
    <div class="halaman">

        <!-- NAVBAR -->
        <header class="navbar">
            <a href="index.html" class="brand">
                <svg viewBox="0 0 200 222" aria-hidden="true">
                    <defs>
                        <linearGradient id="gBatang" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#1fa08e" />
                            <stop offset="1" stop-color="#2d78a8" />
                        </linearGradient>
                        <linearGradient id="gBulat" x1="0" y1="0" x2="1" y2="0.3">
                            <stop offset="0" stop-color="#2d78a8" />
                            <stop offset="1" stop-color="#3dc0a0" />
                        </linearGradient>
                        <filter id="bayangan" x="-20%" y="-20%" width="150%" height="150%">
                            <feDropShadow dx="6" dy="8" stdDeviation="5" flood-color="#000"
                                flood-opacity="0.18" />
                        </filter>
                    </defs>
                    <rect x="0" y="0" width="44" height="205" rx="9"
                        transform="translate(20 6) rotate(-13)" fill="url(#gBatang)" filter="url(#bayangan)" />
                    <circle cx="135" cy="70" r="62" fill="url(#gBulat)" filter="url(#bayangan)" />
                </svg>
                <span>PPLG</span>
            </a>

            <nav>
                <ul class="menu">
                    <li><a href="index.html" class="aktif">Beranda</a></li>
                    <li><a href="data-guru.html">Data Guru</a></li>
                    <li><a href="tentang.html">Tentang</a></li>
                    <li>
                        <button class="tombol-cari" aria-label="Cari">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#1c1c1c" stroke-width="2.4"
                                stroke-linecap="round">
                                <circle cx="10.5" cy="10.5" r="6.5" />
                                <line x1="15.5" y1="15.5" x2="21" y2="21" />
                            </svg>
                        </button>
                    </li>
                </ul>
            </nav>
        </header>

        <main>
            <!-- HERO -->
            <section class="hero">
                <div class="hero-teks">
                    <h1>Jurusan<br>PPLG</h1>
                    <p class="sub">Pengembangan perangkat lunak dan gim</p>
                    <p class="ajakan">Bangun masa depan di dunia teknologi bersama jurusan PPLG!</p>
                    <a href="tentang.html" class="btn-selengkapnya">
                        Selengkapnya
                        <svg viewBox="0 0 24 24" fill="none" stroke="#1c1c1c" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <line x1="4" y1="12" x2="20" y2="12" />
                            <polyline points="14,6 20,12 14,18" />
                        </svg>
                    </a>
                </div>

                <div class="hero-gambar">
                    <svg viewBox="0 0 460 340" role="img" aria-label="Ilustrasi komputer">
                        <defs>
                            <linearGradient id="layar" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#4f86e8" />
                                <stop offset="1" stop-color="#1f4fc4" />
                            </linearGradient>
                            <linearGradient id="casing" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0" stop-color="#4a6176" />
                                <stop offset="1" stop-color="#2b3b4a" />
                            </linearGradient>
                        </defs>
                        <rect x="10" y="40" width="130" height="220" rx="4" fill="url(#casing)" />
                        <rect x="24" y="58" width="100" height="8" rx="2" fill="#7f95a8" />
                        <rect x="24" y="78" width="100" height="8" rx="2" fill="#7f95a8" />
                        <rect x="24" y="98" width="100" height="8" rx="2" fill="#7f95a8" />
                        <circle cx="72" cy="190" r="18" fill="#243342" />
                        <path d="M72 180 v10 M65 184 a10 10 0 1 0 14 0" stroke="#6fb3ff" stroke-width="3"
                            fill="none" stroke-linecap="round" />
                        <polygon points="150,30 450,10 450,215 150,235" fill="#2f2f33" />
                        <polygon points="160,42 438,24 438,200 160,222" fill="url(#layar)" />
                        <path d="M160 140 Q300 110 438 140 L438 200 L160 222 Z" fill="#2c5fd6" opacity="0.6" />
                        <rect x="285" y="228" width="30" height="40" fill="#3a3a3e" />
                        <ellipse cx="300" cy="276" rx="60" ry="14" fill="#3a3a3e" />
                        <polygon points="170,300 330,282 400,300 240,322" fill="#2a2d33" />
                        <polygon points="180,298 325,285 385,298 245,314" fill="#4a4f58" />
                        <path d="M390 275 Q440 280 440 240" stroke="#9aa8b3" stroke-width="2" fill="none" />
                        <ellipse cx="410" cy="310" rx="30" ry="14" fill="#2a2d33" />
                    </svg>
                </div>
            </section>

            <!-- TENTANG PPLG -->
            <section class="tentang">
                <h2>Tentang PPLG</h2>
                <p>PPLG adalah jurusan yang fokus pada pengembangan perangkat lunak, pemrograman, dan pengembangan gim
                    yang siap menghadapi era digital</p>
            </section>

            <!-- FASILITAS JURUSAN -->
            <section class="fasilitas">
                <h2>Fasilitas jurusan</h2>
                <div class="daftar-fasilitas">

                    <div class="kartu">
                        <svg viewBox="0 0 64 64" fill="none" stroke="#1c1c1c" stroke-width="3"
                            stroke-linejoin="round">
                            <rect x="6" y="8" width="52" height="36" />
                            <line x1="32" y1="44" x2="32" y2="54" />
                            <line x1="20" y1="56" x2="44" y2="56"
                                stroke-linecap="round" />
                        </svg>
                        <span>Laboratorium Komputer</span>
                    </div>

                    <div class="kartu">
                        <svg viewBox="0 0 64 64" fill="none" stroke="#1c1c1c" stroke-width="5"
                            stroke-linecap="round">
                            <path d="M10 42 V34 A22 22 0 0 1 54 34 V42" />
                            <rect x="6" y="36" width="12" height="20" rx="4" fill="#1c1c1c" />
                            <rect x="46" y="36" width="12" height="20" rx="4" fill="#1c1c1c" />
                        </svg>
                        <span>Peralatan Gim</span>
                    </div>

                    <div class="kartu">
                        <svg viewBox="0 0 64 64" fill="none" stroke="#1c1c1c" stroke-width="5"
                            stroke-linecap="round">
                            <path d="M6 24 A36 36 0 0 1 58 24" />
                            <path d="M15 33 A23 23 0 0 1 49 33" />
                            <path d="M24 42 A10 10 0 0 1 40 42" />
                            <circle cx="32" cy="52" r="4" fill="#1c1c1c" stroke="none" />
                        </svg>
                        <span>Akses internet Cepat</span>
                    </div>

                </div>
            </section>
        </main>

    </div>
</body>

</html>`
<?php /**PATH C:\laragon\www\laravel-zahra\resources\views/beranda.blade.php ENDPATH**/ ?>