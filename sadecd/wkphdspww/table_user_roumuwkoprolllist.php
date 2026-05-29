<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,wkoproll_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM4010_ALLKENSAK($PiobjRDB_Database);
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
                        $Vwkoproll_khn_id = $ref['wkoproll_khn_id'];

                        //$Vwkoprollsuryo   = $ref['wkoprollsuryo'];
                        $Vwkoprolllv    = $ref['wkoprolllv'];

                        $Vwkoproll_sts    = $ref['sts'];
                        $Vwkoproll_nkyymd = $ref['nkyymd'];
                        $Vwkoproll_nkytim = $ref['nkytim'];
                        $Vwkoproll_trkymd = $ref['trkymd'];
                        $Vwkoproll_trktim = $ref['trktim'];

                        $Vwkoproll_nkydatetime = $Vwkoproll_nkyymd.$Vwkoproll_nkytim;
                        $Vwkoproll_trkdatetime = $Vwkoproll_trkymd.$Vwkoproll_trktim;


			if (strlen($Vwkoproll_nkydatetime)>=14){
				$Vwkoproll_nkydatetime_y = substr($Vwkoproll_nkydatetime,0,4);
				$Vwkoproll_nkydatetime_m = substr($Vwkoproll_nkydatetime,4,2);
				$Vwkoproll_nkydatetime_d = substr($Vwkoproll_nkydatetime,6,2);
				$Vwkoproll_nkydatetime_hh = substr($Vwkoproll_nkydatetime,8,2);
				$Vwkoproll_nkydatetime_mm = substr($Vwkoproll_nkydatetime,11,2);
				$Vwkoproll_nkydatetime_ss = substr($Vwkoproll_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vwkoproll_nkydatetime = $Vwkoproll_nkydatetime_y."/".$Vwkoproll_nkydatetime_m."/".$Vwkoproll_nkydatetime_d." ".$Vwkoproll_nkydatetime_hh.":".$Vwkoproll_nkydatetime_mm;
			}else{
				$Vwkoproll_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vwkoproll_trkdatetime)>=14){
				$Vwkoproll_trkdatetime_y = substr($Vwkoproll_trkdatetime,0,4);
				$Vwkoproll_trkdatetime_m = substr($Vwkoproll_trkdatetime,4,2);
				$Vwkoproll_trkdatetime_d = substr($Vwkoproll_trkdatetime,6,2);
				$Vwkoproll_trkdatetime_hh = substr($Vwkoproll_trkdatetime,8,2);
				$Vwkoproll_trkdatetime_mm = substr($Vwkoproll_trkdatetime,11,2);
				$Vwkoproll_trkdatetime_ss = substr($Vwkoproll_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vwkoproll_trkdatetime = $Vwkoproll_trkdatetime_y."/".$Vwkoproll_trkdatetime_m."/".$Vwkoproll_trkdatetime_d." ".$Vwkoproll_trkdatetime_hh.":".$Vwkoproll_trkdatetime_mm;
			}else{
				$Vwkoproll_trkdatetime = "0000/00/00 00:00";
			}

			$Twkoprolllv=COV_TAGSTR($Vwkoprolllv);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumuwkoprollreg','$Vwkoproll_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Twkoprolllv\n";
			$htmlbody .= "						</td>\n";

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vwkoprollsuryo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vwkoproll_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vwkoproll_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vwkoproll_trkdatetime\n";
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

