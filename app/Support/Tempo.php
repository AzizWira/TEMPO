<?php

namespace App\Support;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

class Tempo
{
    public const CHECKLIST = ['Siapkan laptop & ID card', 'Cek kondisi transportasi', 'Siapkan pakaian kerja', 'Berangkat sesuai target'];
    public const ACTIONS = ['Berangkat 15 menit lebih awal', 'Atur ulang jadwal tidur', 'Siapkan perlengkapan malam hari', 'Pilih rute perjalanan alternatif'];
    public const REASONS = ['Tidak ada kendala', 'Transportasi', 'Bangun kesiangan', 'Kondisi mendadak', 'Lainnya'];
    public const TARGETS = ['07:30', '07:45', '08:00'];

    public static function lessons(): array
    {
        return [
            1 => ['title' => 'Kenapa tepat waktu itu penting?', 'short' => 'Langkah kecil, dampak besar', 'tag' => 'Mulai dari kebiasaan', 'icon' => 'clock', 'time' => '2 menit', 'intro' => 'Datang tepat waktu bukan sekadar soal jam. Ini cara sederhana untuk memberi ruang bagi diri sendiri, menghargai rekan kerja, dan memulai hari dengan lebih tenang.', 'heading' => 'Saat kamu datang tepat waktu…', 'points' => ['Kamu punya waktu untuk menata prioritas tanpa terburu-buru.', 'Rekan kerja dapat mengandalkanmu saat bekerja bersama.', 'Kamu membangun rasa percaya diri dan kebiasaan profesional.'], 'example' => 'Bayangkan tiba 15 menit sebelum mulai bekerja. Kamu bisa menaruh barang, mengambil minum, dan membaca agenda sebelum pekerjaan dimulai.', 'reflection' => 'Apa yang biasanya kamu rasakan ketika tiba dengan tenang dibanding saat terburu-buru?', 'tip' => 'Mulai dengan satu perubahan kecil besok. Kemajuan tidak harus langsung sempurna.'],
            2 => ['title' => 'Apa itu regulasi diri?', 'short' => 'Kenali cara mengelola diri', 'tag' => 'Mengenal regulasi diri', 'icon' => 'sparkles', 'time' => '3 menit', 'intro' => 'Regulasi diri adalah kemampuan mengarahkan pikiran, emosi, dan tindakan untuk mencapai tujuan. Keterampilan ini bisa dilatih melalui kebiasaan sehari-hari.', 'heading' => 'Tiga tahap yang saling terhubung', 'points' => ['Forethought: tentukan tujuan dan siapkan rencana sebelum bertindak.', 'Performance: jalankan rencana sambil mengamati apa yang berhasil.', 'Self-reflection: tinjau hasil dan sesuaikan langkah berikutnya.'], 'example' => 'Kamu ingin tiba pukul 07.45. Malamnya kamu menyiapkan tas, paginya mengikuti pengingat, lalu sore hari menilai apakah rute perjalananmu sudah efektif.', 'reflection' => 'Dari merencanakan, menjalankan, dan mengevaluasi, tahap mana yang paling ingin kamu latih?', 'tip' => 'TEMPO membantumu melewati ketiga tahap ini, satu langkah setiap hari.'],
            3 => ['title' => 'Forethought: rencanakan dulu', 'short' => 'Hari yang baik dimulai dari rencana', 'tag' => 'Tahap 1 · Perencanaan', 'icon' => 'target', 'time' => '3 menit', 'intro' => 'Sebelum memulai hari, tetapkan tujuan yang jelas dan rencana yang realistis. Perhitungkan waktu persiapan, perjalanan, dan kemungkinan hambatan.', 'heading' => 'Susun rencana yang bisa kamu jalankan', 'points' => ['Pilih target kedatangan dari jadwal yang tersedia, misalnya pukul 07.45.', 'Hitung mundur waktu perjalanan dan persiapan untuk menentukan kapan mulai bersiap.', 'Siapkan rencana cadangan jika hujan, macet, atau transportasi terlambat.'], 'example' => 'Target tiba 07.45, perjalanan 30 menit, persiapan 30 menit. Mulai bersiap paling lambat 06.45 dan berangkat 07.15; tambahkan cadangan waktu jika diperlukan.', 'reflection' => 'Apa satu hal yang bisa kamu siapkan malam ini agar besok lebih mudah?', 'tip' => 'Waktu persiapan pada pengingat TEMPO adalah jeda sebelum target. Masukkan total waktu bersiap dan perjalanan yang kamu butuhkan.'],
            4 => ['title' => 'Performance: jalankan rencanamu', 'short' => 'Ubah niat menjadi tindakan', 'tag' => 'Tahap 2 · Pelaksanaan', 'icon' => 'check', 'time' => '3 menit', 'intro' => 'Ketika rencana sudah dibuat, langkah selanjutnya adalah menjalankannya. Gunakan pengingat dan checklist untuk menjaga perhatian pada hal yang perlu dilakukan.', 'heading' => 'Bantu dirimu tetap di jalur', 'points' => ['Ikuti pengingat dan kurangi kegiatan yang membuat persiapan tertunda.', 'Gunakan checklist agar perlengkapan penting tidak tertinggal.', 'Amati hambatan tanpa menyalahkan diri; ubah strategi jika situasi berubah.'], 'example' => 'Saat mulai bersiap, simpan ponsel dan selesaikan checklist lebih dulu. Jika jalan utama macet, gunakan rute cadangan yang sudah kamu pilih.', 'reflection' => 'Gangguan apa yang paling sering membuatmu menunda berangkat? Bagaimana kamu bisa menguranginya?', 'tip' => 'Konsistensi lebih membantu daripada rencana yang terlalu berat untuk dijalankan.'],
            5 => ['title' => 'Self-reflection: evaluasi hasilnya', 'short' => 'Belajar dari perjalananmu', 'tag' => 'Tahap 3 · Refleksi', 'icon' => 'edit', 'time' => '3 menit', 'intro' => 'Setelah menjalankan rencana, luangkan waktu untuk melihat kembali hasilnya. Refleksi membantu kamu memahami apa yang sudah efektif dan apa yang perlu diperbaiki.', 'heading' => 'Tinjau, pahami, lalu perbaiki', 'points' => ['Lihat progres kehadiran dan bandingkan dengan target yang kamu pilih.', 'Kenali faktor yang mendukung atau menghambat kedatangan tepat waktu.', 'Tentukan satu langkah konkret untuk dicoba pada minggu berikutnya.'], 'example' => 'Jika kamu terlambat karena perjalanan lebih lama dari perkiraan, coba berangkat 15 menit lebih awal minggu depan lalu amati perubahannya.', 'reflection' => 'Apa yang sudah berjalan baik minggu ini? Apa satu perubahan yang akan kamu coba berikutnya?', 'tip' => 'Setelah materi ini, isi evaluasi diri dan buat rencana perbaikan. Hargai kemajuan kecilmu.'],
        ];
    }

    public static function stats(User $user, string $period = 'week'): array
    {
        $end = today();
        $start = $period === 'month' ? today()->startOfMonth() : today()->startOfWeek();
        $rows = Attendance::where('user_id', $user->id)->whereDate('date', '>=', $start)->whereDate('date', '<=', $end)->orderBy('date')->get();
        $onTime = $rows->where('status', 'on_time')->count();
        return ['rows' => $rows, 'total' => $rows->count(), 'onTime' => $onTime, 'late' => $rows->where('status', 'late')->count(), 'absent' => $rows->where('status', 'absent')->count(), 'percent' => $rows->count() ? (int) round($onTime / $rows->count() * 100) : 0, 'start' => $start, 'end' => $end];
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) { 'on_time' => 'Tepat waktu', 'late' => 'Terlambat', default => 'Tidak hadir' };
    }
    public static function reminderTime(User $user): string
    {
        return Carbon::parse($user->target_time)->subMinutes($user->preparation_minutes)->format('H:i');
    }
}
