<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3040.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,mailezan_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM3040_ALLKENSAK($PiobjRDB_Database);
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
                        $Vmailezan_khn_id = $ref['mailezan_khn_id'];

                        $Vmailezansuryo   = $ref['mailezansuryo'];
                        $Vmailezanname    = $ref['mailezanname'];

                        $Vmailezan_sts    = $ref['sts'];
                        $Vmailezan_nkyymd = $ref['nkyymd'];
                        $Vmailezan_nkytim = $ref['nkytim'];
                        $Vmailezan_trkymd = $ref['trkymd'];
                        $Vmailezan_trktim = $ref['trktim'];

                        $Vmailezan_nkydatetime = $Vmailezan_nkyymd.$Vmailezan_nkytim;
                        $Vmailezan_trkdatetime = $Vmailezan_trkymd.$Vmailezan_trktim;


			if (strlen($Vmailezan_nkydatetime)>=14){
				$Vmailezan_nkydatetime_y = substr($Vmailezan_nkydatetime,0,4);
				$Vmailezan_nkydatetime_m = substr($Vmailezan_nkydatetime,4,2);
				$Vmailezan_nkydatetime_d = substr($Vmailezan_nkydatetime,6,2);
				$Vmailezan_nkydatetime_hh = substr($Vmailezan_nkydatetime,8,2);
				$Vmailezan_nkydatetime_mm = substr($Vmailezan_nkydatetime,11,2);
				$Vmailezan_nkydatetime_ss = substr($Vmailezan_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmailezan_nkydatetime = $Vmailezan_nkydatetime_y."/".$Vmailezan_nkydatetime_m."/".$Vmailezan_nkydatetime_d." ".$Vmailezan_nkydatetime_hh.":".$Vmailezan_nkydatetime_mm;
			}else{
				$Vmailezan_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmailezan_trkdatetime)>=14){
				$Vmailezan_trkdatetime_y = substr($Vmailezan_trkdatetime,0,4);
				$Vmailezan_trkdatetime_m = substr($Vmailezan_trkdatetime,4,2);
				$Vmailezan_trkdatetime_d = substr($Vmailezan_trkdatetime,6,2);
				$Vmailezan_trkdatetime_hh = substr($Vmailezan_trkdatetime,8,2);
				$Vmailezan_trkdatetime_mm = substr($Vmailezan_trkdatetime,11,2);
				$Vmailezan_trkdatetime_ss = substr($Vmailezan_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmailezan_trkdatetime = $Vmailezan_trkdatetime_y."/".$Vmailezan_trkdatetime_m."/".$Vmailezan_trkdatetime_d." ".$Vmailezan_trkdatetime_hh.":".$Vmailezan_trkdatetime_mm;
			}else{
				$Vmailezan_trkdatetime = "0000/00/00 00:00";
			}

			$Tmailezanname=COV_TAGSTR($Vmailezanname);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumumailezanreg','$Vmailezan_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tmailezanname\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmailezansuryo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmailezan_sts\n";
			$htmlbody .= "						</td>\n";
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmailezan_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmailezan_trkdatetime\n";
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

