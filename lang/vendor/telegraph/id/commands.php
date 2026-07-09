<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Baris bahasa yang digunakan dalam perintah konsol
    |--------------------------------------------------------------------------
    */

    "new_bot" => [
        'starting_message' => 'Anda akan membuat Bot Telegram baru',
        'enter_bot_token' => 'Silakan, masukkan token bot',
        'enter_bot_name' => 'Masukkan nama bot (opsional)',
        'ask_to_add_a_chat' => 'Apakah Anda ingin menambahkan obrolan ke bot ini?',
        'ask_to_setup_webhook' => 'Apakah Anda ingin mengatur webhook untuk bot ini?',
        'bot_created' => 'Bot baru :bot_name telah dibuat',
    ],

    'new_chat' => [
        'starting_message' => "Anda akan membuat Obrolan Telegram baru untuk bot :bot_name",
        'enter_chat_id' => 'Masukkan ID obrolan - tekan [x] untuk membatalkan',
        'enter_chat_name' => 'Masukkan nama obrolan (opsional)',
        'chat_created' => 'Obrolan baru :chat_name telah dibuat untuk bot :bot_name',
    ],

    'set_webhook' => [
        'sending_setup_request' => 'Mengirim permintaan pengaturan webhook ke: :api_url',
        'webhook_updated' => 'Webhook diperbarui'
    ],

    'unset_webhook' => [
        'sending_unset_request' => 'Mengirim permintaan penghapusan webhook ke: :api_url',
        'webhook_deleted' => 'Webhook dihapus'
    ],
];
