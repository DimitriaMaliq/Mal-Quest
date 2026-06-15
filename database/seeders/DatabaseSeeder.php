<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder {
    public function run(): void {

        // ── Bersihin dulu ──────────────────────────────────
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('soals')->truncate();
        DB::table('kuis')->truncate();
        DB::table('materis')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ── Insert Materi ──────────────────────────────────
        DB::table('materis')->insert([
            ['nama'=>'Matematika',      'ikon'=>'bi-calculator-fill', 'warna'=>'#4A90D9','deskripsi'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['nama'=>'Bahasa Indonesia','ikon'=>'bi-book-fill',       'warna'=>'#38A169','deskripsi'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['nama'=>'Sains',           'ikon'=>'bi-eyedropper',      'warna'=>'#E53E3E','deskripsi'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['nama'=>'PKN',             'ikon'=>'bi-bank2',           'warna'=>'#D69E2E','deskripsi'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['nama'=>'IPS',             'ikon'=>'bi-globe-americas',  'warna'=>'#805AD5','deskripsi'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['nama'=>'Bahasa Inggris',  'ikon'=>'bi-translate',       'warna'=>'#D53F8C','deskripsi'=>null,'created_at'=>now(),'updated_at'=>now()],
        ]);

        // ── Ambil ID materi ────────────────────────────────
        $mtk  = DB::table('materis')->where('nama', 'Matematika')->value('id');
        $bind = DB::table('materis')->where('nama', 'Bahasa Indonesia')->value('id');
        $ips  = DB::table('materis')->where('nama', 'IPS')->value('id');
        $bing = DB::table('materis')->where('nama', 'Bahasa Inggris')->value('id');

        // ── Insert Kuis ────────────────────────────────────
        DB::table('kuis')->insert([
            ['materi_id'=>$mtk,  'judul'=>'Kuis Matematika Dasar',    'durasi_menit'=>30,'nilai_lulus'=>70,'created_at'=>now(),'updated_at'=>now()],
            ['materi_id'=>$bind, 'judul'=>'Kuis Bahasa Indonesia',     'durasi_menit'=>30,'nilai_lulus'=>70,'created_at'=>now(),'updated_at'=>now()],
            ['materi_id'=>$ips,  'judul'=>'Kuis IPS Dasar',            'durasi_menit'=>30,'nilai_lulus'=>70,'created_at'=>now(),'updated_at'=>now()],
            ['materi_id'=>$bing, 'judul'=>'Kuis Bahasa Inggris Dasar', 'durasi_menit'=>30,'nilai_lulus'=>70,'created_at'=>now(),'updated_at'=>now()],
        ]);

        $kuisMtk  = DB::table('kuis')->where('materi_id', $mtk)->value('id');
        $kuisBind = DB::table('kuis')->where('materi_id', $bind)->value('id');
        $kuisIps  = DB::table('kuis')->where('materi_id', $ips)->value('id');
        $kuisBing = DB::table('kuis')->where('materi_id', $bing)->value('id');

        // ── Soal Matematika ────────────────────────────────
        $soalMtk = [
            ['pertanyaan'=>'Berapakah hasil dari 12 x 12?',                      'pilihan'=>['A'=>'124','B'=>'144','C'=>'134','D'=>'154'],           'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Berapakah hasil dari 256 ÷ 16?',                     'pilihan'=>['A'=>'14','B'=>'18','C'=>'16','D'=>'12'],               'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Berapakah nilai dari 2³ + 3²?',                      'pilihan'=>['A'=>'15','B'=>'16','C'=>'17','D'=>'18'],               'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Jika x + 5 = 12, berapakah nilai x?',               'pilihan'=>['A'=>'5','B'=>'6','C'=>'7','D'=>'8'],                   'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Berapakah luas persegi dengan sisi 8 cm?',           'pilihan'=>['A'=>'56 cm²','B'=>'64 cm²','C'=>'72 cm²','D'=>'48 cm²'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Berapakah hasil dari 15% x 200?',                    'pilihan'=>['A'=>'25','B'=>'30','C'=>'35','D'=>'40'],               'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Bilangan prima antara 10 dan 20 adalah?',            'pilihan'=>['A'=>'11, 13, 17, 19','B'=>'11, 15, 17, 19','C'=>'13, 15, 17, 19','D'=>'11, 13, 15, 19'],'jawaban_benar'=>'A'],
            ['pertanyaan'=>'Berapakah KPK dari 4 dan 6?',                        'pilihan'=>['A'=>'8','B'=>'10','C'=>'12','D'=>'24'],                'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Berapakah hasil dari √144?',                         'pilihan'=>['A'=>'11','B'=>'12','C'=>'13','D'=>'14'],               'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Segitiga alas 10 cm tinggi 8 cm, berapakah luasnya?','pilihan'=>['A'=>'40 cm²','B'=>'80 cm²','C'=>'60 cm²','D'=>'20 cm²'],'jawaban_benar'=>'A'],
        ];

        // ── Soal Bahasa Indonesia ──────────────────────────
        $soalBind = [
            ['pertanyaan'=>'Apa yang dimaksud dengan kata baku?',                'pilihan'=>['A'=>'Kata sehari-hari','B'=>'Kata sesuai KBBI','C'=>'Kata serapan asing','D'=>'Kata gaul'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Manakah penulisan huruf kapital yang benar?',        'pilihan'=>['A'=>'saya Pergi ke jakarta','B'=>'Saya pergi ke Jakarta','C'=>'saya pergi ke Jakarta','D'=>'Saya Pergi Ke Jakarta'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Apa itu sinonim?',                                   'pilihan'=>['A'=>'Kata berlawanan makna','B'=>'Kata yang sama maknanya','C'=>'Kata yang bunyinya sama','D'=>'Kata benda'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Kalimat yang mengandung perintah disebut?',          'pilihan'=>['A'=>'Kalimat tanya','B'=>'Kalimat berita','C'=>'Kalimat imperatif','D'=>'Kalimat seru'],'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Antonim dari kata "rajin" adalah?',                  'pilihan'=>['A'=>'Giat','B'=>'Tekun','C'=>'Malas','D'=>'Pintar'],'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Paragraf yang berisi gagasan utama disebut?',        'pilihan'=>['A'=>'Paragraf penjelas','B'=>'Paragraf utama','C'=>'Paragraf induktif','D'=>'Paragraf deduktif'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Tanda baca di akhir kalimat tanya adalah?',          'pilihan'=>['A'=>'Titik (.)','B'=>'Koma (,)','C'=>'Tanda seru (!)','D'=>'Tanda tanya (?)'],'jawaban_benar'=>'D'],
            ['pertanyaan'=>'Majas yang memberi sifat manusia pada benda mati?',  'pilihan'=>['A'=>'Simile','B'=>'Personifikasi','C'=>'Hiperbola','D'=>'Metafora'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Unsur intrinsik cerpen meliputi?',                   'pilihan'=>['A'=>'Tema, alur, penokohan','B'=>'Pengarang, penerbit, tahun','C'=>'Judul, sampul, harga','D'=>'Kata pengantar, daftar isi'],'jawaban_benar'=>'A'],
            ['pertanyaan'=>'"Dia cantik seperti bidadari" menggunakan majas?',   'pilihan'=>['A'=>'Hiperbola','B'=>'Personifikasi','C'=>'Simile','D'=>'Metafora'],'jawaban_benar'=>'C'],
        ];

        // ── Soal IPS ───────────────────────────────────────
        $soalIps = [
            ['pertanyaan'=>'Ibu kota negara Indonesia adalah?',                  'pilihan'=>['A'=>'Surabaya','B'=>'Bandung','C'=>'Jakarta','D'=>'Medan'],'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Proklamator kemerdekaan Indonesia adalah?',          'pilihan'=>['A'=>'Soekarno & Hatta','B'=>'Soeharto & Habibie','C'=>'Megawati & Wahid','D'=>'SBY & Boediono'],'jawaban_benar'=>'A'],
            ['pertanyaan'=>'Indonesia merdeka pada tanggal?',                    'pilihan'=>['A'=>'17 Agustus 1945','B'=>'17 Agustus 1944','C'=>'17 Juli 1945','D'=>'17 September 1945'],'jawaban_benar'=>'A'],
            ['pertanyaan'=>'Pulau terbesar di Indonesia adalah?',                'pilihan'=>['A'=>'Jawa','B'=>'Sulawesi','C'=>'Kalimantan','D'=>'Sumatera'],'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Mata uang Indonesia adalah?',                        'pilihan'=>['A'=>'Dolar','B'=>'Rupiah','C'=>'Ringgit','D'=>'Peso'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Lembaga legislatif Indonesia adalah?',               'pilihan'=>['A'=>'MPR/DPR','B'=>'Mahkamah Agung','C'=>'BPK','D'=>'KPK'],'jawaban_benar'=>'A'],
            ['pertanyaan'=>'Gunung tertinggi di Indonesia adalah?',              'pilihan'=>['A'=>'Gunung Rinjani','B'=>'Gunung Semeru','C'=>'Gunung Puncak Jaya','D'=>'Gunung Kerinci'],'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Sungai terpanjang di Indonesia adalah?',             'pilihan'=>['A'=>'Sungai Musi','B'=>'Sungai Mahakam','C'=>'Sungai Kapuas','D'=>'Sungai Barito'],'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Semboyan negara Indonesia adalah?',                  'pilihan'=>['A'=>'Garuda Pancasila','B'=>'Bhinneka Tunggal Ika','C'=>'Pancasila','D'=>'Merah Putih'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'Presiden pertama Indonesia adalah?',                 'pilihan'=>['A'=>'Soeharto','B'=>'Habibie','C'=>'Soekarno','D'=>'Megawati'],'jawaban_benar'=>'C'],
        ];

        // ── Soal Bahasa Inggris ────────────────────────────
        $soalBing = [
            ['pertanyaan'=>'What is the meaning of "Beautiful"?',                'pilihan'=>['A'=>'Jelek','B'=>'Cantik','C'=>'Pintar','D'=>'Kuat'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'What is the plural form of "child"?',                'pilihan'=>['A'=>'Childs','B'=>'Childes','C'=>'Children','D'=>'Childrens'],'jawaban_benar'=>'C'],
            ['pertanyaan'=>'She ___ a student.',                                 'pilihan'=>['A'=>'am','B'=>'is','C'=>'are','D'=>'be'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'What is the past tense of "go"?',                    'pilihan'=>['A'=>'Goed','B'=>'Goes','C'=>'Going','D'=>'Went'],'jawaban_benar'=>'D'],
            ['pertanyaan'=>'What does "library" mean?',                          'pilihan'=>['A'=>'Toko buku','B'=>'Perpustakaan','C'=>'Laboratorium','D'=>'Kantin'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'I ___ eating breakfast now.',                        'pilihan'=>['A'=>'am','B'=>'is','C'=>'are','D'=>'was'],'jawaban_benar'=>'A'],
            ['pertanyaan'=>'What is the antonym of "happy"?',                    'pilihan'=>['A'=>'Joyful','B'=>'Glad','C'=>'Sad','D'=>'Excited'],'jawaban_benar'=>'C'],
            ['pertanyaan'=>'Which sentence is correct?',                         'pilihan'=>['A'=>'She dont like milk','B'=>'She doesnt likes milk','C'=>'She doesnt like milk','D'=>'She not like milk'],'jawaban_benar'=>'C'],
            ['pertanyaan'=>'What is the meaning of "Homework"?',                 'pilihan'=>['A'=>'Pekerjaan kantor','B'=>'Pekerjaan rumah','C'=>'Tugas sekolah','D'=>'Buku catatan'],'jawaban_benar'=>'B'],
            ['pertanyaan'=>'They ___ playing football yesterday.',               'pilihan'=>['A'=>'is','B'=>'are','C'=>'was','D'=>'were'],'jawaban_benar'=>'D'],
        ];

        $allSoals = [];
        foreach ($soalMtk  as $s) $allSoals[] = ['kuis_id'=>$kuisMtk,  'pertanyaan'=>$s['pertanyaan'],'pilihan'=>json_encode($s['pilihan']),'jawaban_benar'=>$s['jawaban_benar'],'poin'=>10,'created_at'=>now(),'updated_at'=>now()];
        foreach ($soalBind as $s) $allSoals[] = ['kuis_id'=>$kuisBind, 'pertanyaan'=>$s['pertanyaan'],'pilihan'=>json_encode($s['pilihan']),'jawaban_benar'=>$s['jawaban_benar'],'poin'=>10,'created_at'=>now(),'updated_at'=>now()];
        foreach ($soalIps  as $s) $allSoals[] = ['kuis_id'=>$kuisIps,  'pertanyaan'=>$s['pertanyaan'],'pilihan'=>json_encode($s['pilihan']),'jawaban_benar'=>$s['jawaban_benar'],'poin'=>10,'created_at'=>now(),'updated_at'=>now()];
        foreach ($soalBing as $s) $allSoals[] = ['kuis_id'=>$kuisBing, 'pertanyaan'=>$s['pertanyaan'],'pilihan'=>json_encode($s['pilihan']),'jawaban_benar'=>$s['jawaban_benar'],'poin'=>10,'created_at'=>now(),'updated_at'=>now()];

        DB::table('soals')->insert($allSoals);


    }
}
