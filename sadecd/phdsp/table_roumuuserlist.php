<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,user_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>氏名</th>\n";
		$htmlbody .= "                                            <th>マイル</th>\n";
		$htmlbody .= "                                            <th>最終出勤</th>\n";
//		$htmlbody .= "                                            <th>次回出勤</th>\n";
		$htmlbody .= "                                            <th>状態</th>\n";

//		$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vuser_khn_id = $ref['user_khn_id'];

                        //$Vusersuryo   = $ref['usersuryo'];
                        //$Vusername    = $ref['username'];


			$Vwkopnamesei = $ref['wkopnamesei'];
			$Vwkopnamemei = $ref['wkopnamemei'];
			$Vwkopnameseikana = $ref['wkopnameseikana'];
			$Vwkopnamemeikana = $ref['wkopnamemeikana'];
			$Vwkopjtelno = $ref['wkopjtelno'];
			$Vwkophtelno = $ref['wkophtelno'];
			$Vwkopemail = $ref['wkopemail'];
			$Vwkopzip = $ref['wkopzip'];
			$Vwkopadr1 = $ref['wkopadr1'];
			$Vwkopadr2 = $ref['wkopadr2'];
			$Vwkopadr3 = $ref['wkopadr3'];
			$Vwkopnyusyaymd = $ref['wkopnyusyaymd'];
			$Vwkoppin = $ref['wkoppin'];
			$Vwkopkosujyogen = $ref['wkopkosujyogen'];
			$Vwkopkosujyogentuki = $ref['wkopkosujyogentuki'];
			$Vwkopkosujyogenweek = $ref['wkopkosujyogenweek'];
			$Vwkopjyukihon = $ref['wkopjyukihon'];
			$Vwkopjyujikangai = $ref['wkopjyujikangai'];
			$Vwkopjyusinya = $ref['wkopjyusinya'];
			$Vwkopjyujikyu = $ref['wkopjyujikyu'];
			$Vwkopjyujikangaijikan = $ref['wkopjyujikangaijikan'];
			$Vwkopjyujikangaikaisu = $ref['wkopjyujikangaikaisu'];
			$Vwkopjyusinyajikan = $ref['wkopjyusinyajikan'];
			$Vwkopjyusinyakaisu = $ref['wkopjyusinyakaisu'];
			$Vwkopkoutuhi = $ref['wkopkoutuhi'];
			$Vwkopyuukyu = $ref['wkopyuukyu'];
			$Vwkopyuukyukin = $ref['wkopyuukyukin'];
			$Vwkopyuukyukinkaisu = $ref['wkopyuukyukinkaisu'];
			$Vwkopyuukyukinjikan = $ref['wkopyuukyukinjikan'];
			$Vwkoppatjikyu = $ref['wkoppatjikyu'];
			$Vwkoppatjikangai = $ref['wkoppatjikangai'];
			$Vwkoppatsinya = $ref['wkoppatsinya'];
			$Vwkopmailebairitu = $ref['wkopmailebairitu'];
			$Vwkoprollscok = $ref['wkoprollscok'];
			$Vwkoprollscupd = $ref['wkoprollscupd'];
			$Vwkoprollkintaiupd = $ref['wkoprollkintaiupd'];
			$Vwkoprolltisoupd = $ref['wkoprolltisoupd'];
			$Vwkoprollteateupd = $ref['wkoprollteateupd'];
			$Vwkoprolljyugyoupd = $ref['wkoprolljyugyoupd'];
			$Vwkoprollooiriupd = $ref['wkoprollooiriupd'];
			$Vwkoprollkyuryoupd = $ref['wkoprollkyuryoupd'];
			$Vwkoprollmaileupd = $ref['wkoprollmaileupd'];
			$Vwkoprollscsyokai = $ref['wkoprollscsyokai'];
			$Vwkoprollmailesyokai = $ref['wkoprollmailesyokai'];
			$Vupdworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
			$Vupdworkplaceop_opname = $ref['updworkplaceop_opname'];
			$Vupdworkplaceop_ymd = $ref['updworkplaceop_ymd'];
			$Vupdworkplaceop_tim = $ref['updworkplaceop_tim'];

			$Vupdworkplaceop_tim = $ref['updworkplaceop_tim'];
			$Vupdworkplaceop_tim = $ref['updworkplaceop_tim'];
			$Vupdworkplaceop_tim = $ref['updworkplaceop_tim'];
			$Vupdworkplaceop_tim = $ref['updworkplaceop_tim'];


                        $Vuser_maile    = $ref['maile'];
                        $Vuser_nextscheduleymdtim = $ref['nextscheduleymdtim'];
                        $Vuser_lastsyuttaikinymdtim = $ref['lastsyuttaikinymdtim'];
                        $Vuser_lastsyuttaikinact = $ref['lastsyuttaikinact'];

                        $Vuser_nkydatetime = $Vuser_nkyymd.$Vuser_nkytim;
                        $Vuser_trkdatetime = $Vuser_trkymd.$Vuser_trktim;


			if (strlen($Vuser_nkydatetime)>=14){
				$Vuser_nkydatetime_y = substr($Vuser_nkydatetime,0,4);
				$Vuser_nkydatetime_m = substr($Vuser_nkydatetime,4,2);
				$Vuser_nkydatetime_d = substr($Vuser_nkydatetime,6,2);
				$Vuser_nkydatetime_hh = substr($Vuser_nkydatetime,8,2);
				$Vuser_nkydatetime_mm = substr($Vuser_nkydatetime,11,2);
				$Vuser_nkydatetime_ss = substr($Vuser_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vuser_nkydatetime = $Vuser_nkydatetime_y."/".$Vuser_nkydatetime_m."/".$Vuser_nkydatetime_d." ".$Vuser_nkydatetime_hh.":".$Vuser_nkydatetime_mm;
			}else{
				$Vuser_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vuser_trkdatetime)>=14){
				$Vuser_trkdatetime_y = substr($Vuser_trkdatetime,0,4);
				$Vuser_trkdatetime_m = substr($Vuser_trkdatetime,4,2);
				$Vuser_trkdatetime_d = substr($Vuser_trkdatetime,6,2);
				$Vuser_trkdatetime_hh = substr($Vuser_trkdatetime,8,2);
				$Vuser_trkdatetime_mm = substr($Vuser_trkdatetime,11,2);
				$Vuser_trkdatetime_ss = substr($Vuser_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vuser_trkdatetime = $Vuser_trkdatetime_y."/".$Vuser_trkdatetime_m."/".$Vuser_trkdatetime_d." ".$Vuser_trkdatetime_hh.":".$Vuser_trkdatetime_mm;
			}else{
				$Vuser_trkdatetime = "0000/00/00 00:00";
			}



			if (strlen($Vuser_lastsyuttaikinymdtim)>=14){
				$Vuser_lastsyuttaikinymdtim_y = substr($Vuser_lastsyuttaikinymdtim,0,4);
				$Vuser_lastsyuttaikinymdtim_m = substr($Vuser_lastsyuttaikinymdtim,4,2);
				$Vuser_lastsyuttaikinymdtim_d = substr($Vuser_lastsyuttaikinymdtim,6,2);
				$Vuser_lastsyuttaikinymdtim_hh = substr($Vuser_lastsyuttaikinymdtim,9,2);
				$Vuser_lastsyuttaikinymdtim_mm = substr($Vuser_lastsyuttaikinymdtim,12,2);
				$Vuser_lastsyuttaikinymdtim_ss = substr($Vuser_lastsyuttaikinymdtim,15,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$lastsyukkinymdtim = $Vuser_lastsyuttaikinymdtim_y."/".$Vuser_lastsyuttaikinymdtim_m."/".$Vuser_lastsyuttaikinymdtim_d." ".$Vuser_lastsyuttaikinymdtim_hh.":".$Vuser_lastsyuttaikinymdtim_mm;
			}else{
				$lastsyukkinymdtim = "0000/00/00 00:00";
			}

			$Tusername=COV_TAGSTR($Vwkopnamesei)." ".COV_TAGSTR($Vwkopnamemei);


			//$lastsyukkinymdtim=$Vuser_lastsyuttaikinymdtim ;
			//$nextsyukkinymdtim=$Vuser_nextscheduleymdtim; //"2019/04/16 15:00";
			$jyotai=$Vuser_lastsyuttaikinact;

			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumuuserreg','$Vuser_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumumailerirekilist','$Vuser_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>マイル履歴</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tusername\n";
			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vuser_maile\n";
			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$lastsyukkinymdtim\n";
			$htmlbody .= "						</td>\n";

//			$htmlbody .= "                                            <td class=\"center\">\n";
//			$htmlbody .= "						$nextsyukkinymdtim\n";
//			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$jyotai\n";
			$htmlbody .= "						</td>\n";

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vuser_sts\n";
			$htmlbody .= "						</td>\n";
*/
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vuser_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vuser_trkdatetime\n";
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

