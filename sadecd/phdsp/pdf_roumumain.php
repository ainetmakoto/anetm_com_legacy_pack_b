<?php

require_once('tcpdf_include.php');

require_once('/home/homepage/public_html/FPDI-1.6.2/fpdi.php');
//require_once('/home/homepage/public_html/FPDI-2.0.0/src/Fpdi.php');
//require_once('/home/homepage/public_html/FPDI-2.1.1/src/Fpdi.php');

require_once("./phdsp/func_string.php"); //ストリング関数


require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_RESERV_KHN


//$Vreserv_khn_id="0000000726";
//$Vreserv_khn_id=$ck;


$PistrKENSAK = "reserv_khn_id='$Vreserv_khn_id'";
//$PistrKENSAK .= " and sts='10'";
SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
if ($intRet == 0){
//該当なし
}else{
//該当あり

	$ref = mysql_fetch_array($sth);
	//$roumu_khn_id = $ref['roumu_khn_id'];
       	$reservorder = $ref['reservorder'];
       	$reservcmnt = $ref['reservcmnt'];
       	$user_khn_id = $ref['user_khn_id'];
       	$svstime_khn_id = $ref['svstime_khn_id'];
       	$svstype_khn_id = $ref['svstype_khn_id'];
       	$roumu_khn_id = $ref['roumu_khn_id'];
       	$reservlat = $ref['reservlat'];
       	$reservlon = $ref['reservlon'];
       	$reservacc = $ref['reservacc'];
       	$strymd = $ref['strymd'];
       	$strtim = $ref['strtim'];
       	$endymd = $ref['endymd'];
       	$endtim = $ref['endtim'];


       	$Vreserv_strymd = $ref['strymd'];
       	$Vreserv_strtim = $ref['strtim'];
       	$Vreserv_endymd = $ref['endymd'];
       	$Vreserv_endtim = $ref['endtim'];


        $Vreserv_strdatetime = $Vreserv_strymd.$Vreserv_strtim;
        $Vreserv_enddatetime = $Vreserv_endymd.$Vreserv_endtim;


}


$PistrKENSAK = "roumu_khn_id='$roumu_khn_id'";
$PistrKENSAK .= " and sts='10'";
SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
if ($intRet == 0){
//該当なし
}else{
//該当あり

	$ref = mysql_fetch_array($sth);
	//$roumu_khn_id = $ref['roumu_khn_id'];
       	$roumuname = $ref['roumuname'];
       	$roumunamekana = $ref['roumunamekana'];
       	$roumujtelno = $ref['roumujtelno'];
       	$roumuhtelno = $ref['roumuhtelno'];
       	$roumuemail = $ref['roumuemail'];
       	$roumuzip = $ref['roumuzip'];
       	$roumuadr1 = $ref['roumuadr1'];
       	$roumuadr2 = $ref['roumuadr2'];
       	$roumuadr3 = $ref['roumuadr3'];
       	$roumugrp = $ref['roumugrp'];
       	$roumuarea = $ref['roumuarea'];
       	$roumupict = $ref['roumupict'];
       	$roumucmnt = $ref['roumucmnt'];
       	$roumulat = $ref['roumulat'];
       	$roumulon = $ref['roumulon'];

       	$roumuimg01 = $ref['roumuimg01'];
       	$roumuimg02 = $ref['roumuimg02'];
       	$roumuimg03 = $ref['roumuimg03'];
       	$roumuimg04 = $ref['roumuimg04'];
       	$roumuimg05 = $ref['roumuimg05'];

       	$eighteensts = $ref['eighteensts'];

       	$roumutelno = $ref['roumutelno'];
       	$roumufaxno = $ref['roumufaxno'];

	$eighteenstsChecked0='checked';
	$eighteenstsChecked1='';


}





	$Vreserv_strdatetimeyoku='';
	if (strlen($Vreserv_strdatetime)>=12){
		$Vreserv_strdatetime_y = substr($Vreserv_strdatetime,0,4);
		$Vreserv_strdatetime_m = substr($Vreserv_strdatetime,4,2);
		$Vreserv_strdatetime_d = substr($Vreserv_strdatetime,6,2);
		$Vreserv_strdatetime_hh = substr($Vreserv_strdatetime,8,2);
		$Vreserv_strdatetime_mm = substr($Vreserv_strdatetime,11,2);
		//$Vreserv_strdatetime_ss = substr($Vreserv_strdatetime,14,2);
		//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
		$Vreserv_strdatetime = $Vreserv_strdatetime_y."年".$Vreserv_strdatetime_m."月".$Vreserv_strdatetime_d."日 ".$Vreserv_strdatetime_hh.":".$Vreserv_strdatetime_mm;

$Vreserv_strdateprn = $Vreserv_strdatetime_y." / ".$Vreserv_strdatetime_m." / ".$Vreserv_strdatetime_d." ";
$Vreserv_strtimeprn = $Vreserv_strdatetime_hh.":".$Vreserv_strdatetime_mm;

		if($Vreserv_strdatetime_hh>23){
                       $targetTime = strtotime(substr($Vreserv_strymd,0,4).'-'.substr($Vreserv_strymd,4,2).'-'.substr($Vreserv_strymd,6,2).' 00:00:00');
                       $goraitenyoyakuday = date("Y/m/d", strtotime("+1 day"  ,$targetTime  ));

			$yokuday='翌日';
			$Vreserv_strdatetime_hh=$Vreserv_strdatetime_hh-24;
			$Vreserv_strdatetimeyoku = '(★翌'.$goraitenyoyakuday."の".$Vreserv_strdatetime_hh.":".$Vreserv_strdatetime_mm.')';
		}

	}else{
		$Vreserv_strdatetime = "0000/00/00 00:00";
	}

	if (strlen($Vreserv_enddatetime)>=12){
		$Vreserv_enddatetime_y = substr($Vreserv_enddatetime,0,4);
		$Vreserv_enddatetime_m = substr($Vreserv_enddatetime,4,2);
		$Vreserv_enddatetime_d = substr($Vreserv_enddatetime,6,2);
		$Vreserv_enddatetime_hh = substr($Vreserv_enddatetime,8,2);
		$Vreserv_enddatetime_mm = substr($Vreserv_enddatetime,11,2);
		//$Vreserv_enddatetime_ss = substr($Vreserv_enddatetime,14,2);
		//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
		$Vreserv_enddatetime = $Vreserv_enddatetime_y."年".$Vreserv_enddatetime_m."月".$Vreserv_enddatetime_d."日 ".$Vreserv_enddatetime_hh.":".$Vreserv_enddatetime_mm;
	}else{
		$Vreserv_enddatetime = "0000/00/00 00:00";
	}






	//ここで、勤怠  のサービス IDをチェックする
	$PistrORDERBY  = "";
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$roumu_khn_id."'";
	$PistrKENSAK .= "and svstype_khn_id = '".$svstype_khn_id."'";
	SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
	$sthtype = $sth;
	if ($intRet == 0){
	//
             $Vsvstypename  = "該当なし";
	}else{
	//
             $row = mysql_fetch_array($sthtype);
             $Vsvstypesuryo = $row['svstypesuryo'] ;
             $Vsvstypename  = $row['svstypename'] ;
        }


	//ここで、勤怠  のサービス IDをチェックする
	$PistrORDERBY  = "";
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$roumu_khn_id."'";
	$PistrKENSAK .= "and svstime_khn_id = '".$svstime_khn_id."'";
	SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
	$sthtime = $sth;
	if ($intRet == 0){
	//
             $Vsvstimename  = "該当なし";
             $Vsvstimekbn   = "00" ;
             $Vsvsdtl       = "";
             $Vsvstimeprice = "" ;
             $Vchkintime    = "00:00" ;
	}else{
	//
             $row = mysql_fetch_array($sthtime);
             $Vsvstimename  = $row['svstimename'] ;
             $Vsvstimekbn   = $row['svstimekbn'] ;
             $Vsvstimeprice = $row['svstimeprice'] ;
             $Vsvsdtl       = $row['svsdtl'] ;
             $Vchkintime    = $row['chkintime'] ;
        }
//////////








$webgo_imppageno=0;
	$webgo_pdfname="webpdf_1p";
	$webgo_pdfformat="A4";
	$webgo_pdforientation="P";
	$webgo_imppageno=1;
	$webgo_dbselectpdfname=$webgo_pdfname;

$webgodock_tmppdfname="pdftmplate/tmplate_webpdf.pdf";

//$webgodock_pdfname="webpdf_kekka1p.pdf";
$webgodock_pdfname= $webgo_pdfname.".pdf";


/////////////////////////////////


$pdforientation	= $webgo_pdforientation;
//$pdforientation	= "L";
//$pdforientation	= "P";
//用紙の向き	P or Portrait (default) 縦 L or Landscape 横
$pdfunit="mm";
//	単位	pt: point mm: millimeter (default) cm: centimeter in: inch
//$pdfformat="A3";
$pdfformat=$webgo_pdfformat;
//	用紙のフォーマット	A4（既定)

$pdfunicode=true;
//	ドキュメントテキストがUnicodeの場合にTRUE
$pdfencoding="UTF-8";
//	文字コード	UTF-8(既定)
//A4	210x297 mm
//A3	297x420 mm
//B5	176x250 mm
//B4	250x353 mm


//$pdf = new TCPDF("L", "mm", "A4", true, "UTF-8" );
//$pdf = new TCPDF("L", "mm", "A3", true, "UTF-8" );
$pdf = new TCPDF($pdforientation, $pdfunit, $pdfformat, $pdfunicode, $pdfencoding );

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Fukuoka');
$pdf->SetTitle('WebRoumu');
$pdf->SetSubject('Web Roumu System');
$pdf->SetKeywords('Roumu, PDF, Web, Fukuoka');






$pdf = new FPDI();
$pdf->setSourceFile($webgodock_tmppdfname);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);



// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Fukuoka');
$pdf->SetTitle($webgo_pdfname."予約：".$reserv);  //$Tcustdtl
$pdf->SetSubject('Web Roumu System');
$pdf->SetKeywords('Roumu, PDF, Web, Fukuoka');


//$pdf->addPage();
//$pdf->addPage($pdforientation, $pdfunit, $pdfformat, $pdfunicode, $pdfencoding);
//$pdf->addPage("L","A3");
$pdf->addPage($webgo_pdforientation,$webgo_pdfformat);
$importPage = $pdf->importPage($webgo_imppageno);
$pdf->useTemplate($importPage, 0, 0);
//$pdf->SetFont("kozminproregular", "", 12);

$font = new TCPDF_FONTS();
// フォント：IPAゴシック
//$font_1 = $font->addTTFfont('フォントファイルまでのフルパス/ipaexg.ttf');
//$font_1 = $font->addTTFfont('../fonts/ttf/ipag.ttf');
//$font_1 = $font->addTTFfont('../fonts/ttf/ARIALNB.TTF');

//$font_1 = $font->addTTFfont('../fonts/ttf/msyh001.ttf');

//$font_1 = $font->addTTFfont('/home/homepage/public_html/fonts/ttf/ARIALNB.TTF');
$font_1 = $font->addTTFfont('/home/homepage/public_html/tcpdflib/fonts/ttf/ipagp.ttf');

$pdffontstyle="";  //	フォント・スタイル	空文字: regular 
//B: ボールド 
//I: イタリック 
//U: アンダーライン 
//D: 取り消し 
//もしくは、上記の組み合わせ。











//init
$pdfborder = '0'; //	境界線の描画方法を指定、以下のいずれか:
//* 0: 境界線なし(既定)
//* 1: 枠で囲む
//または、以下の組み合わせで境界線を指定する:
//* L: 左
//* T: 上
//* R: 右
//* B: 下

$pdfalign = 'L'; //	テキストの整列を以下のいずれかで指定する:
//* L or 空文字: 左揃え
//* C: 中央揃え
//* R: 右揃え
//* J: 両端揃え ($ishtml=falseの場合の既定値)

$pdffill = 0; //	背景の塗つぶし指定 [0:透明(既定) 1:塗つぶす]

$pdfln = 0; //	出力後のカーソルの移動方法を指定する:
//* 0: 右へ移動(既定)、但しアラビア語などRTLの場合は左へ移動
//* 1: 次の行へ移動
//* 2: 下へ移動

$pdfreseth=true; //	前回のセルの高さ設定をリセットする場合はtrue、引き継ぐ場合はfalse

$pdfstretch=0;	//テキストの伸縮(ストレッチ)モード:
//* 0 = なし
//* 1 = 必要に応じて水平伸縮
//* 2 = 水平伸縮
//* 3 = 必要に応じてスペース埋め
//* 4 = スペース埋め

$pdfishtml=true;      //	テキストがHTMLの場合にtrueとする。

$pdfautopadding=true; //	行幅に自動調整する場合にtrueとする。

$pdfmaxh=false; //	高さの上限


//余白
$pdf->SetMargins(0,0,0);
//自動改ページをしない
$pdf->SetAutoPageBreak(false);
$pdf->SetTopMargin(0);



////////////////////////////////////
$pdffontsize=3*3; 
$pdffontfile='';
//$pdf->SetFont($font_1 , $pdffontstyle, $pdffontsize,$pdffontfile,true);
//$pdf->SetFont('dejavusans', '', 32, '', true);
//$pdf->SetFont($font_1 , '', 32,  '' ,true);



//$pdf->SetFont('helvetica', '', 32, '', true);
$pdf->SetFont('kozgopromedium', '', 10, '', true);


// 1pageに値を書き込む


$pdfval= $now; //"2019/02/28 16:00:23";
$VPdfx1=133;
$VPdfy1=29.5;
$VPdfw1=80;
$VPdfh1=30;
$VPdffontwidth="pdfishtml_false";


	//日付の整形をする
	if (strlen($pdfval) == 8){
		$pdfval = substr($pdfval,0,4)."/".substr($pdfval,4,2)."/".substr($pdfval,6,2);
	}

	//if ($VTablename=='htl_kensin01_sindankekkamonsinjikaku_khn'){
	if ($VPdffontwidth=='pdfishtml_false'){
		//枠に収まるような自動縮小
		$pdfishtml=false;
	}else{

		$pdfishtml=true;
		$pdfval = str_replace(" ", "&nbsp;", $pdfval); // Html形式に変換
		$pdfval = str_replace("\n", "<br>", $pdfval); // Html形式に変換
	}

	$pdfx=$VPdfx1*1.02;
	$pdfy=$VPdfy1*1.025;
	$cell_w = $VPdfw1; //セル幅、0とすると右端まで
	$cell_h = $VPdfh1; //セルの最小の高さ。高さは必要に応じて自動的に拡張される。
	$pdftxt	= $pdfval;  //"2018/11/12";  //文字列
	$pdfmaxh=true; //	高さの上限

	$pdf->MultiCell($cell_w, $cell_h, $pdftxt, $pdfborder, $pdfalign, $pdffill, $pdfln, $pdfx, $pdfy, $pdfreseth, $pdfstretch, $pdfishtml , $pdfautopadding, $cell_h, 'M', $pdfmaxh);









//$pdf->SetFont('helvetica', '', 32, '', true);
$pdf->SetFont('kozgopromedium', '', 16, '', true);


// 1pageに値を書き込む


$pdfval=$roumuname; //"勤怠　パセーラ　博多";
$VPdfx1=40;
$VPdfy1=19;
$VPdfw1=80;
$VPdfh1=30;
$VPdffontwidth="pdfishtml_false";


	//日付の整形をする
	if (strlen($pdfval) == 8){
		$pdfval = substr($pdfval,0,4)."/".substr($pdfval,4,2)."/".substr($pdfval,6,2);
	}

	//if ($VTablename=='htl_kensin01_sindankekkamonsinjikaku_khn'){
	if ($VPdffontwidth=='pdfishtml_false'){
		//枠に収まるような自動縮小
		$pdfishtml=false;
	}else{

		$pdfishtml=true;
		$pdfval = str_replace(" ", "&nbsp;", $pdfval); // Html形式に変換
		$pdfval = str_replace("\n", "<br>", $pdfval); // Html形式に変換
	}

	$pdfx=$VPdfx1*1.02;
	$pdfy=$VPdfy1*1.025;
	$cell_w = $VPdfw1; //セル幅、0とすると右端まで
	$cell_h = $VPdfh1; //セルの最小の高さ。高さは必要に応じて自動的に拡張される。
	$pdftxt	= $pdfval;  //"2018/11/12";  //文字列
	$pdfmaxh=true; //	高さの上限

	$pdf->MultiCell($cell_w, $cell_h, $pdftxt, $pdfborder, $pdfalign, $pdffill, $pdfln, $pdfx, $pdfy, $pdfreseth, $pdfstretch, $pdfishtml , $pdfautopadding, $cell_h, 'M', $pdfmaxh);










//$pdf->SetFont('helvetica', '', 32, '', true);
$pdf->SetFont('kozgopromedium', '', 32, '', true);


// 1pageに値を書き込む


$pdfval=$Vreserv_strdateprn;  //"2019/02/28";
$VPdfx1=50;
$VPdfy1=65;
$VPdfw1=150;
$VPdfh1=30;
$VPdffontwidth="pdfishtml_false";


	//日付の整形をする
	if (strlen($pdfval) == 8){
		$pdfval = substr($pdfval,0,4)."/".substr($pdfval,4,2)."/".substr($pdfval,6,2);
	}

	//if ($VTablename=='htl_kensin01_sindankekkamonsinjikaku_khn'){
	if ($VPdffontwidth=='pdfishtml_false'){
		//枠に収まるような自動縮小
		$pdfishtml=false;
	}else{

		$pdfishtml=true;
		$pdfval = str_replace(" ", "&nbsp;", $pdfval); // Html形式に変換
		$pdfval = str_replace("\n", "<br>", $pdfval); // Html形式に変換
	}

	$pdfx=$VPdfx1*1.02;
	$pdfy=$VPdfy1*1.025;
	$cell_w = $VPdfw1; //セル幅、0とすると右端まで
	$cell_h = $VPdfh1; //セルの最小の高さ。高さは必要に応じて自動的に拡張される。
	$pdftxt	= $pdfval;  //"2018/11/12";  //文字列
	$pdfmaxh=true; //	高さの上限

	$pdf->MultiCell($cell_w, $cell_h, $pdftxt, $pdfborder, $pdfalign, $pdffill, $pdfln, $pdfx, $pdfy, $pdfreseth, $pdfstretch, $pdfishtml , $pdfautopadding, $cell_h, 'M', $pdfmaxh);












$pdfval=$Vreserv_strtimeprn; //"14:00";
$VPdfx1=50;
$VPdfy1=105;
$VPdfw1=150;
$VPdfh1=30;
$VPdffontwidth="pdfishtml_false";


	//日付の整形をする
	if (strlen($pdfval) == 8){
		$pdfval = substr($pdfval,0,4)."/".substr($pdfval,4,2)."/".substr($pdfval,6,2);
	}

	//if ($VTablename=='htl_kensin01_sindankekkamonsinjikaku_khn'){
	if ($VPdffontwidth=='pdfishtml_false'){
		//枠に収まるような自動縮小
		$pdfishtml=false;
	}else{

		$pdfishtml=true;
		$pdfval = str_replace(" ", "&nbsp;", $pdfval); // Html形式に変換
		$pdfval = str_replace("\n", "<br>", $pdfval); // Html形式に変換
	}

	$pdfx=$VPdfx1*1.02;
	$pdfy=$VPdfy1*1.025;
	$cell_w = $VPdfw1; //セル幅、0とすると右端まで
	$cell_h = $VPdfh1; //セルの最小の高さ。高さは必要に応じて自動的に拡張される。
	$pdftxt	= $pdfval;  //"2018/11/12";  //文字列
	$pdfmaxh=true; //	高さの上限

	$pdf->MultiCell($cell_w, $cell_h, $pdftxt, $pdfborder, $pdfalign, $pdffill, $pdfln, $pdfx, $pdfy, $pdfreseth, $pdfstretch, $pdfishtml , $pdfautopadding, $cell_h, 'M', $pdfmaxh);
















$pdfval=$Vsvstypename."\n".$Vsvstimename;  //"スタンダード\n祝日限定\n";
$VPdfx1=50;
$VPdfy1=140;
$VPdfw1=150;
$VPdfh1=50;
$VPdffont5idth="";


	//日付の整形をする
	if (strlen($pdfval) == 8){
		$pdfval = substr($pdfval,0,4)."/".substr($pdfval,4,2)."/".substr($pdfval,6,2);
	}

	//if ($VTablename=='htl_kensin01_sindankekkamonsinjikaku_khn'){
	if ($VPdffontwidth=='pdfishtml_false'){
		//枠に収まるような自動縮小
		$pdfishtml=false;
	}else{

		$pdfishtml=true;
		$pdfval = str_replace(" ", "&nbsp;", $pdfval); // Html形式に変換
		$pdfval = str_replace("\n", "<br>", $pdfval); // Html形式に変換
	}

	$pdfx=$VPdfx1*1.02;
	$pdfy=$VPdfy1*1.025;
	$cell_w = $VPdfw1; //セル幅、0とすると右端まで
	$cell_h = $VPdfh1; //セルの最小の高さ。高さは必要に応じて自動的に拡張される。
	$pdftxt	= $pdfval;  //"2018/11/12";  //文字列
	$pdfmaxh=true; //	高さの上限

	$pdf->MultiCell($cell_w, $cell_h, $pdftxt, $pdfborder, $pdfalign, $pdffill, $pdfln, $pdfx, $pdfy, $pdfreseth, $pdfstretch, $pdfishtml , $pdfautopadding, $cell_h, 'M', $pdfmaxh);














$pdf->SetFont('kozgopromedium', '', 14, '', true);

//$Vreserv_strdatetimeyoku="(翌★14:00";

$pdfval=$Vreserv_strdatetimeyoku; //"14:00";
$VPdfx1=50;
$VPdfy1=115;
$VPdfw1=150;
$VPdfh1=30;
$VPdffontwidth="pdfishtml_false";


	//日付の整形をする
	if (strlen($pdfval) == 8){
		$pdfval = substr($pdfval,0,4)."/".substr($pdfval,4,2)."/".substr($pdfval,6,2);
	}

	//if ($VTablename=='htl_kensin01_sindankekkamonsinjikaku_khn'){
	if ($VPdffontwidth=='pdfishtml_false'){
		//枠に収まるような自動縮小
		$pdfishtml=false;
	}else{

		$pdfishtml=true;
		$pdfval = str_replace(" ", "&nbsp;", $pdfval); // Html形式に変換
		$pdfval = str_replace("\n", "<br>", $pdfval); // Html形式に変換
	}

	$pdfx=$VPdfx1*1.02;
	$pdfy=$VPdfy1*1.025;
	$cell_w = $VPdfw1; //セル幅、0とすると右端まで
	$cell_h = $VPdfh1; //セルの最小の高さ。高さは必要に応じて自動的に拡張される。
	$pdftxt	= $pdfval;  //"2018/11/12";  //文字列
	$pdfmaxh=true; //	高さの上限

	$pdf->MultiCell($cell_w, $cell_h, $pdftxt, $pdfborder, $pdfalign, $pdffill, $pdfln, $pdfx, $pdfy, $pdfreseth, $pdfstretch, $pdfishtml , $pdfautopadding, $cell_h, 'M', $pdfmaxh);


//makoriuhn
ob_end_clean();


//I: ブラウザに出力する(既定)、保存時のファイル名が$nameで指定した名前になる。 
//D: ブラウザで(強制的に)ダウンロードする。
//F: ローカルファイルとして保存する。
//S: PDFドキュメントの内容を文字列として出力する。
//Output()を呼び出すと自動的にClose()が呼び出され編集が終了する。

//$pdf->Output("outpdf/output.pdf", "F");  //ファイル出力
//$pdf->Output($webgodock_pdfname, "I"); //ブラウザ出力

$pdf->Output("/home/homepage/public_html/roumu/twtmp/fax".$Vreserv_khn_id.".pdf", "F");  //ファイル出力


//exit;


?>
