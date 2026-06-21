<?php
$data = [1, 2, 3, 4, 25, 6, 7, 8, 9, 10];
$jumlah = 0;
foreach ($data as $d) {
    $jumlah++;
}
echo "Jumlah Data: $jumlah<br>";
foreach ($data as $d) {
    echo "$d ";
}
echo "<br><br>";
$total = 0;
foreach ($data as $d) {
    $total += $d;
}
$rata2 = $total / $jumlah;
$median = $data[4]; 
$max = $data[0];
$min = $data[0];
foreach ($data as $d) {
    if ($d > $max) $max = $d;
    if ($d < $min) $min = $d;
}
echo "Total : $total<br>";
echo "Rata-Rata: $rata2<br>";
echo "Median : $median<br>";
echo "Nilai Tertinggi : $max<br>";
echo "Nilai Terendah : $min";
?>
