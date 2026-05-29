<?php

function COV_DQKSTR($str) {

	//タグの引用符対策
	$str =  str_replace('"',"",$str);

	//などの化け対策
	$str =  str_replace("\n","<MAKORIN_KAIGYO>",$str);

	return $str;
	
}

function COV_DQKSTR2($str) {

	//タグの引用符対策
	//$str =  str_replace('"',"",$str);

	//などの化け対策
	$str =  str_replace("\n","<MAKORIN_KAIGYO>",$str);

	return $str;
	
}

function COV_TRIMSTR($str){

	$str = trim($str);

	return $str;
}

//テキスト用
function COV_SINGQSTR($str){

	//ソなどの化け対策
	$str =  str_replace("\\","\\\\",$str);
	//SQLの引用符対策
	$str =  str_replace("'","\'",$str);
	//タグの引用符対策
	$str =  str_replace('"',"&quot;",$str);

	return $str;
}

//テキストエリア用（" が変換必要ない）
//または、即 SQL Insert用
function COV_SINGQSTR2($str){

	//ソなどの化け対策
	$str =  str_replace("\\","\\\\",$str);
	//SQLの引用符対策
	$str =  str_replace("'","\'",$str);

	return $str;
}



//タグ用置換（入力データ）
function COV_TAGSTR($str){

	$str =  str_replace("&","&amp;",$str);
	$str =  str_replace("\"","&quot;",$str);
	$str =  str_replace("<","&lt;",$str);
	$str =  str_replace(">","&gt;",$str);
	
	$str =  str_replace("javascript:","",$str);
	//$str =  str_replace("'","''",$str);

	return $str;
}


//タグ用置換（入力データ）
function COV_TAGSTR2($str){

	$str =  str_replace("&","&amp;",$str);
	$str =  str_replace("\"","&quot;",$str);
	$str =  str_replace("<","&lt;",$str);
	$str =  str_replace(">","&gt;",$str);
	
	$str =  str_replace("javascript:","",$str);

	$str =  str_replace("\t","&nbsp;&nbsp;&nbsp;&nbsp;",$str);
	$str =  str_replace("\n","<br>",$str);

	//$str =  str_replace("'","''",$str);

	return $str;
}


//改行用（<br>へ置換）
function COV_NL2BR($str){

	//ソなどの化け対策
	$str =  str_replace("\n","<br>\n",$str);

	return $str;
}



//すべて半角数字かどうかをしらべます
//TRUE 半角数字である  FALSE 半角数字はない
function IS_NUM($text) {
    if (preg_match("/^[0-9]+$/",$text)) {
        return TRUE;
    } else {
        return FALSE;
    }
}


//日付から曜日を取得します
function getDayOfWeek($p_date) {

	//$p_date = "2012-12-05";
	$week = array("日", "月", "火", "水", "木", "金", "土");
	$time = strtotime($p_date);
	$w = date("w", $time);

	return $week[$w];
}


function GET_VALNAM($HASDbcolnam){


	//小文字の変数
	$HASDbcolnamval1=substr($HASDbcolnam,0,1);
	$HASDbcolnamval2=strtolower(substr($HASDbcolnam,1,strlen($HASDbcolnam)-3));
	$HASDbcolnamval3=strtolower(substr($HASDbcolnam,strlen($HASDbcolnam)-2,2));
	if ($HASDbcolnamval3 == 'id'){
		$HASDbcolnamval3='ID';
	}
	$HASDbcolnamval=$HASDbcolnamval1.$HASDbcolnamval2.$HASDbcolnamval3;
	//小文字の変数

	$GLOBALS['Dbcolnamval']=$HASDbcolnamval;

	return $HASDbcolnamval;

}

function GET_VALNAMUPLW($HASDbcolnam){


	//小文字の変数
	$HASDbcolnamval1=substr($HASDbcolnam,0,1);
	$HASDbcolnamval2=strtolower(substr($HASDbcolnam,1,strlen($HASDbcolnam)-3));
	$HASDbcolnamval3=strtolower(substr($HASDbcolnam,strlen($HASDbcolnam)-2,2));
	if ($HASDbcolnamval3 == 'id'){
		$HASDbcolnamval3='ID';
	}
	$HASDbcolnamval=(strtoupper($HASDbcolnamval1)).$HASDbcolnamval2.$HASDbcolnamval3;
	//小文字の変数

	$GLOBALS['Dbcolnamvaluplw']=$HASDbcolnamval;


        //20171129 add
	//$HASDbcolnamvaluplo=(strtoupper($HASDbcolnamval1)).$HASDbcolnamval2.$HASDbcolnamval3;
	//$HASDbcolnamvalupup=(strtoupper($HASDbcolnamval1)).$HASDbcolnamval2.(strtoupper($HASDbcolnamval3));
	//$GLOBALS[$HASDbcolnamvaluplo]=$HASDbcolnamval;
	//$GLOBALS[$HASDbcolnamvalupup]=$HASDbcolnamval;
        //20171129 add

	return $HASDbcolnamval;

}

function GET_VALNAMUPUP($HASDbcolnam){


	//小文字の変数
	$HASDbcolnamval1=substr($HASDbcolnam,0,1);
	$HASDbcolnamval2=strtolower(substr($HASDbcolnam,1,strlen($HASDbcolnam)-3));
	$HASDbcolnamval3=strtolower(substr($HASDbcolnam,strlen($HASDbcolnam)-2,2));
	if ($HASDbcolnamval3 == 'id'){
		$HASDbcolnamval3='ID';
	}
	$HASDbcolnamval=(strtoupper($HASDbcolnamval1)).$HASDbcolnamval2.(strtoupper($HASDbcolnamval3));
	//小文字の変数

	$GLOBALS['Dbcolnamvalupup']=$HASDbcolnamval;

	return $HASDbcolnamval;

}

//ＰＣエラー画面
function DSP_INPUTERRMSG(){

	echo "        <div id=\"page-wrapper\">\n";
	echo "            <div class=\"row\">\n";
	echo "                <div class=\"col-lg-12\">\n";
	echo "<h1 class=\"page-header\">\n";


	echo "<b>\n";
	echo $GLOBALS['InputErrMsg1'];
	echo "</b>\n";

	echo "</h1><font color=\"#ff0000\">\n";

	echo "<br />\n";
	echo $GLOBALS['InputErrMsg2'];
	echo "<br />\n";
	echo $GLOBALS['InputErrMsg3'];

	echo "</font>\n";

	echo "<br />\n";
	echo "<br />\n";
	echo "<p><a href=\"#\" onClick=\"history.back(); return false;\">前のページにもどる</a></p><br />\n";


	echo "                </div>\n";
	echo "                <!-- /.col-lg-12 -->\n";
	echo "            </div>\n";
	echo "            <!-- /.row -->\n";
	echo "            </div>\n";

	exit;
}

//携帯エラー画面
function ISD_INPUTERRMSG(){




	echo "<b>\n";
	echo $GLOBALS['InputErrMsg1'];
	echo "</b>\n";
	echo "<br />\n";
	echo $GLOBALS['InputErrMsg2'];
	echo "<br />\n";
	echo $GLOBALS['InputErrMsg3'];
	echo "<br />\n";


	exit;
}




?>
