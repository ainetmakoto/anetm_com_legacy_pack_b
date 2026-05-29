<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4030.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,room_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_RMT4030_ALLKENSAK($PiobjRDB_Database);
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
		$htmlbody .= "                                            <th>部屋名</th>\n";
		$htmlbody .= "                                            <th>部屋メモ</th>\n";
		$htmlbody .= "                                            <th>部屋表示順</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vroom_khn_id = $ref['room_khn_id'];

                        $Vroomkin   = $ref['roomkin'];
                        $Vroommemo    = $ref['roommemo'];
                        $Vroomname    = $ref['roomname'];
                        $Vroomdspjyun    = $ref['roomdspjyun'];

                        $Vroom_sts    = $ref['sts'];
                        $Vroom_nkyymd = $ref['nkyymd'];
                        $Vroom_nkytim = $ref['nkytim'];
                        $Vroom_trkymd = $ref['trkymd'];
                        $Vroom_trktim = $ref['trktim'];

                        $Vroom_nkydatetime = $Vroom_nkyymd.$Vroom_nkytim;
                        $Vroom_trkdatetime = $Vroom_trkymd.$Vroom_trktim;


			if (strlen($Vroom_nkydatetime)>=14){
				$Vroom_nkydatetime_y = substr($Vroom_nkydatetime,0,4);
				$Vroom_nkydatetime_m = substr($Vroom_nkydatetime,4,2);
				$Vroom_nkydatetime_d = substr($Vroom_nkydatetime,6,2);
				$Vroom_nkydatetime_hh = substr($Vroom_nkydatetime,8,2);
				$Vroom_nkydatetime_mm = substr($Vroom_nkydatetime,11,2);
				$Vroom_nkydatetime_ss = substr($Vroom_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vroom_nkydatetime = $Vroom_nkydatetime_y."/".$Vroom_nkydatetime_m."/".$Vroom_nkydatetime_d." ".$Vroom_nkydatetime_hh.":".$Vroom_nkydatetime_mm;
			}else{
				$Vroom_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vroom_trkdatetime)>=14){
				$Vroom_trkdatetime_y = substr($Vroom_trkdatetime,0,4);
				$Vroom_trkdatetime_m = substr($Vroom_trkdatetime,4,2);
				$Vroom_trkdatetime_d = substr($Vroom_trkdatetime,6,2);
				$Vroom_trkdatetime_hh = substr($Vroom_trkdatetime,8,2);
				$Vroom_trkdatetime_mm = substr($Vroom_trkdatetime,11,2);
				$Vroom_trkdatetime_ss = substr($Vroom_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vroom_trkdatetime = $Vroom_trkdatetime_y."/".$Vroom_trkdatetime_m."/".$Vroom_trkdatetime_d." ".$Vroom_trkdatetime_hh.":".$Vroom_trkdatetime_mm;
			}else{
				$Vroom_trkdatetime = "0000/00/00 00:00";
			}

			$Troommemo=COV_TAGSTR($Vroommemo);
			$Troomname=COV_TAGSTR($Vroomname);


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_roumuroomreg','$Vroom_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Troomname\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td>$Troommemo\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vroomdspjyun\n";
/*
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vroom_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vroom_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vroom_trkdatetime\n";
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

