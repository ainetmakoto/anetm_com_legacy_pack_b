<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,syuttaikin_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>タイプ名</th>\n";
		$htmlbody .= "                                            <th>数量</th>\n";
		$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vsyuttaikin_khn_id = $ref['syuttaikin_khn_id'];

                        $Vsyuttaikinsuryo   = $ref['syuttaikinsuryo'];
                        $Vsyuttaikinname    = $ref['syuttaikinname'];

                        $Vsyuttaikin_sts    = $ref['sts'];
                        $Vsyuttaikin_nkyymd = $ref['nkyymd'];
                        $Vsyuttaikin_nkytim = $ref['nkytim'];
                        $Vsyuttaikin_trkymd = $ref['trkymd'];
                        $Vsyuttaikin_trktim = $ref['trktim'];

                        $Vsyuttaikin_nkydatetime = $Vsyuttaikin_nkyymd.$Vsyuttaikin_nkytim;
                        $Vsyuttaikin_trkdatetime = $Vsyuttaikin_trkymd.$Vsyuttaikin_trktim;


			if (strlen($Vsyuttaikin_nkydatetime)>=14){
				$Vsyuttaikin_nkydatetime_y = substr($Vsyuttaikin_nkydatetime,0,4);
				$Vsyuttaikin_nkydatetime_m = substr($Vsyuttaikin_nkydatetime,4,2);
				$Vsyuttaikin_nkydatetime_d = substr($Vsyuttaikin_nkydatetime,6,2);
				$Vsyuttaikin_nkydatetime_hh = substr($Vsyuttaikin_nkydatetime,8,2);
				$Vsyuttaikin_nkydatetime_mm = substr($Vsyuttaikin_nkydatetime,11,2);
				$Vsyuttaikin_nkydatetime_ss = substr($Vsyuttaikin_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vsyuttaikin_nkydatetime = $Vsyuttaikin_nkydatetime_y."/".$Vsyuttaikin_nkydatetime_m."/".$Vsyuttaikin_nkydatetime_d." ".$Vsyuttaikin_nkydatetime_hh.":".$Vsyuttaikin_nkydatetime_mm;
			}else{
				$Vsyuttaikin_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vsyuttaikin_trkdatetime)>=14){
				$Vsyuttaikin_trkdatetime_y = substr($Vsyuttaikin_trkdatetime,0,4);
				$Vsyuttaikin_trkdatetime_m = substr($Vsyuttaikin_trkdatetime,4,2);
				$Vsyuttaikin_trkdatetime_d = substr($Vsyuttaikin_trkdatetime,6,2);
				$Vsyuttaikin_trkdatetime_hh = substr($Vsyuttaikin_trkdatetime,8,2);
				$Vsyuttaikin_trkdatetime_mm = substr($Vsyuttaikin_trkdatetime,11,2);
				$Vsyuttaikin_trkdatetime_ss = substr($Vsyuttaikin_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vsyuttaikin_trkdatetime = $Vsyuttaikin_trkdatetime_y."/".$Vsyuttaikin_trkdatetime_m."/".$Vsyuttaikin_trkdatetime_d." ".$Vsyuttaikin_trkdatetime_hh.":".$Vsyuttaikin_trkdatetime_mm;
			}else{
				$Vsyuttaikin_trkdatetime = "0000/00/00 00:00";
			}

			$Tsyuttaikinname=COV_TAGSTR($Vsyuttaikinname);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumusyuttaikinreg','$Vsyuttaikin_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tsyuttaikinname\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vsyuttaikinsuryo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vsyuttaikin_sts\n";
			$htmlbody .= "						</td>\n";
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vsyuttaikin_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vsyuttaikin_trkdatetime\n";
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

