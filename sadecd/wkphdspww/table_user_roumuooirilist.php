<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,ooiri_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM4020_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>大入り名</th>\n";
		$htmlbody .= "                                            <th>大入り金額</th>\n";
//		$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vooiri_khn_id = $ref['ooiri_khn_id'];

                        $Vooirikin   = $ref['ooirikin'];
                        $Vooirikinmemo    = $ref['ooirikinmemo'];

                        $Vooiri_sts    = $ref['sts'];
                        $Vooiri_nkyymd = $ref['nkyymd'];
                        $Vooiri_nkytim = $ref['nkytim'];
                        $Vooiri_trkymd = $ref['trkymd'];
                        $Vooiri_trktim = $ref['trktim'];

                        $Vooiri_nkydatetime = $Vooiri_nkyymd.$Vooiri_nkytim;
                        $Vooiri_trkdatetime = $Vooiri_trkymd.$Vooiri_trktim;


			if (strlen($Vooiri_nkydatetime)>=14){
				$Vooiri_nkydatetime_y = substr($Vooiri_nkydatetime,0,4);
				$Vooiri_nkydatetime_m = substr($Vooiri_nkydatetime,4,2);
				$Vooiri_nkydatetime_d = substr($Vooiri_nkydatetime,6,2);
				$Vooiri_nkydatetime_hh = substr($Vooiri_nkydatetime,8,2);
				$Vooiri_nkydatetime_mm = substr($Vooiri_nkydatetime,11,2);
				$Vooiri_nkydatetime_ss = substr($Vooiri_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vooiri_nkydatetime = $Vooiri_nkydatetime_y."/".$Vooiri_nkydatetime_m."/".$Vooiri_nkydatetime_d." ".$Vooiri_nkydatetime_hh.":".$Vooiri_nkydatetime_mm;
			}else{
				$Vooiri_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vooiri_trkdatetime)>=14){
				$Vooiri_trkdatetime_y = substr($Vooiri_trkdatetime,0,4);
				$Vooiri_trkdatetime_m = substr($Vooiri_trkdatetime,4,2);
				$Vooiri_trkdatetime_d = substr($Vooiri_trkdatetime,6,2);
				$Vooiri_trkdatetime_hh = substr($Vooiri_trkdatetime,8,2);
				$Vooiri_trkdatetime_mm = substr($Vooiri_trkdatetime,11,2);
				$Vooiri_trkdatetime_ss = substr($Vooiri_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vooiri_trkdatetime = $Vooiri_trkdatetime_y."/".$Vooiri_trkdatetime_m."/".$Vooiri_trkdatetime_d." ".$Vooiri_trkdatetime_hh.":".$Vooiri_trkdatetime_mm;
			}else{
				$Vooiri_trkdatetime = "0000/00/00 00:00";
			}

			$Tooirikinmemo=COV_TAGSTR($Vooirikinmemo);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumuooirireg','$Vooiri_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tooirikinmemo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vooirikin\n";
			$htmlbody .= "						</td>\n";

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vooiri_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vooiri_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vooiri_trkdatetime\n";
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

