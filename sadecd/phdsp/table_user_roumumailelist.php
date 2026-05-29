<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3030.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,maile_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM3030_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>マイルレベル名</th>\n";
		$htmlbody .= "                                            <th>マイル倍率</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vmaile_khn_id = $ref['maile_khn_id'];

                        $Vmailebairitu   = $ref['mailebairitu'];
                        $Vmailelv    = $ref['mailelv'];

                        $Vmaile_sts    = $ref['sts'];
                        $Vmaile_nkyymd = $ref['nkyymd'];
                        $Vmaile_nkytim = $ref['nkytim'];
                        $Vmaile_trkymd = $ref['trkymd'];
                        $Vmaile_trktim = $ref['trktim'];

                        $Vmaile_nkydatetime = $Vmaile_nkyymd.$Vmaile_nkytim;
                        $Vmaile_trkdatetime = $Vmaile_trkymd.$Vmaile_trktim;


			if (strlen($Vmaile_nkydatetime)>=14){
				$Vmaile_nkydatetime_y = substr($Vmaile_nkydatetime,0,4);
				$Vmaile_nkydatetime_m = substr($Vmaile_nkydatetime,4,2);
				$Vmaile_nkydatetime_d = substr($Vmaile_nkydatetime,6,2);
				$Vmaile_nkydatetime_hh = substr($Vmaile_nkydatetime,8,2);
				$Vmaile_nkydatetime_mm = substr($Vmaile_nkydatetime,11,2);
				$Vmaile_nkydatetime_ss = substr($Vmaile_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmaile_nkydatetime = $Vmaile_nkydatetime_y."/".$Vmaile_nkydatetime_m."/".$Vmaile_nkydatetime_d." ".$Vmaile_nkydatetime_hh.":".$Vmaile_nkydatetime_mm;
			}else{
				$Vmaile_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmaile_trkdatetime)>=14){
				$Vmaile_trkdatetime_y = substr($Vmaile_trkdatetime,0,4);
				$Vmaile_trkdatetime_m = substr($Vmaile_trkdatetime,4,2);
				$Vmaile_trkdatetime_d = substr($Vmaile_trkdatetime,6,2);
				$Vmaile_trkdatetime_hh = substr($Vmaile_trkdatetime,8,2);
				$Vmaile_trkdatetime_mm = substr($Vmaile_trkdatetime,11,2);
				$Vmaile_trkdatetime_ss = substr($Vmaile_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmaile_trkdatetime = $Vmaile_trkdatetime_y."/".$Vmaile_trkdatetime_m."/".$Vmaile_trkdatetime_d." ".$Vmaile_trkdatetime_hh.":".$Vmaile_trkdatetime_mm;
			}else{
				$Vmaile_trkdatetime = "0000/00/00 00:00";
			}

			$Tmailelv=COV_TAGSTR($Vmailelv);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumumailereg','$Vmaile_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tmailelv\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmailebairitu\n";
			$htmlbody .= "						</td>\n";
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmaile_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmaile_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmaile_trkdatetime\n";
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

