<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,sifttype_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM2020_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>シフトタイプ名</th>\n";
		$htmlbody .= "                                            <th>シフト時間</th>\n";

//		$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vsifttype_khn_id = $ref['sifttype_khn_id'];

                        //$Vsifttypesuryo   = $ref['sifttypesuryo'];
                        $Vsifttypename    = $ref['sifttypename'];

			$Vsifttypefromtim = $ref['sifttypefromtim'];
			$Vsifttypetotim = $ref['sifttypetotim'];
			$Vsifttypefromtimglay = $ref['sifttypefromtimglay'];
			$Vsifttypetotimglay = $ref['sifttypetotimglay'];
			$Vsifttypecolor = $ref['sifttypecolor'];

                        $Vsifttype_sts    = $ref['sts'];
                        $Vsifttype_nkyymd = $ref['nkyymd'];
                        $Vsifttype_nkytim = $ref['nkytim'];
                        $Vsifttype_trkymd = $ref['trkymd'];
                        $Vsifttype_trktim = $ref['trktim'];

                        $Vsifttype_nkydatetime = $Vsifttype_nkyymd.$Vsifttype_nkytim;
                        $Vsifttype_trkdatetime = $Vsifttype_trkymd.$Vsifttype_trktim;


			if (strlen($Vsifttype_nkydatetime)>=14){
				$Vsifttype_nkydatetime_y = substr($Vsifttype_nkydatetime,0,4);
				$Vsifttype_nkydatetime_m = substr($Vsifttype_nkydatetime,4,2);
				$Vsifttype_nkydatetime_d = substr($Vsifttype_nkydatetime,6,2);
				$Vsifttype_nkydatetime_hh = substr($Vsifttype_nkydatetime,8,2);
				$Vsifttype_nkydatetime_mm = substr($Vsifttype_nkydatetime,11,2);
				$Vsifttype_nkydatetime_ss = substr($Vsifttype_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vsifttype_nkydatetime = $Vsifttype_nkydatetime_y."/".$Vsifttype_nkydatetime_m."/".$Vsifttype_nkydatetime_d." ".$Vsifttype_nkydatetime_hh.":".$Vsifttype_nkydatetime_mm;
			}else{
				$Vsifttype_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vsifttype_trkdatetime)>=14){
				$Vsifttype_trkdatetime_y = substr($Vsifttype_trkdatetime,0,4);
				$Vsifttype_trkdatetime_m = substr($Vsifttype_trkdatetime,4,2);
				$Vsifttype_trkdatetime_d = substr($Vsifttype_trkdatetime,6,2);
				$Vsifttype_trkdatetime_hh = substr($Vsifttype_trkdatetime,8,2);
				$Vsifttype_trkdatetime_mm = substr($Vsifttype_trkdatetime,11,2);
				$Vsifttype_trkdatetime_ss = substr($Vsifttype_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vsifttype_trkdatetime = $Vsifttype_trkdatetime_y."/".$Vsifttype_trkdatetime_m."/".$Vsifttype_trkdatetime_d." ".$Vsifttype_trkdatetime_hh.":".$Vsifttype_trkdatetime_mm;
			}else{
				$Vsifttype_trkdatetime = "0000/00/00 00:00";
			}

			$Tsifttypename=COV_TAGSTR($Vsifttypename);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumusifttypereg','$Vsifttype_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tsifttypename\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vsifttypefromtim ～ $Vsifttypetotim\n";
			$htmlbody .= "						</td>\n";

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vsifttype_sts\n";
			$htmlbody .= "						</td>\n";

*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vsifttype_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vsifttype_trkdatetime\n";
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

