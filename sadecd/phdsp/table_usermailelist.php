<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

//$Imagemainpath='uptmp/kensintmp/'.$HOSPTAL_KHN_ID.$kanja_khn_id.$kensin_khn_id.'/';
$Imagemainpath='uptmp/0000000001/'.$ROUMU_KHN_ID.'/';

$htmlbody = '';




	$PistrKENSAK = "user_khn_id='$CUST_KHN_ID'";
	$PistrKENSAK .= " and sts='10'";
	SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	//該当なし
	}else{
	//該当あり

		$ref = mysql_fetch_array($sth);
		//$roumu_khn_id = $ref['roumu_khn_id'];
	       	$username = $ref['username'];
	       	$usersuryo = $ref['usersuryo'];
	       	$userimg01 = $ref['userimg01'];

		$loginID             = $ref['loginid'];
		$pass                = $ref['pass'];

		$wkopnamesei = $ref['wkopnamesei'];
		$wkopnamemei = $ref['wkopnamemei'];
		$wkopnameseikana = $ref['wkopnameseikana'];
		$wkopnamemeikana = $ref['wkopnamemeikana'];
		$wkopjtelno = $ref['wkopjtelno'];
		$wkophtelno = $ref['wkophtelno'];
		$wkopemail = $ref['wkopemail'];
		$wkopzip = $ref['wkopzip'];
		$wkopadr1 = $ref['wkopadr1'];
		$wkopadr2 = $ref['wkopadr2'];
		$wkopadr3 = $ref['wkopadr3'];
		$wkopnyusyaymd = $ref['wkopnyusyaymd'];
		$wkoppin = $ref['wkoppin'];
		$wkopkosujyogen = $ref['wkopkosujyogen'];
		$wkopkosujyogentuki = $ref['wkopkosujyogentuki'];
		$wkopkosujyogenweek = $ref['wkopkosujyogenweek'];
		$wkopjyukihon = $ref['wkopjyukihon'];
		$wkopjyujikangai = $ref['wkopjyujikangai'];
		$wkopjyusinya = $ref['wkopjyusinya'];
		$wkopjyujikyu = $ref['wkopjyujikyu'];
		$wkopjyujikangaijikan = $ref['wkopjyujikangaijikan'];
		$wkopjyujikangaikaisu = $ref['wkopjyujikangaikaisu'];
		$wkopjyusinyajikan = $ref['wkopjyusinyajikan'];
		$wkopjyusinyakaisu = $ref['wkopjyusinyakaisu'];
		$wkopkoutuhi = $ref['wkopkoutuhi'];
		$wkopyuukyu = $ref['wkopyuukyu'];
		$wkopyuukyukin = $ref['wkopyuukyukin'];
		$wkopyuukyukinkaisu = $ref['wkopyuukyukinkaisu'];
		$wkopyuukyukinjikan = $ref['wkopyuukyukinjikan'];
		$wkoppatjikyu = $ref['wkoppatjikyu'];
		$wkoppatjikangai = $ref['wkoppatjikangai'];
		$wkoppatsinya = $ref['wkoppatsinya'];
		$wkopmailebairitu = $ref['wkopmailebairitu'];
		$wkoprollscok = $ref['wkoprollscok'];
		$wkoprollscupd = $ref['wkoprollscupd'];
		$wkoprollkintaiupd = $ref['wkoprollkintaiupd'];
		$wkoprolltisoupd = $ref['wkoprolltisoupd'];
		$wkoprollteateupd = $ref['wkoprollteateupd'];
		$wkoprolljyugyoupd = $ref['wkoprolljyugyoupd'];
		$wkoprollooiriupd = $ref['wkoprollooiriupd'];
		$wkoprollkyuryoupd = $ref['wkoprollkyuryoupd'];
		$wkoprollmaileupd = $ref['wkoprollmaileupd'];
		$wkoprollscsyokai = $ref['wkoprollscsyokai'];
		$wkoprollmailesyokai = $ref['wkoprollmailesyokai'];
		$updworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
		$updworkplaceop_opname = $ref['updworkplaceop_opname'];
		$updworkplaceop_ymd = $ref['updworkplaceop_ymd'];
		$updworkplaceop_tim = $ref['updworkplaceop_tim'];

		$maile = $ref['maile'];
		$nextscheduleymdtim = $ref['nextscheduleymdtim'];
		$lastsyuttaikinymdtim = $ref['lastsyuttaikinymdtim'];
		$lastsyuttaikinact = $ref['lastsyuttaikinact'];


		if ($wkoprollscok == "1"){
			$chk_wkoprollscok_sel = 'checked';
		}else{
			$chk_wkoprollscok_sel = '';
		}

		if ($wkoprollscupd == "1"){
			$chk_wkoprollscupd_sel = 'checked';
		}else{
			$chk_wkoprollscupd_sel = '';
		}
		if ($wkoprollkintaiupd == "1"){
			$chk_wkoprollkintaiupd_sel = 'checked';
		}else{
			$chk_wkoprollkintaiupd_sel = '';
		}
		if ($wkoprolltisoupd == "1"){
			$chk_wkoprolltisoupd_sel = 'checked';
		}else{
			$chk_wkoprolltisoupd_sel = '';
		}
		if ($wkoprollteateupd == "1"){
			$chk_wkoprollteateupd_sel = 'checked';
		}else{
			$chk_wkoprollteateupd_sel = '';
		}
		if ($wkoprolljyugyoupd == "1"){
			$chk_wkoprolljyugyoupd_sel = 'checked';
		}else{
			$chk_wkoprolljyugyoupd_sel = '';
		}
		if ($wkoprollooiriupd == "1"){
			$chk_wkoprollooiriupd_sel = 'checked';
		}else{
			$chk_wkoprollooiriupd_sel = '';
		}
		if ($wkoprollkyuryoupd == "1"){
			$chk_wkoprollkyuryoupd_sel = 'checked';
		}else{
			$chk_wkoprollkyuryoupd_sel = '';
		}
		if ($wkoprollmaileupd == "1"){
			$chk_wkoprollmaileupd_sel = 'checked';
		}else{
			$chk_wkoprollmaileupd_sel = '';
		}
		if ($wkoprollscsyokai == "1"){
			$chk_wkoprollscsyokai_sel = 'checked';
		}else{
			$chk_wkoprollscsyokai_sel = '';
		}
		if ($wkoprollmailesyokai == "1"){
			$chk_wkoprollmailesyokai_sel = 'checked';
		}else{
			$chk_wkoprollmailesyokai_sel = '';
		}

	}


	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,mailesyohin_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM3020_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>マイル商品名</th>\n";
		$htmlbody .= "                                            <th>現在マイル数</th>\n";
		$htmlbody .= "                                            <th>必要マイル数</th>\n";
		$htmlbody .= "                                            <th>マイル商品画像</th>\n";
//		$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vmailesyohin_khn_id = $ref['mailesyohin_khn_id'];

                        $Vmaileyou   = $ref['maileyou'];
                        $Vmailesyohin    = $ref['mailesyohin'];
                        $Vmailesyohinimg01    = $ref['mailesyohinimg'];

                        $Vmailesyohin_sts    = $ref['sts'];
                        $Vmailesyohin_nkyymd = $ref['nkyymd'];
                        $Vmailesyohin_nkytim = $ref['nkytim'];
                        $Vmailesyohin_trkymd = $ref['trkymd'];
                        $Vmailesyohin_trktim = $ref['trktim'];

                        $Vmailesyohin_nkydatetime = $Vmailesyohin_nkyymd.$Vmailesyohin_nkytim;
                        $Vmailesyohin_trkdatetime = $Vmailesyohin_trkymd.$Vmailesyohin_trktim;


			if (strlen($Vmailesyohin_nkydatetime)>=14){
				$Vmailesyohin_nkydatetime_y = substr($Vmailesyohin_nkydatetime,0,4);
				$Vmailesyohin_nkydatetime_m = substr($Vmailesyohin_nkydatetime,4,2);
				$Vmailesyohin_nkydatetime_d = substr($Vmailesyohin_nkydatetime,6,2);
				$Vmailesyohin_nkydatetime_hh = substr($Vmailesyohin_nkydatetime,8,2);
				$Vmailesyohin_nkydatetime_mm = substr($Vmailesyohin_nkydatetime,11,2);
				$Vmailesyohin_nkydatetime_ss = substr($Vmailesyohin_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmailesyohin_nkydatetime = $Vmailesyohin_nkydatetime_y."/".$Vmailesyohin_nkydatetime_m."/".$Vmailesyohin_nkydatetime_d." ".$Vmailesyohin_nkydatetime_hh.":".$Vmailesyohin_nkydatetime_mm;
			}else{
				$Vmailesyohin_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmailesyohin_trkdatetime)>=14){
				$Vmailesyohin_trkdatetime_y = substr($Vmailesyohin_trkdatetime,0,4);
				$Vmailesyohin_trkdatetime_m = substr($Vmailesyohin_trkdatetime,4,2);
				$Vmailesyohin_trkdatetime_d = substr($Vmailesyohin_trkdatetime,6,2);
				$Vmailesyohin_trkdatetime_hh = substr($Vmailesyohin_trkdatetime,8,2);
				$Vmailesyohin_trkdatetime_mm = substr($Vmailesyohin_trkdatetime,11,2);
				$Vmailesyohin_trkdatetime_ss = substr($Vmailesyohin_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmailesyohin_trkdatetime = $Vmailesyohin_trkdatetime_y."/".$Vmailesyohin_trkdatetime_m."/".$Vmailesyohin_trkdatetime_d." ".$Vmailesyohin_trkdatetime_hh.":".$Vmailesyohin_trkdatetime_mm;
			}else{
				$Vmailesyohin_trkdatetime = "0000/00/00 00:00";
			}

			$Tmailesyohin=COV_TAGSTR($Vmailesyohin);

			if (strlen($Vmailesyohinimg01)>0){

				$pdfimgfile       = $Imagemainpath.$Vmailesyohinimg01;   // 画像ファイル名
				$mailesyohinimg01tag ="<img src='".$pdfimgfile."' name='photoimg' id='bgimg' border='1' width='100'  style='visibility:visible'>";
			}else{
				$mailesyohinimg01tag ='';
			}


			if ($maile > $Vmaileyou){
				$mailett='マイルで商品交換の確認';
				$mailemsg =$Vmaileyou." のマイルを消費して<br>".$Tmailesyohin."と交換しますか？";
			}else{
				$mailett='マイルで商品交換の確認';
				$mailemsg =$Vmaileyou." の商品と交換するには<br>".$Tmailesyohin."マイルが必要です。";
			}

			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=\"ShowJQueryConfirmDialog( '$mailett' ,'$mailemsg' ,'dsp_usermaileregok','$Vmailesyohin_khn_id');\" ><i class=\"fa fa-pencil-square-o fa-lg\"></i>交換</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Tmailesyohin\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$maile\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmaileyou\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$mailesyohinimg01tag\n";
			$htmlbody .= "						</td>\n";
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmailesyohin_sts\n";
			$htmlbody .= "						</td>\n";
*/
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmailesyohin_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmailesyohin_trkdatetime\n";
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

