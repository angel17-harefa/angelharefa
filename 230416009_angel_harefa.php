<?php
$A = 15;
$B = 34;
$C = 88;

$terbesar1 = $terbesar2 = $terbesar3 = 0;

if ($A >= $B && $A >= $C) {
    $terbesar1 = $A;
    if ($B >= $C) {
        $terbesar2 = $B;
        $terbesar3 = $C;
    } else {
        $terbesar2 = $C;
        $terbesar3 = $B;
    }
} elseif ($B >= $A && $B >= $C) {
    $terbesar1 = $B;
    if ($A >= $C) {
        $terbesar2 = $A;
        $terbesar3 = $C;
    } else {
        $terbesar2 = $C;
        $terbesar3 = $A;
    }
} else {
    $terbesar1 = $C;
    if ($A >= $B) {
        $terbesar2 = $A;
        $terbesar3 = $B;
    } else {
        $terbesar2 = $B;
        $terbesar3 = $A;
    }
}

echo "Bilangan terbesar pertama adalah: " . $terbesar1 . "<br>";
echo "Bilangan terbesar kedua adalah: " . $terbesar2 . "<br>";
echo "Bilangan terbesar ketiga adalah: " . $terbesar3 . "<br>";
?>
