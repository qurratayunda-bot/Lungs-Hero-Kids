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
        // 1. CREATE USERS
        // ==========================================
        
        DB::table('users')->insert([
            [
                'name' => 'Admin Lung Hero',
                'email' => 'admin@lunghero.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hero Cilik',
                'email' => 'hero@lunghero.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Google Hero',
                'email' => 'demo_google@lunghero.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Facebook Hero',
                'email' => 'demo_facebook@lunghero.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ==========================================
        // 2. CREATE EDUCATION MATERIALS
        // ==========================================
        
        DB::table('educations')->insert([
            [
                'title' => 'Apa itu Paru-paru?',
                'content' => 'Paru-paru adalah organ yang membantu kita bernapas. Setiap hari kita menghirup oksigen dan mengeluarkan karbon dioksida. Paru-paru kita seperti balon yang mengembang dan mengempis saat bernapas!',
                'image' => '/images/paru.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Bagaimana Cara Bernapas?',
                'content' => 'Saat menarik napas, udara masuk melalui hidung atau mulut, melewati tenggorokan, lalu masuk ke paru-paru. Paru-paru mengambil oksigen dari udara dan mengirimkannya ke seluruh tubuh melalui darah!',
                'image' => '/images/nafas.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Makanan Sehat untuk Paru-Paru',
                'content' => 'Makanan seperti apel, jeruk, wortel, dan ikan baik untuk kesehatan paru-paru. Jangan lupa minum air putih yang cukup ya!',
                'image' => '/images/food.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Kenapa Harus Pakai Masker?',
                'content' => 'Masker membantu melindungi paru-paru dari debu, polusi, dan kuman. Saat sedang sakit atau berada di tempat ramai, pakai masker ya!',
                'image' => '/images/masker.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Olahraga untuk Paru-Paru Sehat',
                'content' => 'Olahraga seperti berlari, berenang, dan bersepeda membuat paru-paru lebih kuat. Olahraga teratur juga membuat napas lebih lega!',
                'image' => '/images/olahraga.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Bahaya Asap Rokok',
                'content' => 'Asap rokok sangat berbahaya untuk paru-paru. Bisa menyebabkan batuk, sesak napas, dan penyakit paru-paru. Jauhi asap rokok ya!',
                'image' => '/images/rokok.png',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // ==========================================
        // 3. CREATE SYMPTOM GAME QUESTIONS
        // ==========================================
        
        DB::table('symptom_games')->insert([
            [
                'symptom_name' => 'Batuk terus-menerus',
                'description' => 'Batuk yang tidak kunjung sembuh lebih dari 3 hari',
                'is_correct' => true,
                'fun_fact' => 'Batuk adalah cara tubuh mengeluarkan lendir dari paru-paru! +10 poin',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'symptom_name' => 'Sesak napas',
                'description' => 'Merasa napas pendek dan sulit bernapas',
                'is_correct' => true,
                'fun_fact' => 'Paru-paru yang sehat bisa menampung 5 liter udara! +10 poin',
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

        // ==========================================
        // 4. CREATE QUIZ QUESTIONS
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
                'option_b' => 'Dr. Faeza Pulmo',
                'option_c' => 'Spongebob',
                'option_d' => 'Doraemon',
                'correct_answer' => 'Dr. Faeza Pulmo',
                'points' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // ==========================================
        // 5. CREATE BADGES / REWARDS (DIPERBAIKI)
        // ==========================================
        // Gunakan kolom 'image' (bukan 'image_file')
        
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
        // 6. CREATE USER SCORES
        // ==========================================
        
        DB::table('user_scores')->insert([
            [
                'user_id' => 2,
                'total_score' => 150,
                'quiz_completed' => 5,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'user_id' => 3,
                'total_score' => 75,
                'quiz_completed' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'user_id' => 4,
                'total_score' => 45,
                'quiz_completed' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // ==========================================
        // 7. CREATE USER BADGES
        // ==========================================
        
        DB::table('user_badges')->insert([
            [
                'user_id' => 2,
                'badge_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'user_id' => 2,
                'badge_id' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'user_id' => 3,
                'badge_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}