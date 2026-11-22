<?php

return [

    // Mengatur tarif PPN untuk pengadaan soalnya biar ga ribet ngitungnya di controller, jadi tinggal ambil dari config aja
    'ppn_rate' => env('PPN_RATE', 11),

];
