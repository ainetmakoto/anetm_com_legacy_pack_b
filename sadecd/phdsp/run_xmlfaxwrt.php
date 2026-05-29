<?php
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_RESERV_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_RESERV_KHN



mb_language("Japanese");
mb_internal_encoding ("UTF-8");

//$reserv_khn_id=$ck;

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

//$msg="勤怠の予約が入りました。".$roumuname."。予約日は、".$Vreserv_strdatetime."、".$Vreserv_strdatetimeyoku."
//                        ".$Vsvstypename."。
//                        ".$Vsvstimename."。
//                        IDは、1 2 3 4 5 6 7 8 。
//                        以上です。";

$msg="勤怠の予約が入りました。".$roumuname."。予約日は、".$Vreserv_strdatetime."、".$Vreserv_strdatetimeyoku."
                        ".$Vsvstypename."。
                        ".$Vsvstimename."。
                        以上です。";

//$reservorder

$xml_text = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Response>
  <Gather timeout="10" numDigits="1" action="http://hogehoge/twilio/usage_summary.php">
  <Say language="ja-jp">$msg</Say>
  </Gather>
</Response>
XML;
 
$test_xml = new SimpleXMLElement($xml_text);
 
//echo $test_xml->asXML();
echo $test_xml->asXML("twtmp/fax".$Vreserv_khn_id.".xml"); // 出力ファイルのパスを記述


?>

