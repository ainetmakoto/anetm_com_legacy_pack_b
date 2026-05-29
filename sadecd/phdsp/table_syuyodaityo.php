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



if (strlen($yymd)>0 ){
    
}else{
    $yymd= date("Ymd", strtotime("+0 day"  ));
}
//require("phdsp/sub_syuttaikinkousuinit.php"); //


	$defjavacolerrchk = "<script>";
	//$defjavacolerrchk .= '$'."(function() {";


	$sthroop=$sth;
	$r=0;
	$colr=0;

//ダミーデータ

	$colr++;
	$rom_kikimei["$colr"]      = "高圧ケーブル";
	$rom_sou["$colr"]          = "3";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "CVT39sq";
	$rom_denatu["$colr"]       = "6.6KV";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "65m";
	$rom_seizosyomei["$colr"]  = "タツタ電線";
	$rom_seizo["$colr"]        = "2002";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "構内";


	$colr++;
	$rom_kikimei["$colr"]      = "断路器";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "50VA";
	$rom_katasiki["$colr"]     = "PD-50HF";
	$rom_denatu["$colr"]       = "6.6KV/110V";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "2";
	$rom_seizosyomei["$colr"]  = "三菱電機";
	$rom_seizo["$colr"]        = "2001";
	$rom_seizobango["$colr"]   = "66710/66685";
	$rom_setibasyo["$colr"]    = "キュービクル";
	$rom_sonota["$colr"]       = "";


	$colr++;
	$rom_kikimei["$colr"]      = "計器用変圧器";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "HA08C-H5";
	$rom_denatu["$colr"]       = "7.2/3.6KV";
	$rom_denryu["$colr"]       = "400A";
	$rom_suryo["$colr"]        = "2";
	$rom_seizosyomei["$colr"]  = "三菱電機";
	$rom_seizo["$colr"]        = "2002.10";
	$rom_seizobango["$colr"]   = "66710/66685";
	$rom_setibasyo["$colr"]    = "キュービクル";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";

	$colr++;
	$rom_kikimei["$colr"]      = "";
	$rom_sou["$colr"]          = "";
	$rom_yoryo["$colr"]        = "";
	$rom_katasiki["$colr"]     = "";
	$rom_denatu["$colr"]       = "";
	$rom_denryu["$colr"]       = "";
	$rom_suryo["$colr"]        = "";
	$rom_seizosyomei["$colr"]  = "";
	$rom_seizo["$colr"]        = "";
	$rom_seizobango["$colr"]   = "";
	$rom_setibasyo["$colr"]    = "";
	$rom_sonota["$colr"]       = "";


//ダミーデータ
	$colrmax = $colr;


	$htmlbody .= "<input type=\"hidden\" name=\"daystrnowtou\" value=\"$daystrnowtou\" >\n";
	$htmlbody .= "<input type=\"hidden\" name=\"daystrnowyoku\" value=\"$daystrnowyoku\" >\n";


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



		$htmlbody .= "                            <div class=\"table-responsive\">\n";
//		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" id=\"dataTables-example\">\n";
		$htmlbody .= "                                <table class=\"table table-striped table-bordered table-hover\" >\n";
		$htmlbody .= "                                    <thead>\n";
		$htmlbody .= "                                        <tr>\n";
		//$htmlbody .= "                                            <th></th>\n";
		//$htmlbody .= "                                            <th>出退勤日付</th>\n";
		$htmlbody .= "                                            <th style=\"width:10%\" >機器名</th>\n";
		$htmlbody .= "                                            <th style=\"width:3%\" >相</th>\n";
		$htmlbody .= "                                            <th style=\"width:8%\" >容量</th>\n";
		$htmlbody .= "                                            <th style=\"width:10%\" >型式</th>\n";
		$htmlbody .= "                                            <th style=\"width:10%\" >電圧</th>\n";
		$htmlbody .= "                                            <th style=\"width:8%\" >電流</th>\n";
		$htmlbody .= "                                            <th style=\"width:8%\" >数量</th>\n";
		$htmlbody .= "                                            <th style=\"width:8%\" >製造所名</th>\n";
		$htmlbody .= "                                            <th style=\"width:8%\" >製造</th>\n";
		$htmlbody .= "                                            <th style=\"width:10%\" >製造番号</th>\n";
		$htmlbody .= "                                            <th style=\"width:10%\" >設置場所</th>\n";
		$htmlbody .= "                                            <th style=\"width:15%\" >その他の仕様、備考</th>\n";
		$htmlbody .= "                                        </tr>\n";
		$htmlbody .= "                                    </thead>\n";
		$htmlbody .= "                                    <tbody>\n";

//echo "test 620<br>\n";

		$schdulecolrr=0;

		$colr=0;
		while ($colr < $colrmax) {
			$colr++;


			$schdulecolrr++;


			$htmlbody .= "                                        <tr class=\"odd gradeX\">\n";



////////
			$VColname    = "kikimei_". $colr;
			$VColnameval = $rom_kikimei["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "sou_". $colr;
			$VColnameval = $rom_sou["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "yoryo_". $colr;
			$VColnameval = $rom_yoryo["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "katasiki_". $colr;
			$VColnameval = $rom_katasiki["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "denatu_". $colr;
			$VColnameval = $rom_denatu["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "denryu_". $colr;
			$VColnameval = $rom_denryu["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "suryo_". $colr;
			$VColnameval = $rom_suryo["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "seizosyomei_". $colr;
			$VColnameval = $rom_seizosyomei["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "seizo_". $colr;
			$VColnameval = $rom_seizo["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "seizobango_". $colr;
			$VColnameval = $rom_seizobango["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "setibasyo_". $colr;
			$VColnameval = $rom_setibasyo["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";

			$VColname    = "sonota_". $colr;
			$VColnameval = $rom_sonota["$colr"];
			$htmlbody .= "<input type=\"hidden\" name=\"$VColname\" value=\"$VColnameval\" >\n";




//機器名

			//$VColname="drpkoutuhikin_". $colr;
			//$val=$VVsyuttaikin_koutuhi;
			//$koutuhikin=$val;

			//$VCdropdownlist="drp_roumukoutuhi";

			//require("phdsp/drp_subcolname.php"); //

			$htmlbody .= "                                          <th class=\"blank\">\n";

			$VColname="inp_kikimei_". $colr;
			$val=$rom_kikimei["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "                                          </th>\n";
//機器名


//相
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_sou_". $colr;
			$val=$rom_sou["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//相

//容量
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_yoryo_". $colr;
			$val=$rom_yoryo["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//容量

//型式
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_katasiki_". $colr;
			$val=$rom_katasiki["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//型式


//電圧
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_denatu_". $colr;
			$val=$rom_denatu["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//電圧


//電流
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_denryu_". $colr;
			$val=$rom_denryu["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//電流


//数量
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_suryo_". $colr;
			$val=$rom_suryo["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//数量


//製造所名
			$htmlbody .= "                                            <td class=\"center\">\n";
			//$VColname="inp_seizosyomei_". $colr;
			$val=$rom_seizosyomei["$colr"];


			$VColname="drpseizosya_". $colr;
			//$val=$VVsyuttaikin_seizosya;
			$seizosya=$val;

			//$VCdropdownlist="drp_roumuseizosya";
			$VCdropdownlist="drp_roumukoutuhi";

			require("phdsp/drp_subcolname.php"); //

			//$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//製造所名



//製造
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_seizo_". $colr;
			$val=$rom_seizo["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//製造



//製造番号
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_seizobango_". $colr;
			$val=$rom_seizobango["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//製造番号


//設置場所
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_setibasyo_". $colr;
			$val=$rom_setibasyo["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//設置場所


//その他の仕様、備考
			$htmlbody .= "                                            <td class=\"center\">\n";
			$VColname="inp_sonota_". $colr;
			$val=$rom_sonota["$colr"];
			$htmlbody .= "<input class=\"form-control\" placeholder=\"\" name=\"$VColnam\" value=\"$val\">\n";
			$htmlbody .= "						</td>\n";
//その他の仕様、備考


		}


		$htmlbody .= "                                    </tbody>\n";
		$htmlbody .= "                                </table>\n";
		$htmlbody .= "\n";
		$htmlbody .= "                        </div>\n";





	$htmlbody .= "<input type=\"hidden\" name=\"schdulecolrrmax\" value=\"$schdulecolrr\" >\n";


	//$defjavacolerrchk .= "});";
	$defjavacolerrchk .= "</script>";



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

