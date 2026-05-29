<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4030.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,kyuryo_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM4030_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>給料レベル名</th>\n";
		$htmlbody .= "                                            <th>従業員基本給料</th>\n";
		$htmlbody .= "                                            <th>パート時給</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vkyuryo_khn_id = $ref['kyuryo_khn_id'];

                        //$Vkyuryosuryo   = $ref['kyuryosuryo'];
                        //$Vkyuryoname    = $ref['kyuryoname'];


			$Vkyuryolv = $ref['kyuryolv'];
			$Vjyukihon = $ref['jyukihon'];
			$Vjyujikangai = $ref['jyujikangai'];
			$Vjyusinya = $ref['jyusinya'];
			$Vjyujikyu = $ref['jyujikyu'];
			$Vjyujikangaijikan = $ref['jyujikangaijikan'];
			$Vjyujikangaikaisu = $ref['jyujikangaikaisu'];
			$Vjyusinyajikan = $ref['jyusinyajikan'];
			$Vjyusinyakaisu = $ref['jyusinyakaisu'];
			$Vkoutuhi = $ref['koutuhi'];
			$Vyuukyu = $ref['yuukyu'];
			$Vyuukyukin = $ref['yuukyukin'];
			$Vyuukyukinkaisu = $ref['yuukyukinkaisu'];
			$Vyuukyukinjikan = $ref['yuukyukinjikan'];
			$Vpatjikyu = $ref['patjikyu'];
			$Vpatjikangai = $ref['patjikangai'];
			$Vpatsinya = $ref['patsinya'];

                        $Vkyuryo_sts    = $ref['sts'];
                        $Vkyuryo_nkyymd = $ref['nkyymd'];
                        $Vkyuryo_nkytim = $ref['nkytim'];
                        $Vkyuryo_trkymd = $ref['trkymd'];
                        $Vkyuryo_trktim = $ref['trktim'];

                        $Vkyuryo_nkydatetime = $Vkyuryo_nkyymd.$Vkyuryo_nkytim;
                        $Vkyuryo_trkdatetime = $Vkyuryo_trkymd.$Vkyuryo_trktim;


			if (strlen($Vkyuryo_nkydatetime)>=14){
				$Vkyuryo_nkydatetime_y = substr($Vkyuryo_nkydatetime,0,4);
				$Vkyuryo_nkydatetime_m = substr($Vkyuryo_nkydatetime,4,2);
				$Vkyuryo_nkydatetime_d = substr($Vkyuryo_nkydatetime,6,2);
				$Vkyuryo_nkydatetime_hh = substr($Vkyuryo_nkydatetime,8,2);
				$Vkyuryo_nkydatetime_mm = substr($Vkyuryo_nkydatetime,11,2);
				$Vkyuryo_nkydatetime_ss = substr($Vkyuryo_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vkyuryo_nkydatetime = $Vkyuryo_nkydatetime_y."/".$Vkyuryo_nkydatetime_m."/".$Vkyuryo_nkydatetime_d." ".$Vkyuryo_nkydatetime_hh.":".$Vkyuryo_nkydatetime_mm;
			}else{
				$Vkyuryo_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vkyuryo_trkdatetime)>=14){
				$Vkyuryo_trkdatetime_y = substr($Vkyuryo_trkdatetime,0,4);
				$Vkyuryo_trkdatetime_m = substr($Vkyuryo_trkdatetime,4,2);
				$Vkyuryo_trkdatetime_d = substr($Vkyuryo_trkdatetime,6,2);
				$Vkyuryo_trkdatetime_hh = substr($Vkyuryo_trkdatetime,8,2);
				$Vkyuryo_trkdatetime_mm = substr($Vkyuryo_trkdatetime,11,2);
				$Vkyuryo_trkdatetime_ss = substr($Vkyuryo_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vkyuryo_trkdatetime = $Vkyuryo_trkdatetime_y."/".$Vkyuryo_trkdatetime_m."/".$Vkyuryo_trkdatetime_d." ".$Vkyuryo_trkdatetime_hh.":".$Vkyuryo_trkdatetime_mm;
			}else{
				$Vkyuryo_trkdatetime = "0000/00/00 00:00";
			}

			$Tkyuryolv=COV_TAGSTR($Vkyuryolv);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumukyuryoreg','$Vkyuryo_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tkyuryolv\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vjyukihon &nbsp;\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vpatjikyu &nbsp;\n";
			$htmlbody .= "						</td>\n";

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vkyuryo_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vkyuryo_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vkyuryo_trkdatetime\n";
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

