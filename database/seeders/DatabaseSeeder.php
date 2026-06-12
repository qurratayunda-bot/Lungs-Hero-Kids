<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ==========================================
        // 0. HAPUS DATA LAMA (CLEAN SLATE)
        // ==========================================
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        DB::table('users')->truncate();
        DB::table('educations')->truncate();
        DB::table('quizzes')->truncate();
        DB::table('badges')->truncate();
        DB::table('symptom_games')->truncate();
        DB::table('user_badges')->truncate();
        DB::table('user_scores')->truncate();
        DB::table('user_progress')->truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ==========================================
        // 1. CREATE DEFAULT ADMIN/GURU
        // ==========================================
        
        DB::table('users')->insert([
            [
                'name' => 'Admin Guru',
                'student_name' => 'Admin Guru',
                'nis' => null,
                'age' => null,
                'gender' => null,
                'email' => 'admin@guru.com',
                'is_admin' => true,
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        
        // ==========================================
        // 2. CREATE DEMO STUDENT
        // ==========================================
        
        DB::table('users')->insert([
            [
                'nis' => '12345',
                'name' => 'Budi Santoso',
                'student_name' => 'Budi',
                'email' => 'budi@student.com',
                'age' => 10,
                'gender' => 'Laki-laki',
                'is_admin' => false,
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ==========================================
        // 3. CREATE EDUCATION MATERIALS (6 Materi)
        // ==========================================
        
        DB::table('educations')->insert([
            [
                'title' => 'Apa itu Paru-paru?',
                'content' => 'Paru-paru adalah organ utama pernapasan yang bertugas mengambil oksigen dan membuang karbon dioksida dari tubuh.

Dalam program global SDGs (Tujuan Pembangunan Berkelanjutan), kesehatan paru-paru anak sangat penting karena berkaitan langsung dengan tujuan ke-3, yakni memastikan kehidupan yang sehat dan kesejahteraan bagi semua usia.

Fungsi Utama Paru-paru:
Paru-paru bekerja seperti balon yang mengembang dan mengempis di dalam dada kita. Tugasnya adalah mengambil oksigen segar dari udara saat kita menarik napas, lalu menyebarkannya ke seluruh tubuh agar kita bisa berlari, belajar, dan bermain.

Hubungan Paru-paru dengan SDGs:
Dalam target SDGs Poin ke-3 (Kehidupan Sehat dan Sejahtera), menjaga kesehatan paru-paru anak sangat penting agar mereka tidak mudah terkena penyakit. Udara yang bersih dan lingkungan yang sehat adalah hak setiap anak.',
                'image' => '/images/paru.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Bagaimana Cara Bernapas?',
                'content' => 'Proses pernapasan manusia terdiri dari dua tahap utama: inspirasi (menarik napas) dan ekspirasi (menghembuskan napas). Saat menarik napas, diafragma berkontraksi dan rongga dada membesar, udara kaya oksigen masuk ke paru-paru. Saat menghembuskan napas, diafragma relaksasi dan udara kaya karbon dioksida keluar dari tubuh.

Referensi: Guyton and Hall Textbook of Medical Physiology, 14th Edition (2020)',
                'image' => '/images/nafas.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Makanan Sehat untuk Paru-Paru',
                'content' => 'Penelitian menunjukkan bahwa konsumsi buah-buahan seperti apel, jeruk, dan berry dapat menurunkan risiko penyakit paru-paru kronis hingga 30%. Antioksidan seperti vitamin C dan flavonoid membantu melindungi jaringan paru-paru dari kerusakan akibat radikal bebas.

Makanan yang baik untuk paru-paru:
- Apel: Kaya antioksidan
- Jeruk: Sumber vitamin C
- Wortel: Mengandung beta-karoten
- Ikan: Kaya omega-3

Referensi: European Respiratory Journal, Vol 55, Issue 6 (2020)',
                'image' => '/images/food.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Kenapa Harus Pakai Masker?',
                'content' => 'Penggunaan masker dapat mengurangi risiko infeksi saluran pernapasan hingga 70%. Masker efektif menyaring partikel debu, polusi, dan droplet yang mengandung virus atau bakteri.

Manfaat menggunakan masker:
1. Melindungi dari virus dan bakteri
2. Menyaring udara kotor dan polusi
3. Mencegah penularan penyakit
4. Melindungi orang lain saat kita sakit

Referensi: World Health Organization (WHO) Guidelines on Mask Usage (2022)',
                'image' => '/images/masker.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Olahraga untuk Paru-Paru Sehat',
                'content' => 'Olahraga aerobik seperti berlari, berenang, dan bersepeda dapat meningkatkan kapasitas paru-paru hingga 15%. Aktivitas fisik teratur juga meningkatkan efisiensi pertukaran oksigen dalam tubuh.

Manfaat olahraga untuk paru-paru:
- Meningkatkan kapasitas paru-paru
- Memperkuat otot pernapasan
- Meningkatkan sirkulasi oksigen
- Mengurangi risiko penyakit pernapasan

Referensi: American Journal of Respiratory and Critical Care Medicine, Vol 201, Issue 8 (2021)',
                'image' => '/images/olahraga.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Bahaya Asap Rokok',
                'content' => 'Asap rokok mengandung lebih dari 7.000 bahan kimia berbahaya, di mana 69 di antaranya bersifat karsinogenik (penyebab kanker).

Tim Satgas Kawasan Tanpa Rokok (KTR) di lingkungan pendidikan dibentuk untuk mendukung program Tujuan Pembangunan Berkelanjutan (SDGs), khususnya pilar Kesehatan dan Kesejahteraan (SDGs Tujuan 3) dengan menciptakan lingkungan belajar yang bersih, sehat, dan bebas asap rokok.

Peran dan Fungsi Satgas:
1. Pengawasan: Memastikan tidak ada aktivitas merokok di lingkungan sekolah
2. Penindakan & Edukasi: Menegur pelanggar dan memberikan penyuluhan
3. Pelaporan: Melaporkan temuan pelanggaran kepada kepala sekolah

Landasan Hukum:
- Permendikbud RI No. 64 Tahun 2015
- UU Kesehatan No. 17 Tahun 2023

Referensi: Kementerian Pendidikan dan Kebudayaan RI (2022)',
                'image' => '/images/rokok.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // ==========================================
        // 4. CREATE QUIZ QUESTIONS (7 SOAL)
        // ==========================================
        
        DB::table('quizzes')->insert([
            [
                'question' => 'Apa fungsi utama paru-paru?',
                'option_a' => 'Mencerna makanan',
                'option_b' => 'Bernapas',
                'option_c' => 'Berpikir',
                'option_d' => 'Melihat',
                'correct_answer' => 'Bernapas',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'question' => 'Makanan apa yang baik untuk paru-paru?',
                'option_a' => 'Keripik',
                'option_b' => 'Permen',
                'option_c' => 'Buah-buahan',
                'option_d' => 'Es krim',
                'correct_answer' => 'Buah-buahan',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'question' => 'Apa yang harus kita hindari untuk paru-paru sehat?',
                'option_a' => 'Olahraga',
                'option_b' => 'Air putih',
                'option_c' => 'Asap rokok',
                'option_d' => 'Buah apel',
                'correct_answer' => 'Asap rokok',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'question' => 'Apa gejala bronkopneumonia?',
                'option_a' => 'Sakit gigi',
                'option_b' => 'Batuk dan sesak napas',
                'option_c' => 'Kaki bengkak',
                'option_d' => 'Rambut rontok',
                'correct_answer' => 'Batuk dan sesak napas',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'question' => 'Bagaimana cara mencegah penyakit paru-paru?',
                'option_a' => 'Merokok',
                'option_b' => 'Makan junk food',
                'option_c' => 'Olahraga teratur',
                'option_d' => 'Begadang',
                'correct_answer' => 'Olahraga teratur',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'question' => 'Apa yang terjadi jika paru-paru terkena polusi?',
                'option_a' => 'Jadi lebih sehat',
                'option_b' => 'Bisa sakit dan sesak napas',
                'option_c' => 'Jadi lebih kuat',
                'option_d' => 'Tidak berpengaruh',
                'correct_answer' => 'Bisa sakit dan sesak napas',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'question' => 'Siapa yang membantu kita menjaga kesehatan paru-paru di website ini?',
                'option_a' => 'Superman',
                'option_b' => 'Spongebob',
                'option_c' => 'Dr. Faeza Pulmo',
                'option_d' => 'Doraemon',
                'correct_answer' => 'Dr. Faeza Pulmo',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // ==========================================
        // 5. CREATE BADGES / REWARDS
        // ==========================================
        
        DB::table('badges')->insert([
            [
                'name' => 'Hero Oksigen',
                'image' => 'Hero-Oksigen.png',
                'description' => 'Berhasil menyelesaikan 3 quiz pertama! Selamat! Kamu adalah pahlawan oksigen!',
                'required_score' => 30,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Penjaga Paru',
                'image' => 'Penjaga-Paru.png',
                'description' => 'Mendapat nilai sempurna dalam quiz! Kamu hebat menjaga kesehatan paru-paru!',
                'required_score' => 50,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Dokter Kecil',
                'image' => 'dokter-kecil.png',
                'description' => 'Menyelesaikan semua game! Kamu layak menjadi dokter kecil yang handal!',
                'required_score' => 100,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Master Paru-Paru',
                'image' => 'Master.png',
                'description' => 'Mencapai level tertinggi! Kamu adalah master sejati kesehatan paru-paru!',
                'required_score' => 500,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // ==========================================
        // 6. CREATE SYMPTOM GAME QUESTIONS (8 Soal)
        // ==========================================
        
        DB::table('symptom_games')->insert([
            [
                'symptom_name' => 'Batuk terus-menerus',
                'description' => 'Batuk yang tidak kunjung sembuh lebih dari 3 hari',
                'is_correct' => true,
                'fun_fact' => 'Batuk adalah cara tubuh membersihkan paru-paru! +10 poin',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'symptom_name' => 'Sesak napas',
                'description' => 'Merasa napas pendek dan sulit bernapas',
                'is_correct' => true,
                'fun_fact' => 'Segera periksakan ke dokter jika sesak napas! +10 poin',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'symptom_name' => 'Demam tinggi',
                'description' => 'Suhu badan di atas 38°C',
                'is_correct' => true,
                'fun_fact' => 'Demam adalah cara tubuh melawan infeksi! +10 poin',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'symptom_name' => 'Pilek',
                'description' => 'Hidung berair dan bersin-bersin',
                'is_correct' => true,
                'fun_fact' => 'Pilek bisa menjadi gejala awal infeksi saluran napas! +10 poin',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'symptom_name' => 'Sakit perut',
                'description' => 'Perut terasa nyeri dan mual',
                'is_correct' => false,
                'fun_fact' => 'Sakit perut biasanya berhubungan dengan pencernaan, bukan paru-paru',
                'points' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'symptom_name' => 'Sakit kepala',
                'description' => 'Kepala terasa pusing dan berdenyut',
                'is_correct' => false,
                'fun_fact' => 'Sakit kepala bisa karena banyak hal, tidak selalu penyakit paru-paru',
                'points' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'symptom_name' => 'Mata gatal',
                'description' => 'Rasa gatal pada mata',
                'is_correct' => false,
                'fun_fact' => 'Mata gatal biasanya karena alergi, bukan penyakit paru-paru',
                'points' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'symptom_name' => 'Telinga sakit',
                'description' => 'Rasa nyeri pada telinga',
                'is_correct' => false,
                'fun_fact' => 'Telinga sakit biasanya infeksi telinga, bukan paru-paru',
                'points' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}