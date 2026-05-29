<?PHP

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2010.php");
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2011.php");

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS4011.php"); //事業所
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS5011.php"); //ヘルパー
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS3011.php"); //顧客数
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS8010.php"); //端末数
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS6010.php"); //スケジュール数

$htmlbody = '';

	$PistrKENSAK = "center_khn_id='$Center_khn_ID'";
	$PistrKENSAK .= " and sts='10'";
	$PistrKENSAK .= " and loginid not like '//%'";
	$PistrORDERBY = " centerop_khn_id desc";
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

       			$Vcenterop_khn_id = $ref['centerop_khn_id'];
		       	$Vopnamesei = $ref['opnamesei'];
		       	$Vopnamemei = $ref['opnamemei'];
		       	$Vopnameseikana = $ref['opnameseikana'];
		       	$Vopnamemeikana = $ref['opnamemeikana'];
		       	//$opop_khn_id = $ref['opop_khn_id'];
		       	$Vop_khn_id = $ref['op_khn_id'];
		       	$Vopjtelno = $ref['opjtelno'];
		       	$Vophtelno = $ref['ophtelno'];
		       	$Vopzip = $ref['opzip'];
		       	$Vopadr1 = $ref['opadr1'];
		       	$Vopadr2 = $ref['opadr2'];
		       	$Vopadr3 = $ref['opadr3'];
		       	$Vopemail = $ref['opemail'];


		       	$Vlogincnt = $ref['logincnt'];
		       	$Vloginymd = $ref['loginymd'];
		       	$Vlogintim = $ref['logintim'];

			$Vloginymdtime = $Vloginymd.$Vlogintim;

			//デフォルトID
			$VloginID = $ref['loginid'];
			$Vpass = $ref['pass'];



			$Topnamesei=COV_TAGSTR($Vopnamesei);
			$Topnamemei=COV_TAGSTR($Vopnamemei);
			$Topname=COV_TAGSTR($Vopnamesei." ".$Vopnamemei);
			$Topnameseikana=COV_TAGSTR($Vopnameseikana);
			$Topnamemeikana=COV_TAGSTR($Vopnamemeikana);
			$Topnamekana=COV_TAGSTR($Vopnameseikana." ".$Vopnamemeikana);

			$Topjtelno=COV_TAGSTR($Vopjtelno);
			$Tophtelno=COV_TAGSTR($Vophtelno);

			$Vadr = "〒".$Vopzip." ".$Vopadr1.$Vopadr2.$Vopadr3;
			$Topadr=COV_TAGSTR($Vadr);


			if (strlen($Vloginymdtime)>=14){
				$Vloginymdtime_y =  substr($Vloginymdtime,0,4);
				$Vloginymdtime_m =  substr($Vloginymdtime,4,2);
				$Vloginymdtime_d =  substr($Vloginymdtime,6,2);
				$Vloginymdtime_hh = substr($Vloginymdtime,8,2);
				$Vloginymdtime_mm = substr($Vloginymdtime,11,2);
				$Vloginymdtime_ss = substr($Vloginymdtime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vloginymdtime = $Vloginymdtime_y."/".$Vloginymdtime_m."/".$Vloginymdtime_d." ".$Vloginymdtime_hh.":".$Vloginymdtime_mm;
			}else{
				$Vloginymdtime = "0000/00/00 00:00";
			}



			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_centercenteropreg','$Vcenterop_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Topname\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Vloginid\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vlogincnt\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vloginymdtime\n";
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

