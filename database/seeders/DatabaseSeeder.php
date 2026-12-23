<?php

namespace Database\Seeders;

use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\PortalSetting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@uniban.ac.id'],
            [
                'name' => 'Administrator UNIBAN',
                'password' => 'admin123', // Automatically hashed by User model cast
                'role' => 'admin',
            ]
        );

        $editor = User::firstOrCreate(
            ['email' => 'editor@uniban.ac.id'],
            [
                'name' => 'Akhmad Fadilah (Editor)',
                'password' => 'editor123', // Automatically hashed by User model cast
                'role' => 'editor',
            ]
        );

        // 2. Portal Settings
        PortalSetting::updateOrCreate(
            ['id' => 1],
            [
                'university_name' => 'Universitas Negeri Banjarmasin',
                'university_abbr' => 'UNIBAN',
                'hero_title' => 'Mengukir Prestasi, Membangun Banua Berkelanjutan',
                'hero_subtitle' => 'Pusat keunggulan pendidikan tinggi berbasis inovasi teknologi, kearifan lokal Kalimantan Selatan, dan keberlanjutan kota cerdas.',
                'hero_image' => 'images/campus_hero.jpg',
                'rector_name' => 'Prof. Dr. H. Ahmad Suriansyah, M.Pd.',
                'rector_position' => 'Rektor Universitas Negeri Banjarmasin',
                'rector_greeting' => 'Selamat datang di Portal Resmi Universitas Negeri Banjarmasin (UNIBAN). Sebagai perguruan tinggi negeri pilihan di Kalimantan Selatan, UNIBAN berkomitmen menyelenggarakan pendidikan berkualitas, riset unggulan, dan pengabdian masyarakat yang nyata demi terwujudnya generasi emas Banua.',
                'rector_photo' => 'images/rector_portrait.jpg',
                'vision' => 'Menjadi Perguruan Tinggi Negeri Unggul, Inovatif, dan Berdaya Saing Berbasis Kearifan Lintas Lembah Sungai dan Teknologi Cerdas pada Tahun 2035.',
                'mission' => "1. Menyelenggarakan pendidikan tinggi yang inklusif, adaptif, dan berstandar mutu nasional.\n2. Melaksanakan penelitian berorientasi solusi daerah dan teknologi kota cerdas.\n3. Memperkuat pengabdian masyarakat berbasis pemberdayaan lingkungan dan ekonomi lokal.",
                'address' => 'Jl. Kayu Tangi No. 45, Banjarmasin Utara, Kota Banjarmasin, Kalimantan Selatan 70123',
                'phone' => '(0511) 4368900',
                'email' => 'humas@uniban.ac.id',
                'footer_description' => 'Universitas Negeri Banjarmasin (UNIBAN) merupakan perguruan tinggi negeri yang berdedikasi menghasilkan lulusan berkompeten, berintegritas, dan siap bersaing di era digital.',
            ]
        );

        // 3. Program Studi
        $prodis = [
            [
                'name' => 'Sistem Informasi Kota Cerdas',
                'faculty' => 'Fakultas Teknologi Informasi dan Rekayasa',
                'degree_level' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Program studi yang berfokus pada integrasi Internet of Things (IoT), tata kelola data perkotaan, dan aplikasi web untuk mendukung infrastruktur smart city.',
            ],
            [
                'name' => 'Teknik Informatika',
                'faculty' => 'Fakultas Teknologi Informasi dan Rekayasa',
                'degree_level' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Mendidik rekayasawan perangkat lunak, keahlian kecerdasan buatan, komputasi awan, dan keamanan siber berstandar internasional.',
            ],
            [
                'name' => 'Teknologi Informasi',
                'faculty' => 'Fakultas Teknologi Informasi dan Rekayasa',
                'degree_level' => 'D4',
                'accreditation' => 'Baik Sekali',
                'description' => 'Program sarjana terapan berfokus pada manajemen jaringan, administrasi server, dan sistem informasi enterprise.',
            ],
            [
                'name' => 'Manajemen Informatika',
                'faculty' => 'Fakultas Vokasi dan Rekayasa Terapan',
                'degree_level' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Menghasilkan tenaga ahli madya yang terampil dalam pemrograman web, desain antarmuka, dan pemeliharaan basis data.',
            ],
            [
                'name' => 'Magister Ilmu Komputer',
                'faculty' => 'Pascasarjana',
                'degree_level' => 'S2',
                'accreditation' => 'Unggul',
                'description' => 'Program magister riset berfokus pada data science, machine learning, dan rekayasa arsitektur sistem informasi enterprise.',
            ],
            [
                'name' => 'Perencanaan Wilayah dan Kota',
                'faculty' => 'Fakultas Teknik dan Lingkungan',
                'degree_level' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Mengembangkan analisis tata ruang lahan basah, perencanaan transportasi publik, dan ketahanan iklim kota.',
            ],
        ];

        foreach ($prodis as $p) {
            StudyProgram::updateOrCreate(
                ['slug' => Str::slug($p['name'])],
                array_merge($p, ['slug' => Str::slug($p['name']), 'is_active' => true])
            );
        }

        // 4. Fasilitas
        $facilities = [
            [
                'name' => 'Perpustakaan Digital UNIBAN',
                'category' => 'Layanan Akademik',
                'location' => 'Gedung Rektorat Lt. 2 & 3',
                'description' => 'Perpustakaan modern dengan 50.000+ repositori digital, ruang baca nyaman, akses jurnal IEEE & ScienceDirect, serta area ruang diskusi mandiri.',
                'image' => 'images/facility_library.jpg',
            ],
            [
                'name' => 'Auditorium Serbaguna Kayu Tangi',
                'category' => 'Gedung & Pertemuan',
                'location' => 'Kampus Utama Kayu Tangi',
                'description' => 'Auditorium berkapasitas 2.500 orang dengan tata suara profesional, AC sentral, dan panggung megah untuk kegiatan wisuda dan seminar internasional.',
                'image' => 'images/facility_auditorium.jpg',
            ],
            [
                'name' => 'Klinik Kesehatan Civitas',
                'category' => 'Layanan Kesehatan',
                'location' => 'Gedung Student Center Lt. 1',
                'description' => 'Layanan kesehatan gratis bagi mahasiswa dan staf, dokter jaga harian, apotek dasar, serta konseling psikologi.',
                'image' => 'images/facility_clinic.jpg',
            ],
            [
                'name' => 'Laboratorium Smart City & IoT',
                'category' => 'Laboratorium & Riset',
                'location' => 'Gedung Laboratorium Terpadu Lt. 4',
                'description' => 'Laboratorium komputer canggih yang dilengkapi server GPU high-performance, perangkat sensor IoT, dan workstation riset kecerdasan buatan.',
                'image' => 'images/news_lab.jpg',
            ],
            [
                'name' => 'Pusat Olahraga & Lapangan Terpadu',
                'category' => 'Olahraga & Seni',
                'location' => 'Area Timur Kampus',
                'description' => 'Fasilitas olahraga mencakup lapangan futsal sintetis, lapangan basket indoor, lapangan bulu tangkis, dan lintasan lari.',
                'image' => null,
            ],
        ];

        foreach ($facilities as $f) {
            Facility::updateOrCreate(
                ['slug' => Str::slug($f['name'])],
                array_merge($f, ['slug' => Str::slug($f['name']), 'is_active' => true])
            );
        }

        // 5. Berita
        $newsItems = [
            [
                'title' => 'UNIBAN Sukses Gelar Seminar Nasional Kota Cerdas dan Teknologi Lahan Basah 2026',
                'excerpt' => 'Universitas Negeri Banjarmasin menyelenggarakan seminar nasional yang menghadirkan pakar smart city dari berbagai perguruan tinggi terkemuka.',
                'content' => 'Banjarmasin — Universitas Negeri Banjarmasin (UNIBAN) sukses menggelar Seminar Nasional Teknologi Kota Cerdas 2026 yang bertempat di Auditorium Kayu Tangi. Acara ini dihadiri oleh lebih dari 800 peserta yang terdiri dari akademisi, mahasiswa, dan praktisi industri. Rektor UNIBAN dalam sambutannya menyampaikan pentingnya riset berwawasan lingkungan dan tata kelola berbasis data untuk Kalimantan Selatan.',
                'thumbnail' => 'images/news_smartcity.jpg',
            ],
            [
                'title' => 'Peluncuran Laboratorium Unggulan Internet of Things dan Kecerdasan Buatan',
                'excerpt' => 'Fakultas Teknologi Informasi meresmikan lab baru yang dilengkapi server GPU terkini untuk mendukung riset mahasiswa Sistem Informasi.',
                'content' => 'Banjarmasin — Dalam rangka memperkuat infrastruktur riset modern, UNIBAN meresmikan Laboratorium Smart City & IoT di Gedung Laboratorium Terpadu. Fasilitas baru ini diharapkan mampu memfasilitasi tugas akhir mahasiswa dan proyek kolaborasi bersama pemerintah daerah.',
                'thumbnail' => 'images/news_lab.jpg',
            ],
            [
                'title' => 'Mahasiswa UNIBAN Raih Juara 1 Nasional Lomba Inovasi Web Sistem Informasi',
                'excerpt' => 'Tim mahasiswa prodi Sistem Informasi Kota Cerdas berhasil menyabet trofi emas melalui karya portal pelayanan publik terpadu.',
                'content' => 'Jakarta — Tim perwakilan UNIBAN berhasil membawa pulang gelar Juara Pertama dalam ajang kompetisi pengembangan web nasional. Aplikasi yang dikembangkan dinilai sangat responsif, aman, dan memiliki tata kelola data yang rapi sesuai kriteria penilaian juri.',
                'thumbnail' => 'images/news_kkn.jpg',
            ],
            [
                'title' => 'Pelepasan 1.200 Mahasiswa KKN Tematik Pengabdian Masyarakat Banua 2026',
                'excerpt' => 'Sebanyak 1.200 mahasiswa dari berbagai fakultas secara resmi dilepas untuk melaksanakan KKN di 13 kabupaten/kota se-Kalimantan Selatan.',
                'content' => 'Banjarmasin — Kegiatan KKN Tematik periode ini berfokus pada digitalisasi desa, pendampingan UMKM, dan literasi teknologi informasi. Program ini merupakan wujud nyata implementasi Tri Dharma Perguruan Tinggi.',
                'thumbnail' => 'images/news_kkn.jpg',
            ],
            [
                'title' => 'UNIBAN Jalin Kerja Sama Strategis Bersama Dinas Kominfo Kalimantan Selatan',
                'excerpt' => 'MoU ditandatangani untuk pengembangan talenta digital dan integrasi sistem data terpadu daerah.',
                'content' => 'Banjarmasin — UNIBAN dan Diskominfo Kalsel sepakat memperkuat sinergi dalam penyelenggaraan magang industri, penelitian bersama, dan sinkronisasi layanan publik digital.',
                'thumbnail' => 'images/news_smartcity.jpg',
            ],
            [
                'title' => 'Pendaftaran Penerimaan Mahasiswa Baru UNIBAN Tahun 2026/2027 Resmi Dibuka',
                'excerpt' => 'UNIBAN membuka seleksi jalur mandiri dan sertifikat akademik untuk seluruh program studi sarjana dan diploma.',
                'content' => 'Banjarmasin — Calon mahasiswa dapat memilih berbagai jalur pendaftaran melalui portal resmi PMB UNIBAN. Tahun ini UNIBAN menyediakan beasiswa prestasi bagi calon mahasiswa berbakat.',
                'thumbnail' => 'images/campus_hero.jpg',
            ],
        ];

        foreach ($newsItems as $n) {
            News::updateOrCreate(
                ['slug' => Str::slug($n['title'])],
                array_merge($n, [
                    'user_id' => $editor->id,
                    'slug' => Str::slug($n['title']),
                    'is_published' => true,
                    'published_at' => now()->subDays(rand(1, 20)),
                ])
            );
        }

        // 6. Pengumuman
        $announcements = [
            [
                'title' => 'Jadwal Pengisian Kartu Rencana Studi (KRS) Semester Ganjil TA 2026/2027',
                'category' => 'Akademik',
                'content' => 'Diberitahukan kepada seluruh mahasiswa aktif UNIBAN bahwa pengisian KRS Semester Ganjil TA 2026/2027 dapat dilakukan secara online melalui portal akademik mulai tanggal 10 Agustus hingga 25 Agustus 2026. Mahasiswa diwajibkan melakukan konsultasi dengan Dosen Pembimbing Akademik.',
                'is_pinned' => true,
            ],
            [
                'title' => 'Pelaksanaan Ujian Akhir Semester (UAS) Praktik Web Semester III',
                'category' => 'Ujian',
                'content' => 'Pelaksanaan UAS Praktik Web bagi mahasiswa prodi Sistem Informasi Kota Cerdas dijadwalkan hingga 29 Desember 2026. Pengumpulan laporan PDF dan tautan Vercel dilakukan melalui Edlink.',
                'is_pinned' => true,
            ],
            [
                'title' => 'Pengumuman Beasiswa Prestasi dan Bantuan Biaya Pendidikan UNIBAN 2026',
                'category' => 'Beasiswa',
                'content' => 'Pendaftaran Beasiswa Prestasi Akademik dibuka bagi mahasiswa semester III hingga VII dengan kriteria IPK minimal 3.50. Berkas pendaftaran diunggah melalui bagian kemahasiswaan.',
                'is_pinned' => false,
            ],
            [
                'title' => 'Tata Cara Pembayaran UKT Semester Genap Melalui Bank Mitra',
                'category' => 'Keuangan',
                'content' => 'Pembayaran Uang Kuliah Tunggal (UKT) dapat dilakukan melalui virtual account Bank Kalsel, BNI, dan Mandiri. Batas akhir pembayaran adalah tanggal 15 Februari 2027.',
                'is_pinned' => false,
            ],
            [
                'title' => 'Jadwal Wisuda Sarjana dan Diploma Periode I Tahun 2027',
                'category' => 'Wisuda',
                'content' => 'Upacara Wisuda Periode I Tahun 2027 akan diselenggarakan pada Sabtu, 20 Maret 2027 bertempat di Auditorium Kayu Tangi UNIBAN.',
                'is_pinned' => false,
            ],
        ];

        foreach ($announcements as $a) {
            Announcement::updateOrCreate(
                ['slug' => Str::slug($a['title'])],
                array_merge($a, [
                    'user_id' => $admin->id,
                    'slug' => Str::slug($a['title']),
                    'is_published' => true,
                    'published_at' => now()->subDays(rand(1, 15)),
                ])
            );
        }

        // 7. Modul Khusus: Kalender Akademik (academic_events)
        $events = [
            // Semester Ganjil 2026/2027
            [
                'title' => 'Registrasi Ulang & Pembayaran UKT Semester Ganjil',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Registrasi',
                'start_date' => '2026-08-01',
                'end_date' => '2026-08-15',
                'description' => 'Proses pembayaran UKT dan pembaruan data registrasi ulang mahasiswa lama dan baru.',
            ],
            [
                'title' => 'Pengisian KRS Online & Konsultasi Dosen PA',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Registrasi',
                'start_date' => '2026-08-16',
                'end_date' => '2026-08-28',
                'description' => 'Pengisian rencana studi online melalui portal akademik mahasiswa.',
            ],
            [
                'title' => 'Awal Perkuliahan Semester Ganjil TA 2026/2027',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Perkuliahan',
                'start_date' => '2026-09-01',
                'end_date' => '2026-10-23',
                'description' => 'Pelaksanaan tatap muka dan praktikum paruh pertama Semester Ganjil.',
            ],
            [
                'title' => 'Ujian Tengah Semester (UTS) Ganjil',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Ujian',
                'start_date' => '2026-10-26',
                'end_date' => '2026-11-06',
                'description' => 'Evaluasi tengah semester untuk seluruh mata kuliah teori dan praktikum.',
            ],
            [
                'title' => 'Ujian Akhir Semester (UAS) Ganjil & Praktik Web',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Ujian',
                'start_date' => '2026-12-14',
                'end_date' => '2026-12-29',
                'description' => 'Pelaksanaan evaluasi akhir semester dan batas akhir pengumpulan proyek UAS Praktik Web.',
            ],
            [
                'title' => 'Libur Semester Ganjil & Penyusunan Nilai',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
                'category' => 'Libur Akademik',
                'start_date' => '2026-12-30',
                'end_date' => '2027-01-31',
                'description' => 'Masa libur akademik mahasiswa dan batas penginputan nilai KHS oleh dosen.',
            ],

            // Semester Genap 2026/2027
            [
                'title' => 'Registrasi & Pengisian KRS Semester Genap',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Registrasi',
                'start_date' => '2027-02-01',
                'end_date' => '2027-02-14',
                'description' => 'Registrasi ulang dan penyusunan KRS untuk perkuliahan semester genap.',
            ],
            [
                'title' => 'Perkuliahan Semester Genap TA 2026/2027',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Perkuliahan',
                'start_date' => '2027-02-15',
                'end_date' => '2027-04-09',
                'description' => 'Perkuliahan aktif minggu ke-1 sampai minggu ke-8.',
            ],
            [
                'title' => 'Ujian Tengah Semester (UTS) Genap',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Ujian',
                'start_date' => '2027-04-12',
                'end_date' => '2027-04-23',
                'description' => 'Pelaksanaan UTS semester genap.',
            ],
            [
                'title' => 'Upacara Wisuda Sarjana dan Diploma Periode I',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Wisuda',
                'start_date' => '2027-03-20',
                'end_date' => '2027-03-20',
                'description' => 'Pelaksanaan wisuda resmi UNIBAN di Auditorium Kayu Tangi.',
            ],
            [
                'title' => 'Ujian Akhir Semester (UAS) Genap',
                'academic_year' => '2026/2027',
                'semester' => 'Genap',
                'category' => 'Ujian',
                'start_date' => '2027-06-07',
                'end_date' => '2027-06-18',
                'description' => 'Evaluasi akhir semester genap.',
            ],

            // Semester Pendek 2026/2027
            [
                'title' => 'Pendaftaran Semester Antara / Pendek 2027',
                'academic_year' => '2026/2027',
                'semester' => 'Pendek',
                'category' => 'Registrasi',
                'start_date' => '2027-06-21',
                'end_date' => '2027-06-30',
                'description' => 'Pendaftaran perkuliahan remedi dan alih kredit semester pendek.',
            ],
            [
                'title' => 'Perkuliahan & Ujian Semester Pendek',
                'academic_year' => '2026/2027',
                'semester' => 'Pendek',
                'category' => 'Perkuliahan',
                'start_date' => '2027-07-01',
                'end_date' => '2027-07-31',
                'description' => 'Perkuliahan intensif 1 bulan untuk semester pendek.',
            ],
        ];

        foreach ($events as $e) {
            AcademicEvent::updateOrCreate(
                ['slug' => Str::slug($e['title'])],
                array_merge($e, [
                    'user_id' => $editor->id,
                    'slug' => Str::slug($e['title']),
                    'is_published' => true,
                ])
            );
        }
    }
}
