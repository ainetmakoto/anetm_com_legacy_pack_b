<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

//echo "lib";

$htmlbody = '';

	$PistrORDERBY = " roumu_khn_id desc";
        $PistrKENSAK = "sts = '10' ";
        $PistrKENSAK  .= " and center_khn_id = '$Center_khn_ID' ";
//echo "lib";
	SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
//echo "SQL_CHK_ROM1010_ALLKENSAK";
//echo "intRet=$intRet";
	if ($intRet == 0){
		$htmlbody = "登録データはありません<br>\n";
	}else{

		$htmlbody .= "                            <div class=\"table-responsive\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		$htmlbody .= "                                            <th></th>\n";


		$htmlbody .= "                                            <th>勤怠画像</th>\n";
		$htmlbody .= "                                            <th>就業場所名</th>\n";
		$htmlbody .= "                                            <th>タイムカードURL</th>\n";
		$htmlbody .= "                                            <th>住所</th>\n";
		//$htmlbody .= "                                            <th>本予<br>本設室</th>\n";
		//$htmlbody .= "                                            <th>明予<br>明設室</th>\n";
		//$htmlbody .= "                                            <th>２予<br>２設室</th>\n";
		//$htmlbody .= "                                            <th>昨実</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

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

		       	$Veighteensts = $ref['eighteensts'];

       			$Vcenter_khn_id = $ref['center_khn_id'];

			//デフォルトID
			$VLoginID = "//".$Vroumu_khn_id;
			$VPass = "//".$Vroumu_khn_id;

			$Troumuname=COV_TAGSTR($Vroumuname);
			$Troumunamekana=COV_TAGSTR($Vroumunamekana);
			$Troumujtelno=COV_TAGSTR($Vroumujtelno);
			$Troumuhtelno=COV_TAGSTR($Vroumuhtelno);

			$VAdr = "〒".$Vroumuzip." "." ".$Vroumuadr1." ".$Vroumuadr2." ".$Vroumuadr3;
			$TAdr=COV_TAGSTR($VAdr);

			$VAdrzip = "〒".$Vroumuzip;
			$TAdrzip=COV_TAGSTR($VAdrzip);
			$VAdradr1 = $Vroumuadr1;
			$TAdradr1=COV_TAGSTR($VAdradr1);
			$VAdradr2 = $Vroumuadr2;
			$TAdradr2=COV_TAGSTR($VAdradr2);
			$VAdradr3 =$Vroumuadr3;
			$TAdradr3=COV_TAGSTR($VAdradr3);

                        $VKyoRiyosu = 0;
                        $VKyoAkisu  = 0;
                        $VAsuRiyosu = 0;
                        $VAsuAkisu  = 0;
                        $VNigRiyosu = 0;
                        $VNigAkisu  = 0;
                        $VSakuJisu  = 0;



			$timecardurl="https://www.anetm.com/roumu-hayama/m.php?sc=dsp_top&rmid=".($Vroumu_khn_id * 1)."&ss=".$z;
			//https://www.anetm.com/roumu-hayama/m.php?sc=dsp_top&rmid=1&ss



			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";
			$htmlbody .= "                                          <td>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-primary btn-sm\" onClick=doIt('dsp_centerroumureg','$Vroumu_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>情報変更</button>\n";
		//	$htmlbody .= "						   <br><br>\n";
/*
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_centerroumusvstimelist','$Vroumu_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>サービス</button>\n";
			$htmlbody .= "						   <br><br>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-info btn-sm\" onClick=doIt('dsp_centerroumusvstypelist','$Vroumu_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>室タイプ</button>\n";
*/
			$htmlbody .= "                                <button type=\"button\" class=\"btn btn-primary\" onClick=doItLogin('mmLogin.php','dsp_helptop','$VLoginID','$VPass') >ログイン</button>\n";
		//	$htmlbody .= "						   <br><br>\n";
			$htmlbody .= "                                            <button type=\"button\" class=\"btn btn-info btn-sm\" onClick=doIt('dsp_roumuoplist','$Vroumu_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>オペレータ</button>\n";

			$htmlbody .= "						</td>\n";
			//$htmlbody .= "                                            <td><div id=\"h_pict\"><img src=\"img/roumu_img/" . $Vroumupict . "\" width=\"200\" alt=\"\"/></div>\n";
			$htmlbody .= "                                            <td><div id=\"h_pict\"><img src=\"upimg/0000000001/".$Vroumu_khn_id ."/" . $Vroumupict . "\" width=\"200\" alt=\"\"/></div>\n";

//			$htmlbody .= "                                            <td><div id=\"h_pict\"><img src=\"upimg/".$Vcenter_khn_id ."/".$Vroumu_khn_id ."/" . $Vroumupict . "\" width=\"200\" alt=\"\"/></div>\n";
//			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td>$Troumuname\n";
			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td>$timecardurl\n";
			$htmlbody .= "						</td>\n";

			$htmlbody .= "                                            <td class=\"center\">\n";
			//$htmlbody .= "						$TAdr\n";
//			$htmlbody .= "						エリア：$Vroumuarea <br>\n";
			$htmlbody .= "						$TAdrzip<br>$TAdradr1<br>$TAdradr2<br>$TAdradr3<br><font color=#ff0000>$Veighteenstsname</font>\n";
			$htmlbody .= "						</td>\n";
			//$htmlbody .= "                                            <td class=\"center\">\n";
			//$htmlbody .= "						$VKyoRiyosu / $VKyoAkisu\n";
			//$htmlbody .= "						</td>\n";
			//$htmlbody .= "                                            <td class=\"center\">\n";
			//$htmlbody .= "						$VAsuRiyosu / $VAsuAkisu\n";
			//$htmlbody .= "						</td>\n";
			//$htmlbody .= "                                            <td class=\"center\">\n";
			//$htmlbody .= "						$VNigRiyosu / $VNigAkisu\n";
			//$htmlbody .= "						</td>\n";
			//$htmlbody .= "                                            <td class=\"center\">\n";
			//$htmlbody .= "						$VSakuJisu\n";
			//$htmlbody .= "						</td>\n";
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

/*
$htmlbody = "<br>\n";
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

