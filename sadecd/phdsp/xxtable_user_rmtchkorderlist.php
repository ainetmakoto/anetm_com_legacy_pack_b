<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,menteorder_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_RMT4010_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>部屋チェック名</th>\n";
		$htmlbody .= "                                            <th>部屋チェック金額</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        //$Vkoutuhi_khn_id = $ref['koutuhi_khn_id'];

			$Vmenteorder_khn_id        = $ref['menteorder_khn_id'];
			//$trkymd                   = $ref['trkymd'];
			//$trktim                   = $ref['trktim'];
			$Vroomname                 = $ref['roomname'];
			$Vmenteblockname           = $ref['menteblockname'];
			$Vmenteorderkin            = $ref['menteorderkin'];
			$Vmenteordermemo           = $ref['menteordermemo'];
			$Vmenteorderimage01        = $ref['menteorderimage01'];
			$Vmenteordermemo01         = $ref['menteordermemo01'];
			$Vmenteorderimage02        = $ref['menteorderimage02'];
			$Vmenteordermemo02         = $ref['menteordermemo02'];
			$Vmenteorderimage03        = $ref['menteorderimage03'];
			$Vmenteordermemo03         = $ref['menteordermemo03'];
			$Vmenteorderimage04        = $ref['menteorderimage04'];
			$Vmenteordermemo04         = $ref['menteordermemo04'];
			$Vmenteorderimage05        = $ref['menteorderimage05'];
			$Vmenteordermemo05         = $ref['menteordermemo05'];
			$Vmenteorderimage06        = $ref['menteorderimage06'];
			$Vmenteordermemo06         = $ref['menteordermemo06'];
			$Vmenteorderimage07        = $ref['menteorderimage07'];
			$Vmenteordermemo07         = $ref['menteordermemo07'];
			$Vmenteorderimage08        = $ref['menteorderimage08'];
			$Vmenteordermemo08         = $ref['menteordermemo08'];
			$Vmenteorderimage09        = $ref['menteorderimage09'];
			$Vmenteordermemo09         = $ref['menteordermemo09'];
			$Vmenteorderimage10        = $ref['menteorderimage10'];
			$Vmenteordermemo10         = $ref['menteordermemo10'];
			$Vmenteorderlv             = $ref['menteorderlv'];
			$Vmenteorder_uketukeopid   = $ref['menteorder_uketukeopid'];
			$Vmenteorder_uketukeopname = $ref['menteorder_uketukeopname'];
			$Vmenteorder_uketukeopymd  = $ref['menteorder_uketukeopymd'];
			$Vmenteorder_uketukeoptim  = $ref['menteorder_uketukeoptim'];
			$Vmenteorder_chkopid       = $ref['menteorder_chkopid'];
			$Vmenteorder_chkopname     = $ref['menteorder_chkopname'];
			$Vmenteorder_chkopymd      = $ref['menteorder_chkopymd'];
			$Vmenteorder_chkoptim      = $ref['menteorder_chkoptim'];
			$Vmenteorder_runopid       = $ref['menteorder_runopid'];
			$Vmenteorder_runopname     = $ref['menteorder_runopname'];
			$Vmenteorder_runopymd      = $ref['menteorder_runopymd'];
			$Vmenteorder_runoptim      = $ref['menteorder_runoptim'];
			$Vmenteorder_kanryoopid    = $ref['menteorder_kanryoopid'];
			$Vmenteorder_kanryoopname  = $ref['menteorder_kanryoopname'];
			$Vmenteorder_kanryoopymd   = $ref['menteorder_kanryoopymd'];
			$Vmenteorder_kanryooptim   = $ref['menteorder_kanryooptim'];
			$Vmenteorder_canopid       = $ref['menteorder_canopid'];
			$Vmenteorder_canopname     = $ref['menteorder_canopname'];
			$Vmenteorder_canopymd      = $ref['menteorder_canopymd'];
			$Vmenteorder_canoptim      = $ref['menteorder_canoptim'];

                        $Vmenteorder_sts    = $ref['sts'];
                        $Vmenteorder_nkyymd = $ref['nkyymd'];
                        $Vmenteorder_nkytim = $ref['nkytim'];
                        $Vmenteorder_trkymd = $ref['trkymd'];
                        $Vmenteorder_trktim = $ref['trktim'];

                        $Vmenteorder_nkydatetime = $Vmenteorder_nkyymd.$Vmenteorder_nkytim;
                        $Vmenteorder_trkdatetime = $Vmenteorder_trkymd.$Vmenteorder_trktim;


			if (strlen($Vmenteorder_nkydatetime)>=14){
				$Vmenteorder_nkydatetime_y = substr($Vmenteorder_nkydatetime,0,4);
				$Vmenteorder_nkydatetime_m = substr($Vmenteorder_nkydatetime,4,2);
				$Vmenteorder_nkydatetime_d = substr($Vmenteorder_nkydatetime,6,2);
				$Vmenteorder_nkydatetime_hh = substr($Vmenteorder_nkydatetime,8,2);
				$Vmenteorder_nkydatetime_mm = substr($Vmenteorder_nkydatetime,11,2);
				$Vmenteorder_nkydatetime_ss = substr($Vmenteorder_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmenteorder_nkydatetime = $Vmenteorder_nkydatetime_y."/".$Vmenteorder_nkydatetime_m."/".$Vmenteorder_nkydatetime_d." ".$Vmenteorder_nkydatetime_hh.":".$Vmenteorder_nkydatetime_mm;
			}else{
				$Vmenteorder_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmenteorder_trkdatetime)>=14){
				$Vmenteorder_trkdatetime_y = substr($Vmenteorder_trkdatetime,0,4);
				$Vmenteorder_trkdatetime_m = substr($Vmenteorder_trkdatetime,4,2);
				$Vmenteorder_trkdatetime_d = substr($Vmenteorder_trkdatetime,6,2);
				$Vmenteorder_trkdatetime_hh = substr($Vmenteorder_trkdatetime,8,2);
				$Vmenteorder_trkdatetime_mm = substr($Vmenteorder_trkdatetime,11,2);
				$Vmenteorder_trkdatetime_ss = substr($Vmenteorder_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmenteorder_trkdatetime = $Vmenteorder_trkdatetime_y."/".$Vmenteorder_trkdatetime_m."/".$Vmenteorder_trkdatetime_d." ".$Vmenteorder_trkdatetime_hh.":".$Vmenteorder_trkdatetime_mm;
			}else{
				$Vmenteorder_trkdatetime = "0000/00/00 00:00";
			}

			$Tmenteorderkinmemo=COV_TAGSTR($Vmenteorderkinmemo);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_rmtchklistreg','$Vkoutuhi_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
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

