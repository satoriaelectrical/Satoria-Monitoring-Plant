<?php

namespace App\Console\Commands;

use App\Http\Controllers\Utils;
use App\Models\CustomTableMachine;
use App\Models\lineTableList;
use Carbon\Carbon;
use DefStudio\Telegraph\Models\TelegraphChat;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class telegramBotNotificationDailyVispek extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bot:infoDaily {tableName}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tableName = $this->argument('tableName');

        $model = new CustomTableMachine();
        $model->setTable($tableName);

        $kemarin = Carbon::now()->subDay()->startOfDay()->addHours(6);
        $now = Carbon::now();

        $dataAll = $model->whereBetween('created_at', [$kemarin, $now])->get();

        $dataReset = $dataAll->where('reset', 1);
        $dataLatest = Utils::funToArray($dataAll->sortByDesc('created_at')->first()->data);

        $passedBotol = 0;
        $rejectBotol = 0;
        $packagingA = 0;
        $packagingB = 0;
        $produksiBotol = 0;

        foreach ($dataReset as $rs){
            $drs = Utils::funToArray($rs->data);
            $passedBotol += $drs['resetData']->total;
            $rejectBotol += $drs['resetData']->reject;
            $packagingA += $drs['resetData']->bottlea;
            $packagingB += $drs['resetData']->bottleb;
            $produksiBotol += $drs['resetData']->bottle;
        }

        $passedBotol += $dataLatest['total'];
        $rejectBotol += $dataLatest['reject'];
        $packagingB += $dataLatest['bottleb'];
        $packagingA += $dataLatest['bottlea'];
        $produksiBotol += $dataLatest['bottle'];


//
//        $dataReset = null;
//
//        Log::info($dataReset['resetData']->date);
        $tanggal = $now->format('d F Y');
        $hari = $now->format('l');
        $waktuAwal = $kemarin->format('d/m/y H:i');
        $waktuAkhir = $now->format('d/m/y H:i');
        $dataLine = lineTableList::where('tableName',$tableName)->first();
        $jenisMesin = $dataLine->device;
        $jenisLine = $dataLine->line;
        $persenPenolakan = $produksiBotol != 0 ? round(($rejectBotol / $produksiBotol) * 100, 2) : 0 ;

        $message = "
<b>🌅 Daily Report 🌅</b>\n\n
📅 <b>Tanggal:</b> $tanggal\n
📆 <b>Hari:</b> $hari\n
🔘 <b>Laporan Pagi ini</b>\n
🏠 <b>Line:</b> $jenisLine\n
⚙ <b>Device:</b> $jenisMesin\n
🕕 <b>Waktu Awal </b> $waktuAwal <b>Waktu Akhir </b> $waktuAkhir\n\n
📊 <b>Produksi</b>:\n
  - <b>Total Botol Diproduksi:</b> $produksiBotol pcs\n
  - <b>Botol Lulus QC:</b> $passedBotol pcs\n
  - <b>Botol Ditolak:</b> $rejectBotol pcs\n
  - <b>Persentase Penolakan:</b> " . $persenPenolakan. "%\n\n
📦 <b>Packaging</b>:\n
  - <b>Packaging A:</b> $packagingA pcs\n
  - <b>Packaging B:</b> $packagingB pcs\n
  - <b>Total Packaging:</b> " . ($packagingA + $packagingB) . " pcs\n\n
📝 <b>Catatan:</b>\n
  - Laporan ini menjumlahkan semua data dan menyimpulkan data dari kemarin jam 6 pagi sampai jam 6 hari ini.\n
  - Laporan ini dibuat berdasarkan data yang tersedia pada saat ini.\n
  - Mohon untuk memeriksa kembali jika terdapat ketidaksesuaian data.\n
  - Persentase penolakan botol dihitung dari total botol diproduksi.\n\n
🙏 Terima kasih\n
Pesan ini dibuat secara otomatis oleh sistem.
";


        $chat = TelegraphChat::find(3);
        $log = $chat->message($message)->reply(14)->send();
//        Log::info($log->dump());
    }
}
