<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  center_khn_id desc";
	$PistrORDERBY .= " ,menteblock_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and center_khn_id = '$Center_khn_ID' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_RMT4020_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>チェックの分類名</th>\n";
		$htmlbody .= "                                            <th>チェックの分類表示順</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vmenteblock_khn_id = $ref['menteblock_khn_id'];

                        $Vmenteblockkin   = $ref['menteblockkin'];
                        $Vmenteblockname    = $ref['menteblockname'];
                        $Vmenteblockdspjyun   = $ref['menteblockdspjyun'];

                        $Vmenteblock_sts    = $ref['sts'];
                        $Vmenteblock_nkyymd = $ref['nkyymd'];
                        $Vmenteblock_nkytim = $ref['nkytim'];
                        $Vmenteblock_trkymd = $ref['trkymd'];
                        $Vmenteblock_trktim = $ref['trktim'];

                        $Vmenteblock_nkydatetime = $Vmenteblock_nkyymd.$Vmenteblock_nkytim;
                        $Vmenteblock_trkdatetime = $Vmenteblock_trkymd.$Vmenteblock_trktim;


			if (strlen($Vmenteblock_nkydatetime)>=14){
				$Vmenteblock_nkydatetime_y = substr($Vmenteblock_nkydatetime,0,4);
				$Vmenteblock_nkydatetime_m = substr($Vmenteblock_nkydatetime,4,2);
				$Vmenteblock_nkydatetime_d = substr($Vmenteblock_nkydatetime,6,2);
				$Vmenteblock_nkydatetime_hh = substr($Vmenteblock_nkydatetime,8,2);
				$Vmenteblock_nkydatetime_mm = substr($Vmenteblock_nkydatetime,11,2);
				$Vmenteblock_nkydatetime_ss = substr($Vmenteblock_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmenteblock_nkydatetime = $Vmenteblock_nkydatetime_y."/".$Vmenteblock_nkydatetime_m."/".$Vmenteblock_nkydatetime_d." ".$Vmenteblock_nkydatetime_hh.":".$Vmenteblock_nkydatetime_mm;
			}else{
				$Vmenteblock_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmenteblock_trkdatetime)>=14){
				$Vmenteblock_trkdatetime_y = substr($Vmenteblock_trkdatetime,0,4);
				$Vmenteblock_trkdatetime_m = substr($Vmenteblock_trkdatetime,4,2);
				$Vmenteblock_trkdatetime_d = substr($Vmenteblock_trkdatetime,6,2);
				$Vmenteblock_trkdatetime_hh = substr($Vmenteblock_trkdatetime,8,2);
				$Vmenteblock_trkdatetime_mm = substr($Vmenteblock_trkdatetime,11,2);
				$Vmenteblock_trkdatetime_ss = substr($Vmenteblock_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmenteblock_trkdatetime = $Vmenteblock_trkdatetime_y."/".$Vmenteblock_trkdatetime_m."/".$Vmenteblock_trkdatetime_d." ".$Vmenteblock_trkdatetime_hh.":".$Vmenteblock_trkdatetime_mm;
			}else{
				$Vmenteblock_trkdatetime = "0000/00/00 00:00";
			}

			$Tmenteblockname=COV_TAGSTR($Vmenteblockname);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_centerroumumenteblockreg','$Vmenteblock_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_centerroumumenteblockchklist','$Vmenteblock_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>チェック項目</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tmenteblockname\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmenteblockdspjyun\n";
/*
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmenteblock_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmenteblock_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmenteblock_trkdatetime\n";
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

