<?php
//sc=dsp_memkaiyaku
//登録解約画面を表示

//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6010.php");
//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6012.php");

//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLANM6330.php");

//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6970.php");
//require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLRGM6972.php");


//echo "ok\n";
//exit;

$htmldatas = '';
	require_once("./phmail/mail_batmail.php");

$mbody='';

/////////////

//require_once("./phdsp/chk_secure.php");

$q0101 = trim($q0101);
$q0102 = trim($q0102);


//$htmlbody .= "<br />\n";
//$htmlbody .= "<br />\n";

//Q&Aの説明です。
//$email='vs@anetm.com';
//$from='kusuriya10@gmail.com';
//$fromname='山内薬局';
$from='info@anetm.com';
$fromname='山内薬局 送信専用';
$to=$email;
$subject='お問い合わせ有難うございます(お客様控え)';
$Mailbody='';
$attachfile='';

//	$Mailbody .= "プラットフォーム\n";
//	$Mailbody .= "$Remote_addr\n";
////	#$Mailbody .= "$Http_referer\n";
//	$Mailbody .= "$Http_user_agent\n";
// 
//	$Mailbody .= "\n";

	$Mailbody .= "$simei さま\n";
	$Mailbody .= "お問い合わせ有難うございます。山内薬局です\n";
	$Mailbody .= "\n";


//	$Mailbody .= "$mbody\n";

	$Mailbody .= "おなまえ      : $simei\n";
	$Mailbody .= "メールアドレス: $email\n";
	$Mailbody .= "会社・部署    : $officebusyo\n";
	$Mailbody .= "電話番号      : $telno\n";
	$Mailbody .= "\n";
	$Mailbody .= "お問い合わせ内容\n";
	$Mailbody .= "$infonaiyo \n";


	$Mailbody .= "\n";

	$Mailbody .= "このメールは送信専用です。\n";
	$Mailbody .= "返信先 kusuriya10@gmail.com \n";



	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);


//Q&Aの説明です。
//$email='vs@anetm.com';
//$from='kusuriya10@gmail.com';
$from='info@anetm.com';
$fromname='山内薬局 送信専用';
$to="kusuriya10@gmail.com";
//$to="ainetmakoto@gmail.com";
$subject='お問い合わせ有難うございます';
//$Mailbody='';
$attachfile='';


	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);

//echo "mail_batmail ok\n";

//exit;

//$from='kusuriya10@gmail.com';
//$fromname='山内薬局';
//$to="ainetmakoto@gmail.com";
//$subject='お問い合わせ有難うございます';
////$Mailbody='';
//$attachfile='';
//
//
//	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);


	$htmlbody = "        <div align=\"center\"><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "          <font size=\"3\" color=\"#009966\"><b><font size=\"4\">山内薬局：お問い合わせありがとうございました。</font></b></font><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "        <p><font color=\"#FF66CC\">お問い合わせ情報の控えメールを（ $email ）宛てに送信いたしました。</font></p><br>\n";
	$htmlbody .= "      <font size=\"2\">※メールが届かない場合は、メールアドレスが間違っている可能\性があります。</font><br>\n";
	$htmlbody .= "      <font size=\"2\">お手数ですが、もう一度ご確認ください。（通常は、数分で届きます）</font>\n";
	$htmlbody .= "      <br>\n";
	$htmlbody .= "          山内<br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "          <a href=\"https://tamatori.sakura.ne.jp/\">戻る</a><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "        </div>\n";



$htmlbody .= "<br />\n";
$htmlbody .= "<br />\n";

//echo "ok\n";

///////////////////////////////////////////////////////////////////////////

$htmlheaddatatitle='詳細ページ';
require("./phdsp/mbuserhead.php");
require("./phdsp/mbuserfutta.php");

//echo "test2\n";

//携帯版ユーザーヘッダ
$htmldatas .= $htmlheaddatas;

$htmldatas .= $htmlbody;

//携帯版ユーザーフッタ
$htmldatas .= $htmlfuttadatas;

echo $htmldatas ;


?>
