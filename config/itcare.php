<?php

return [
    /*
     | Jumlah maksimal ticket aktif (In Progress + Delayed) yang boleh dipegang satu teknisi.
     | Dapat diubah lewat .env: ITCARE_BATAS_TICKET_AKTIF=5
     */
    'batas_ticket_aktif' => (int) env('ITCARE_BATAS_TICKET_AKTIF', 5),
];
