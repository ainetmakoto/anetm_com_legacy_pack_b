<?PHP
require_once "userlogin.php";

//20171130
//require_once(LB_SQLPATH."/".LB_RDB_Database."/phsql/SQLSPS1011.php");
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS4012.php");
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php");
//20171130
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php");

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //

//パッケージ切り分け20190622
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2010.php");
//パッケージ切り分け20190622

$PistrLOGIN_ID=$auth->getUsername();
//SQL_CHK_SPS1011_LOGIN_IDPASS($PiobjRDB_Database);
$PistrKENSAK = "loginid='$PistrLOGIN_ID'";
$PistrKENSAK .= " and sts='10'";
//SQL_CHK_SPS4012_ALLKENSAK($PiobjRDB_Database);
//SQL_CHK_ROM1012_ALLKENSAK($PiobjRDB_Database);
SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
if ($intRet == 0){
}else{
	$ref = mysql_fetch_array($sth);
       	$OPNAMESEI = $ref['wkopnamesei'];
       	$OPNAMEMEI = $ref['wkopnamemei'];
       	//$OP_KHN_ID = $ref['OP_KHN_ID'];
       	$ROUMUOP_KHN_ID = $ref['roumuop_khn_id'];
       	$CENTER_KHN_ID = $ref['center_khn_id'];
       	//$OFFICE_KHN_ID = $ref['OFFICE_KHN_ID'];
       	$ROUMU_KHN_ID = $ref['roumu_khn_id'];
       	$XNkyymd = $ref['nkyymd'];
       	$XNkytim = $ref['nkytim'];

       	//$CUST_KHN_ID = $ref['wkop_khn_id']; //お客様サービス限定
       	$CUST_KHN_ID = $ref['user_khn_id']; //お客様サービス限定

	//権限
       	$OPROLLDSP = $ref['oprolldsp'];

//社員スタッフは一律照会権限
//$OPROLLDSP=3;

	$_SESSION['ROUMU_KHN_ID'] = $ROUMU_KHN_ID;
	//$_SESSION['OFFICE_KHN_ID'] = $OFFICE_KHN_ID;
	$_SESSION['CENTER_KHN_ID'] = $CENTER_KHN_ID;
	//$_SESSION['OP_KHN_ID'] = $OP_KHN_ID;
	$_SESSION['ROUMUOP_KHN_ID'] = $ROUMUOP_KHN_ID;

	$_SESSION['CUST_KHN_ID'] = $CUST_KHN_ID;  //お客様サービス限定


	$_SESSION['OPROLLDSP'] = $OPROLLDSP;


//権限
	$WKOPROLLSCOK        = $ref['wkoprollscok'];
	$WKOPROLLSCUPD       = $ref['wkoprollscupd'];
	$WKOPROLLKINTAIUPD   = $ref['wkoprollkintaiupd'];
	$WKOPROLLTISOUPD     = $ref['wkoprolltisoupd'];
	$WKOPROLLTEATEUPD    = $ref['wkoprollteateupd'];
	$WKOPROLLJYUGYOUPD   = $ref['wkoprolljyugyoupd'];
	$WKOPROLLOOIRIUPD    = $ref['wkoprollooiriupd'];
	$WKOPROLLKYURYOUPD   = $ref['wkoprollkyuryoupd'];
	$WKOPROLLMAILEUPD    = $ref['wkoprollmaileupd'];
	$WKOPROLLSCSYOKAI    = $ref['wkoprollscsyokai'];
	$WKOPROLLMAILESYOKAI = $ref['wkoprollmailesyokai'];

	$_SESSION['WKOPROLLSCOK']        = $WKOPROLLSCOK       ;
	$_SESSION['WKOPROLLSCUPD']       = $WKOPROLLSCUPD      ;
	$_SESSION['WKOPROLLKINTAIUPD']   = $WKOPROLLKINTAIUPD  ;
	$_SESSION['WKOPROLLTISOUPD']     = $WKOPROLLTISOUPD    ;
	$_SESSION['WKOPROLLTEATEUPD']    = $WKOPROLLTEATEUPD   ;
	$_SESSION['WKOPROLLJYUGYOUPD']   = $WKOPROLLJYUGYOUPD  ;
	$_SESSION['WKOPROLLOOIRIUPD']    = $WKOPROLLOOIRIUPD   ;
	$_SESSION['WKOPROLLKYURYOUPD']   = $WKOPROLLKYURYOUPD  ;
	$_SESSION['WKOPROLLMAILEUPD']    = $WKOPROLLMAILEUPD   ;
	$_SESSION['WKOPROLLSCSYOKAI']    = $WKOPROLLSCSYOKAI   ;
	$_SESSION['WKOPROLLMAILESYOKAI'] = $WKOPROLLMAILESYOKAI;


//権限







	$admin_name = $OPNAMESEI." ".$OPNAMEMEI;


	$Center_khn_ID = $_SESSION['CENTER_KHN_ID'];
	//$Office_khn_ID = $_SESSION['OFFICE_KHN_ID'];
	$roumu_khn_id = $_SESSION['ROUMU_KHN_ID'];
	//$Op_khn_ID = $_SESSION['OP_KHN_ID'];
	$roumuop_khn_id = $_SESSION['ROUMUOP_KHN_ID'];
	$Centerop_khn_ID = $_SESSION['CENTEROP_KHN_ID'];

	$user_khn_id = $_SESSION['CUST_KHN_ID'];



	//20180220 add
	//親の病院画像と名前も取得印字する
	//ここで、病院  のサービス IDをチェックする
	$PistrORDERBY  = "";
	$PistrKENSAK = "sts = '10' ";
	$PistrKENSAK .= "and roumu_khn_id = '".$roumu_khn_id."'";
	SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
	$PistrKENSAK = "";
	$sthtype = $sth;
	if ($intRet == 0){
	//
		$login_roumuname= "該当なし";
		$login_roumuadr="";
		$login_roumutelno="";
		$login_roumuemail="";
		$login_roumupict ="";
		$login_roumuimg01 ="";
		$login_roumuimg02 ="";
		$login_roumuimg03 ="";
		$login_roumuimg04 ="";
		$login_roumuimg05 ="";
		$login_roumuurl1 ="";
		$login_roumuurl2 ="";
		$login_roumufacebook ="";
		$login_roumutwitter ="";
		$login_roumuwechat ="";
		$login_roumuline ="";
	}else{
	//
		$row = mysql_fetch_array($sthtype);
		$login_roumuname=$row['roumuname']; // .'[' . $row[roumuarea] . ']';
		$login_roumuadr='〒' . $row[roumuzip] . ' ' . $row[roumuadr1]  ;
		$login_roumutelno='TEL : ' . $row[roumujtelno] ;
		$login_roumuemail= trim($row[roumuemail]) ;
		$login_roumupict = $row[roumupict];
		$login_roumuimg01 = $row[roumuimg01];
		$login_roumuimg02 = $row[roumuimg02];
		$login_roumuimg03 = $row[roumuimg03];
		$login_roumuimg04 = $row[roumuimg04];
		$login_roumuimg05 = $row[roumuimg05];
		$login_roumuurl1 = $row[roumuurl1];
		$login_roumuurl2 = $row[roumuurl2];
		$login_roumufacebook = $row[roumufacebook];
		$login_roumutwitter = $row[roumutwitter];
		$login_roumuwechat = $row[roumuwechat];
		$login_roumuline = $row[roumuline];

        }


	$_SESSION['LOGIN_ROUMUNAME'] = $login_roumuname;
	$_SESSION['LOGIN_ROUMUADR'] = $login_roumuadr;
	$_SESSION['LOGIN_ROUMUTELNO'] = $login_roumutelno;
	$_SESSION['LOGIN_ROUMUEMAIL'] = $login_roumuemail;
	$_SESSION['LOGIN_ROUMUPICT'] = $login_roumupict;
	$_SESSION['LOGIN_ROUMUIMG01'] = $login_roumuimg01;
	$_SESSION['LOGIN_ROUMUIMG02'] = $login_roumuimg02;
	$_SESSION['LOGIN_ROUMUIMG03'] = $login_roumuimg03;
	$_SESSION['LOGIN_ROUMUIMG04'] = $login_roumuimg04;
	$_SESSION['LOGIN_ROUMUIMG05'] = $login_roumuimg05;


	$_SESSION['LOGIN_ROUMUURL1'] = $login_roumuurl1;
	$_SESSION['LOGIN_ROUMUURL2'] = $login_roumuurl2;
	$_SESSION['LOGIN_ROUMUFACEBOOK'] = $login_roumufacebook;
	$_SESSION['LOGIN_ROUMUTWITTER'] = $login_roumutwitter;
	$_SESSION['LOGIN_ROUMUWECHAT'] = $login_roumuwechat;
	$_SESSION['LOGIN_ROUMULINE'] = $login_roumuline;

	if ($login_roumuemail == "") $login_roumuemail = "設定なし";
	//20180220 add




//パッケージ切り分け
	$PistrKENSAK = "center_khn_id='$Center_khn_ID'";
	$PistrKENSAK .= " and sts='10'";
	//echo "PistrLOGIN_ID=".$PistrLOGIN_ID."<br>\n";
	SQL_CHK_SPS2010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	//echo "intRet=".$intRet."<br>\n";
	       	$CENTERNAME = '';
	       	$CENTERPKGTAIKIN = '0';
	       	$CENTERPKGRMT = '0';

	       	$CENTERPKGTAIKINSTAYMD = '00000000';
	       	$CENTERPKGTAIKINENDYMD = '00000000';
	       	$CENTERPKGRMTSTAYMD    = '00000000';
	       	$CENTERPKGRMTENDYMD    = '00000000';

	}else{
		$ref = mysql_fetch_array($sth);
	       	$CENTERNAME = $ref['centername'];
	       	$CENTERPKGTAIKIN = $ref['centerpkgtaikin'];
	       	$CENTERPKGRMT = $ref['centerpkgrmt'];


	       	$CENTERPKGTAIKINSTAYMD = $ref['centerpkgtaikinstaymd'];
	       	$CENTERPKGTAIKINENDYMD = $ref['centerpkgtaikinendymd'];
	       	$CENTERPKGRMTSTAYMD    = $ref['centerpkgrmtstaymd'];
	       	$CENTERPKGRMTENDYMD    = $ref['centerpkgrmtendymd'];

	}
	$_SESSION['CENTERNAME'] = $CENTERNAME;
	$_SESSION['CENTERPKGTAIKIN'] = $CENTERPKGTAIKIN;
	$_SESSION['CENTERPKGRMT'] = $CENTERPKGRMT;


	$_SESSION['CENTERPKGTAIKINSTAYMD'] = $CENTERPKGTAIKINSTAYMD;
	$_SESSION['CENTERPKGTAIKINENDYMD'] = $CENTERPKGTAIKINENDYMD;
	$_SESSION['CENTERPKGRMTSTAYMD'] = $CENTERPKGRMTSTAYMD;
	$_SESSION['CENTERPKGRMTENDYMD'] = $CENTERPKGRMTENDYMD;

	require(LB_DSPURLPATH."chk_pkg.php");

//パッケージ切り分け

}


if ($_SESSION['LOGINFLG'] == 0){
//未ログイン
	//ログインした直後
	$_SESSION['LOGINFLG']=1;  //0:未ログイン 1:ログインした 2:ログイン継続

	//ログインカウンタや、ログイン日時を記録する
	//他、ログイン直後の１回だけの処理をここで行う


	//ログインを更新します。
	
	//$PistrOP_KHN_ID=$OP_KHN_ID;
	//$PistrCENTER_KHN_ID=$CENTER_KHN_ID;
	//$PistrOFFICE_KHN_ID=$OFFICE_KHN_ID;
	$PistrCENTER_KHN_ID=$CENTER_KHN_ID;
	$PistrROUMUOP_KHN_ID=$ROUMUOP_KHN_ID;
	$PistrROUMU_KHN_ID=$ROUMU_KHN_ID;
	//SQL_UPD_SPS4012_LOGIN($PiobjRDB_Database);
	SQL_UPD_ROM1012_LOGIN($PiobjRDB_Database);

	$Center_khn_ID = $_SESSION['CENTER_KHN_ID'];
	//$Office_khn_ID = $_SESSION['OFFICE_KHN_ID'];
	$roumu_khn_id = $_SESSION['ROUMU_KHN_ID'];
	//$Op_khn_ID = $_SESSION['OP_KHN_ID'];
	$roumuop_khn_id = $_SESSION['ROUMUOP_KHN_ID'];


	$user_khn_id = $_SESSION['CUST_KHN_ID'] ;  //お客様サービス限定

	//20180220 add
	$login_roumuname = $_SESSION['LOGIN_ROUMUNAME'];
	$login_roumuadr = $_SESSION['LOGIN_ROUMUADR'];
	$login_roumutelno = $_SESSION['LOGIN_ROUMUTELNO'];
	$login_roumuemail = $_SESSION['LOGIN_ROUMUEMAIL'];
	$login_roumupict = $_SESSION['LOGIN_ROUMUPICT'];
	$login_roumuimg01 = $_SESSION['LOGIN_ROUMUIMG01'];
	$login_roumuimg02 = $_SESSION['LOGIN_ROUMUIMG02'];
	$login_roumuimg03 = $_SESSION['LOGIN_ROUMUIMG03'];
	$login_roumuimg04 = $_SESSION['LOGIN_ROUMUIMG04'];
	$login_roumuimg05 = $_SESSION['LOGIN_ROUMUIMG05'];

	$login_roumuurl1 = $_SESSION['LOGIN_ROUMUURL1'] ;
	$login_roumuurl2 = $_SESSION['LOGIN_ROUMUURL2']  ;
	$login_roumufacebook = $_SESSION['LOGIN_ROUMUFACEBOOK'] ;
	$login_roumutwitter = $_SESSION['LOGIN_ROUMUTWITTER'] ;
	$login_roumuwechat = $_SESSION['LOGIN_ROUMUWECHAT'] ;
	$login_roumuline = $_SESSION['LOGIN_ROUMULINE'] ;


	$OPROLLDSP=$_SESSION['OPROLLDSP'];


	$WKOPROLLSCOK        = $_SESSION['WKOPROLLSCOK']       ;
	$WKOPROLLSCUPD       = $_SESSION['WKOPROLLSCUPD']      ;
	$WKOPROLLKINTAIUPD   = $_SESSION['WKOPROLLKINTAIUPD']  ;
	$WKOPROLLTISOUPD     = $_SESSION['WKOPROLLTISOUPD']    ;
	$WKOPROLLTEATEUPD    = $_SESSION['WKOPROLLTEATEUPD']   ;
	$WKOPROLLJYUGYOUPD   = $_SESSION['WKOPROLLJYUGYOUPD']  ;
	$WKOPROLLOOIRIUPD    = $_SESSION['WKOPROLLOOIRIUPD']   ;
	$WKOPROLLKYURYOUPD   = $_SESSION['WKOPROLLKYURYOUPD']  ;
	$WKOPROLLMAILEUPD    = $_SESSION['WKOPROLLMAILEUPD']   ;
	$WKOPROLLSCSYOKAI    = $_SESSION['WKOPROLLSCSYOKAI']   ;
	$WKOPROLLMAILESYOKAI = $_SESSION['WKOPROLLMAILESYOKAI'];


	if ($login_roumuemail == "") $login_roumuemail = "設定なし";
	//20180220 add


//パッケージ切り分け
       	$CENTERNAME       = $_SESSION['CENTERNAME'];
       	$CENTERPKGTAIKIN  = $_SESSION['CENTERPKGTAIKIN'];
       	$CENTERPKGRMT     = $_SESSION['CENTERPKGRMT'];

	$CENTERPKGTAIKINSTAYMD = $_SESSION['CENTERPKGTAIKINSTAYMD'];
	$CENTERPKGTAIKINENDYMD = $_SESSION['CENTERPKGTAIKINENDYMD'];
	$CENTERPKGRMTSTAYMD    = $_SESSION['CENTERPKGRMTSTAYMD'];
	$CENTERPKGRMTENDYMD    = $_SESSION['CENTERPKGRMTENDYMD'];

	require(LB_DSPURLPATH."chk_pkg.php");
//パッケージ切り分け

}else if ($_SESSION['LOGINFLG'] == 1){
//ログイン済み
	//ログイン継続中に変更する
	$_SESSION['LOGINFLG']=2;  //0:未ログイン 1:ログインした 2:ログイン継続

	//ログイン継続している場合に、継続している部分の処理を行います。

	$Center_khn_ID = $_SESSION['CENTER_KHN_ID'];
	//$Office_khn_ID = $_SESSION['OFFICE_KHN_ID'];
	//$Op_khn_ID = $_SESSION['OP_KHN_ID'];
	$roumu_khn_id = $_SESSION['ROUMU_KHN_ID'];
	$roumuop_khn_id = $_SESSION['ROUMUOP_KHN_ID'];

	$user_khn_id = $_SESSION['CUST_KHN_ID'] ;  //お客様サービス限定

	//20180220 add
	$login_roumuname = $_SESSION['LOGIN_ROUMUNAME'];
	$login_roumuadr = $_SESSION['LOGIN_ROUMUADR'];
	$login_roumutelno = $_SESSION['LOGIN_ROUMUTELNO'];
	$login_roumuemail = $_SESSION['LOGIN_ROUMUEMAIL'];
	$login_roumupict = $_SESSION['LOGIN_ROUMUPICT'];
	$login_roumuimg01 = $_SESSION['LOGIN_ROUMUIMG01'];
	$login_roumuimg02 = $_SESSION['LOGIN_ROUMUIMG02'];
	$login_roumuimg03 = $_SESSION['LOGIN_ROUMUIMG03'];
	$login_roumuimg04 = $_SESSION['LOGIN_ROUMUIMG04'];
	$login_roumuimg05 = $_SESSION['LOGIN_ROUMUIMG05'];

	$login_roumuurl1 = $_SESSION['LOGIN_ROUMUURL1'] ;
	$login_roumuurl2 = $_SESSION['LOGIN_ROUMUURL2']  ;
	$login_roumufacebook = $_SESSION['LOGIN_ROUMUFACEBOOK'] ;
	$login_roumutwitter = $_SESSION['LOGIN_ROUMUTWITTER'] ;
	$login_roumuwechat = $_SESSION['LOGIN_ROUMUWECHAT'] ;
	$login_roumuline = $_SESSION['LOGIN_ROUMULINE'] ;

	$OPROLLDSP=$_SESSION['OPROLLDSP'];


	$WKOPROLLSCOK        = $_SESSION['WKOPROLLSCOK']       ;
	$WKOPROLLSCUPD       = $_SESSION['WKOPROLLSCUPD']      ;
	$WKOPROLLKINTAIUPD   = $_SESSION['WKOPROLLKINTAIUPD']  ;
	$WKOPROLLTISOUPD     = $_SESSION['WKOPROLLTISOUPD']    ;
	$WKOPROLLTEATEUPD    = $_SESSION['WKOPROLLTEATEUPD']   ;
	$WKOPROLLJYUGYOUPD   = $_SESSION['WKOPROLLJYUGYOUPD']  ;
	$WKOPROLLOOIRIUPD    = $_SESSION['WKOPROLLOOIRIUPD']   ;
	$WKOPROLLKYURYOUPD   = $_SESSION['WKOPROLLKYURYOUPD']  ;
	$WKOPROLLMAILEUPD    = $_SESSION['WKOPROLLMAILEUPD']   ;
	$WKOPROLLSCSYOKAI    = $_SESSION['WKOPROLLSCSYOKAI']   ;
	$WKOPROLLMAILESYOKAI = $_SESSION['WKOPROLLMAILESYOKAI'];

	if ($login_roumuemail == "") $login_roumuemail = "設定なし";
	//20180220 add


//パッケージ切り分け
       	$CENTERNAME       = $_SESSION['CENTERNAME'];
       	$CENTERPKGTAIKIN  = $_SESSION['CENTERPKGTAIKIN'];
       	$CENTERPKGRMT     = $_SESSION['CENTERPKGRMT'];

	$CENTERPKGTAIKINSTAYMD = $_SESSION['CENTERPKGTAIKINSTAYMD'];
	$CENTERPKGTAIKINENDYMD = $_SESSION['CENTERPKGTAIKINENDYMD'];
	$CENTERPKGRMTSTAYMD    = $_SESSION['CENTERPKGRMTSTAYMD'];
	$CENTERPKGRMTENDYMD    = $_SESSION['CENTERPKGRMTENDYMD'];

	require(LB_DSPURLPATH."chk_pkg.php");
//パッケージ切り分け

}
?>