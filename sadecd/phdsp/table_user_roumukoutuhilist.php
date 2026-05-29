<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4050.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,koutuhi_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM4050_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>交通費名</th>\n";
		$htmlbody .= "                                            <th>交通費金額</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vkoutuhi_khn_id = $ref['koutuhi_khn_id'];

                        $Vkoutuhikin   = $ref['koutuhikin'];
                        $Vkoutuhikinmemo    = $ref['koutuhikinmemo'];

                        $Vkoutuhi_sts    = $ref['sts'];
                        $Vkoutuhi_nkyymd = $ref['nkyymd'];
                        $Vkoutuhi_nkytim = $ref['nkytim'];
                        $Vkoutuhi_trkymd = $ref['trkymd'];
                        $Vkoutuhi_trktim = $ref['trktim'];

                        $Vkoutuhi_nkydatetime = $Vkoutuhi_nkyymd.$Vkoutuhi_nkytim;
                        $Vkoutuhi_trkdatetime = $Vkoutuhi_trkymd.$Vkoutuhi_trktim;


			if (strlen($Vkoutuhi_nkydatetime)>=14){
				$Vkoutuhi_nkydatetime_y = substr($Vkoutuhi_nkydatetime,0,4);
				$Vkoutuhi_nkydatetime_m = substr($Vkoutuhi_nkydatetime,4,2);
				$Vkoutuhi_nkydatetime_d = substr($Vkoutuhi_nkydatetime,6,2);
				$Vkoutuhi_nkydatetime_hh = substr($Vkoutuhi_nkydatetime,8,2);
				$Vkoutuhi_nkydatetime_mm = substr($Vkoutuhi_nkydatetime,11,2);
				$Vkoutuhi_nkydatetime_ss = substr($Vkoutuhi_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vkoutuhi_nkydatetime = $Vkoutuhi_nkydatetime_y."/".$Vkoutuhi_nkydatetime_m."/".$Vkoutuhi_nkydatetime_d." ".$Vkoutuhi_nkydatetime_hh.":".$Vkoutuhi_nkydatetime_mm;
			}else{
				$Vkoutuhi_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vkoutuhi_trkdatetime)>=14){
				$Vkoutuhi_trkdatetime_y = substr($Vkoutuhi_trkdatetime,0,4);
				$Vkoutuhi_trkdatetime_m = substr($Vkoutuhi_trkdatetime,4,2);
				$Vkoutuhi_trkdatetime_d = substr($Vkoutuhi_trkdatetime,6,2);
				$Vkoutuhi_trkdatetime_hh = substr($Vkoutuhi_trkdatetime,8,2);
				$Vkoutuhi_trkdatetime_mm = substr($Vkoutuhi_trkdatetime,11,2);
				$Vkoutuhi_trkdatetime_ss = substr($Vkoutuhi_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vkoutuhi_trkdatetime = $Vkoutuhi_trkdatetime_y."/".$Vkoutuhi_trkdatetime_m."/".$Vkoutuhi_trkdatetime_d." ".$Vkoutuhi_trkdatetime_hh.":".$Vkoutuhi_trkdatetime_mm;
			}else{
				$Vkoutuhi_trkdatetime = "0000/00/00 00:00";
			}

			$Tkoutuhikinmemo=COV_TAGSTR($Vkoutuhikinmemo);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumukoutuhireg','$Vkoutuhi_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tkoutuhikinmemo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vkoutuhikin\n";
/*
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vkoutuhi_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vkoutuhi_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vkoutuhi_trkdatetime\n";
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

