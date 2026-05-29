<?php

//echo "test 4\n";

//SUB
require_once("./phsub/sub.php");

//echo "test 5\n";



//日付と時刻の取得
$Hizuke = date ("H:i:s Y/m/d w");

$year = substr($Hizuke,9,4);
$mon = substr($Hizuke,14,2);
$mday = substr($Hizuke,17,2);
$hour = substr($Hizuke,0,2);
$min = substr($Hizuke,3,2);
$sec = substr($Hizuke,6,2);
$wday = substr($Hizuke,20,1);
$Trkymd = $year.$mon.$mday;
$Trkdate = $year.'-'.$mon.'-'.$mday;
$Trktim = $hour.':'.$min.':'.$sec;

$Nkyymd = $Trkymd;
$Nkytim = $Trktim;
$Dataflg = $PCDATAFLG_10;

$y0="日"; $y1="月"; $y2="火"; $y3="水"; $y4="木"; $y5="金"; $y6="土";

$localhensu='y'.$wday;
$week=$$localhensu;
$now = "$year/$mon/$mday($week)$hour:$min";



$trkymd=$Trkymd;
$trktim=$Trktim;
$nkyymd=$Trkymd;
$nkytim=$Trktim;





// POSTで送信されたか判別する（または送信があったか）

if ($_SERVER["REQUEST_METHOD"]  == "POST") {

//POST処理



	//POSTデータを全て受け取りエスケープして変数に入れる 

	foreach($_POST as $varname => $varnamevalue) { 
		$array_formdata_loop_seq++;

		if(get_magic_quotes_gpc()) { 

			$varnamevalue=stripslashes($varnamevalue); 

		} 

		//$varnamevalue=htmlspecialchars($varnamevalue);   //"などが&quat; に変換されるのでコメントにした

		$array_formdata[$varname]=$varnamevalue; 



		//小文字の変数
		$HASDbcolnamval=GET_VALNAM($varname);
		$$HASDbcolnamval=$varnamevalue;
		//小文字の変数

                //10171129 ADD
		//$HASDbcolnamvaluplw=GET_VALNAMUPLW($varname);
		//$$HASDbcolnamvaluplw=$varnamevalue;
		//$HASDbcolnamvalupup=GET_VALNAMUPUP($varname);
		//$$HASDbcolnamvalupup=$varnamevalue;
                //10171129 ADD


		//エラー表示用に変数のセットを別途配列で保持します
		$array_dspformdata[$array_formdata_loop_seq] = array(
			 'varname' => $varname
			, 'varnamevalue' => $varnamevalue
		); 
		 


	}
	if(is_array($array_formdata)){
		extract($array_formdata);
	}

}else{

//GET処理




	//GETデータを全て受け取りエスケープして変数に入れる 

	foreach($_GET as $varname => $varnamevalue) { 

		$array_formdata_loop_seq++;

		if(get_magic_quotes_gpc()) { 

			$varnamevalue=stripslashes($varnamevalue); 

		} 

		//$varnamevalue=htmlspecialchars($varnamevalue);    //"などが&quat; に変換されるのでコメントにした

		$array_formdata[$varname]=$varnamevalue; 



		//小文字の変数
		$HASDbcolnamval=GET_VALNAM($varname);
		$$HASDbcolnamval=$varnamevalue;
		//小文字の変数


		//エラー表示用に変数のセットを別途配列で保持します
		$array_dspformdata[$array_formdata_loop_seq] = array(
			 'varname' => $varname
			, 'varnamevalue' => $varnamevalue
		); 


	} 


	if(is_array($array_formdata)){
		extract($array_formdata);

	}

}



?>