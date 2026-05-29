<?php
//ライブラリ読み込み
//require_once 'Services/Twilio.php';
require_once("/home/homepage/twilio-php/twilio-php-roumu/Twilio/autoload.php"); // PHPライブラリ
use Twilio\Rest\Client;

mb_language("Japanese");
//mb_internal_encoding ("SJIS");
mb_internal_encoding ("UTF-8");


//require_once "./phdsp/run_xmlfaxwrt.php";
require_once("./phdsp/pdf_roumumain.php");

function run_fax_roumuok ($roumunotifaxno,$Vreserv_khn_id,$to,$hname,$url,$canurl,$id,$pass,$email,$reservorder,$daystrnowfull,$strtime,$svstimename,$svstypename,$useremail,$roumuname,$roumuadr,$roumutelno,$now,$svstimekbnname,$svstimeprice,$chkintime,$chkouttime) {


$sid = "ACbe65749fc826c702e51915c235898ca2"; // Account Sid
$token = "66bcc08e454a67d27d47f5de9e74afa4"; // Auth Token
//    $tel_to = "+819025013632";   // 発信先電話番号
$tel_to = "+81".$roumunotifaxno;   // 発信先電話番号
$tel_from = "+815031841453"; // 発信元電話番号

file_put_contents("twtmp/roumunotifaxno".$Vreserv_khn_id.".txt", "roumunotifaxno=".$roumunotifaxno);


$twipdf = "https://www.anetm.com/roumu/twtmp/fax".$Vreserv_khn_id.".pdf"; // PDF URL



//    $client = new Services_Twilio($sid, $token);
$client = new Client($sid, $token); 
//    $call = $client->account->calls->create($tel_from, $tel_to, $twiml);
//    $call = $client->account->calls->create($tel_from, $tel_to, $xmltext);
//    $call = $client->account->calls->create($tel_from, $tel_to, $twiml);


$fax = $client->fax->v1->faxes->create($tel_to, // to
	"$twipdf", // mediaUrl
		array("from" => "$tel_from")
);

//print($fax->sid);


/*
$from='homepage@anetm.com'; 
//$from='roumu@s17.valueserver.jp';
//$from='reg@anetm.com';
//$from='reg@s17.valueserver.jp';
$fromname='ROUMU NOW';
//$to;
//$subject='勤怠ご予約のご確認です。';
//$subject=$roumuname.'の勤怠のご利用ありがとうございます。';
$subject='ROUMU NOWのご利用ありがとうございます。';

$body='';
$attachfile='';

	//$body .= "ご利用ありがとうございます。\n";
	//$body .= "勤怠ご予約のご確認です。\n";
	$body .= "\n";
	$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	$body .= "■予約ID $reservorder\n";
	$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	$body .= "予約日         $daystrnowfull\n";
	$body .= "予約時間帯     $strtime\n";
	$body .= "予約プラン     $svstimekbnname\n";
	$body .= "予約メニュー   $svstimename\n";
	$body .= "予約タイプ     $svstypename\n";
	$body .= "予約メール     $useremail\n";
	$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	$body .= "\n";
	$body .= "勤怠名       $roumuname\n";
	$body .= "勤怠住所     $roumuadr\n";
	$body .= "勤怠電話番号 $roumutelno\n";
	$body .= "\n";
	$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	$body .= "予約IDは大事にお控え下さい。\n";
	$body .= "\n";
	$body .= "\n";
	$body .= "\n";
	$body .= "★キャンセルする\n";
	$body .= "お客様のご予約をキャンセルさせるためには次のURLをクリックしてください。\n";
	$body .= "$canurl\n";
	$body .= "\n";
	$body .= "\n";
	$body .= "手続きされた日時：$now\n";


	//$body .= "宜しくお願いします。\n";


	mail_batmail($from, $fromname, $to, $subject, $body, $attachfile);
*/


}


?>

