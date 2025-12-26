<?php
include 'config/db.php';
?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TK ABA III Irsyadussyubban</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/gsap@3/dist/gsap.min.js"></script>
    </head>
    <body class="bg-white text-[#2b2b2b]">

    <header class="bg-[#9ECAD6] shadow-md sticky top-0 z-50">
        <nav class="max-w-6xl mx-auto p-4 flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="flex items-center justify-center md:justify-start gap-3 mb-3 md:mb-0">
            <img src="assets/img/logo-aba-hd.png" alt="Logo TK" class="w-10 h-10 rounded-full object-cover">
            <h1 class="text-xl md:text-2xl font-bold text-white text-center md:text-left">TK ABA III Irsyadussyubban</h1>
            </div>

            <!-- Menu Navigasi -->
            <ul class="flex flex-wrap justify-center md:justify-end gap-4 text-white font-medium">
            <li><a href="#profil" class="hover:text-[#FFEAEA] transition">Profil</a></li>
            <li><a href="pages/guru.php" class="hover:text-[#FFEAEA] transition">Guru</a></li>
            <li><a href="pages/siswa.php" class="hover:text-[#FFEAEA] transition">Siswa</a></li>
            <li><a href="pages/berita.php" class="hover:text-[#FFEAEA] transition">Kegiatan</a></li>
            <li><a href="pages/pendaftaran.php" class="hover:text-[#FFEAEA] transition">Pendaftaran</a></li>
            <li><a href="#kontak" class="hover:text-[#FFEAEA] transition">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero -->
    <section class="relative bg-cover bg-center h-[90vh] md-h-[60vh] flex items-center justify-center text-center" style="background-image: url('assets/img/hero-bg.jpg');">
    <div class="bg-white/70 backdrop-blur-sm p-8 rounded-2xl shadow-lg max-w-2xl mx-4">
        <img src="assets/img/logo-aba-png.png" alt="Logo TK ABA III Irsyadussyubban" 
         class="w-24 h-24 mx-auto mb-4 object-contain drop-shadow-md">
        <div class="font-extrabold text-[#748DAE] mb-4 drop-shadow-md">
            <h3 class="text-2xl md:text-2xl">Selamat Datang di</h3>
            <h2 class="text-4xl md:text-5xl">TK ABA III Irsyadussyubban</h2>
        </div>
        <p class="text-lg text-gray-700">Membentuk Pribadi Kecil yang Berbudi, Cerdas, dan Mandiri.</p>
    </div>
    </section>


    <!-- Profil Section -->
    <section id="profil" class="max-w-6xl mx-auto min-h-screen flex flex-col justify-center py-16 px-6">
    <h3 class="text-3xl md:text-4xl font-bold text-center text-[#748DAE] mb-10">
        Profil TK ABA III Irsyadussyubban
    </h3>

    <div class="bg-white shadow-lg rounded-3xl p-8 md:p-12 border-l-4 border-[#9ECAD6]">
        <div class="space-y-6 text-gray-700 text-justify md:text-center leading-relaxed text-base md:text-lg">
        <p>
            <span class="font-semibold text-[#F28DB2]">TK ABA III Irsyadussyubban</span> bertujuan untuk menanamkan nilai-nilai agamis dalam jiwa anak sejak dini agar tumbuh menjadi pribadi yang bertaqwa, berbudi luhur, cerdas, dan berkarakter.
        </p>

        <p>
            Sekolah ini mengembangkan aktivitas serta kreativitas anak melalui berbagai kegiatan edukatif yang menyenangkan agar mereka memiliki keterampilan dan pengalaman yang berguna bagi masa depan.
        </p>

        <p>
            Selain itu, TK ABA III juga menyiapkan anak secara intelektual untuk mengikuti jenjang pendidikan berikutnya dengan kualitas yang baik.
        </p>

        <p>
            Lingkungan belajar di TK ABA III diciptakan agar kondusif, penuh kasih, dan mendukung pendidikan, perawatan, serta perlindungan anak secara menyeluruh.
        </p>
        </div>
    </div>
    </section>


    <!-- Visi & Misi -->
    <section id="visi" class="bg-[#FFEAEA] min-h-screen flex flex-col justify-center py-16 px-6">
        <div class="max-w-7xl mx-auto">
        <h3 class="text-4xl font-bold text-center text-[#748DAE] mb-12">Visi & Misi</h3>

        <div class="grid md:grid-cols-2 gap-12 items-start">
            <!-- VISI -->
            <div>
                <h4 class="font-semibold text-2xl mb-4 text-[#F28DB2]">Visi</h4>
                <div class="bg-white rounded-2xl shadow-md p-8 border-t-4 border-[#9ECAD6]">
                <p class="text-gray-700 leading-relaxed text-lg mb-6">
                Terwujudnya anak yang 
                <span class="font-semibold text-[#748DAE]">berkarakter</span>,
                <span class="font-semibold text-[#748DAE]">terampil</span>,
                <span class="font-semibold text-[#748DAE]">sehat</span>, dan
                <span class="font-semibold text-[#748DAE]">cerdas berlandaskan Akhlakul Kharimah</span>.
                </p>
                </div>
            </div>

            <!-- MISI -->
            <div>
            <h4 class="font-semibold text-2xl mb-4 text-[#F28DB2]">Misi</h4>
            <div class="grid gap-4">
                <!-- Misi Card 1 -->
                <div class="flex items-start bg-white shadow-md rounded-xl p-4 border-l-4 border-[#9ECAD6] hover:shadow-lg transition">
                <div class="flex-shrink-0 w-10 h-10 bg-[#9ECAD6] text-white flex items-center justify-center rounded-full font-bold mr-4">1</div>
                <p class="text-gray-700 font-medium leading-relaxed">
                    Menanamkan pendidikan karakter melalui kegiatan pembiasaan, kegiatan rutin, dan kegiatan tambahan.
                </p>
                </div>

                <!-- Misi Card 2 -->
                <div class="flex items-start bg-white shadow-md rounded-xl p-4 border-l-4 border-[#F28DB2] hover:shadow-lg transition">
                <div class="flex-shrink-0 w-10 h-10 bg-[#F28DB2] text-white flex items-center justify-center rounded-full font-bold mr-4">2</div>
                <p class="text-gray-700 font-medium leading-relaxed">
                    Memberi bekal keterampilan kepada anak didik melalui kegiatan bermain sambil belajar.
                </p>
                </div>

                <!-- Misi Card 3 -->
                <div class="flex items-start bg-white shadow-md rounded-xl p-4 border-l-4 border-[#F9C5D1] hover:shadow-lg transition">
                <div class="flex-shrink-0 w-10 h-10 bg-[#F9C5D1] text-white flex items-center justify-center rounded-full font-bold mr-4">3</div>
                <p class="text-gray-700 font-medium leading-relaxed">
                    Memberikan layanan pendidikan dan kesehatan bagi anak didik.
                </p>
                </div>

                <!-- Misi Card 4 -->
                <div class="flex items-start bg-white shadow-md rounded-xl p-4 border-l-4 border-[#9ECAD6] hover:shadow-lg transition">
                <div class="flex-shrink-0 w-10 h-10 bg-[#9ECAD6] text-white flex items-center justify-center rounded-full font-bold mr-4">4</div>
                <p class="text-gray-700 font-medium leading-relaxed">
                    Memberi bekal pengetahuan kepada anak didik melalui kegiatan bermain sambil belajar.
                </p>
                </div>
            </div>
            </div>
        </div>
        </div>
        </section>

    <!-- Program TK Section -->
    <section id="program" class="py-16 bg-[#9ECAD6] bg-opacity-30">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#748DAE] mb-8 text-center">Program TK</h2>
            
            <!-- Scroll container -->
            <div class="flex overflow-x-auto space-x-6 pb-4 snap-x snap-mandatory">
                
                <!-- Card 1 -->
                <div class="min-w-[250px] md:min-w-[300px] bg-white rounded-2xl shadow-lg snap-start hover:scale-105 transition-transform duration-300">
                    <img src="assets/img/program-siswa.jpg" alt="Field Trip" class="w-full h-40 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-[#9ECAD6] mb-2">Pembelajaran di kelas</h3>
                        <p class="text-gray-600 text-sm">Pembelajaran di kelas melalui pengembangan potensi anak melalui kegiatan bermain edukatif.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="min-w-[250px] md:min-w-[300px] bg-white rounded-2xl shadow-lg snap-start hover:scale-105 transition-transform duration-300">
                    <img src="assets/img/program-cooking.jpg" alt="Cooking Class" class="w-full h-40 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-[#9ECAD6] mb-2">Cooking Class</h3>
                        <p class="text-gray-600 text-sm">Setiap satu bulan sekali, nak-anak belajar membuat makanan sederhana sambil mengenal bahan-bahan sehat.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="min-w-[250px] md:min-w-[300px] bg-white rounded-2xl shadow-lg snap-start hover:scale-105 transition-transform duration-300">
                    <img src="assets/img/program-kelas.jpg" alt="Creative Day" class="w-full h-40 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-[#9ECAD6] mb-2">Kegiatan Kesiswaan</h3>
                        <p class="text-gray-600 text-sm">Kegiatan menggambar, Fun Outbound, dan peringatan hari besar islam dan nasional.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="min-w-[250px] md:min-w-[300px] bg-white rounded-2xl shadow-lg snap-start hover:scale-105 transition-transform duration-300">
                    <img src="assets/img/program-dhuha.jpg" alt="Field Trip" class="w-full h-40 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-[#9ECAD6] mb-2">Kegiatan Jum'at</h3>
                        <p class="text-gray-600 text-sm">Anak-anak melakukan sholat Dhuha berjamaah setiap hari jum'at.</p>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="min-w-[250px] md:min-w-[300px] bg-white rounded-2xl shadow-lg snap-start hover:scale-105 transition-transform duration-300">
                    <img src="assets/img/program-main.jpg" alt="Field Trip" class="w-full h-40 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-[#9ECAD6] mb-2">Program Kesiswaan</h3>
                        <p class="text-gray-600 text-sm">Budaya sekolah 3S (Senyum, Sapa, Salam) dan outdoor class.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita -->
    <section id="berita" class="max-w-6xl mx-auto py-12 px-4 min-h-screen flex flex-col justify-center py-16 px-6">
        <h3 class="text-3xl font-semibold text-[#748DAE] mb-8 text-center">Berita & Kegiatan</h3>
        <div class="grid gap-6 md:grid-cols-3">
        <?php
        $result = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3");
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
            <div class="bg-white border border-[#9ECAD6] rounded-xl shadow-lg overflow-hidden hover:scale-[1.02] transition-transform">
            <?php if (!empty($row['foto_berita'])): ?>
                <img src="uploads/<?php echo $row['foto_berita']; ?>" alt="Foto Berita" class="w-full h-48 object-cover">
            <?php else: ?>
                <div class="w-full h-48 bg-[#9ECAD6] flex items-center justify-center text-white text-lg">No Image</div>
            <?php endif; ?>
            <div class="p-4">
                <span class="text-xs text-[#748DAE] font-semibold uppercase"><?php echo $row['jenis_berita']; ?></span>
                <h4 class="text-lg font-bold mt-2 text-gray-800"><?php echo $row['judul_berita']; ?></h4>
                <p class="text-gray-600 text-sm mt-2 mb-4">
                <?php echo substr(strip_tags($row['isi_berita']), 0, 80) . '...'; ?>
                </p>
                <a href="pages/berita_detail.php?id=<?php echo $row['id_berita']; ?>" class="text-[#9ECAD6] font-semibold hover:text-[#748DAE]">Baca Selengkapnya →</a>
            </div>
            </div>
        <?php
            endwhile;
        else:
            echo "<p class='text-gray-600 text-center col-span-3'>Belum ada berita.</p>";
        endif;
        ?>
        </div>
    </section>

    <!-- seragam -->
    <section id="program" class="py-16 bg-[#FFEAEA] bg-opacity-30">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#748DAE] mb-8 text-center">Seragam TK</h2>
            
            <!-- Scroll container -->
            <div class="flex overflow-x-auto space-x-6 pb-4 snap-x snap-mandatory">
                
                <!-- Card 1 -->
                <div class="min-w-[250px] md:min-w-[300px] bg-white rounded-2xl shadow-lg snap-start hover:scale-105 transition-transform duration-300">
                    <img src="assets/img/seragam-kuning.jpg" alt="Field Trip" class="w-full h-40 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-center text-[#9ECAD6] mb-2">Kuning-Hijau</h3>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="min-w-[250px] md:min-w-[300px] bg-white rounded-2xl shadow-lg snap-start hover:scale-105 transition-transform duration-300">
                    <img src="assets/img/seragam-batik.jpg" alt="Cooking Class" class="w-full h-40 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-center text-[#9ECAD6] mb-2">Batik</h3>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="min-w-[250px] md:min-w-[300px] bg-white rounded-2xl shadow-lg snap-start hover:scale-105 transition-transform duration-300">
                    <img src="assets/img/seragam-koko.jpg" alt="Creative Day" class="w-full h-40 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-center text-[#9ECAD6] mb-2">Baju Muslim</h3>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="min-w-[250px] md:min-w-[300px] bg-white rounded-2xl shadow-lg snap-start hover:scale-105 transition-transform duration-300">
                    <img src="assets/img/seragam-olga.jpg" alt="Field Trip" class="w-full h-40 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h3 class="text-xl text-center font-semibold text-[#9ECAD6] mb-2">Kaos Olahraga</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="bg-[#9ECAD6] text-white min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-6 w-full">
        <div>
            <h3 class="text-2xl font-semibold mb-4">Kontak Kami</h3>
            <p>RT.3/RW.1, Huler, Bakung, Kec. Kanor, Kabupaten Bojonegoro, Jawa Timur 62193</p>
            <p>Telepon: 0853 3014 9409</p>
            <p>Email: tkaba3irsyadussyubban@gmail.com</p>
        </div>
        <div>
            <h3 class="text-2xl font-semibold mb-2">Lokasi Kami</h3>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.866211681072!2d112.03242987475916!3d-7.141465692862669!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7785d315c3c5f9%3A0x60faac8f57041952!2sTK%20ABA%20III%20Irsyadussyubban%20Bakung!5e0!3m2!1sid!2sid!4v1761697809774!5m2!1sid!2sid" class="w-full h-64 rounded-lg border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#748DAE] text-white text-center py-4">
        <p class="text-sm">&copy; 2025 TK ABA III Irsyadussyubban | All Rights Reserved</p>
        <a href="login.php" class="text-xs underline hover:text-[#FFEAEA]">Masuk sebagai Admin</a>
    </footer>

    <!-- JS animations -->
    <script>
        gsap.from("header", {y: -100, opacity: 0, duration: 1});
        gsap.from("section", {opacity: 0, y: 50, duration: 1, stagger: 0.3});
    </script>

    </body>
    </html>
