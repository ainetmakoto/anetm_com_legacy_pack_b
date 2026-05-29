<?php
//ライブラリ読み込み
require_once("Mail.php");
require_once("Mail/mime.php");
mb_language("Japanese");

//言語と文字コードの使用宣言
mb_language("ja");

//mb_internal_encoding ("SJIS");
mb_internal_encoding ("UTF-8");
 
function mail_batmail ( $from, $fromname, $to, $subject, $body, $attachfile) {


if ( strpos("data".$Email,"freeuser@anetm.com") >0){

	//ゲストで参加中は、メール送信しません。

	return;
}


 
	$mail = Mail::factory("mail");
 
//	$body = mb_convert_encoding($body,"JIS");
	$body = mb_convert_encoding($body,"UTF-8");
 
	$mime = new Mail_Mime("\n");
	$mime->setTxtBody($body);
 


	//添付ファイル追加
	###$mime->addAttachment($attachfile,"application/octet-stream");
	##配列で添付ファイル
	$attachfilelength = count($attachfile);
	foreach($attachfile as $varname => $varnamevalue) { 
		//添付ファイル追加
		$mime->addAttachment($varnamevalue,"application/octet-stream");
	}

 
//	$body_encode = array(
//	  "head_charset" => "ISO-2022-JP",
//	  "text_charset" => "ISO-2022-JP"
//	);

	$body_encode = array(
	  "head_charset" => "UTF-8",
	  "text_charset" => "UTF-8"
	);
 
	$body = $mime->get($body_encode);

/*
	  "MIME-Version" => "7bit",
	  "Content-Transfer-Encoding" => "1.0",
	  "Content-Type" => "text/plain; charset=UTF-8",

*/

	$headers = array(
	  "To" => $to,
	  "From" => mb_encode_mimeheader(mb_convert_encoding($fromname,"JIS"))."<".$from.">",
	  "Subject" => mb_encode_mimeheader(mb_convert_encoding($subject,"JIS"))
	);


/*
	$headers = array(
	  "To" => $to,
	  "From" => mb_encode_mimeheader(mb_convert_encoding($fromname,"UTF-8"))."<".$from.">",
	  "Subject" => mb_encode_mimeheader(mb_convert_encoding($subject,"UTF-8"))
	);
*/
 
	$header = $mime->headers($headers);
 
	$return = $mail->send($to,$header,$body);
	if (PEAR::isError($return)){
	    //echo("メールが送信できませんでした エラー：".$return->getMessage());
	} 

}


//$from = "vs@anetm.com";
//$fromname = "まこりん"; //差し出し人名
//$to = "makorin@anetm.com";
//$subject = "件名";
//$body = "ここは、メールの本文になります。";

//##$attachfile = "../weather2.cgi";//添付ファイルパス
//$attachfile[0] = "../weather2.cgi";//添付ファイルパス
//$attachfile[1] = "../toko.cgi";//添付ファイルパス
//mail_batmail ( $from, $fromname ,$to, $subject, $body, $attachfile);


?>

