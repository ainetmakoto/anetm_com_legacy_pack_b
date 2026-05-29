<?PHP

//echo LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php";

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN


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

require("phdsp/sub_syuttaikinkousuinit.php"); //

//前月の締め
$wkop_staymd=substr(date("Ymd", strtotime("$symd -1 month"  )),0,6).$roumu_simebi; //'20190428';
//当月の締め
$wkop_endymd=substr(date("Ymd", strtotime("$symd -0 month"  )),0,6).$roumu_simebi; //'20190528';

$syosutenketa=2;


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


		$defjavacolerrchk = "<script>";
		$defjavacolerrchk .= '$'."(function() {";


		$sthroop=$sth;
		$r=0;
		$colr=0;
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


                        $Vuser_sts    = $ref['sts'];
                        $Vuser_nkyymd = $ref['nkyymd'];
                        $Vuser_nkytim = $ref['nkytim'];
                        $Vuser_trkymd = $ref['trkymd'];
                        $Vuser_trktim = $ref['trktim'];




			$colr++;

                     	$rom_user_khn_id["$colr"] = $Vuser_khn_id;
                     	$rom_simei["$colr"] = $Vwkopnamesei." ".$Vwkopnamemei;

			//当月の締め日までの合計工数
                     	$rom_sumkousu["$colr"] = 0;

			//当月の締め日までの合計工数
                     	$rom_sumkousu["$colr"] = 0;
			$PistrSELECT = "sum(kinmukousu) as sumkinmukousu";
		        $PistrKENSAK   = "sts = '10' ";
		        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
		        $PistrKENSAK  .= " and user_khn_id = '$Vuser_khn_id' ";
		        $PistrKENSAK  .= " and staymd > '$wkop_staymd' ";
		        $PistrKENSAK  .= " and endymd <= '$wkop_endymd' ";
		//echo "PistrKENSAK=$PistrKENSAK";
		//echo "intRet=$intRet";
		//echo "lib";
			SQL_CHK_ROM1020_SELALLKENSAK($PiobjRDB_Database);
			if ($intRet == 0){
			}else{
				$ref = mysql_fetch_array($sth);
				$Vsumkinmukousu = $ref['sumkinmukousu'];
	                     	$rom_sumkousu["$colr"] = floor( $Vsumkinmukousu * pow( 10 , $syosutenketa ) ) / pow( 10 , $syosutenketa ) ;
			}



			//当日から６０日間
			$daycnt = 0;
			$week = array("日", "月", "火", "水", "木", "金", "土");
			$daystrweek= date("w", strtotime("+".$daycnt." day"  ));
			$month = date('M', strtotime("+".$daycnt." day"  ));
			while ($daycnt < 60) {
			    $daystrfull= date("Y/m/d", strtotime("+".$daycnt." day"  ));
			    $daystrmd= date("m/d", strtotime("+".$daycnt." day"  ));
			    $daystrd= date("j", strtotime("+".$daycnt." day"  ));
			    $daystrparam= date("Ymd", strtotime("+".$daycnt." day"  ));
			    $daystrday= date("Y/m/d", strtotime("+".$daycnt." day"  ));
			    $daystrweek= date("w", strtotime("+".$daycnt." day"  ));

			    //日付と曜日でスタイル分ける
			    $clender_style='';
			    $clender_nb_style='';
			    if ($daystrparam == $yymd){
			        $clender_style=$LC_Clender_sel_style;
			    }else if ($daystrweek == 6){
			        $clender_style=$LC_Clender_sat_style;
			    }else if ($daystrweek == 0){
			        $clender_style=$LC_Clender_sun_style;
			    }else{
			        $clender_style=$LC_Clender_oth_style;
			    }
			    if ($daystrweek == 6){
			        $clender_nb_style=$LC_Clender_sat_style;
			    }else if ($daystrweek == 0){
			        $clender_nb_style=$LC_Clender_sun_style;
			    }else{
			        $clender_nb_style=$LC_Clender_oth_style;
			    }
			    //日付と曜日でスタイル分ける


				if ($colr == 1){
					$htmlbodyclender .= "                                            <th  $clender_style>\n";
					$htmlbodyclender .= "                                            $daystrmd\n";
					$htmlbodyclender .= "                                            </th>\n";
				}


				$VVschduleschdule_khn_id  = '';
				$VVschduleymd = '';
				$VVschdulefromtim = '';
				$VVschduletotim = '';
				$VVworkplaceop_khn_id = '';
				$VVsimei = '';
				$VVupdworkplaceop_khn_id = '';
				$VVupdworkplaceop_opname = '';
				$VVupdworkplaceop_ymd = '';
				$VVupdworkplaceop_tim = '';

				$PistrKENSAK = "schduleymd='$daystrparam'";
				$PistrKENSAK .= " and user_khn_id='$Vuser_khn_id'";
			        $PistrKENSAK  .= " and roumu_khn_id = '$Vroumu_khn_id' ";
				$PistrKENSAK .= " and sts='10'";
				SQL_CHK_ROM2010_ALLKENSAK($PiobjRDB_Database);
				if ($intRet == 0){
				//該当なし
				}else{
				//該当あり

					$ref = mysql_fetch_array($sth);
		       			//$roumu_khn_id = $ref['roumu_khn_id'];
				       	$VVschdulename = $ref['schdulename'];
				       	//$schdulesuryo = $ref['schdulesuryo'];
				       	//$schduleimg01 = $ref['schduleimg01'];

					$VVschduleschdule_khn_id = $ref['schdule_khn_id'];
					$VVschduleymd = $ref['schduleymd'];
					$VVschdulefromtim = $ref['schdulefromtim'];
					$VVschduletotim = $ref['schduletotim'];
					$VVworkplaceop_khn_id = $ref['workplaceop_khn_id'];
					$VVsimei = $ref['simei'];
					$VVupdworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
					$VVupdworkplaceop_opname = $ref['updworkplaceop_opname'];
					$VVupdworkplaceop_ymd = $ref['updworkplaceop_ymd'];
					$VVupdworkplaceop_tim = $ref['updworkplaceop_tim'];



				}

				//$VVschdulefromtim = '09:00';
				//$VVschduletotim = '14:00';

	                     	$rom_schdule_schdule_khn_id["$colr"]["$daycnt"] = $VVschduleschdule_khn_id;
	                     	$rom_schdule_ymd["$colr"]["$daycnt"] = $daystrparam;
	                     	$rom_schdule_ymdmd["$colr"]["$daycnt"] = $daystrmd;
	                     	$rom_schdule_simei["$colr"]["$daycnt"] = $Vwkopnamesei." ".$Vwkopnamemei;
	                     	$rom_schdule_user_khn_id["$colr"]["$daycnt"] = $Vuser_khn_id;
	                     	$rom_schdule_fromtim["$colr"]["$daycnt"] = $VVschdulefromtim;
	                     	$rom_schdule_totim["$colr"]["$daycnt"] = $VVschduletotim;
	                     	$rom_schdule_rechit["$colr"]["$daycnt"] = $intRet;


				$daycnt++;


			}



		}
		$colrmax = $colr;



$defsstyle = "";

$defsstyle .= "<style>\n";
//$defsstyle .= ".boxdrag{width:120px;height:20px;border:1px solid #000;text-align:center;}\n";
$defsstyle .= ".boxdrag{width:80px;height:20px;border:1px solid #000;text-align:center;}\n";
$defsstyle .= "#dragbox1{background-color:red;}\n";
$defsstyle .= "#dragbox2{background-color:yellow;}\n";
$defsstyle .= "#dragbox3{background-color:DodgerBlue;}\n";
$defsstyle .= "#dragtable1{width:150px;height:150px;color:#000;text-align:left;";
$defsstyle .= "border:1px solid #000;background-color:BlanchedAlmond;}\n";
$defsstyle .= "</style>\n";

//$selectstyle="width:120px;";
$selectstyle="width:100%;-webkit-appearance:none;-moz-appearance:none;appearance:none;border: none;";


	// ドラッグ
//20190518		$defjavacolerrchk .= '$'."('.boxdrag').draggable({";
//20190518		$defjavacolerrchk .= " containment:\".draggable-area\" ";
//20190518		$defjavacolerrchk .= "});";


/*
		$defjavaselesift = "<select id=\"stimSelect\" name=\"chkintime\" style=\"-webkit-appearance:none;-moz-appearance:none;appearance:none;   \">;";
		$defjavaselesift .= "  <option></option>;";
		$defjavaselesift .= "  <option>00:00</option>;";
		$defjavaselesift .= "  <option>01:00</option>;";
		$defjavaselesift .= "  <option>02:00</option>;";
		$defjavaselesift .= "  <option>追加</option>;";
		$defjavaselesift .= "</select>;";
*/



//$htmlbody .= "<link rel=\"stylesheet\" href=\"css/scrtable.style\">\n";

//20190518		$htmlbody .= "<div class=\"draggable-area\">\n";

/*
		$htmlbody .= "時刻範囲をドラッグ＆ドロップ（試験）\n";
		$htmlbody .= "<div id=\"dragbox1\" class=\"boxdrag\" style=\"background-color:red;z-index:1000;\" >9:00-14:00</div>\n";
		$htmlbody .= "<div id=\"dragbox2\" class=\"boxdrag\" style=\"background-color:red;z-index:1002;\" >14:00-21:00</div>\n";
		$htmlbody .= "<div id=\"dragbox3\" class=\"boxdrag\" style=\"background-color:red;z-index:1003;\" >21:00-08:00</div>\n";
*/
		//$htmlbody .= "<div id=\"dragbox1\" class=\"boxdrag\" style=\"background-color:red;z-index:1000;\" >9</div>\n";
		//$htmlbody .= "<div id=\"dragbox2\" class=\"boxdrag\" style=\"background-color:red;z-index:1002;\" >10</div>\n";
		//$htmlbody .= "<div id=\"dragbox3\" class=\"boxdrag\" style=\"background-color:red;z-index:1003;\" >21</div>\n";



/*
$htmlbody .= "    <section class=\"contentBlock sample03\">\n";
$htmlbody .= "      <h2 class=\"contentBlock_heading\">アクセシビリティに配慮した1列目固定表示のtable</h2>\n";
$htmlbody .= "      <div class=\"sample03-wrapper\">\n";
$htmlbody .= "        <div class=\"sample03-scroll\">\n";
$htmlbody .= "          <table class=\"sample-table\" data-scrollTable=\"true\" aria-describedby=\"sample-summary\">\n";
$htmlbody .= "            <thead>\n";
$htmlbody .= "              <tr>\n";
$htmlbody .= "                <th>名前</th><th>データA</th><th>データB</th><th>データC</th><th>データD</th><th>データE</th><th>データF</th><th>データG</th><th>データH</th><th>データI</th><th>データJ</th>\n";
$htmlbody .= "              </tr>\n";
$htmlbody .= "            </thead>\n";
$htmlbody .= "            <tbody>\n";
$htmlbody .= "              <tr>\n";
$htmlbody .= "                <th>名前01</th><td>Aテキスト01</td><td>Bテキスト01</td><td>Cテキスト01</td><td>Dテキスト01</td><td>Eテキスト01</td><td>Fテキスト01</td><td>Gテキスト01</td><td>Hテキスト01</td><td>Iテキスト01</td><td>Jテキスト01</td>\n";
$htmlbody .= "              </tr>\n";
$htmlbody .= "              <tr>\n";
$htmlbody .= "                <th>名前02</th><td>Aテキスト02</td><td>Bテキスト02</td><td>Cテキスト02</td><td>Dテキスト02</td><td>Eテキスト02</td><td>Fテキスト02</td><td>Gテキスト02</td><td>Hテキスト02</td><td>Iテキスト02</td><td>Jテキスト02</td>\n";
$htmlbody .= "              </tr>\n";
$htmlbody .= "              <tr>\n";
$htmlbody .= "                <th>名前03</th><td>Aテキスト03</td><td>Bテキスト03</td><td>Cテキスト03</td><td>Dテキスト03</td><td>Eテキスト03</td><td>Fテキスト03</td><td>Gテキスト03</td><td>Hテキスト03</td><td>Iテキスト03</td><td>Jテキスト03</td>\n";
$htmlbody .= "              </tr>\n";
$htmlbody .= "              <tr>\n";
$htmlbody .= "                <th>名前04</th><td>Aテキスト04</td><td>Bテキスト04</td><td>Cテキスト04</td><td>Dテキスト04</td><td>Eテキスト04</td><td>Fテキスト04</td><td>Gテキスト04</td><td>Hテキスト04</td><td>Iテキスト04</td><td>Jテキスト04</td>\n";
$htmlbody .= "              </tr>\n";
$htmlbody .= "              <tr>\n";
$htmlbody .= "                <th>名前05</th><td>Aテキスト05</td><td>Bテキスト05</td><td>Cテキスト05</td><td>Dテキスト05</td><td>Eテキスト05</td><td>Fテキスト05</td><td>Gテキスト05</td><td>Hテキスト05</td><td>Iテキスト05</td><td>Jテキスト05</td>\n";
$htmlbody .= "              </tr>\n";
$htmlbody .= "            </tbody>\n";
$htmlbody .= "          </table>\n";
$htmlbody .= "        </div>\n";
$htmlbody .= "      </div>\n";
$htmlbody .= "      <p id=\"sample-summary\" role=\"tooltip\">この表は、各行1列目に名前、2列目以降にデータAからデータJまでの内容が順に記載されています。</p>\n";
$htmlbody .= "    </section>\n";
*/










	//	$htmlbody .= "                            <div class=\"table-responsive\">\n";

/*
		$htmlbody .= "                                <table class=\"sticky_table\">\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		//$htmlbody .= "                                            <th></th>\n";
		$htmlbody .= "                                            <th class=\"blank\">氏名/出勤日</th>\n";
		$htmlbody .= "                                            $htmlbodyclender\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";
*/

$htmlbody .= "    <section class=\"contentBlock sample03\">\n";
//$htmlbody .= "      <h2 class=\"contentBlock_heading\">スケジュール</h2>\n";
$htmlbody .= "      <div class=\"sample03-wrapper\">\n";
$htmlbody .= "        <div class=\"sample03-scroll\">\n";
$htmlbody .= "          <table class=\"sample-table\" data-scrollTable=\"true\" aria-describedby=\"sample-summary\">\n";
$htmlbody .= "            <thead>\n";
$htmlbody .= "              <tr>\n";
$htmlbody .= "                <th>氏名/出勤日</th>$htmlbodyclender\n";
$htmlbody .= "              </tr>\n";
$htmlbody .= "            </thead>\n";
$htmlbody .= "            <tbody>\n";


		$schdulecolrr=0;

		$colr=0;
		while ($colr < $colrmax) {
			$colr++;


			$htmlbody .= "                                        <tr>\n";

			$htmlbody .= "                                          <th class=\"blank\">\n";
	                //$htmlbody .= $rom_user_khn_id["$colr"] ."\n";
//	                $htmlbody .= $rom_simei["$colr"] ."<br>\n";
	                $htmlbody .= $rom_simei["$colr"] ."\n";

			//当月の締め日までの合計工数
//	                $htmlbody .= $rom_sumkousu["$colr"] ."\n";

			$htmlbody .= "                                          \n";
			$htmlbody .= "                                          </th>\n";

			$daycnt = 0;
			$week = array("日", "月", "火", "水", "木", "金", "土");
			$daystrweek= date("w", strtotime("+".$daycnt." day"  ));
			$month = date('M', strtotime("+".$daycnt." day"  ));
			while ($daycnt < 60) {


				$schdulecolrr++;

				$htmlbody .= "                                          <td>\n";


				//スケジュールにデータがあるか?
				$val= $rom_schdule_fromtim["$colr"]["$daycnt"].",".$rom_schdule_totim["$colr"]["$daycnt"];



				$schdulehai='schdule_'.$schdulecolrr;
				$schduleidhai='schduleid_'.$schdulecolrr;
				$schdulenamehai='schdulename_'.$schdulecolrr;

				//$divid="table". $rom_schdule_user_khn_id["$colr"]["$daycnt"]."_".$rom_schdule_ymd["$colr"]["$daycnt"];
				$divid="table_". $rom_schdule_user_khn_id["$colr"]["$daycnt"]."_".$rom_schdule_ymd["$colr"]["$daycnt"];


				$VColname="siftype_". $rom_schdule_user_khn_id["$colr"]["$daycnt"]."_".$rom_schdule_ymd["$colr"]["$daycnt"];
				$VColkhnid=$rom_schdule_schdule_khn_id["$colr"]["$daycnt"];
				$VColkhnname=$rom_simei["$colr"]." ".$rom_schdule_ymdmd["$colr"]["$daycnt"];

				$htmlbody .= "<input type=\"hidden\" name=\"$schdulehai\" value=\"$VColname\" >\n";
				$htmlbody .= "<input type=\"hidden\" name=\"$schduleidhai\" value=\"$VColkhnid\" >\n";
				$htmlbody .= "<input type=\"hidden\" name=\"$schdulenamehai\" value=\"$VColkhnname\" >\n";


				$sifttypefromtim=$rom_schdule_fromtim["$colr"]["$daycnt"];
				$sifttypetotim=$rom_schdule_totim["$colr"]["$daycnt"];


			//Dropdown

				$VCdropdownlist="drp_roumusifttype";
					       //drp_roumesifttype

				$VColnamedropdown = str_replace('drp_roumu','',$VCdropdownlist);


				$VColnamedropdownname= $VColnamedropdown."_name";
				$$VColnamedropdownname=$val;

//$puthtml .= "text:".$VColname."=".$val."<br>"."\n";
//$puthtml .= "text:".$VColnamedropdownname."=".$$VColnamedropdownname."<br>"."\n";
//$puthtml .= "text:".$kanja_khn_id."=".$Kanjadata_ID."<br>"."\n";
//$puthtml .= "text:".$kensin_khn_id."=".$Kensindata_ID."<br>"."\n";


				//require("./phdsp/".$VCdropdownlist.".php"); //
				//require("phdsp/".$VCdropdownlist.".php"); //
				require "phdsp/drp_roumesifttype.php"; //

				$def_selectname='def_'.$VColnamedropdown.'name';





				$VColnameoption = $VColnamedropdown."option";
				$VColnamehelp = $VColnamedropdown."optionhelp";


//20190518
/*
				$htmlbody .= "<div class=\"form-group\"  $divpadding >\n";
				//$htmlbody .= "	<label $lblstyle>$VFieldsjp</label>\n";
				//$htmlbody .= "<br>\n";
				$htmlbody .= "<select id=\"$VColname"."Select\" class=\"inputfocus\" name=\"$VColname\" style=\"$selectstyle\" >\n";
				$htmlbody .= "    ".$$VColnameoption."\n";
				$htmlbody .= "</select>\n";
				//$htmlbody .= "<br>\n";
				$htmlbody .= "".$$VColnamehelp."\n";

				$defjavacol .= '$'."('#".$VColname."Select option').filter(function(index){";
				$defjavacol .= "	return ".'$'."(this).text() === '".$val."';";
				$defjavacol .= "}).prop('selected', true);";


				$htmlbody .= "$VChelpwordmsg</div>\n";


*/
//20190518
				$htmlbody .= $sifttypefromtim."-".$sifttypetotim."<br>\n";

			//Dropdown







/*

				$htmlbody .= "<div id=\"". $divid ."\" style=\"width:100%;height:100%;color:#000;text-align:left;border:1px solid #000;background-color:BlanchedAlmond;\" >\n";
				$htmlbody .= "<p>&nbsp;<br></p>\n";
				//$htmlbody .= "  <button type=\"button\" class=\"btn btn-success btn-sm\" onClick=doIt('dsp_user_roumuschdulereg','$Vschdule_khn_id') ><i class=\"fa fa-pencil-square-o fa-lg\"></i>+</button>\n";
				$htmlbody .= "</div>\n";



			// ドロップ
				$defjavacolerrchk .= "	".'$'."('#".$divid."').droppable({";
				$defjavacolerrchk .= "		accept:'.boxdrag', ";
				$defjavacolerrchk .= "		drop: function(e, ui) { ";
				$defjavacolerrchk .= "		".'$'."( this )";
				$defjavacolerrchk .= "				.find( \"p\" )";
				//$defjavacolerrchk .= "				.html( ui.draggable.text() + \"が枠入\" );";
				$defjavacolerrchk .= "				.html( ui.draggable.text()  + \"<br>\"  );";
				$defjavacolerrchk .= "		},";
				$defjavacolerrchk .= "		out:function(event,ui){ ";
				$defjavacolerrchk .= "			".'$'."( this )";
				$defjavacolerrchk .= "				.find( \"p\" )";
				//$defjavacolerrchk .= "				.html( ui.draggable.text() + \"が枠外\" );";
				$defjavacolerrchk .= "				.html( \"&nbsp;\"  + \"<br>\" );";
				$defjavacolerrchk .= "		}";
				$defjavacolerrchk .= "	});";
*/

				//$htmlbody .= $rom_schdule_ymd["$colr"]["$daycnt"] ."\n";
				//$htmlbody .= $rom_schdule_simei["$colr"]["$daycnt"] ."\n";
				//$htmlbody .= $rom_schdule_user_khn_id["$colr"]["$daycnt"] ."\n";
				//$htmlbody .= $rom_schdule_fromtim["$colr"]["$daycnt"] ."\n";
				//$htmlbody .= $rom_schdule_totim["$colr"]["$daycnt"] ."\n";
				//$htmlbody .= $rom_schdule_rechit["$colr"]["$daycnt"] ."\n";



				$htmlbody .= "                                          </td>\n";

				$daycnt++;


			}

			$htmlbody .= "                                        </tr>\n";

		}



/*
		$htmlbody .= "                                    </tbody>\n";
		$htmlbody .= "                                </table>\n";
		$htmlbody .= "\n";
	//	$htmlbody .= "                        </div>\n";


*/

$htmlbody .= "            </tbody>\n";
$htmlbody .= "          </table>\n";
$htmlbody .= "        </div>\n";
$htmlbody .= "      </div>\n";
$htmlbody .= "      <p id=\"sample-summary\" role=\"tooltip\">。</p>\n";
$htmlbody .= "    </section>\n";

//20190518		$htmlbody .= "</div>\n";



	}

	$htmlbody .= "<input type=\"hidden\" name=\"schdulecolrrmax\" value=\"$schdulecolrr\" >\n";


	$defjavacolerrchk .= "});";
	$defjavacolerrchk .= "</script>";


/*
	$htmlbody .= "                            <div class=\"table-responsive\">\n";
	$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
	$htmlbody .= "                                    <thead>\n";
	$htmlbody .= "                                        <tr>\n";
	//$htmlbody .= "                                            <th></th>\n";
	$htmlbody .= "                                            <th>スケジュール</th>\n";
	$htmlbody .= "                                        </tr>\n";
	$htmlbody .= "                                    </thead>\n";
	$htmlbody .= "                                    <tbody>\n";

*/

/*
	while(1){


	}
*/



/*
	$htmlbody .= "                                    </tbody>\n";
	$htmlbody .= "                                </table>\n";
	$htmlbody .= "\n";
	$htmlbody .= "                        </div>\n";
*/

$htmlbody .= "<script src=\"js/scrtable-main.js\"></script>\n";


//echo $defsstyle;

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
//

?>

