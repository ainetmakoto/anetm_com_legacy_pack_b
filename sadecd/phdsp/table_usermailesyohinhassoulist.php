<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3015.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once("phdsp/func_string.php"); //ストリング関数

//echo "lib";

//$Imagemainpath='uptmp/kensintmp/'.$HOSPTAL_KHN_ID.$kanja_khn_id.$kensin_khn_id.'/';
$Imagemainpath='uptmp/0000000001/'.$ROUMU_KHN_ID.'/';

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,mailesyohin_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
        $PistrKENSAK  .= " and user_khn_id = '$CUST_KHN_ID' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM3015_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";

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
		$htmlbody .= "                                            <th>処理</th>\n";
		$htmlbody .= "                                            <th>交換日時</th>\n";
//		$htmlbody .= "                                            <th>交換者</th>\n";
//		$htmlbody .= "                                            <th>交換者発送先</th>\n";
//		$htmlbody .= "                                            <th>交換者電話</th>\n";
		//$htmlbody .= "                                            <th>交換者あとマイル</th>\n";
		$htmlbody .= "                                            <th>マイル商品名</th>\n";
		//$htmlbody .= "                                            <th>必要マイル数</th>\n";
		$htmlbody .= "                                            <th>マイル商品画像</th>\n";
//		$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                            <th>発送日時</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vmailesyohin_khn_id = $ref['mailesyohin_khn_id'];

                        $Vuser_khn_id   = $ref['user_khn_id'];

                        $Vmaileyou   = $ref['maileyou'];
                        $Vmailesyohin    = $ref['mailesyohin'];
                        $Vmailesyohinimg01    = $ref['mailesyohinimg'];

                        $Vmailesyohin_sts    = $ref['sts'];
                        $Vmailesyohin_nkyymd = $ref['nkyymd'];
                        $Vmailesyohin_nkytim = $ref['nkytim'];
                        $Vmailesyohin_trkymd = $ref['trkymd'];
                        $Vmailesyohin_trktim = $ref['trktim'];

                        $Vmailesyohin_kanryoymd = $ref['kanryoymd'];
                        $Vmailesyohin_kanryotim = $ref['kanryotim'];

                        $Vmailesyohin_nkydatetime = $Vmailesyohin_nkyymd.$Vmailesyohin_nkytim;
                        $Vmailesyohin_trkdatetime = $Vmailesyohin_trkymd.$Vmailesyohin_trktim;

                        $Vmailesyohin_kanryodatetime = $Vmailesyohin_kanryoymd.$Vmailesyohin_kanryotim;

                        $Vmosts   = $ref['mosts'];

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




			if ($Vmosts == "4"){


				if (strlen($Vmailesyohin_kanryodatetime)>=14){
					$Vmailesyohin_kanryodatetime_y = substr($Vmailesyohin_kanryodatetime,0,4);
					$Vmailesyohin_kanryodatetime_m = substr($Vmailesyohin_kanryodatetime,4,2);
					$Vmailesyohin_kanryodatetime_d = substr($Vmailesyohin_kanryodatetime,6,2);
					$Vmailesyohin_kanryodatetime_hh = substr($Vmailesyohin_kanryodatetime,8,2);
					$Vmailesyohin_kanryodatetime_mm = substr($Vmailesyohin_kanryodatetime,11,2);
					$Vmailesyohin_kanryodatetime_ss = substr($Vmailesyohin_kanryodatetime,14,2);
					//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
					$Vmailesyohin_kanryodatetime = $Vmailesyohin_kanryodatetime_y."/".$Vmailesyohin_kanryodatetime_m."/".$Vmailesyohin_kanryodatetime_d." ".$Vmailesyohin_kanryodatetime_hh.":".$Vmailesyohin_kanryodatetime_mm;
				}else{
					$Vmailesyohin_kanryodatetime = "0000/00/00 00:00";
				}
			}else{
				$Vmailesyohin_kanryodatetime = "未処理";
			}

			$Tmailesyohin=COV_TAGSTR($Vmailesyohin);

			if (strlen($Vmailesyohinimg01)>0){

				$pdfimgfile       = $Imagemainpath.$Vmailesyohinimg01;   // 画像ファイル名
				$mailesyohinimg01tag ="<img src='".$pdfimgfile."' name='photoimg' id='bgimg' border='1' width='100'  style='visibility:visible'>";
			}else{
				$mailesyohinimg01tag ='';
			}



			/*

	       		$Vroumu_khn_id = '';
			$Vroumuname = '';
			$Vroumunamekana = '';
			$Vroumujtelno = '';
			$Vroumuhtelno = '';
			$Vroumuemail = '';
			$Vroumuzip = '';
			$Vroumuadr1 = '';
			$Vroumuadr2 = '';
			$Vroumuadr3 = '';
			$Vroumugrp = '';
			$Vroumuarea = '';
			$Vroumupict = '';
			$Vroumucmnt = '';
			$Vroumulat = '';
			$Vroumulon = '';



		        $PistrKENSAK = "sts = '10' ";
		        $PistrKENSAK .= " and roumu_khn_id = '$roumu_khn_ID' ";
		        SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
			if ($intRet == 0){
			//該当なし
			}else{
			//該当あり

				$ref = mysql_fetch_array($sth);

		       		$Vroumu_khn_id = $ref['roumu_khn_id'];
				$Vroumuname = $ref['roumuname'];
				$Vroumunamekana = $ref['roumunamekana'];
				$Vroumujtelno = $ref['roumujtelno'];
				$Vroumuhtelno = $ref['roumuhtelno'];
				$Vroumuemail = $ref['roumuemail'];
				$Vroumuzip = $ref['roumuzip'];
				$Vroumuadr1 = $ref['roumuadr1'];
				$Vroumuadr2 = $ref['roumuadr2'];
				$Vroumuadr3 = $ref['roumuadr3'];
				$Vroumugrp = $ref['roumugrp'];
				$Vroumuarea = $ref['roumuarea'];
				$Vroumupict = $ref['roumupict'];
				$Vroumucmnt = $ref['roumucmnt'];
				$Vroumulat = $ref['roumulat'];
				$Vroumulon = $ref['roumulon'];


				$Troumuname=COV_TAGSTR($roumuname);
				$Troumunamekana=COV_TAGSTR($roumunamekana);
				$Troumujtelno=COV_TAGSTR($roumujtelno);
				$Troumuhtelno=COV_TAGSTR($roumuhtelno);

				$Adr = "〒".$Vroumuzip." "." ".$Vroumuadr1." ".$Vroumuadr2." ".$Vroumuadr3;
				$TVAdr=COV_TAGSTR($Adr);

			}
			*/


			//$roumu_khn_id = '';
		       	$Vusername    = '';
		       	$Vusersuryo   = '';
		       	$Vuserimg01   = '';

			$VloginID = '';
			$Vpass = '';

			$Vwkopnamesei = '';
			$Vwkopnamemei = '';
			$Vwkopnameseikana = '';
			$Vwkopnamemeikana = '';
			$Vwkopjtelno = '';
			$Vwkophtelno = '';
			$Vwkopemail = '';
			$Vwkopzip = '';
			$Vwkopadr1 = '';
			$Vwkopadr2 = '';
			$Vwkopadr3 = '';
			$Vwkopnyusyaymd = '';
			$Vwkoppin = '';
			$Vwkopkosujyogen = '';
			$Vwkopkosujyogentuki = '';
			$Vwkopkosujyogenweek = '';
			$Vwkopjyukihon = '';
			$Vwkopjyujikangai = '';
			$Vwkopjyusinya = '';
			$Vwkopjyujikyu = '';
			$Vwkopjyujikangaijikan = '';
			$Vwkopjyujikangaikaisu = '';
			$Vwkopjyusinyajikan = '';
			$Vwkopjyusinyakaisu = '';
			$Vwkopkoutuhi = '';
			$Vwkopyuukyu = '';
			$Vwkopyuukyukin = '';
			$Vwkopyuukyukinkaisu = '';
			$Vwkopyuukyukinjikan = '';
			$Vwkoppatjikyu = '';
			$Vwkoppatjikangai = '';
			$Vwkoppatsinya = '';
			$Vwkopmailebairitu = '';
			$Vwkoprollscok = '';
			$Vwkoprollscupd = '';
			$Vwkoprollkintaiupd = '';
			$Vwkoprolltisoupd = '';
			$Vwkoprollteateupd = '';
			$Vwkoprolljyugyoupd = '';
			$Vwkoprollooiriupd = '';
			$Vwkoprollkyuryoupd = '';
			$Vwkoprollmaileupd = '';
			$Vwkoprollscsyokai = '';
			$Vwkoprollmailesyokai = '';
			$Vupdworkplaceop_khn_id = '';
			$Vupdworkplaceop_opname = '';
			$Vupdworkplaceop_ymd = '';
			$Vupdworkplaceop_tim = '';

			$Vmaile = '';
			$Vnextscheduleymdtim = '';
			$Vlastsyuttaikinymdtim = '';
			$Vlastsyuttaikinact = '';


			if (strlen($Vuser_khn_id) == 10){

				$PistrKENSAK = "user_khn_id='$Vuser_khn_id'";
				$PistrKENSAK .= " and sts='10'";
				SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
				if ($intRet == 0){
				//該当なし
				}else{
				//該当あり

					$ref = mysql_fetch_array($sth);
		       			//$roumu_khn_id = $ref['roumu_khn_id'];
				       	$Vusername = $ref['username'];
				       	$Vusersuryo = $ref['usersuryo'];
				       	$Vuserimg01 = $ref['userimg01'];

					$VloginID             = $ref['loginid'];
					$Vpass                = $ref['pass'];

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


					$Vmaile = $ref['maile'];
					$Vnextscheduleymdtim = $ref['nextscheduleymdtim'];
					$Vlastsyuttaikinymdtim = $ref['lastsyuttaikinymdtim'];
					$Vlastsyuttaikinact = $ref['lastsyuttaikinact'];


				}
			}


			$Adr = "〒".$Vwkopzip." "." ".$Vwkopadr1." ".$Vwkopadr2." ".$Vwkopadr3;
			$TVAdr=COV_TAGSTR($Adr);


			$Vmostsname = get_3015mosts($Vmosts);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";

/*
			$htmlbody .= "                                          <td>\n";
			//$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumumailesyohinhassoureg','$Vmailesyohin_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>発送完了</button>\n";
			$htmlbody .= "                                            <input type=\"checkbox\"  > \n";
			$htmlbody .= "						</td>\n";
*/

			$htmlbody .= "                                            <td>$Vmostsname \n";

			$htmlbody .= "                                            <td>$Vmailesyohin_nkydatetime \n";

//			$htmlbody .= "                                            <td>$Vwkopnamesei $Vwkopnamemei \n";
//			$htmlbody .= "						</td>\n";
//			$htmlbody .= "                                            <td>$TVAdr\n";
//			$htmlbody .= "						</td>\n";
//			$htmlbody .= "                                            <td>$Vwkopjtelno<br>$Vwkophtelno\n";
//			$htmlbody .= "						</td>\n";
			//$htmlbody .= "                                            <td>$Vmaile\n";
			//$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td>$Tmailesyohin\n";
			$htmlbody .= "						</td>\n";
			//$htmlbody .= "                                            <td class=\"center\">\n";
			//$htmlbody .= "						$Vmaileyou\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$mailesyohinimg01tag\n";
			$htmlbody .= "						</td>\n";
/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmailesyohin_sts\n";
			$htmlbody .= "						</td>\n";
*/

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmailesyohin_kanryodatetime\n";
			$htmlbody .= "						</td>\n";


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

