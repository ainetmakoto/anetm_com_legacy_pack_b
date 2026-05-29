<?php
//ライブラリ読み込み
require_once("Mail.php");
require_once("Mail/mime.php");
mb_language("Japanese");
//mb_internal_encoding ("SJIS");
mb_internal_encoding ("UTF-8");
 
function mail_roumusyohinok ($to,$hname,$url,$canurl,$id,$pass,$email,$reservorder,$daystrnowfull,$wkopjtelno,$wkophtelno,$mailesyohin,$maileyou,$wkopemail,$maile,$roumuname,$roumuadr,$roumutelno) {

require_once("./phmail/mail_batmail.php");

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

	$body .= "ご利用ありがとうございます。\n";
	$body .= "マイル商品交換のご確認です。\n";
	//$body .= "\n";
	//$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	//$body .= "■予約ID $reservorder\n";
	$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	$body .= "交換日         $daystrnowfull\n";
	$body .= "交換商品       $mailesyohin\n";
	$body .= "交換マイル     $maileyou\n";
	$body .= "交換者         $hname\n";
	$body .= "後マイル       $maile\n";
	$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	$body .= "\n";
	$body .= "勤怠名       $roumuname\n";
	$body .= "勤怠住所     $roumuadr\n";
	$body .= "勤怠電話番号 $roumutelno\n";
	$body .= "\n";
	$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	//$body .= "予約IDは大事にお控え下さい。\n";
	$body .= "\n";
	$body .= "\n";
	$body .= "\n";
	//$body .= "★キャンセルする\n";
	//$body .= "お客様のご予約をキャンセルさせるためには次のURLをクリックしてください。\n";
	//$body .= "$canurl\n";
	$body .= "\n";
	$body .= "\n";
	$body .= "手続きされた日時：$now\n";


	//$body .= "宜しくお願いします。\n";


	mail_batmail($from, $fromname, $to, $subject, $body, $attachfile);


}


?>

