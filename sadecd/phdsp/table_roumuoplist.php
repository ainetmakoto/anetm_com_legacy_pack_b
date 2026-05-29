<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_ROUMUOP_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_ROUMUOP_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,roumuop_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM1012_ALLKENSAK($PiobjRDB_Database);
//echo "SQL_CHK_ROM1010_ALLKENSAK";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{

		$htmlbody .= "                            <div class=\"table-responsive\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		$htmlbody .= "                                            <th></th>\n";
		$htmlbody .= "                                            <th>姓</th>\n";
		$htmlbody .= "                                            <th>名</th>\n";
		$htmlbody .= "                                            <th>ログイン</th>\n";
//		$htmlbody .= "                                            <th>パスワード</th>\n";

		$htmlbody .= "                                            <th>ログイン数</th>\n";
		$htmlbody .= "                                            <th>最終ログイン日時</th>\n";

		$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vroumuop_khn_id = $ref['roumuop_khn_id'];

		       	$Vopnamesei = $ref['opnamesei'];
		       	$Vopnamemei = $ref['opnamemei'];
		       	$Vopnameseikana = $ref['opnameseikana'];
		       	$Vopnamemeikana = $ref['opnamemeikana'];
		       	$Vopjtelno = $ref['opjtelno'];
		       	$Vophtelno = $ref['ophtelno'];
		       	$Vopemail = $ref['opemail'];
		       	$Vopzip = $ref['opzip'];
		       	$Vopadr1 = $ref['opadr1'];
		       	$Vopadr2 = $ref['opadr2'];
		       	$Vopadr3 = $ref['opadr3'];
		       	$Vloginid = $ref['loginid'];
		       	$Vpass = $ref['pass'];

                        $Vroumuop_sts    = $ref['sts'];
                        $Vroumuop_nkyymd = $ref['nkyymd'];
                        $Vroumuop_nkytim = $ref['nkytim'];
                        $Vroumuop_trkymd = $ref['trkymd'];
                        $Vroumuop_trktim = $ref['trktim'];


		       	$Vlogincnt = $ref['logincnt'];
		       	$Vloginymd = $ref['loginymd'];
		       	$Vlogintim = $ref['logintim'];

			$Vloginymdtime = $Vloginymd.$Vlogintim;

                        $Vroumuop_nkydatetime = $Vroumuop_nkyymd.$Vroumuop_nkytim;
                        $Vroumuop_trkdatetime = $Vroumuop_trkymd.$Vroumuop_trktim;


			if (strlen($Vroumuop_nkydatetime)>=14){
				$Vroumuop_nkydatetime_y = substr($Vroumuop_nkydatetime,0,4);
				$Vroumuop_nkydatetime_m = substr($Vroumuop_nkydatetime,4,2);
				$Vroumuop_nkydatetime_d = substr($Vroumuop_nkydatetime,6,2);
				$Vroumuop_nkydatetime_hh = substr($Vroumuop_nkydatetime,8,2);
				$Vroumuop_nkydatetime_mm = substr($Vroumuop_nkydatetime,11,2);
				$Vroumuop_nkydatetime_ss = substr($Vroumuop_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vroumuop_nkydatetime = $Vroumuop_nkydatetime_y."/".$Vroumuop_nkydatetime_m."/".$Vroumuop_nkydatetime_d." ".$Vroumuop_nkydatetime_hh.":".$Vroumuop_nkydatetime_mm;
			}else{
				$Vroumuop_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vroumuop_trkdatetime)>=14){
				$Vroumuop_trkdatetime_y = substr($Vroumuop_trkdatetime,0,4);
				$Vroumuop_trkdatetime_m = substr($Vroumuop_trkdatetime,4,2);
				$Vroumuop_trkdatetime_d = substr($Vroumuop_trkdatetime,6,2);
				$Vroumuop_trkdatetime_hh = substr($Vroumuop_trkdatetime,8,2);
				$Vroumuop_trkdatetime_mm = substr($Vroumuop_trkdatetime,11,2);
				$Vroumuop_trkdatetime_ss = substr($Vroumuop_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vroumuop_trkdatetime = $Vroumuop_trkdatetime_y."/".$Vroumuop_trkdatetime_m."/".$Vroumuop_trkdatetime_d." ".$Vroumuop_trkdatetime_hh.":".$Vroumuop_trkdatetime_mm;
			}else{
				$Vroumuop_trkdatetime = "0000/00/00 00:00";
			}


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

			$Topnamesei=COV_TAGSTR($Vopnamesei);
			$Topnamemei=COV_TAGSTR($Vopnamemei);


if(substr($Vloginid,0,2)=="//"){
}else{
			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumuopreg','$Vroumuop_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Topnamesei\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Topnamemei\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vloginid\n";
			$htmlbody .= "						</td>\n";

//			$htmlbody .= "                                            <td class=\"center\">\n";
//			$htmlbody .= "						$Vpass\n";
//			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vlogincnt\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vloginymdtime\n";
			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vroumuop_sts\n";
			$htmlbody .= "						</td>\n";
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vroumuop_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vroumuop_trkdatetime\n";
			$htmlbody .= "						</td>\n";
*/

			$htmlbody .= "                                        </tr>\n";
}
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


$htmlbody = "<br>\n";
/*
$htmlbody .= "本予・・・・本日の予約数<br>\n";
$htmlbody .= "本設室・・・本日の全室数（空き室＋予約数）<br>\n";
$htmlbody .= "明予・・・・明日の予約数<br>\n";
$htmlbody .= "明設室・・・明日の全室数全室数（空き室＋予約数）<br>\n";
$htmlbody .= "２予・・・・２ヶ月の予約数<br>\n";
$htmlbody .= "２設室・・・２ヶ月の全室数（空き室＋予約数）<br>\n";
$htmlbody .= "<br>\n";
$htmlbody .= "昨実・・・・昨日の予約数<br>\n";

echo $htmlbody;
*/

?>

