<?php

namespace App\Console\Commands;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KirimNotifikasiWA extends Command
{
    protected $signature = 'notifikasi:wa';
    protected $description = 'Kirim notifikasi WA ke jamaah';

    public function handle()
    {
        $today = Carbon::today();
        $jamaah = User::all();
        $terkirim = 0;

        foreach ($jamaah as $j) {
       
            if (empty($j->wa)) {
                $this->warn("Jamaah {$j->name} (ID {$j->id}) tidak punya nomor WA, dilewati.");
                continue;
            }

     
            try {
                $berangkat = Carbon::parse($j->tanggal_keberangkatan);
                $pulang = Carbon::parse($j->tanggal_pulang);
            } catch (\Exception $e) {
                $this->warn("Jamaah {$j->name} (ID {$j->id}) punya tanggal tidak valid, dilewati.");
                continue;
            }

            $selisihBerangkat = $today->diffInDays($berangkat, false);
            $selisihPulang = $today->diffInDays($pulang, false);

            if ($selisihBerangkat == 30 ) {
                $this->kirimWA($j->wa, "Assalamu'alaikum {$j->name}, keberangkatan {$j->paket} Anda tinggal 30 hari lagi,pastikan semua yang anda perlukan sudah disiapkan!");
                $terkirim++;
            }

            if ($selisihBerangkat == 7) {
                $this->kirimWA($j->wa, "Assalamu'alaikum {$j->name}, keberangkatan {$j->paket} Anda tinggal 7 hari lagi. Segera siapkan perlengkapan Anda!");
                $terkirim++;
            }

            if ($selisihBerangkat == 1) {
                $this->kirimWA($j->wa, "Assalamu'alaikum {$j->name}, besok adalah hari keberangkatan {$j->paket} Anda. Semoga perjalanan lancar dan menjadi ibadah yang mabrur!");
                $terkirim++;
            }

            if ($selisihBerangkat == 0) {
                $this->kirimWA($j->wa, "Assalamu'alaikum {$j->name}, selamat menunaikan ibadah {$j->paket}! Semoga menjadi {$j->paket} yang mabrur, selamat jalan dan semoga selalu dalam lindungan Allah SWT 🤲");
                $terkirim++;
            }

            if ($selisihPulang == 0) {
                $this->kirimWA($j->wa, "Assalamu'alaikum {$j->name}, selamat datang kembali di tanah air! Semoga ibadah {$j->paket} Anda diterima Allah SWT dan menjadi haji/umroh yang mabrur. Aamiin 🤲");
                $terkirim++;
            }
        }

        $this->info("Notifikasi WA selesai dijalankan. {$terkirim} pesan terkirim dari {$jamaah->count()} jamaah dicek.");
    }

    private function kirimWA($nomor, $pesan)
    {

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        $response = Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN')
        ])->post('https://api.fonnte.com/send', [
            'target' => $nomor,
            'message' => $pesan,
        ]);

        Log::info("Fonnte response untuk {$nomor}: " . $response->body());
    }
}