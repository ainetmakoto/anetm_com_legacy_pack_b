<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4010.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4020.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4025.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4030.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4050.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4052.php"); //HTL_SVSTYPE_KHN

//echo "lib";

$htmlbody = '';

$htmlbody = '';

	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,mentechk_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_RMT4050_ALLKENSAK($PiobjRDB_Database);
//echo "SQL_CHK_ROM1010_ALLKENSAK";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{

		$htmlbody .= "                            <div class=\"table-responsive\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		//$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" >\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		$htmlbody .= "                                            <th></th>\n";
		$htmlbody .= "                                            <th>チェック名</th>\n";
		//$htmlbody .= "                                            <th>チェック内容</th>\n";
		$htmlbody .= "                                            <th>◎</th>\n";
		$htmlbody .= "                                            <th>△</th>\n";
		$htmlbody .= "                                            <th>×</th>\n";
		//$htmlbody .= "                                            <th>日時</th>\n";
		//$htmlbody .= "                                            <th>ステータス</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vmentechk_khn_id = $ref['mentechk_khn_id'];

                        $Vmentechkname   = $ref['mentechkname'];
                        $Vmentechkkin   = $ref['mentechkkin'];
                        $Vmentechkmemo    = $ref['mentechkmemo'];
                        $Vmentechkmaru    = $ref['mentechkmaru'];
                        $Vmentechksankaku    = $ref['mentechksankaku'];
                        $Vmentechkbatu    = $ref['mentechkbatu'];

                        $Vmentechk_sts    = $ref['sts'];
                        $Vmentechk_nkyymd = $ref['nkyymd'];
                        $Vmentechk_nkytim = $ref['nkytim'];
                        $Vmentechk_trkymd = $ref['trkymd'];
                        $Vmentechk_trktim = $ref['trktim'];

                        $Vmentechk_nkydatetime = $Vmentechk_nkyymd.$Vmentechk_nkytim;
                        $Vmentechk_trkdatetime = $Vmentechk_trkymd.$Vmentechk_trktim;


			if (strlen($Vmentechk_nkydatetime)>=14){
				$Vmentechk_nkydatetime_y = substr($Vmentechk_nkydatetime,0,4);
				$Vmentechk_nkydatetime_m = substr($Vmentechk_nkydatetime,4,2);
				$Vmentechk_nkydatetime_d = substr($Vmentechk_nkydatetime,6,2);
				$Vmentechk_nkydatetime_hh = substr($Vmentechk_nkydatetime,8,2);
				$Vmentechk_nkydatetime_mm = substr($Vmentechk_nkydatetime,11,2);
				$Vmentechk_nkydatetime_ss = substr($Vmentechk_nkydatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmentechk_nkydatetime = $Vmentechk_nkydatetime_y."/".$Vmentechk_nkydatetime_m."/".$Vmentechk_nkydatetime_d." ".$Vmentechk_nkydatetime_hh.":".$Vmentechk_nkydatetime_mm;
			}else{
				$Vmentechk_nkydatetime = "0000/00/00 00:00";
			}

			if (strlen($Vmentechk_trkdatetime)>=14){
				$Vmentechk_trkdatetime_y = substr($Vmentechk_trkdatetime,0,4);
				$Vmentechk_trkdatetime_m = substr($Vmentechk_trkdatetime,4,2);
				$Vmentechk_trkdatetime_d = substr($Vmentechk_trkdatetime,6,2);
				$Vmentechk_trkdatetime_hh = substr($Vmentechk_trkdatetime,8,2);
				$Vmentechk_trkdatetime_mm = substr($Vmentechk_trkdatetime,11,2);
				$Vmentechk_trkdatetime_ss = substr($Vmentechk_trkdatetime,14,2);
				//$VJSymdtime_full = $VJSymdtime_y."/".$VJSymdtime_m."/".$VJSymdtime_d." ".$VJSymdtime_hh.":".$VJSymdtime_mm.":".$VJSymdtime_ss;
				$Vmentechk_trkdatetime = $Vmentechk_trkdatetime_y."/".$Vmentechk_trkdatetime_m."/".$Vmentechk_trkdatetime_d." ".$Vmentechk_trkdatetime_hh.":".$Vmentechk_trkdatetime_mm;
			}else{
				$Vmentechk_trkdatetime = "0000/00/00 00:00";
			}

			$Tmentechkname=COV_TAGSTR($Vmentechkname);
			$Tmentechkmemo=COV_TAGSTR($Vmentechkmemo);

			//$chkdtl ="◎".$Vmentechkmaru."<br>";
			//$chkdtl .="△".$Vmentechksankaku."<br>";
			//$chkdtl .="×".$Vmentechkbatu."<br>";


			$chkdtl='';


			$PistrORDERBY  = "  roomdspjyun asc";
			$PistrORDERBY .= " ,menteblockdspjyun asc";
			$PistrORDERBY .= " ,menteblockchkdspjyun asc";
			$PistrORDERBY .= " ,room_khn_id desc";
		        $PistrKENSAK   = "sts = '10' ";
		        $PistrKENSAK  .= " and roumu_khn_id = '$Vroumu_khn_id' ";
		        $PistrKENSAK  .= " and mentechk_khn_id = '$Vmentechk_khn_id' ";
		        //$PistrKENSAK  .= " and menteblock_khn_id = '$Vmenteblock_khn_id' ";
		        //$PistrKENSAK  .= " and menteblockchk_khn_id = '$Vmenteblockchk_khn_id' ";
		        //$PistrKENSAK  .= " and room_khn_id = '$Vroom_khn_id' ";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
		//echo "lib";
			SQL_CHK_RMT4052_ALLKENSAK($PiobjRDB_Database);
		//echo "SQL_CHK_ROM1010_ALLKENSAK";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
			$PistrORDERBY  = "";
			if ($intRet == 0){
				//$htmlbody = "登録データはありません<br>\n";

				//$defjavamentautochk .= '$'."('#".$VColnamesubdtl."Check').prop('checked',false);";

	                        $Vmentechkkekka01 = '';
	                        $Vmentechkimage01 = '';
				$val='';

			}else{


				$sthchk=$sth;
				while($ref = mysql_fetch_array($sthchk)) {
		       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
		                        $Vroom_khn_id = $ref['room_khn_id'];

		                        $Vroomname = $ref['roomname'];
		                        $Vmenteblockname = $ref['menteblockname'];
		                        $Vmenteblockchkname = $ref['menteblockchkname'];

		                        $Vmentechkkekka01 = $ref['mentechkkekka01'];
		                        $Vmentechkimage01 = $ref['mentechkimage01'];


					$cnt_mentechkmaru=0;
					$cnt_mentechksankaku=0;
					$cnt_mentechkbatu=0;

					$search_string="◎";
					if(mb_strpos($Vmentechkkekka01,$search_string, 0, "UTF-8") !== false){
					  //'abcd'のなかに'bc'が含まれている場合
						$cnt_mentechkmaru++;

					}
					$search_string="△";
					if(mb_strpos($Vmentechkkekka01,$search_string, 0, "UTF-8") !== false){
					  //'abcd'のなかに'bc'が含まれている場合
						$cnt_mentechksankaku++;
					}
					$search_string="×";
					if(mb_strpos($Vmentechkkekka01,$search_string, 0, "UTF-8") !== false){
					  //'abcd'のなかに'bc'が含まれている場合
						$cnt_mentechkbatu++;
					}

					$chkdtl .= "<b>".$Vroomname."</b>\n";

//正常の場合は部屋名のみ記載する
					if ($cnt_mentechksankaku > 0 || $cnt_mentechkbatu > 0){
						$chkdtl .= "・".$Vmenteblockname."\n";
						$chkdtl .= "[".$Vmenteblockchkname."]\n";
						if ($cnt_mentechkmaru > 0){
							$chkdtl .= ""."<span style=\"color:#0000ff;\">".$Vmentechkkekka01."</span>\n";
						}
						if ($cnt_mentechksankaku > 0){
							$chkdtl .= ""."<span style=\"color:#00ff00;\">".$Vmentechkkekka01."</span>\n";
						}
						if ($cnt_mentechkbatu > 0){
							$chkdtl .= ""."<span style=\"color:#ff0000;\">".$Vmentechkkekka01."</span>\n";
						}
					}
					if ($cnt_mentechkbatu > 0){
						if (strlen($Vmentechkimage01)>0){
							$pdfimgfile       = $Imagemainpath.$Vmentechkimage01;   // 画像ファイル名
							$chkdtl .= "<img src='".$pdfimgfile."' name='photoimg' id='bgimg' border='1' width='100'  style='visibility:visible'>";
						}
					}
					$chkdtl .= "<hr>\n";

				}
			}





			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_rmtchklistreg','$Vmentechk_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>内容詳細</button>\n";
			$htmlbody .= "                                            <button  class=\"btn btn-success btn-sm\" ><i class=\"fa fa-pencil-square-o fa-lg\"></i>修繕</button>\n";
			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">$Tmentechkname<br>\n";
			$htmlbody .= "						$chkdtl\n";
			$htmlbody .= "						</td>\n";

//			$htmlbody .= "                                            <td class=\"center\">\n";
//			$htmlbody .= "						$chkdtl\n";
//			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmentechkmaru\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmentechksankaku\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmentechkbatu\n";
			$htmlbody .= "						</td>\n";

			//$htmlbody .= "                                            <td class=\"center\">\n";
			//$htmlbody .= "						$Vmentechkkin\n";
			//$htmlbody .= "						</td>\n";

/*

			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "						$Vmentechk_sts\n";
			$htmlbody .= "						</td>\n";
*/

/*
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmentechk_nkydatetime\n";
			$htmlbody .= "						</td>\n";
			$htmlbody .= "                                            <td class=\"center\">\n";
			$htmlbody .= "					        $Vmentechk_trkdatetime\n";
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

