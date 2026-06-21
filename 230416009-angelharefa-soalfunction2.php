<?php
function loop($jumlah) {
    for ($a = 1; $a <= $jumlah; $a++) {
        for ($b = 1; $b < $a; $b++) {
            echo "&nbsp;";
        }
        for ($c = $jumlah; $c >= $a; $c--) {
            echo "*";
        }
        echo "<br/>";
    }
}

loop(10);
?>
