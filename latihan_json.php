<?php
header('Content-Type: text/plain; charset=UTF-8');

// 1. JSON object untuk satu buku
$jsonSatuBuku = '{
    "judul": "Laskar Pelangi",
    "penulis": "Andrea Hirata",
    "tahun": 2005,
    "tersedia": true
}';

// 2. JSON array berisi dua buku
$jsonDuaBuku = '[
    {"judul":"Laskar Pelangi","penulis":"Andrea Hirata","tahun":2005,"tersedia":true},
    {"judul":"Bumi","penulis":"Tere Liye","tahun":2014,"tersedia":false}
]';

// 3. Array asosiatif PHP menjadi JSON dengan json_encode
$buku = [
    'judul' => 'Filosofi Teras',
    'penulis' => 'Henry Manampiring',
    'tahun' => 2018,
    'tersedia' => true
];
$json = json_encode($buku, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// 4. Decode JSON lalu tampilkan judul dengan echo
$data = json_decode($json, true);

echo "JSON satu buku:\n$jsonSatuBuku\n\n";
echo "JSON dua buku:\n$jsonDuaBuku\n\n";
echo "Hasil json_encode:\n$json\n\n";
echo "Judul buku setelah json_decode: " . $data['judul'];
