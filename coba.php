<?php

$buah = ["Jeruk", "Mangga", "Pisang", "Apel"];
foreach ($buah as $b) { // wajib memakai as/alias
    echo "$b <br>";
}

echo "<h1>Tutorial Php Dasar</h1>";
echo "<hr>";


// buat TIPE DATA

echo "<h2> Tipe Data String </h2>";

$nama = "bintang"; // string
echo "Nama saya adalah $nama <br>";

$umur = 20; // integer
echo "Umur saya adalah $umur tahun <br>";

$tinggi = 170.5; // float
echo "Tinggi saya adalah $tinggi cm <br>";

$aktif = true; //boolean
echo "Boolean :" . ($aktif ? "Aktif" : "Tidak Aktif") . "<br>";

// Array
$hobi = ["Coding", "Gaming", "Membaca"];
echo "Array: " . implode(", ", $hobi) . "<br>";

$mahasiswa = [
    "nama" => "Bintang",
    "umur" => 20,
    "jurusan" => "Informatika"
];

$mahasiswa1 = [
    "nama" => [ "Bintang", "Andi", "Siti" ],
    "umur" => 20,
    "jurusan" => "Informatika"
];

$mahasiswa2 = [
    [
        "nama" => "Bintang",
        "umur" => 20,
        "jurusan" => "Informatika"
    ],
    [
        "nama" => "Andi",
        "umur" => 21,
        "jurusan" => "Sistem Informasi"
    ],
    [
        "nama" => "Siti",
        "umur" => 19,
        "jurusan" => "Teknik Komputer"
    ]
];

echo "Associative Array: Nama saya " . $mahasiswa1['nama'][1] . ", umur saya " . $mahasiswa2[2]['umur'] . " tahun, jurusan saya " 
. $mahasiswa['jurusan'] . "<br>";

// IF ELSE
$s = 10;
if($s < 10){
    echo "Nilai S kecil dari 10 <br>";
} elseif($s == 10){
    echo "Nilai S sama dengan 10 <br>";
} else {
    echo "Nilai S lebih besar dari 10 <br>";
}

$warna = "hijau";
switch($warna){
    case "merah":
        echo "Warna merah";
        break;
    case "biru":
        echo "Warna biru";
        break;
    case "hijau":
        echo "Warna hijau";
        break;
    default:
        echo "Warna tidak dikenali";
        break;
}

// Perulangan While
echo "<hr>";
echo "<h2>Perulangan While</h2>";

$counter = 1;
echo "hitung mundur dengan while: <br>";
while($counter <= 10){
    echo "Hitung: $counter <br>";
    $counter++;
}
echo "<hr>";

echo "<h2>Perulangan Do While</h2>";
$angka = 10;
echo "hitung mundur dengan do while: <br>";
do {
    echo "Hitung: $angka <br>";
    $angka--;
} while($angka >= 1);

echo "<hr>";
echo "<h2>Perulangan For</h2>";

echo "hitung mundur dengan for: <br>";
for($i = 1; $i <= 10; $i++){
    echo "Hitung: $i <br>";
}

// Perulangan Foreach
echo "<hr>";
echo "<h2>Perulangan Foreach</h2>";

$electronics = ["TV", "Laptop", "Smartphone", "Tablet"];
foreach ($electronics as $item) { // wajib memakai as/alias
    echo "$item <br>";
}

// Foreach associative array
$siswa = [
    "nama" => "Budi",
    "umur" => 18,
    "kelas" => "12 IPA 1"
];

echo "Data siswa: <br>";

foreach ($siswa as $key => $value){
    echo "$key = $value <br>";
}

// Fungsi Dasar
function sapa($nama){
    return "Halo, $nama! Selamat datang di LnT Back End. <br>";
}

echo sapa("Alvin");
echo sapa("Gibran");
echo sapa("Fikri");
echo sapa("Farrel");

// Function multiple arguments
echo "<hr>";
function hitungLuasSegitiga($alas, $tinggi){
    $luas = 0.5 * $alas * $tinggi;
    return $luas;
}

$alas = 10;
$tinggi = 15;
$luasSegitiga = hitungLuasSegitiga($alas, $tinggi);
echo "Luas segitiga dengan alas $alas cm dan tinggi $tinggi cm adalah $luasSegitiga cm². <br>";

// Pass by reference
echo "<hr>";
echo "<h2>Pass by Reference dan Pass by Value</h2>";
function tambahLima(&$angka){
    $angka += 5;
}
$nilai = 10;
echo "Nilai sebelum fungsi: $nilai <br>";
tambahLima($nilai);
echo "Nilai setelah fungsi: $nilai <br>";

echo "<hr>";

function tambahDua($angka){
    $angka += 5;
}
$nilai2 = 5;
echo "Nilai sebelum fungsi: $nilai2 <br>";
tambahDua($nilai2);

echo "Nilai setelah fungsi: $nilai2 <br>";
