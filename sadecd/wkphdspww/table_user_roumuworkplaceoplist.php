<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,workplaceop_khn_id desc";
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
                        $Vworkplaceop_khn_id = $ref['workplaceop_khn_id'];

                        $Vworkplaceopsuryo   = $ref['workplaceopsuryo'];
                        $Vworkplaceopname    = $ref['workplaceopname'];

                        $Vworkplaceop_sts    = $ref['sts'];
                        $Vworkplaceop_nkyymd = $ref['nkyymd'];
                        $Vworkplaceop_nkytim = $ref['nkytim'];
                        $Vworkplaceop_trkymd = $ref['trkymd'];
                        $Vworkplaceop_trktim = $ref['trktim'];

                        $Vworkplaceop_nkydatetime = $Vworkplaceop_nkyymd.$Vworkplaceop_nkytim;
                        $Vworkplaceop_trkdatetime = $Vworkplaceop_trkymd.$Vworkplaceop_trktim;


			if (strlen($Vworkplaceop_nkydatetime)>=14){
				$Vworkplaceop_nkydatetime_y = substr($Vworkplaceop_nkydatetime,0,4);
				$Vworkplaceop_nkydatetime_m = substr($Vworkplaceop_nkydatetime,4,2);
				$Vworkplaceop_nkydatetime_d = substr($Vworkplaceop_nkydatetime,6,2);
				$Vworkplaceop_nkydatetime_hh = substr($Vworkplaceop_nkydatetime,8,2);
				$Vworkplaceop_nkydatetime_mm = substr($Vworkplaceop_nkydatetime,11,2);
				$Vworkplaceop_nkydatetime_ss = substr($Vworkplaceop_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vworkplaceop_nkydatetime = $Vworkplaceop_nkydatetime_y."/".$Vworkplaceop_nkydatetime_m."/".$Vworkplaceop_nkydatetime_d." ".$Vworkplaceop_nkydatetime_hh.":".$Vworkplaceop_nkydatetime_mm;
			}else{
				$Vworkplaceop_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vworkplaceop_trkdatetime)>=14){
				$Vworkplaceop_trkdatetime_y = substr($Vworkplaceop_trkdatetime,0,4);
				$Vworkplaceop_trkdatetime_m = substr($Vworkplaceop_trkdatetime,4,2);
				$Vworkplaceop_trkdatetime_d = substr($Vworkplaceop_trkdatetime,6,2);
				$Vworkplaceop_trkdatetime_hh = substr($Vworkplaceop_trkdatetime,8,2);
				$Vworkplaceop_trkdatetime_mm = substr($Vworkplaceop_trkdatetime,11,2);
				$Vworkplaceop_trkdatetime_ss = substr($Vworkplaceop_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vworkplaceop_trkdatetime = $Vworkplaceop_trkdatetime_y."/".$Vworkplaceop_trkdatetime_m."/".$Vworkplaceop_trkdatetime_d." ".$Vworkplaceop_trkdatetime_hh.":".$Vworkplaceop_trkdatetime_mm;
			}else{
				$Vworkplaceop_trkdatetime = "0000/00/00 00:00";
			}

			$Tworkplaceopname=COV_TAGSTR($Vworkplaceopname);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumuworkplaceopreg','$Vworkplaceop_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tworkplaceopname\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vworkplaceopsuryo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vworkplaceop_sts\n";
			$htmlbody .= "						</td>\n";
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vworkplaceop_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vworkplaceop_trkdatetime\n";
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

