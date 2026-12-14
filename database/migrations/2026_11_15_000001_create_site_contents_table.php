<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_contents', function (Blueprint $table) {
            $table->id();
            $table->string('section')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->longText('body')->nullable();
            $table->string('image')->nullable();
            $table->string('url', 2048)->nullable();
            $table->timestamps();
        });

        $now = now();
        $contents = [
            ['section' => 'vision', 'title' => 'Our Vision', 'subtitle' => null, 'body' => 'Menjadi brand hijab lokal yang dikenal karena kualitas, keanggunan, dan pelayanan terbaik.', 'image' => null, 'url' => null],
            ['section' => 'mission', 'title' => 'Our Mission', 'subtitle' => null, 'body' => "Menghadirkan hijab berkualitas.\nMemberikan pelayanan terbaik.\nMengikuti tren fashion muslimah.\nMenjaga kepuasan pelanggan.", 'image' => null, 'url' => null],
            ['section' => 'profile', 'title' => 'Who We Are', 'subtitle' => 'YN HIJAB FASHION', 'body' => 'YN Hijab Fashion menghadirkan hijab premium yang menggabungkan kenyamanan, kualitas, dan desain elegan untuk menemani setiap langkah muslimah Indonesia. Kami percaya setiap perempuan berhak tampil percaya diri dengan gaya yang sederhana namun berkelas.', 'image' => null, 'url' => null],
            ['section' => 'why_us', 'title' => 'Find Your Elegance', 'subtitle' => 'What Makes Us Special?', 'body' => 'Kami percaya bahwa setiap detail memiliki arti. Karena itu, kami menghadirkan pilihan yang mengutamakan kenyamanan dan keindahan.', 'image' => null, 'url' => null],
            ['section' => 'owner', 'title' => 'Min Yoongi', 'subtitle' => 'Founder & Creative Director', 'body' => 'YN Hijab Fashion hadir dari sebuah mimpi sederhana, yaitu menghadirkan hijab premium yang mampu memberikan rasa percaya diri kepada setiap muslimah. Kami percaya bahwa kesederhanaan dapat menciptakan keanggunan yang abadi.', 'image' => 'images/yn/owner-collage.jpg', 'url' => null],
            ['section' => 'contact_intro', 'title' => 'Contact Us', 'subtitle' => null, 'body' => 'Yuk, terhubung dengan Yn Hijab Fashion melalui media sosial kami! Klik pilihan di bawah untuk mengunjungi akun kami.', 'image' => null, 'url' => null],
            ['section' => 'contact_instagram', 'title' => 'Instagram', 'subtitle' => 'Ikuti kabar dan koleksi terbaru kami.', 'body' => 'Kunjungi Instagram', 'image' => null, 'url' => 'https://instagram.com/'],
            ['section' => 'contact_tiktok', 'title' => 'TikTok', 'subtitle' => 'Lihat konten dan inspirasi fashion hijab.', 'body' => 'Kunjungi TikTok', 'image' => null, 'url' => 'https://www.tiktok.com/'],
            ['section' => 'contact_whatsapp', 'title' => 'WhatsApp', 'subtitle' => 'Hubungi kami melalui WhatsApp.', 'body' => 'Hubungi WhatsApp', 'image' => null, 'url' => 'https://wa.me/'],
        ];
        foreach ($contents as &$content) {
            $content['created_at'] = $now;
            $content['updated_at'] = $now;
        }
        DB::table('site_contents')->insert($contents);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_contents');
    }
};
