<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2010.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN

//echo "lib";

$htmlbody = '';


$htmlbodyclender = '';

//選択中日付スタイル
$LC_Clender_sel_style=' style="background-color:rgba(145,10,130,0.3);" ';
//日曜日日付スタイル
$LC_Clender_sun_style=' style="background-color:rgba(255,153,143,0.3);"  ';
//土曜日日付スタイル
$LC_Clender_sat_style=' style="background-color:rgba(153,204,255,0.3);"  ';
//それ以外日付スタイル
$LC_Clender_oth_style=' style="background-color:#f0f0f0;"  ';

$yotei_oncolor='#ff0000';
$yotei_defcolor='#ffffff';
$jisseki_oncolor='#0000ff';
$jisseki_defcolor='#ffffff';

//とある日付のデータを取得します。
//日別データは、オーダーテーブルを日付で抽出してループ表示します。
//$Symdtime = $symd." ".'00:00';
$Symdtime = $symd." ".'09:00';
//$Eymdtime = $symd." ".'23:59';
$symdymdp = date("Y/m/d", strtotime("$symd 1 day"  ));
//$Eymdtime = $symdymdp." ".'23:59';
$Eymdtime = $symdymdp." ".'08:59';


//勤務の遅刻許容
$strglaytime='15';
//勤務の退社許容
$endglaytime='15';

require("phdsp/sub_syuttaikinkousuinit.php"); //

//前月の締め
$wkop_staymd=substr(date("Ymd", strtotime("$symd -1 month"  )),0,6).$roumu_simebi; //'20190428';
//当月の締め
$wkop_endymd=substr(date("Ymd", strtotime("$symd -0 month"  )),0,6).$roumu_simebi; //'20190528';

$syosutenketa=2;

//echo "wkop_staymd = @".$wkop_staymd."@\n";
//echo "wkop_endymd = @".$wkop_endymd."@\n";

//25日から月末まで
echo "締め日:".$roumu_simebi."\n";

//年度締め月
echo " / 締め月:".$roumu_nensime."<br>\n";

//echo "symd=".$symd."<br>\n";

//echo "zennendostart=".$zennendostart."<br>\n";
//echo "gennendostart=".$gennendostart."<br>\n";
//echo "yokunendostart=".$yokunendostart."<br>\n";

//$wwwnendymd = date("Ymd", strtotime("$zennendostart +1 day"  ));
$wwwnendymd = date("Ymd", strtotime("$zennendostart +0 day"  ));

$roopcntmax=12;
$roopcnt=0;
while(1){
	$roopcnt++;

	if ($roopcnt > $roopcntmax){
		break;
	}
	$wwwnendymd = date("Ymd", strtotime("$wwwnendymd +1 month"  ));

	//echo "$roopcnt $wwwnendymd<br>\n";

//今月目標

//今月見込み

//前年度実績

//達成率
	
//今月累計

//前年累計

//達成率

//今月休憩数

//前年累計休憩数

//今月累計宿泊数

//前年累計宿泊数



}


/*
	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,user_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	$PistrORDERBY='';
	SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{


	}
*/

/*

		$htmlbody .= "                            <div class=\"table-responsive\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		//$htmlbody .= "                                            <th></th>\n";
		$htmlbody .= "                                            <th>出退勤日付</th>\n";
		$htmlbody .= "                                            <th>氏名（姓名）</th>\n";
		$htmlbody .= "                                            <th>IN</th>\n";
		$htmlbody .= "                                            <th>OUT</th>\n";
		$htmlbody .= "                                            <th>勤務時間</th>\n";
		$htmlbody .= "                                            <th>基本給</th>\n";
		$htmlbody .= "                                            <th>時間外手当</th>\n";
		$htmlbody .= "                                            <th>深夜手当</th>\n";
		$htmlbody .= "                                            <th>大入り</th>\n";
		$htmlbody .= "                                            <th>特別手当</th>\n";
		$htmlbody .= "                                            <th>交通費</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vsyuttaikin_khn_id = $ref['syuttaikin_khn_id'];

                        //$Vsyuttaikinsuryo   = $ref['syuttaikinsuryo'];
                        //$Vsyuttaikinname    = $ref['syuttaikinname'];


			$VVworkplaceop_khn_id = $ref['workplaceop_khn_id'];
			$VVsimei = $ref['simei'];
			$VVsyuttaikinymd = $ref['syuttaikinymd'];
			$VVsyuttaikinyukujitu = $ref['syuttaikinyukujitu'];
			$VVstaymd = $ref['staymd'];
			$VVstatim = $ref['statim'];
			$VVstatyu = $ref['statyu'];
			$VVendymd = $ref['endymd'];
			$VVendtim = $ref['endtim'];
			$VVendtyu = $ref['endtyu'];
			$VVkinmukousu = $ref['kinmukousu'];
			$VVkihonkyu = $ref['kihonkyu'];
			$VVjikangai = $ref['jikangai'];
			$VVsinya = $ref['sinya'];
			$VVooiri = $ref['ooiri'];
			$VVtokubetu = $ref['tokubetu'];
			$VVkoutuhi = $ref['koutuhi'];
			$VVupdworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
			$VVupdworkplaceop_opname = $ref['updworkplaceop_opname'];
			$VVupdworkplaceop_ymd = $ref['updworkplaceop_ymd'];
			$VVupdworkplaceop_tim = $ref['updworkplaceop_tim'];



                        $Vsyuttaikin_sts    = $ref['sts'];
                        $Vsyuttaikin_nkyymd = $ref['nkyymd'];
                        $Vsyuttaikin_nkytim = $ref['nkytim'];
                        $Vsyuttaikin_trkymd = $ref['trkymd'];
                        $Vsyuttaikin_trktim = $ref['trktim'];

                        $Vsyuttaikin_nkydatetime = $Vsyuttaikin_nkyymd.$Vsyuttaikin_nkytim;
                        $Vsyuttaikin_trkdatetime = $Vsyuttaikin_trkymd.$Vsyuttaikin_trktim;


			if (strlen($Vsyuttaikin_nkydatetime)>=14){
				$Vsyuttaikin_nkydatetime_y = substr($Vsyuttaikin_nkydatetime,0,4);
				$Vsyuttaikin_nkydatetime_m = substr($Vsyuttaikin_nkydatetime,4,2);
				$Vsyuttaikin_nkydatetime_d = substr($Vsyuttaikin_nkydatetime,6,2);
				$Vsyuttaikin_nkydatetime_hh = substr($Vsyuttaikin_nkydatetime,8,2);
				$Vsyuttaikin_nkydatetime_mm = substr($Vsyuttaikin_nkydatetime,11,2);
				$Vsyuttaikin_nkydatetime_ss = substr($Vsyuttaikin_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vsyuttaikin_nkydatetime = $Vsyuttaikin_nkydatetime_y."/".$Vsyuttaikin_nkydatetime_m."/".$Vsyuttaikin_nkydatetime_d." ".$Vsyuttaikin_nkydatetime_hh.":".$Vsyuttaikin_nkydatetime_mm;
			}else{
				$Vsyuttaikin_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vsyuttaikin_trkdatetime)>=14){
				$Vsyuttaikin_trkdatetime_y = substr($Vsyuttaikin_trkdatetime,0,4);
				$Vsyuttaikin_trkdatetime_m = substr($Vsyuttaikin_trkdatetime,4,2);
				$Vsyuttaikin_trkdatetime_d = substr($Vsyuttaikin_trkdatetime,6,2);
				$Vsyuttaikin_trkdatetime_hh = substr($Vsyuttaikin_trkdatetime,8,2);
				$Vsyuttaikin_trkdatetime_mm = substr($Vsyuttaikin_trkdatetime,11,2);
				$Vsyuttaikin_trkdatetime_ss = substr($Vsyuttaikin_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vsyuttaikin_trkdatetime = $Vsyuttaikin_trkdatetime_y."/".$Vsyuttaikin_trkdatetime_m."/".$Vsyuttaikin_trkdatetime_d." ".$Vsyuttaikin_trkdatetime_hh.":".$Vsyuttaikin_trkdatetime_mm;
			}else{
				$Vsyuttaikin_trkdatetime = "0000/00/00 00:00";
			}

			$Tsyuttaikinname=COV_TAGSTR($Vsyuttaikinname);


			if (strlen($VVstaymd)>=8){
				$Vsyuttaikin_staymd_m = substr($VVstaymd,4,2);
				$Vsyuttaikin_staymd_d = substr($VVstaymd,6,2);
				$Vsyuttaikin_staymd = $Vsyuttaikin_trkdatetime_m."/".$Vsyuttaikin_trkdatetime_d;
			}else{
				$Vsyuttaikin_staymd = "00/00";
			}



			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			//$htmlbody .= "                                          <td>\n";
			//$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumusyuttaikinreg','$Vsyuttaikin_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			//$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$VVstaymd\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVsimei\n";
			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVstatim\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVendtim\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVkinmukousu\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVkihonkyu\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVjikangai\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVsinya\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVooiri\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVtokubetu\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$VVkoutuhi\n";
			$htmlbody .= "						</td>\n";



//			$htmlbody .= "                                            <td class=\"center\">\n";
//			$htmlbody .= "						$Vsyuttaikin_sts\n";
//			$htmlbody .= "						</td>\n";

//			$htmlbody .= "                                            <td class=\"center\">\n";
//			$htmlbody .= "					        $Vsyuttaikin_nkydatetime\n";
//			$htmlbody .= "						</td>\n";
//			$htmlbody .= "                                            <td class=\"center\">\n";
//			$htmlbody .= "					        $Vsyuttaikin_trkdatetime\n";
//			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                        </tr>\n";
			$htmlbody .= "\n";
			$htmlbody .= "\n";
			$htmlbody .= "\n";


		}

		$htmlbody .= "                                    </tbody>\n";
		$htmlbody .= "                                </table>\n";
		$htmlbody .= "\n";
		$htmlbody .= "                        </div>\n";

*/


echo $htmlbody;

echo $defjavacolerrchk ;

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

