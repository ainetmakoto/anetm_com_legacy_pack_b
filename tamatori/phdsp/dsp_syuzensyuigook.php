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



//$htmlbody .= $Hname."様<br />\n";

$kingaku = $suryo * 1000;
$kingaku_f = number_format($kingaku);

//$htmlbody .= "<br />\n";
//$htmlbody .= "<br />\n";

//Q&Aの説明です。
//$email='vs@anetm.com';
$from='kusuriya10@gmail.com';
$fromname='山内薬局';
$to=$custemail;
$subject="酒前酒後のご注文 $suryo 個 （ $kingaku_f 円 ）有難うございます(お客様控え) : $now $custnamesei $custnamemei さま";
$Mailbody='';
$attachfile='';

//	$Mailbody .= "プラットフォーム\n";
//	$Mailbody .= "$Remote_addr\n";
////	#$Mailbody .= "$Http_referer\n";
//	$Mailbody .= "$Http_user_agent\n";
// 
//	$Mailbody .= "\n";



	$Mailbody .= "$custnamesei $custnamemei さま\n";
	$Mailbody .= "ご注文有難うございます。山内薬局です\n";
	$Mailbody .= "\n";


//	$Mailbody .= "$mbody\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "お客様情報\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";

	$Mailbody .= "ご氏名　　: $custnamesei $custnamemei\n";
	$Mailbody .= "フリガナ　: $custnameseikana $custnamemeikana\n";
	$Mailbody .= "\n";
	$Mailbody .= "性別　　　: $sexnam\n";

	$Mailbody .= "\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "お客様連絡先\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "メールアドレス: $custemail\n";
	$Mailbody .= "電話番号      : $custjtelno\n";

	$Mailbody .= "\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "お客様発送先住所\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";

	$Mailbody .= "郵便番号　　　　　　　　: $custzip\n";
	$Mailbody .= "住所（都道府県）        : $custadr1\n";
	$Mailbody .= "住所（市町村郡）        : $custadr2\n";
	$Mailbody .= "住所（地番）            : $custadr3\n";
	$Mailbody .= "住所（建物名・部屋番号）: $custadr4\n";

	$Mailbody .= "\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "お客様 酒前酒後 注文個数（1個あたり 10包）\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";

	$Mailbody .= "ご注文個数:　　    　 $suryo 個\n";


	$Mailbody .= "ご注文計算:　　    　 $suryo 個 × ￥１，０００円\n";
	$Mailbody .= "\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "お客様 お振込み金額\n";
	$Mailbody .= "--------------------------------------------------------------------------\n";
	$Mailbody .= "ご注文金額:　    　　 $kingaku_f 円\n";

	$Mailbody .= "\n";
	$Mailbody .= "クリックポストで発送致します。代金は同封のゆうちょの振替用紙をご利用下さい。１個（１０包）￥１，０００です。\n";
	$Mailbody .= "振込手数料は、お客様でご負担ください\n";


	$Mailbody .= "\n";




	$Mailbody .= "\n";




	mail_batmail($from, $fromname, $to, $subject, $Mailbody, $attachfile);


//Q&Aの説明です。
//$email='vs@anetm.com';
$from='kusuriya10@gmail.com';
$fromname='山内薬局';
$to="kusuriya10@gmail.com";
$subject='酒前酒後のご注文';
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
	$htmlbody .= "          <font size=\"3\" color=\"#009966\"><b><font size=\"4\">山内薬局：酒前酒後のご注文ありがとうございました。</font></b></font><br>\n";
	$htmlbody .= "          <br>\n";
	$htmlbody .= "        <p><font color=\"#FF66CC\">酒前酒後のご注文情報の控えメールを（ $custemail ）宛てに送信いたしました。</font></p><br>\n";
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
