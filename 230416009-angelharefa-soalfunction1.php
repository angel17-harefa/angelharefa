<?php
function BilanganPrima($maksimum) {
    echo "Bilangan prima dari 1 sampai $maksimum adalah:<br>";

    for ($i = 2; $i <= $maksimum; $i++) {
        $prima = true;
        for ($j = 2; $j <= sqrt($i); $j++) {
            if ($i % $j == 0) {
                $prima = false;
                break;
            }
        }
        if ($prima) {
            echo $i . "&nbsp;&nbsp;";
        }
    }
}
BilanganPrima(100);
?>
