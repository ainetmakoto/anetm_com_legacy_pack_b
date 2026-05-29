<?php
//ライブラリ読み込み
require_once("Mail.php");
require_once("Mail/mime.php");
mb_language("Japanese");
//mb_internal_encoding ("SJIS");
mb_internal_encoding ("UTF-8");
 
function mail_roumuemailchkinentyo2 ($to,$hname,$url,$canurl,$id,$pass,$email,$reservorder,$daystrnowfull,$strtime,$svstimename,$svstypename,$useremail,$roumuname,$roumuadr,$roumutelno,$now,$svstimekbnname,$svstimeprice,$chkintime,$chkouttime,$yoyakuymdtime) {

require_once("./phmail/mail_batmail.php");

$from='homepage@anetm.com'; 
//$from='roumu@s17.valueserver.jp';
//$from='reg@anetm.com'; //spf
//$from='reg@s17.valueserver.jp';  //spf
//$from='roumu.system.fukuoka@gmail.com'; //spf
$fromname='ROUMU NOW';
//$to;
//$subject='勤怠ご予約のご確認です。';
//$subject=$roumuname.'の勤怠のチェックイン予定時刻を再延長いたしました。';
$subject='ROUMU NOWのチェックイン予定時刻を再延長いたしました。';

$body='';
$attachfile='';

	//$body .= "ご利用ありがとうございます。\n";
	//$body .= "勤怠ご予約のご確認です。\n";
	$body .= "\n";
	$body .= "チェックイン予定時間から追加 1 時間遅らせる変更承りました。\n";
	$body .= "予約時間帯から追加 1 時間以内のご来店をお願い致します。\n";
	$body .= "\n";
	$body .= "※尚予定時間を過ぎてもご来店されなかった場合は、ご予約は自動キャンセルとなります。\n";
	$body .= "\n";
	$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	$body .= "■予約ID $reservorder\n";
	$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━\n";
	$body .= "予約日         $daystrnowfull\n";
	$body .= "予約時間帯     $strtime (受付時)\n";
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
	$body .= "手続きされた日時：$yoyakuymdtime\n";
	$body .= "管理日時：$now\n";


	//$body .= "宜しくお願いします。\n";


	mail_batmail($from, $fromname, $to, $subject, $body, $attachfile);


}


?>

