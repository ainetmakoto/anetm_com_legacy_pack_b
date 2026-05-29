<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4020.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4025.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  center_khn_id desc";
	$PistrORDERBY .= " ,menteblockchk_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and center_khn_id = '$Center_khn_ID' ";
        $PistrKENSAK  .= " and menteblock_khn_id = '$menteblock_khn_ID' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_RMT4025_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>".$menteblockname."チェックの項目名</th>\n";
		$htmlbody .= "                                            <th>".$menteblockname."チェックの表示順</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vmenteblockchk_khn_id = $ref['menteblockchk_khn_id'];

                        $Vmenteblockchkkin   = $ref['menteblockchkkin'];
                        $Vmenteblockchkname    = $ref['menteblockchkname'];
                        $Vmenteblockchkdspjyun   = $ref['menteblockchkdspjyun'];

                        $Vmenteblockchk_sts    = $ref['sts'];
                        $Vmenteblockchk_nkyymd = $ref['nkyymd'];
                        $Vmenteblockchk_nkytim = $ref['nkytim'];
                        $Vmenteblockchk_trkymd = $ref['trkymd'];
                        $Vmenteblockchk_trktim = $ref['trktim'];

                        $Vmenteblockchk_nkydatetime = $Vmenteblockchk_nkyymd.$Vmenteblockchk_nkytim;
                        $Vmenteblockchk_trkdatetime = $Vmenteblockchk_trkymd.$Vmenteblockchk_trktim;


			if (strlen($Vmenteblockchk_nkydatetime)>=14){
				$Vmenteblockchk_nkydatetime_y = substr($Vmenteblockchk_nkydatetime,0,4);
				$Vmenteblockchk_nkydatetime_m = substr($Vmenteblockchk_nkydatetime,4,2);
				$Vmenteblockchk_nkydatetime_d = substr($Vmenteblockchk_nkydatetime,6,2);
				$Vmenteblockchk_nkydatetime_hh = substr($Vmenteblockchk_nkydatetime,8,2);
				$Vmenteblockchk_nkydatetime_mm = substr($Vmenteblockchk_nkydatetime,11,2);
				$Vmenteblockchk_nkydatetime_ss = substr($Vmenteblockchk_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmenteblockchk_nkydatetime = $Vmenteblockchk_nkydatetime_y."/".$Vmenteblockchk_nkydatetime_m."/".$Vmenteblockchk_nkydatetime_d." ".$Vmenteblockchk_nkydatetime_hh.":".$Vmenteblockchk_nkydatetime_mm;
			}else{
				$Vmenteblockchk_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmenteblockchk_trkdatetime)>=14){
				$Vmenteblockchk_trkdatetime_y = substr($Vmenteblockchk_trkdatetime,0,4);
				$Vmenteblockchk_trkdatetime_m = substr($Vmenteblockchk_trkdatetime,4,2);
				$Vmenteblockchk_trkdatetime_d = substr($Vmenteblockchk_trkdatetime,6,2);
				$Vmenteblockchk_trkdatetime_hh = substr($Vmenteblockchk_trkdatetime,8,2);
				$Vmenteblockchk_trkdatetime_mm = substr($Vmenteblockchk_trkdatetime,11,2);
				$Vmenteblockchk_trkdatetime_ss = substr($Vmenteblockchk_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmenteblockchk_trkdatetime = $Vmenteblockchk_trkdatetime_y."/".$Vmenteblockchk_trkdatetime_m."/".$Vmenteblockchk_trkdatetime_d." ".$Vmenteblockchk_trkdatetime_hh.":".$Vmenteblockchk_trkdatetime_mm;
			}else{
				$Vmenteblockchk_trkdatetime = "0000/00/00 00:00";
			}

			$Tmenteblockchkname=COV_TAGSTR($Vmenteblockchkname);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_centerroumumenteblockchkreg','$Vmenteblockchk_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tmenteblockchkname\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmenteblockchkdspjyun\n";
/*
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmenteblockchk_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmenteblockchk_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmenteblockchk_trkdatetime\n";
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

