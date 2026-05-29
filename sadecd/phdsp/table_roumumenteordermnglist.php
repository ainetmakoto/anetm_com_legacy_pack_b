<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,menteorder_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_RMT4010_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>ルームチェック名</th>\n";
		$htmlbody .= "                                            <th>ルームチェック金額</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vmenteordermng_khn_id = $ref['menteordermng_khn_id'];

                        $Vmenteordermngkin   = $ref['menteordermngkin'];
                        $Vmenteordermngkinmemo    = $ref['menteordermngkinmemo'];

                        $Vmenteordermng_sts    = $ref['sts'];
                        $Vmenteordermng_nkyymd = $ref['nkyymd'];
                        $Vmenteordermng_nkytim = $ref['nkytim'];
                        $Vmenteordermng_trkymd = $ref['trkymd'];
                        $Vmenteordermng_trktim = $ref['trktim'];

                        $Vmenteordermng_nkydatetime = $Vmenteordermng_nkyymd.$Vmenteordermng_nkytim;
                        $Vmenteordermng_trkdatetime = $Vmenteordermng_trkymd.$Vmenteordermng_trktim;


			if (strlen($Vmenteordermng_nkydatetime)>=14){
				$Vmenteordermng_nkydatetime_y = substr($Vmenteordermng_nkydatetime,0,4);
				$Vmenteordermng_nkydatetime_m = substr($Vmenteordermng_nkydatetime,4,2);
				$Vmenteordermng_nkydatetime_d = substr($Vmenteordermng_nkydatetime,6,2);
				$Vmenteordermng_nkydatetime_hh = substr($Vmenteordermng_nkydatetime,8,2);
				$Vmenteordermng_nkydatetime_mm = substr($Vmenteordermng_nkydatetime,11,2);
				$Vmenteordermng_nkydatetime_ss = substr($Vmenteordermng_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmenteordermng_nkydatetime = $Vmenteordermng_nkydatetime_y."/".$Vmenteordermng_nkydatetime_m."/".$Vmenteordermng_nkydatetime_d." ".$Vmenteordermng_nkydatetime_hh.":".$Vmenteordermng_nkydatetime_mm;
			}else{
				$Vmenteordermng_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmenteordermng_trkdatetime)>=14){
				$Vmenteordermng_trkdatetime_y = substr($Vmenteordermng_trkdatetime,0,4);
				$Vmenteordermng_trkdatetime_m = substr($Vmenteordermng_trkdatetime,4,2);
				$Vmenteordermng_trkdatetime_d = substr($Vmenteordermng_trkdatetime,6,2);
				$Vmenteordermng_trkdatetime_hh = substr($Vmenteordermng_trkdatetime,8,2);
				$Vmenteordermng_trkdatetime_mm = substr($Vmenteordermng_trkdatetime,11,2);
				$Vmenteordermng_trkdatetime_ss = substr($Vmenteordermng_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmenteordermng_trkdatetime = $Vmenteordermng_trkdatetime_y."/".$Vmenteordermng_trkdatetime_m."/".$Vmenteordermng_trkdatetime_d." ".$Vmenteordermng_trkdatetime_hh.":".$Vmenteordermng_trkdatetime_mm;
			}else{
				$Vmenteordermng_trkdatetime = "0000/00/00 00:00";
			}

			$Tmenteordermngkinmemo=COV_TAGSTR($Vmenteordermngkinmemo);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumumenteordermngreg','$Vmenteordermng_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tmenteordermngkinmemo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmenteordermngkin\n";
/*
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmenteordermng_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmenteordermng_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmenteordermng_trkdatetime\n";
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

