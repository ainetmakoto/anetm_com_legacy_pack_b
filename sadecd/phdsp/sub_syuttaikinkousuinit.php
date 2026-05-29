<?PHP

if (strlen(trim($PCSQLPATH))>0){
	require_once("$PCSQLPATH/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
}else{
	require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
}

$PistrKENSAK = "sts = '10' ";
$PistrKENSAK .= " and roumu_khn_id = '$ROUMU_KHN_ID' ";
SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
if ($intRet == 0){
//該当なし
}else{
//該当あり

	$ref = mysql_fetch_array($sth);

	$vvvvroumu_khn_id = $ref['roumu_khn_id'];
	$vvvvroumuname = $ref['roumuname'];
	$vvvvroumunamekana = $ref['roumunamekana'];
	$vvvvroumujtelno = $ref['roumujtelno'];
	$vvvvroumuhtelno = $ref['roumuhtelno'];
	$vvvvroumuemail = $ref['roumuemail'];
	$vvvvroumuzip = $ref['roumuzip'];
	$vvvvroumuadr1 = $ref['roumuadr1'];
	$vvvvroumuadr2 = $ref['roumuadr2'];
	$vvvvroumuadr3 = $ref['roumuadr3'];
	$vvvvroumugrp = $ref['roumugrp'];
	$vvvvroumuarea = $ref['roumuarea'];
	$vvvvroumupict = $ref['roumupict'];
	$vvvvroumucmnt = $ref['roumucmnt'];
	$vvvvroumulat = $ref['roumulat'];
	$vvvvroumulon = $ref['roumulon'];

	$vvvvroumusimebi = $ref['roumusimebi'];
	$vvvvroumukyuukeijikantais = $ref['roumukyuukeijikantais'];
	$vvvvroumukyuukeijikantaie = $ref['roumukyuukeijikantaie'];
	$vvvvjikannaikyuukeikousu8 = $ref['jikannaikyuukeikousu8'];
	$vvvvjikannaikyuukeikousu6 = $ref['jikannaikyuukeikousu6'];
	$vvvvjikannaikousu = $ref['jikannaikousu'];
	$vvvvroumusinyajikantais = $ref['roumusinyajikantais'];
	$vvvvroumusinyajikantaie = $ref['roumusinyajikantaie'];

	$vvvvroumunensimetuki = $ref['roumunensimetuki'];

}

$daystrparam=$yymd;
$daystrnowtou  = date("Ymd", strtotime("$yymd"  ));
$daystrnowyoku = date("Ymd", strtotime("$yymd  +1 day"  ));
$daystrnowzen = date("Ymd", strtotime("$yymd  -1 day"  ));
$daystrnowfulltou  = date("Y/m/d", strtotime("$yymd"  ));
$daystrnowfullyoku = date("Y/m/d", strtotime("$yymd  +1 day"  ));
$daystrnowfullzen = date("Y/m/d", strtotime("$yymd  -1 day"  ));

//実際に働く上限時間を定めることが労働基準法で「1週間の労働時間は、週40時間、1日8時間以内」と決められており、これを法定労働時間と言います。

//1日から24日まで
//始業時間(開始時間)

//終業時間(終了時間)

//休憩時間帯(複数指定あり)
$roumu_roumukyuukeijikantai_cnt=1;
$roumu_roumukyuukeijikantais[0] =$vvvvroumukyuukeijikantais ; //'12:00';
$roumu_roumukyuukeijikantaie[0] =$vvvvroumukyuukeijikantaie ; //'13:00';
$roumu_roumukyuukeijikantaisymd[0] = $daystrnowtou;
$roumu_roumukyuukeijikantaisymdfull[0] = $daystrnowfulltou;
if ($roumu_roumukyuukeijikantaie[0] > $roumu_roumukyuukeijikantais[0]){
//同日内
	$roumu_roumukyuukeijikantaieymd[0] = $daystrnowtou;
	$roumu_roumukyuukeijikantaieymdfull[0] = $daystrnowfulltou;
}else{
//日付をまたがる
	$roumu_roumukyuukeijikantaieymd[0] = $daystrnowyoku;
	$roumu_roumukyuukeijikantaieymdfull[0] = $daystrnowfullyoku;
}


//深夜時間帯
$roumu_roumusinyajikantais=$vvvvroumusinyajikantais; //'22:00';
$roumu_roumusinyajikantaie=$vvvvroumusinyajikantaie; //'06:00';
$roumu_roumusinyajikantaisymd = $daystrnowtou;
$roumu_roumusinyajikantaisymdfull = $daystrnowfulltou;
if ($roumu_roumusinyajikantaie > $roumu_roumusinyajikantais){
//同日内
	$roumu_roumusinyajikantaieymd = $daystrnowtou;
	$roumu_roumusinyajikantaieymdfull = $daystrnowfulltou;
}else{
//日付をまたがる
	$roumu_roumusinyajikantaieymd = $daystrnowyoku;
	$roumu_roumusinyajikantaieymdfull = $daystrnowfullyoku;
}



//休憩時間の下限としては、1日の労働時間が6時間までであれば休憩時間は与えなくても良いとされていますが、
//１日の労働時間が6時間を超え8時間以下であれば45分以上の休憩、8時間を超える労働時間であれば1時間以上の休憩を業務の途中に与える必要があります。
//休憩時間の上限は、労働基準法では定められていませんので、先ほどの基準を上回っていれば何時間与えても良いとされています。
//(休憩時間) 時間内休憩工数 1時間
$roumu_jikannaikyuukeikousu8=$vvvvjikannaikyuukeikousu8 ; //1;

$roumu_jikannaikyuukeikousu6=$vvvvjikannaikyuukeikousu6 ; //0.75;

//勤務時間とは、企業の就業規則に定められている、始業時刻から終業時刻までの時間を表しています。
//たとえば、勤務時間9:00～17:00までの企業の場合は、勤務時間は8時間ということになります。
//(勤務時間) 時間内工数 8時間
$roumu_jikannaikousu=8;

//労働時間とは、勤務時間の中から休憩時間を差し引いた時間のことを言います。
//たとえば、9:00～18:00までが勤務時間の企業の場合、勤務時間は9時間となります。
//その中から、1時間の休憩時間が与えられた場合、労働時間は8時間になります。
//(労働時間) 時間内工数-時間内休憩工数 7時間
$roumu_jikannairoudoukousu = $roumu_jikannaikousu - $roumu_jikannaikyuukeikousu8;

//勤務時間9:00～20:00となっている場合、勤務時間は11時間で労働時間は10時間です。
//この場合であれば、1日の法定労働時間を2時間超過していることになります。
//この2時間は時間外労働（残業）として扱われます。割増賃金（残業代）が支払われなくてはいけません。


//割増賃金については、
//通常業務時の1.25倍以上の賃金を計算しなくてはならない点です。
//深夜(午後10時～午前5時)になると今度は、深夜割増としてさらに0.25倍の賃金が計算され上乗せされます。
//また、休日出勤も割増賃金として1.35倍以上の賃金で計算されます。



//休日
//企業は、毎週少なくとも1回従業員に休日を与える必要がある。
//または4週間を通じ4日以上の休日を与える必要がある。（労働基準法第35条）
//上記のルールに反した場合、6ヶ月以下の懲役または30万円以下の罰金。（労働基準法第119条）

//法定休日
//労働者が企業から必ず与えられる、週1日の休日のことで、企業はこれに違反すると罰則が与えられます。

//法定外休日
//週休2日制の法定休日でない方の休日
//国民の祝日
//企業の創立記念日
//夏季休暇や年末年始の休日
//休日出勤も割増賃金として1.35倍以上の賃金で計算されます。


//25日から月末まで
$roumu_simebi=substr($vvvvroumusimebi + 100 , 1 , 2);


$vvvvroumunensimetuki="12";
//年度締め月
$roumu_nensime = substr($vvvvroumunensimetuki + 100 , 1 , 2);


?>