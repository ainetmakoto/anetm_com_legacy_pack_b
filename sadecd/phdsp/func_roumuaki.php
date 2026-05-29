<?php

//勤怠プラン単位空きマーク変換
function get_roumuplanakimark($reserv,$suryo){

	$akir = $reserv / $suryo;

	$roumuplanakimark = "";
	if ($akir == 1){
		$roumuplanakimark = "";
	}else if ($akir > 0.9){
		$roumuplanakimark = "△";
	}else if ($akir > 0.7){
		$roumuplanakimark = "△";
	}else if ($akir > 0.5){
		$roumuplanakimark = "△";
	}else {
		$roumuplanakimark = "〇";
	}
	return $roumuplanakimark;
}

?>