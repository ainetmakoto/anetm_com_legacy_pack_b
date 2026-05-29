<?PHP

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2010.php");
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2011.php");

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS4011.php"); //事業所
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS5011.php"); //ヘルパー
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS3011.php"); //顧客数
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS8010.php"); //端末数
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS6010.php"); //スケジュール数

$htmlbody = '';

	$PistrKENSAK = "CENTER_KHN_ID='$Center_khn_ID'";
	$PistrKENSAK .= " and STS='10'";
//	$PistrKENSAK .= " and CENTEROP_KHN_ID='$Centerop_khn_ID'";
	$PistrKENSAK .= " and LOGINID not like '//%'";
	$PistrORDERBY = " CENTEROP_KHN_ID desc";
	SQL_CHK_SPS2011_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{

		$htmlbody .= "                            <div class=\"table-responsive\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		$htmlbody .= "                                            <th></th>\n";
		$htmlbody .= "                                            <th>オペレータ名</th>\n";
		$htmlbody .= "                                            <th>ログインＩＤ</th>\n";
		$htmlbody .= "                                            <th>ログイン数</th>\n";
		$htmlbody .= "                                            <th>最終ログイン日時</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$VCenterop_khn_ID = $ref['centerop_khn_id'];
		       	$VOpnamesei = $ref['opnamesei'];
		       	$VOpnamemei = $ref['opnamemei'];
		       	$VOpnameseikana = $ref['opnameseikana'];
		       	$VOpnamemeikana = $ref['opnamemeikana'];
		       	//$Opop_khn_ID = $ref['OPOP_KHN_ID'];
		       	$VOp_khn_ID = $ref['op_khn_id'];
		       	$VOpjtelno = $ref['opjtelno'];
		       	$VOphtelno = $ref['ophtelno'];
		       	$VOpzip = $ref['opzip'];
		       	$VOpadr1 = $ref['opadr1'];
		       	$VOpadr2 = $ref['opadr2'];
		       	$VOpadr3 = $ref['opadr3'];
		       	$VOpemail = $ref['opemail'];


		       	$VLogincnt = $ref['logincnt'];
		       	$VLoginymd = $ref['loginymd'];
		       	$VLogintim = $ref['logintim'];

			$VLoginymdtime = $VLoginymd.$VLogintim;

			//デフォルトID
			$VLoginID = $ref['loginid'];
			$VPass = $ref['pass'];



			$TOpnamesei=COV_TAGSTR($VOpnamesei);
			$TOpnamemei=COV_TAGSTR($VOpnamemei);
			$TOpname=COV_TAGSTR($VOpnamesei." ".$VOpnamemei);
			$TOpnameseikana=COV_TAGSTR($VOpnameseikana);
			$TOpnamemeikana=COV_TAGSTR($VOpnamemeikana);
			$TOpnamekana=COV_TAGSTR($VOpnameseikana." ".$VOpnamemeikana);

			$TOpjtelno=COV_TAGSTR($VOpjtelno);
			$TOphtelno=COV_TAGSTR($VOphtelno);

			$VAdr = "〒".$VOpzip." ".$VOpadr1.$VOpadr2.$VOpadr3;
			$TOpadr=COV_TAGSTR($VAdr);


			if (strlen($VLoginymdtime)>=14){
				$VLoginymdtime_y = substr($VLoginymdtime,0,4);
				$VLoginymdtime_m = substr($VLoginymdtime,4,2);
				$VLoginymdtime_d = substr($VLoginymdtime,6,2);
				$VLoginymdtime_hh = substr($VLoginymdtime,8,2);
				$VLoginymdtime_mm = substr($VLoginymdtime,11,2);
				$VLoginymdtime_ss = substr($VLoginymdtime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$VLoginymdtime = $VLoginymdtime_y."/".$VLoginymdtime_m."/".$VLoginymdtime_d." ".$VLoginymdtime_hh.":".$VLoginymdtime_mm;
			}else{
				$VLoginymdtime = "0000/00/00 00:00";
			}



			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_centercenteropreg','$VCenterop_khn_ID') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$TOpname\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$VLoginID\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VLogincnt\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VLoginymdtime\n";
			$htmlbody .= "						</td>\n";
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

