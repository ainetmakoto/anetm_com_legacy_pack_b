<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  center_khn_id desc";
	$PistrORDERBY .= " ,oproll_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and center_khn_id = '$Center_khn_ID' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_SPS4010_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>アクセスレベル名</th>\n";
//		$htmlbody .= "                                            <th>数量</th>\n";
//		$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Voproll_khn_id = $ref['oproll_khn_id'];

                        //$Voprollsuryo   = $ref['oprollsuryo'];
                        $Voprolllv    = $ref['oprolllv'];

                        $Voproll_sts    = $ref['sts'];
                        $Voproll_nkyymd = $ref['nkyymd'];
                        $Voproll_nkytim = $ref['nkytim'];
                        $Voproll_trkymd = $ref['trkymd'];
                        $Voproll_trktim = $ref['trktim'];

                        $Voproll_nkydatetime = $Voproll_nkyymd.$Voproll_nkytim;
                        $Voproll_trkdatetime = $Voproll_trkymd.$Voproll_trktim;


			if (strlen($Voproll_nkydatetime)>=14){
				$Voproll_nkydatetime_y = substr($Voproll_nkydatetime,0,4);
				$Voproll_nkydatetime_m = substr($Voproll_nkydatetime,4,2);
				$Voproll_nkydatetime_d = substr($Voproll_nkydatetime,6,2);
				$Voproll_nkydatetime_hh = substr($Voproll_nkydatetime,8,2);
				$Voproll_nkydatetime_mm = substr($Voproll_nkydatetime,11,2);
				$Voproll_nkydatetime_ss = substr($Voproll_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Voproll_nkydatetime = $Voproll_nkydatetime_y."/".$Voproll_nkydatetime_m."/".$Voproll_nkydatetime_d." ".$Voproll_nkydatetime_hh.":".$Voproll_nkydatetime_mm;
			}else{
				$Voproll_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Voproll_trkdatetime)>=14){
				$Voproll_trkdatetime_y = substr($Voproll_trkdatetime,0,4);
				$Voproll_trkdatetime_m = substr($Voproll_trkdatetime,4,2);
				$Voproll_trkdatetime_d = substr($Voproll_trkdatetime,6,2);
				$Voproll_trkdatetime_hh = substr($Voproll_trkdatetime,8,2);
				$Voproll_trkdatetime_mm = substr($Voproll_trkdatetime,11,2);
				$Voproll_trkdatetime_ss = substr($Voproll_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Voproll_trkdatetime = $Voproll_trkdatetime_y."/".$Voproll_trkdatetime_m."/".$Voproll_trkdatetime_d." ".$Voproll_trkdatetime_hh.":".$Voproll_trkdatetime_mm;
			}else{
				$Voproll_trkdatetime = "0000/00/00 00:00";
			}

			$Toprolllv=COV_TAGSTR($Voprolllv);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_centeroprollreg','$Voproll_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Toprolllv\n";
			$htmlbody .= "						</td>\n";

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Voprollsuryo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Voproll_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Voproll_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Voproll_trkdatetime\n";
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

