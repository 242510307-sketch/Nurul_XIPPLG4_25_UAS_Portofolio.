<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nurul Portfolio</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html{
            scroll-behavior:smooth;
        }
    </style>

</head>

<body class="bg-gray-100">

<!-- Navbar -->
<nav class="fixed top-0 left-0 w-full bg-white shadow-sm border-b border-gray-200 z-50">

    <div class="max-w-7xl mx-auto px-8 py-4 flex justify-between items-center">

        <h1 class="text-2xl font-bold text-gray-700">
            Nurul Portfolio
        </h1>

        <ul class="hidden md:flex gap-8 text-gray-600 font-medium">
            <li><a href="#home" class="hover:text-gray-900">Home</a></li>
            <li><a href="#about" class="hover:text-gray-900">About</a></li>
            <li><a href="#skills" class="hover:text-gray-900">Skills</a></li>
            <li><a href="#experience" class="hover:text-gray-900">Experience</a></li>
            <li><a href="#projects" class="hover:text-gray-900">Projects</a></li>
            <li><a href="#contact" class="hover:text-gray-900">Contact</a></li>
        </ul>

        <div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button
            type="submit"
            class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
            Logout
        </button>
    </form>
</div>

    </div>

</nav>

<!-- HERO -->
<section id="home" class="min-h-screen flex items-center">

    <div class="max-w-7xl mx-auto px-8 grid md:grid-cols-2 gap-10 items-center">

        <div>

            <p class="text-gray-500 text-xl mb-3">
                Hello, I'm
            </p>

            <h1 class="text-6xl font-bold text-gray-800 leading-tight">
                Nurul
                <span class="text-slate-500">Kayla</span>
                <span class="text-gray-500">Ramadhani</span>
            </h1>

            <h2 class="text-3xl text-gray-600 mt-4">
                Web Developer & UI/UX Designer
            </h2>

            <p class="mt-6 text-gray-500 leading-8">
                Saya membuat website modern, responsif, dan menarik menggunakan Laravel,
                PHP, MySQL, serta Tailwind CSS. Sebagai seorang yang masih dalam tahap belajar, saya selalu berusaha
                meningkatkan keterampilan dan mengikuti perkembangan teknologi web terbaru.
            </p>

            <div class="mt-8 flex gap-4">

                <a href="#contact"
                   class="bg-gray-700 text-white px-8 py-3 rounded-full hover:bg-gray-800 transition">
                    Hire Me
                </a>

                <a href="#projects"
                   class="border border-gray-500 text-gray-600 px-8 py-3 rounded-full hover:bg-gray-700 hover:text-white transition">
                    View Projects
                </a>

            </div>

        </div>

      <!-- Photo -->
<div class="flex justify-center">

    <div class="relative">

        <div class="absolute -inset-4 bg-gray-300 rounded-full"></div>

        <img
            src="{{ asset('images/fotowa.jpeg') }}"
            alt="Nurul Kayla Ramadhani"
            class="relative w-80 h-80 rounded-full object-cover border-8 border-gray-400 shadow-xl"
        >

    </div>

</div>
    </div>

</section>

<!-- ABOUT -->
<section id="about" class="py-24 bg-white">

    <div class="max-w-5xl mx-auto px-8 text-center">

        <h2 class="text-4xl font-bold text-gray-700 mb-8">
            About Me
        </h2>

        <p class="text-gray-600 text-lg leading-8">
            Saya adalah seorang Web Developer yang berfokus pada pengembangan aplikasi web modern menggunakan Laravel.
             Saya menyukai desain UI yang bersih, responsif, dan berorientasi pada pengalaman pengguna.
             Saat ini saya masih terus belajar dan mengembangkan kemampuan melalui berbagai proyek untuk meningkatkan kualitas 
             dan pengalaman saya di bidang web development.
        </p>

    </div>

</section>

<!-- SKILLS -->
<section id="skills" class="py-24 bg-gray-100">

    <div class="max-w-7xl mx-auto px-8">

        <h2 class="text-4xl font-bold text-center text-gray-700 mb-12">
            Skills
        </h2>

        <div class="grid md:grid-cols-4 gap-6">

            <div class="bg-white p-8 rounded-2xl shadow-md text-center">HTML</div>
            <div class="bg-white p-8 rounded-2xl shadow-md text-center">CSS</div>
            <div class="bg-white p-8 rounded-2xl shadow-md text-center">Laravel</div>
            <div class="bg-white p-8 rounded-2xl shadow-md text-center">MySQL</div>

        </div>

    </div>

</section>

<!-- EXPERIENCE -->
<section id="experience" class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-8">

        <h2 class="text-4xl font-bold text-center text-gray-700 mb-12">
            Experience
        </h2>

        <div class="space-y-8">

            <div class="bg-gray-50 p-6 rounded-2xl shadow-md">
                <h3 class="text-xl font-bold text-gray-800">Web Developer Intern</h3>
                <p class="text-gray-600 mt-2">SMKN 4 Tasikmalaya — 2026</p>
                <p class="text-gray-500 mt-3">
                    Membuat sistem login & dashboard menggunakan Laravel.
                </p>
            </div>

            <div class="bg-gray-50 p-6 rounded-2xl shadow-md">
                <h3 class="text-xl font-bold text-gray-800">Frontend Practice</h3>
                <p class="text-gray-600 mt-2">School Project — 2026</p>
                <p class="text-gray-500 mt-3">
                    Membuat website portfolio dengan HTML & Tailwind CSS.
                </p>
            </div>

             <div class="bg-gray-100 p-8 rounded-3xl shadow-md">
                <h3 class="text-2xl font-bold text-slate-800 mb-3">
                    UI/UX Design Practice
                </h3>
                <p class="text-gray-600 mb-4">
                    Personal Project — 2025
                </p>
                <p class="text-gray-700">
                    Mendesain tampilan aplikasi menggunakan Figma dan menerapkan prinsip UI/UX.
                </p>
            </div>

             <div class="bg-gray-100 p-8 rounded-3xl shadow-md">
                <h3 class="text-2xl font-bold text-slate-800 mb-3">
                    Database Management
                </h3>
                <p class="text-gray-600 mb-4">
                    School Assignment — 2025
                </p>
                <p class="text-gray-700">
                    Membuat dan mengelola database menggunakan MySQL.
                </p>
            </div>

        </div>

    </div>

</section>

<!-- PROJECTS -->
<section id="projects" class="py-24 bg-gray-100">

    <div class="max-w-7xl mx-auto px-8">

        <h2 class="text-4xl font-bold text-center text-gray-700 mb-12">
            Projects
        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-white p-6 rounded-2xl shadow-md">
                Portfolio Website
            <p>Website pribadi untuk menampilkan profil, skill, pengalaman, dan project yang pernah dibuat.</p>    
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md">
                Sistem Kasir
            <p>Aplikasi untuk mengelola transaksi penjualan, mencetak struk, dan memantau laporan penjualan harian.</p>    
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md">
                Inventory System
            <p>Sistem manajemen stok barang yang memungkinkan pengguna menambah, mengubah, dan memantau ketersediaan produk.</p>    
            </div>

        </div>

    </div>

</section>

<!-- Contact -->
<section id="contact" class="py-24 bg-gray-200">

    <div class="max-w-6xl mx-auto px-8">

        <h2 class="text-4xl font-bold text-center text-slate-800 mb-12">
            Contact Me
        </h2>

        <div class="grid md:grid-cols-2 gap-8">

            <!-- Form Contact -->
            <div class="bg-gray-100 p-8 rounded-3xl shadow-md">

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf

                    <input
                        type="text"
                        name="nama"
                        placeholder="Nama"
                        class="w-full border border-gray-300 p-3 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-gray-400"
                    >

                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        class="w-full border border-gray-300 p-3 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-gray-400"
                    >

                    <textarea
                        name="pesan"
                        rows="5"
                        placeholder="Pesan"
                        class="w-full border border-gray-300 p-3 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-gray-400"
                    ></textarea>

                    <button
                        type="submit"
                        class="bg-slate-700 text-white px-8 py-3 rounded-full hover:bg-slate-800 transition">
                        Kirim Pesan
                    </button>

                </form>

            </div>

            <!-- Contact Info -->
            <div class="bg-gray-100 p-8 rounded-3xl shadow-md flex flex-col justify-center">

                <h3 class="text-2xl font-bold text-slate-800 mb-6">
                    Informasi Kontak
                </h3>

                <div class="space-y-5 text-gray-700">

                    <div>
                        <p class="font-semibold text-slate-700">Nama</p>
                        <p>Nurul Kayla Ramadhani</p>
                    </div>

                    <div>
                        <p class="font-semibold text-slate-700">Email</p>
                        <p>242510307@smkn4-tsm.sch.id</p>
                    </div>

                    <div>
                        <p class="font-semibold text-slate-700">Contact</p>
                        <p>087817053641</p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

</body>
</html>