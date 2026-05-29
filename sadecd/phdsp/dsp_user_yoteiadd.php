<?php

require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_USER_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN


// 予定があるか調べます
	//ここで、勤怠 IDをチェックする
	$PistrROUMU_KHN_ID=$Roumu_khn_ID;
	SQL_CHK_ROM1010_ROUMU_KHN_ID($PiobjRDB_Database);
	$sthu = $sth;
	if ($intRet == 0){
	//新規追加する
	}else{
	//取得します
		$ref = mysql_fetch_array($sthu);
        	$Roumuname = $ref['ROUMUNAME'];
        	$Roumusts = $ref['STS'];
        	$Roumunkyymd = $ref['NKYYMD'];
        	$Roumunkytim = $ref['NKYTIM'];
	}

	//ここで、勤怠  のサービス IDをチェックする
	$PistrSVSTIME_KHN_ID=$Svstime_khn_ID;
	SQL_CHK_ROM1030_SVSTIME_KHN_ID($PiobjRDB_Database);
	$sthu = $sth;
	if ($intRet == 0){
	//新規追加する
	}else{
	//取得します
		$ref = mysql_fetch_array($sthu);
        	$Svstimename = $ref['SVSTIMENAME'];
        	$Svstimeprice = $ref['SVSTIMEPRICE'];
        	$Svstimesel = $ref['SVSTIMESEL'];
        	$Svstimemin = $ref['SVSTIMEMIN'];
        	$Svstimeendtime = $ref['SVSTIMEENDTIME'];
        	$Svstimests = $ref['STS'];
        	$Svstimenkyymd = $ref['NKYYMD'];
        	$Svstimenkytim = $ref['NKYTIM'];
	}

	//ここで、勤怠  のサービス IDをチェックする
	$PistrSVSTYPE_KHN_ID=$Svstype_khn_ID;
	SQL_CHK_ROM1040_SVSTYPE_KHN_ID($PiobjRDB_Database);
	$sthu = $sth;
	if ($intRet == 0){
	//新規追加する
	}else{
	//取得します
		$ref = mysql_fetch_array($sthu);
        	$Svstypename = $ref['SVSTYPENAME'];
        	$Svstypesuryo = $ref['SVSTYPESURYO'];
        	$Svstype_Roumu_khn_ID = $ref['ROUMU_KHN_ID'];
        	$Svstypests = $ref['STS'];
        	$Svstypenkyymd = $ref['NKYYMD'];
        	$Svstypenkytim = $ref['NKYTIM'];
	}


	//ここでこの条件にマッチする予定をこのお客様がすでにとられているかを確認する
	$PistrALLKENSAK  = '';
	$PistrALLKENSAK .= "USER_KHN_ID";


	//ここでこの条件にマッチする予定にあきがあるかを確認する 

	//まだ空きがあれば、予定に追加します 

	//予定に空きがなければ、ユーザーもその旨を伝えます 


/*
	//ここで、勤怠  のサービス IDをチェックする
	$PistrRESERV_KHN_ID=$Reserv_khn_ID;
	SQL_CHK_ROM1020_RESERV_KHN_ID($PiobjRDB_Database);
	$sthu = $sth;
	if ($intRet == 0){
	//新規追加する
	}else{
	//取得します
		$ref = mysql_fetch_array($sthu);
        	$Reservorder = $ref['RESERVORDER'];
        	$Reservcmnt = $ref['RESERVCMNT'];
        	$Reserv_User_khn_ID = $ref['USER_KHN_ID'];
        	$Reserv_Svstime_khn_ID = $ref['SVSTIME_KHN_ID'];
        	$Reserv_Svstype_khn_ID = $ref['SVSTYPE_KHN_ID'];
        	$Reservsts = $ref['STS'];
        	$Reservlat = $ref['RESERVLAT'];
        	$Reservlon = $ref['RESERVLON'];
        	$Reservacc = $ref['RESERVACC'];
        	$Reservstrymd = $ref['STRYMD'];
        	$Reservstrtim = $ref['STRTIM'];
        	$Reservendymd = $ref['ENDYMD'];
        	$Reservendtim = $ref['ENDTIM'];
	}
*/

//メールアドレスがない場合は、新規に追加へ誘導します 


//ユーザーIDを記憶取得します
//セッションに記憶します



?>