<?php
	$jumlah=10;
	for ($i=1; $i<= 10; $i++) { 
		echo str_repeat('&nbsp;', 10 - $i);
		echo str_repeat('*',$i);
		echo"<br/>";
	}
	for ($i=10; $i >= 1; $i--) { 
		echo str_repeat('&nbsp;', 10 - $i);
		echo str_repeat('*',$i);
		echo"<br/>";
	}
?>
