<?php

namespace App\Console\Commands;

use App\Http\Controllers\Utils;
use App\Models\fileManagerSaver;
use App\Models\lineTableList;
use Carbon\Carbon;
use DefStudio\Telegraph\Facades\Telegraph;
use DefStudio\Telegraph\Keyboard\Button;
use DefStudio\Telegraph\Keyboard\Keyboard;
use DefStudio\Telegraph\Models\TelegraphChat;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class telegramBotNotificationFileCreatedQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bot:FileStatusQueue {id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this command to inform if someone create new queue for downloading file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $file = fileManagerSaver::findOrFail($this->argument('id'));

        $tanggal = Carbon::now()->format('d/m/y');
        $hari = Carbon::now()->format('l');
        $dataLine = lineTableList::where('tableName', $file->tableName)->first();
        $jenisMesin = $dataLine->device;
        $jenisLine = $dataLine->line;
        $tanggalMulai = Carbon::parse($file->start)->format('d/m/y');
        $tanggalAkhir = Carbon::parse($file->end)->format('d/m/y');
        $fileFormat = $file->format;
        $user = $file->creator;
        $namaFile = $file->file;
        $link = env('APP_URL', 'http://localhost:8000') . '/storage/' . $file->link;
        $status = null;

        if ($file->status == '2') {
            $status = '✅ Sukses';
        } else if ($file->status == "3") {
            $status = '❌ Gagal';
        } else {
            $status = '⏳ Sedang Diproses';
        }

        $antreanDibuat = Carbon::parse($file->created_at)->format('d/m/y H:i');

        $messages = "
🚀 *Pesan File Manajer* 🚀\n\n
📅 *Tanggal:* _$tanggal _\n
📆 *Hari:* _$hari _\n
🔘 *Laporan Pembuatan Antrean Download File*\n
🏠 *Line:* _$jenisLine _\n
⚙️ *Device:* _$jenisMesin _\n
📅 *Tanggal Mulai Pengambilan Data:* _$tanggalMulai _\n
📅 *Tanggal Akhir Pengambilan Data:* _$tanggalAkhir _\n\n
🙎‍♂️ *User:* _$user _\n
📁 *Nama File:* _$namaFile _\n
📄 *Format File:* _$fileFormat _\n
✔️ *Status:* _$status _\n
📅 *Antrean Dibuat Pada:* _$antreanDibuat _\n\n
📝 *Catatan:*\n
  - Laporan ini dibuat berdasarkan data yang tersedia saat ini.\n
  - Mohon untuk memeriksa kembali jika terdapat ketidaksesuaian data.\n
  - Antrean ini akan diproses sesuai dengan urutan yang telah ditentukan.\n\n
🙏 *Terima kasih*\n
_Pesan ini dibuat secara otomatis oleh sistem._";

// Send the message with Markdown parsing
        $chat = TelegraphChat::find(3);
        if ($file->status == '2'){
            $sender = $chat->markdown($messages)->keyboard(Keyboard::make()->buttons([
                Button::make('Download File')->url($link),
                Button::make('Open File Manager Web')->url(env('APP_URL', 'http://localhost:8000') . "/user/data-manajer"),
            ])->chunk(2));
        } else {
            $sender = $chat->markdown($messages)->keyboard(Keyboard::make()->buttons([
                Button::make('Open File Manager Web')->url(env('APP_URL', 'http://localhost:8000') . "/user/data-manajer"),
            ])->chunk(2));
        }
//        Log::info(Utils::funToArray($sender->send()));
        $log = $sender->reply(9)->send();
//        Log::info($log->dump());
    }
}
