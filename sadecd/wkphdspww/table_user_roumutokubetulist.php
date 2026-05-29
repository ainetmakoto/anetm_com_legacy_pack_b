<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4040.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,tokubetu_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM4040_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>特別手当名</th>\n";
		$htmlbody .= "                                            <th>特別手当金額</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vtokubetu_khn_id = $ref['tokubetu_khn_id'];

                        $Vtokubetukin   = $ref['tokubetukin'];
                        $Vtokubetukinmemo    = $ref['tokubetukinmemo'];

                        $Vtokubetu_sts    = $ref['sts'];
                        $Vtokubetu_nkyymd = $ref['nkyymd'];
                        $Vtokubetu_nkytim = $ref['nkytim'];
                        $Vtokubetu_trkymd = $ref['trkymd'];
                        $Vtokubetu_trktim = $ref['trktim'];

                        $Vtokubetu_nkydatetime = $Vtokubetu_nkyymd.$Vtokubetu_nkytim;
                        $Vtokubetu_trkdatetime = $Vtokubetu_trkymd.$Vtokubetu_trktim;


			if (strlen($Vtokubetu_nkydatetime)>=14){
				$Vtokubetu_nkydatetime_y = substr($Vtokubetu_nkydatetime,0,4);
				$Vtokubetu_nkydatetime_m = substr($Vtokubetu_nkydatetime,4,2);
				$Vtokubetu_nkydatetime_d = substr($Vtokubetu_nkydatetime,6,2);
				$Vtokubetu_nkydatetime_hh = substr($Vtokubetu_nkydatetime,8,2);
				$Vtokubetu_nkydatetime_mm = substr($Vtokubetu_nkydatetime,11,2);
				$Vtokubetu_nkydatetime_ss = substr($Vtokubetu_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vtokubetu_nkydatetime = $Vtokubetu_nkydatetime_y."/".$Vtokubetu_nkydatetime_m."/".$Vtokubetu_nkydatetime_d." ".$Vtokubetu_nkydatetime_hh.":".$Vtokubetu_nkydatetime_mm;
			}else{
				$Vtokubetu_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vtokubetu_trkdatetime)>=14){
				$Vtokubetu_trkdatetime_y = substr($Vtokubetu_trkdatetime,0,4);
				$Vtokubetu_trkdatetime_m = substr($Vtokubetu_trkdatetime,4,2);
				$Vtokubetu_trkdatetime_d = substr($Vtokubetu_trkdatetime,6,2);
				$Vtokubetu_trkdatetime_hh = substr($Vtokubetu_trkdatetime,8,2);
				$Vtokubetu_trkdatetime_mm = substr($Vtokubetu_trkdatetime,11,2);
				$Vtokubetu_trkdatetime_ss = substr($Vtokubetu_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vtokubetu_trkdatetime = $Vtokubetu_trkdatetime_y."/".$Vtokubetu_trkdatetime_m."/".$Vtokubetu_trkdatetime_d." ".$Vtokubetu_trkdatetime_hh.":".$Vtokubetu_trkdatetime_mm;
			}else{
				$Vtokubetu_trkdatetime = "0000/00/00 00:00";
			}

			$Ttokubetukinmemo=COV_TAGSTR($Vtokubetukinmemo);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumutokubetureg','$Vtokubetu_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Ttokubetukinmemo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vtokubetukin\n";
			$htmlbody .= "						</td>\n";

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vtokubetu_sts\n";
			$htmlbody .= "						</td>\n";
*/
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vtokubetu_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vtokubetu_trkdatetime\n";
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

