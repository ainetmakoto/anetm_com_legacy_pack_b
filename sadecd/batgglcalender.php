<?php
//
//	メイン
//
////////////////////////////////////////////////////
//セッション
//        require_once("Common.php");
        session_start();
//セッション

//メインのルーチン
// 文字セットの定義
define("CHARSET", "UTF-8");

$debug_sql='';

//$testflg=1;  //テスト
$testflg=0;  //本番

// ヘッダー送信
header("Content-Type: text/html; charset=".CHARSET);

//言語設定、内部エンコーディングを指定する
mb_language("Japanese");
mb_internal_encoding ("UTF-8");

//定数と参照ライブラリ、フォーム変数の読み込み
require_once("./dom01.php");

require_once("./head.php");

//docomo サーバへのコールストリング(試験)(都度)
$docomo_call_str = "$PCSSL_10/m.php";

//データベースへの接続
$PiobjRDB_Database=dbcon($PC_strRDB_Database,$PC_strRDB_hostname,$PC_strRDB_User,$PC_strRDB_Password);



/**
 * 当月と前月の祝日を取得
 *
 * @param string $month 当月
 * @param string $beformonth 前月
 * @return array
 */
//static function get_holidays($month , $beformonth)
function get_holidays($month , $beformonth)
{
    // 前月1日
    $ymd = date($beformonth.'-01');

    // 当月末日
    $d = new DateTime('last day of ' . $month);
    $ymdNext = $d->format('Y-m-d');

    // 指定年の祝日をJSON形式で取得するためのURL
    $api_key = 'AIzaSyA7la83pSEKvzF04bHrOiG7oIjSh0XPhtk';
    $holidays = array();
    $holidays_id = 'japanese__ja@holiday.calendar.google.com';
    $url = sprintf(
        'https://www.googleapis.com/calendar/v3/calendars/%s/events?'.
        'key=%s&timeMin=%s&timeMax=%s&maxResults=%d&orderBy=startTime&singleEvents=true',
    $holidays_id,
    $api_key,
    $ymd.'T00:00:00Z' , // 取得開始日
    $ymdNext.'T23:59:59Z' , // 取得終了日
    150 // 最大取得数
    );

    if ( $results = file_get_contents($url, true )) {
	    // JSON形式で取得した情報を配列に格納
	    $results = json_decode($results);

	    // 祝日年月日、祝日名を配列に格納
	    foreach ($results->items as $item ) {
	        $date = strtotime((string) $item->start->date);
	        $title = (string) $item->summary;
	        $holidays[date('Y-m-d', $date)] = $title;
	    }

	    // 祝日の配列を並び替え
	    ksort($holidays);
    }

    return $holidays;
}


$result = '';
$word_list = array();

$startTime = date('Y-m',strtotime('+0 day'));
//$endTime = date('Y-m',strtotime('+120 day'));
$endTime = date('Y-m',strtotime('+120 day'));


//$hori=get_holidays("2019-02","2019-01");
$hori=get_holidays($endTime,$startTime);

echo $startTime."=".$endTime."\n";

var_dump($hori);




require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLGGL1300.php"); //HTL_ROUMU_KHN


foreach ( $hori as $key => $word ) {

echo $key."=".$word."\n";

// 3/10 0時を基準に考える
$targetTime = strtotime($key.' 00:00:00');

$holidayymd = date('Ymd', strtotime('0 day', $targetTime));
$holidayname = $word;

$holidayzenymd = date('Ymd', strtotime('-1 day', $targetTime));


		$PistrKENSAK = "holidayymd = '$holidayymd'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_GGL1300_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//新規追加
			$sts=10;
			SQL_INS_GGL1300_UNIQKEY($PiobjRDB_Database);
	        	//$Syorimsg = '追加しました。';
			echo $holidayymd.":".holidayname."/".$holidayzenymd."追加しました。\n";
		}

}

//echo $result;


?>