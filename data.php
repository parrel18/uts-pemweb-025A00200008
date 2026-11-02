<?php
declare(strict_types=1);

// Logika percabangan global (True = Buka, False = Tutup)
$is_studio_open = false; 

$bexa_catalog = [
    [
        'kode' => 'GR-01',
        'nama' => 'Graduation Lite (Personal)',
        'kategori' => 'Graduation',
        'harga' => 250000,
        'slot_tersedia' => true
    ],
    [
        'kode' => 'GR-02',
        'nama' => 'Graduation Group (Max 5 Pax)',
        'kategori' => 'Graduation',
        'harga' => 450000,
        'slot_tersedia' => true
    ],
    [
        'kode' => 'GR-03',
        'nama' => 'Graduation Cinematic Studio',
        'kategori' => 'Graduation',
        'harga' => 750000,
        'slot_tersedia' => true
    ],
    [
        'kode' => 'PW-01',
        'nama' => 'Pre-wedding Indoor Standard',
        'kategori' => 'Pre-wedding',
        'harga' => 1200000,
        'slot_tersedia' => true
    ],
    [
        'kode' => 'PW-02',
        'nama' => 'Pre-wedding Outdoor Concept',
        'kategori' => 'Pre-wedding',
        'harga' => 1800000,
        'slot_tersedia' => true
    ],
    [
        'kode' => 'PW-03',
        'nama' => 'Pre-wedding Manual Lenses Vibe',
        'kategori' => 'Pre-wedding',
        'harga' => 2200000,
        'slot_tersedia' => true
    ],
    [
        'kode' => 'WD-01',
        'nama' => 'Wedding Basic Documentation',
        'kategori' => 'Wedding',
        'harga' => 3500000,
        'slot_tersedia' => true
    ],
    [
        'kode' => 'WD-02',
        'nama' => 'Wedding All-in (Photo & Video)',
        'kategori' => 'Wedding',
        'harga' => 6000000,
        'slot_tersedia' => true
    ]
];