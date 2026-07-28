<?php
$nilaiAwal = 75;
$nilaiPerbaikan = 80;

$simpanNilai = $nilaiAwal;
$nilaiAwal = $nilaiPerbaikan;
$nilaiPerbaikan = $simpanNilai;

// simpan nilai = 75
// nilai awal = 80
// nilai perbaikan = 75



echo "
    <pre>
        Nilai Awal  = $nilaiAwal
        Nilai Perbaikan = $nilaiPerbaikan
        Simpan Nilai = $simpanNilai
    </pre>
";

?>