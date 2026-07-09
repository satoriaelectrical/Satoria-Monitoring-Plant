<?php

namespace App\Console\Commands;

use App\Http\Controllers\Utils;
use App\Models\CustomTableMachine;
use App\Models\lineTableList;
use Carbon\Carbon;
use Illuminate\Console\Command;
use DefStudio\Telegraph\Models\TelegraphChat;
use DefStudio\Telegraph\Telegraph;
use Illuminate\Support\Facades\Log;

class telegramBotNotificationReset extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bot:infoReset {idReset} {tableName}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this make bot for info if the device is got reseted';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $id = $this->argument('idReset');
        $tableName = $this->argument('tableName');

        $model = new CustomTableMachine();
        $model->setTable($tableName);

        $dataReset = Utils::funToArray($model->findOrFail($id)->data);

//        Log::info($dataReset['resetData']->date);
        $tanggal = Carbon::createFromFormat('d/m/y H:i',$dataReset['resetData']->date)->format('d F Y');
        $hari = Carbon::createFromFormat('d/m/y H:i',$dataReset['resetData']->date)->format('l');
        $waktuReset = Carbon::createFromFormat('d/m/y H:i',$dataReset['resetData']->date)->format('H:i');
        $produksiBotol = $dataReset['resetData']->bottle;
        $passedBotol = $dataReset['resetData']->total;
        $rejectBotol = $dataReset['resetData']->reject;
        $packagingA = $dataReset['resetData']->bottlea;
        $packagingB = $dataReset['resetData']->bottleb;
        $dataLine = lineTableList::where('tableName',$tableName)->first();
        $jenisMesin = $dataLine->device;
        $jenisLine = $dataLine->line;

        $message = "
<b>🚀 Pesan Telegram 🚀</b>\n\n
📅 <b>Tanggal:</b> $tanggal\n
📆 <b>Hari:</b> $hari\n
🔘 <b>Laporan Tombol Reset</b>\n
🏠 <b>Line:</b> $jenisLine\n
⚙️ <b>Device:</b> $jenisMesin\n
🕕 <b>Waktu Reset:</b> $waktuReset\n\n
📊 <b>Produksi</b>:\n
  - <b>Total Botol Diproduksi from AutoClave:</b> $produksiBotol pcs\n
  - <b>Botol Lulus QC:</b> $passedBotol pcs\n
  - <b>Botol Ditolak:</b> $rejectBotol pcs\n
  - <b>Persentase Penolakan:</b> " . round(($rejectBotol / $produksiBotol) * 100, 2) . "%\n\n
📦 <b>Packaging</b>:\n
  - <b>Packaging A:</b> $packagingA pcs\n
  - <b>Packaging B:</b> $packagingB pcs\n
  - <b>Total Packaging:</b> " . ($packagingA + $packagingB) . " pcs\n\n
📝 <b>Catatan:</b>\n
  - Laporan ini dibuat berdasarkan data yang tersedia pada saat ini.\n
  - Mohon untuk memeriksa kembali jika terdapat ketidaksesuaian data.\n
  - Persentase penolakan botol dihitung dari total botol diproduksi.\n\n
🙏 Terima kasih\n
Pesan ini dibuat secara otomatis oleh sistem.
";


        $chat = TelegraphChat::find(3);
        $log =$chat->message($message)->reply(14)->send();
//        Log::info($log->dump());
    }
}
