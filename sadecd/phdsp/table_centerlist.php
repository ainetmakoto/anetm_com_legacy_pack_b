<?PHP

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2010.php");
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2011.php");

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS4011.php"); //事業所
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS5011.php"); //ヘルパー
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS3011.php"); //顧客数
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS8010.php"); //端末数
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS6010.php"); //スケジュール数

$htmlbody = '';

	//$PistrKENSAK = "CENTER_KHN_ID='$Center_khn_ID'";
	$PistrKENSAK = " sts='10'";
	$PistrORDERBY = " center_khn_id desc";
	SQL_CHK_SPS2010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{

		$htmlbody .= "                            <div class=\"table-responsive\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		$htmlbody .= "                                            <th></th>\n";
		$htmlbody .= "                                            <th>本部名</th>\n";
		//$htmlbody .= "                                            <th>事業所数</th>\n";
		//$htmlbody .= "                                            <th>ヘルパー数</th>\n";
		//$htmlbody .= "                                            <th>顧客数</th>\n";
		//$htmlbody .= "                                            <th>端末数</th>\n";
		//$htmlbody .= "                                            <th>予定数</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vcenter_khn_id = $ref['center_khn_id'];
		       	$Vcentername = $ref['centername'];
		       	$Vcenternamekana = $ref['centernamekana'];
		       	//$centerop_khn_ID = $ref['centerop_khn_id'];
		       	$Vcenter_khn_id = $ref['center_khn_id'];
		       	$Vcenterjtelno = $ref['centerjtelno'];
		       	$Vcenterhtelno = $ref['centerhtelno'];
		       	$Vcenterzip = $ref['centerzip'];
		       	$Vcenteradr1 = $ref['centeradr1'];
		       	$Vcenteradr2 = $ref['centeradr2'];
		       	$Vcenteradr3 = $ref['centeradr3'];
		       	$Vcenteremail = $ref['centeremail'];

			//デフォルトID
			$VloginID = "//".$Vcenter_khn_id;
			$Vpass = "//".$Vcenter_khn_id;


			$Tcentername=COV_TAGSTR($Vcentername);
			$Tcenternamekana=COV_TAGSTR($Vcenternamekana);

/*

			//4011.php"); //事業所
			$V4011Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "CENTER_KHN_ID='$VCenter_khn_ID'";
			$PistrKENSAK .= " and STS ='10'";
			SQL_CHK_SPS4011_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V4011Cnt = $ref['C1'];
			}
			//5011.php"); //ヘルパー
			$V5011Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "CENTER_KHN_ID='$VCenter_khn_ID'";
			$PistrKENSAK .= " and STS ='10'";
			SQL_CHK_SPS5011_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V5011Cnt = $ref['C1'];
			}
			//3011.php"); //顧客数
			$V3011Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "CENTER_KHN_ID='$VCenter_khn_ID'";
			$PistrKENSAK .= " and STS ='10'";
			SQL_CHK_SPS3011_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V3011Cnt = $ref['C1'];
			}
			//8010.php"); //端末数
			$V8010Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "CENTER_KHN_ID='$VCenter_khn_ID'";
			$PistrKENSAK .= " and STS ='10'";
			SQL_CHK_SPS8010_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V8010Cnt = $ref['C1'];
			}
			////6010.php"); //スケジュール数
			$V6010Cnt=0;
			$PistrSELECT = " COUNT(*) AS C1";
			$PistrKENSAK = "CENTER_KHN_ID='$VCenter_khn_ID'";
			$PistrKENSAK .= " and STS ='10'";
			SQL_CHK_SPS6010_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 1){
				$ref = mysql_fetch_array($sth);
	       			$V6010Cnt = $ref['C1'];
			}
*/


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-primary btn-xs\" onClick=doItLogin('mmCenterLogin.php','dsp_centerroumulist','$VloginID','$Vpass') ><i class=\"fa fa-sign-in fa-lg\"></i>ログイン</button>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-xs\" onClick=doIt('dsp_centerreg','$Vcenter_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-info btn-xs\" onClick=doItCenter('dsp_centercenteroplist','','$Vcenter_khn_id') ><i class=\"fa fa-users fa-lg\"></i>オペレータ一覧</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                          <td>$Tcentername\n";
			$htmlbody .= "						</td>\n";
/*
			$htmlbody .= "                                          <td>$V4011Cnt\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                          <td class=\"center\">\n";
			$htmlbody .= "						$V5011Cnt\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                          <td class=\"center\">\n";
			$htmlbody .= "						$V3011Cnt\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                          <td class=\"center\">\n";
			$htmlbody .= "						$V8010Cnt\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                          <td class=\"center\">\n";
			$htmlbody .= "						$V6010Cnt\n";
			$htmlbody .= "						</td>\n";
*/

			$htmlbody .= "                                        </tr>\n";
			$htmlbody .= "\n";
			$htmlbody .= "\n";
			$htmlbody .= "\n";


		}

		$htmlbody .= "                                    </tbody>\n";
		$htmlbody .= "                                </table>\n";
		$htmlbody .= "\n";
		$htmlbody .= "                        </div>\n";

	}

echo $htmlbody;

?>

