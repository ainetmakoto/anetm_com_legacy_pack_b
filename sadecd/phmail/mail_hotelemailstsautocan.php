<?php
//ライブラリ読み込み
require_once("Mail.php");
require_once("Mail/mime.php");
mb_language("Japanese");
//mb_internal_encoding ("SJIS");
mb_internal_encoding ("UTF-8");
 
function mail_roumuemailstsautocan ($to,$hname,$url,$id,$pass,$email,$reservorder,$daystrnowfull,$strtime,$svstimename,$svstypename,$useremail,$roumuname,$roumuadr,$roumutelno,$now,$svstimekbnname,$svstimeprice,$chkintime,$chkouttime,$yoyakuymdtime) {

require_once("./phmail/mail_batmail.php");

$from='homepage@anetm.com'; 
//$from='roumu@s17.valueserver.jp';
//$from='reg@anetm.com'; //spf
//$from='reg@s17.valueserver.jp';  //spf
//$from='roumu.system.fukuoka@gmail.com'; //spf
$fromname='ROUMU NOW';
//$to;
//$subject='勤怠ご予約のご確認です。';
//$subject=$roumuname.'の勤怠のご予約が「本人確認」が出来ませんでしたのでキャンセルされました。';
$subject='ROUMU NOWのご予約が「本人確認」が出来ませんでしたのでキャンセルされました。';

$body='';
$attachfile='';

	//$body .= "ご利用ありがとうございます。\n";
	//$body .= "勤怠ご予約のご確認です。\n";
	$body .= "\n";
	$body .= "別便でご案内させて頂きました「本人確認」で予約の確定をされませんでしたので、ご予約は自動キャンセルされました。\n";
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
	$body .= "手続きされた日時：$yoyakuymdtime\n";
	$body .= "管理日時：$now\n";


	//$body .= "\n";


	mail_batmail($from, $fromname, $to, $subject, $body, $attachfile);


}


?>

