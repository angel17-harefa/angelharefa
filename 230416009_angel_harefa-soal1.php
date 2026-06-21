<?php
/*program sederhana yang dapat menampilkan bilangan prima dengan range 1-100*/

echo "Bilangan prima dari 1 sampai 100 adalah:<br>";
for ($i = 2; $i <= 100; $i++) {
    $prima = true;
    for ($j = 2; $j < $i; $j++) {
        if ($i % $j == 0) {
            $prima = false;   
        }
    }
    if ($prima) {
        echo $i."";
        print('&nbsp');
    }
}
?>
