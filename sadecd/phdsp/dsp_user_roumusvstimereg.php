<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP
//指定されたIDを検索して情報を表示する
require_once("./phdsp/func_string.php"); //ストリング関数

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
       	$svstimename    = '';
       	$svstimekbn     = '';
       	$svstimeprice   = '';
       	$svstype_khn_id = '';
       	$svsdtl         = '';
       	$chkintime      = '';
       	$chkouttime     = '';
       	$modesel        = '';
       	$prnwsun        = '';
       	$prnwmon        = '';
       	$prnwtue        = '';
       	$prnwwed        = '';
       	$prnwthu        = '';
       	$prnwfri        = '';
       	$prnwsat        = '';
       	$prnstrymd      = '';
       	$prnendymd      = '';
       	$modesuryo      = '';
       	$svstimesuryo   = '0';
       	$prnholiday     = '0';


	if (strlen($AC) == 10){
		$svstime_khn_id=$AC;

		$PistrKENSAK = "svstime_khn_id='$svstime_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1030_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$svstimename     = $ref['svstimename'];
		       	$svstimeprice    = $ref['svstimeprice'];
		       	$svstimekbn      = $ref['svstimekbn'];
		       	$svstype_khn_id  = $ref['svstype_khn_id'];
		       	$svsdtl          = $ref['svsdtl'];
		       	$chkintime       = $ref['chkintime'];
		       	$chkouttime      = $ref['chkouttime'];


		       	$modesel        = $ref['modesel'];
		       	$prnwsun        = $ref['prnwsun'];
		       	$prnwmon        = $ref['prnwmon'];
		       	$prnwtue        = $ref['prnwtue'];
		       	$prnwwed        = $ref['prnwwed'];
		       	$prnwthu        = $ref['prnwthu'];
		       	$prnwfri        = $ref['prnwfri'];
		       	$prnwsat        = $ref['prnwsat'];
		       	$prnstrymd      = $ref['prnstrymd'];
		       	$prnendymd      = $ref['prnendymd'];

		       	$modesuryo      = $ref['modesuryo'];
		       	$svstimesuryo   = $ref['svstimesuryo'];

		       	$prnholiday     = $ref['prnholiday'];

			$chk0sel='';
			$chk1sel='';
			$chk2sel='';
			$chk3sel='';
			$chk4sel='';
			$chk5sel='';
			$chk6sel='';
			if ($prnwsun === "1")$chk0sel='checked';
			if ($prnwmon === "1")$chk1sel='checked';
			if ($prnwtue === "1")$chk2sel='checked';
			if ($prnwwed === "1")$chk3sel='checked';
			if ($prnwthu === "1")$chk4sel='checked';
			if ($prnwfri === "1")$chk5sel='checked';
			if ($prnwsat === "1")$chk6sel='checked';

			$prnholidaysel0='checked';
			$prnholidaysel1='';
			$prnholidaysel2='';
			$prnholidaysel3='';

			$modeselChecked0='checked';
			$modeselChecked1='';
			$modeselChecked2='';
			$modeselChecked3='';

			$modesuryoChecked0='checked';
			$modesuryoChecked1='';


		}
	}

	$svstimekbnname=get_1030svstimekbn($svstimekbn);


	if ($modesel === "1"){
	//
		$modeselChecked0='';
		$modeselChecked1='checked';
		$modeselChecked2='';
		$modeselChecked3='';
	}else if ($modesel === "2"){
	//
		$modeselChecked0='';
		$modeselChecked1='';
		$modeselChecked2='checked';
		$modeselChecked3='';
	}else if ($modesel === "3"){
	//
		$modeselChecked0='';
		$modeselChecked1='';
		$modeselChecked2='';
		$modeselChecked3='checked';
	}else{
		$modeselChecked0='checked';
		$modeselChecked1='';
		$modeselChecked2='';
		$modeselChecked3='';
	}


	if ($modesuryo === "1"){
	//
		$modesuryoChecked0='';
		$modesuryoChecked1='checked';
	}else{
		$modesuryoChecked0='checked';
		$modesuryoChecked1='';
	}


	if ($prnholiday === "1"){
	//
		$prnholidayChecked0='';
		$prnholidayChecked1='checked';
		$prnholidayChecked2='';
		$prnholidayChecked3='';
		$prnholidayChecked4='';
		$prnholidayChecked5='';
		$prnholidayChecked6='';
	}else if ($prnholiday === "2"){
		$prnholidayChecked0='';
		$prnholidayChecked1='';
		$prnholidayChecked2='checked';
		$prnholidayChecked3='';
		$prnholidayChecked4='';
		$prnholidayChecked5='';
		$prnholidayChecked6='';
	}else if ($prnholiday === "3"){
		$prnholidayChecked0='';
		$prnholidayChecked1='';
		$prnholidayChecked2='';
		$prnholidayChecked3='checked';
		$prnholidayChecked4='';
		$prnholidayChecked5='';
		$prnholidayChecked6='';
	}else if ($prnholiday === "4"){
		$prnholidayChecked0='';
		$prnholidayChecked1='';
		$prnholidayChecked2='';
		$prnholidayChecked3='';
		$prnholidayChecked4='checked';
		$prnholidayChecked5='';
		$prnholidayChecked6='';
	}else if ($prnholiday === "5"){
		$prnholidayChecked0='';
		$prnholidayChecked1='';
		$prnholidayChecked2='';
		$prnholidayChecked3='';
		$prnholidayChecked4='';
		$prnholidayChecked5='checked';
		$prnholidayChecked6='';
	}else if ($prnholiday === "6"){
		$prnholidayChecked0='';
		$prnholidayChecked1='';
		$prnholidayChecked2='';
		$prnholidayChecked3='';
		$prnholidayChecked4='';
		$prnholidayChecked5='';
		$prnholidayChecked6='checked';
	}else {
		$prnholidayChecked0='checked';
		$prnholidayChecked1='';
		$prnholidayChecked2='';
		$prnholidayChecked3='';
		$prnholidayChecked4='';
		$prnholidayChecked5='';
		$prnholidayChecked6='';
	}


$defjava = "<script language=JavaScript>";
$defsymd = $year."/".$mon."/".$mday;
$defeymd = $year."/".$mon."/".$mday;

$defstim = "00".":"."00";
$defetim = "24".":"."00";
$defsvstype_khn_id = "0";
$defsvstimekbn = "10";

	$svstypeoption = '';
	$PistrORDERBY  = "  roumu_khn_id desc";
	$PistrORDERBY .= " ,svstype_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and roumu_khn_id = '$roumu_khn_id' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
	$PistrORDERBY  = "";
//echo "SQL_CHK_ROM1010_ALLKENSAK";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
	if ($intRet == 0){
		//$htmlbody = "登録データはありません<br>\n";
//20180204
		//$svstypeoption .= '<option value="0">全室</option>';
		$svstypeoption .= '<option value="0">※未設定</option>';
		$sysoptionhelp = '※未設定（管理画面で部屋タイプの登録を先に完了してください）';
//20180204
	}else{
//20180204
/*
		//$svstypeoption .= '<option value="0">全室</option>';
		$svstypeoption .= '<option value="0">全室</option>';
		$sysoptionhelp = '※管理画面で部屋タイプの登録を行うと、ここの選択肢に表示されます';
*/
//20180204

		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vroumu_khn_id   = $ref['roumu_khn_id'];
                        $Vsvstype_khn_id = $ref['svstype_khn_id'];

                        $Vsvstypesuryo   = $ref['svstypesuryo'];
                        $Vsvstypename    = $ref['svstypename'];

			$Tsvstypename=COV_TAGSTR($Vsvstypename);
			$svstypeoption .= '<option value="'.$Vsvstype_khn_id.'">'.$Tsvstypename.'</option>';

			if($Vsvstype_khn_id == $svstype_khn_id ){
				$svstypename = $Vsvstypename;
			}

		}
        }

//echo $prnstrymd;

if (strlen($prnstrymd) == 8){
	$defsymd = substr($prnstrymd,0,4)."/".substr($prnstrymd,4,2)."/".substr($prnstrymd,6,2);
	$defeymd = substr($prnendymd,0,4)."/".substr($prnendymd,4,2)."/".substr($prnendymd,6,2);
}else{
	$prnstrymd = $defsymd;
	$prnendymd = $defeymd;
}

if (strlen($chkintime) == 5){
	//$defsymd = $symd;
	$defstim = $chkintime;
	//$defeymd = $eymd;
	$defetim = $chkouttime;
}else{
	//$symd = $defsymd;
	$chkintime = $defstim;
	//$eymd = $defeymd;
	$chkouttime = $defetim;
}
if (strlen($svstype_khn_id) > 0){
	$defsvstype_khn_id = $svstype_khn_id;
	$defsvstypename = $svstypename;
}else{
	$svstype_khn_id = $defsvstype_khn_id;
	$svstypename = $defsvstypename;
}
if (strlen($svstimekbn) > 0){
	$defsvstimekbn = $svstimekbn;
	$defsvstimekbnname = $svstimekbnname;
}else{
	$svstimekbn = $defsvstimekbn;
	$svstimekbnname = $defsvstimekbnname;
}

//20180202 プラン開始日付 終了日付
$defjava .= "document.Form.prnstrymd.value = '$defsymd';";
$defjava .= "document.Form.prnendymd.value = '$defeymd';";
//20180202 プラン開始日付 終了日付

//$defjava .= "document.Form.symd.value = '$defsymd';";
//$defjava .= "document.Form.eymd.value = '$defeymd';";
$defjava .= "$('#stimSelect option').filter(function(index){";
$defjava .= "	return $(this).text() === '$defstim';";
$defjava .= "}).prop('selected', true);";
$defjava .= "$('#etimSelect option').filter(function(index){";
$defjava .= "	return $(this).text() === '$defetim';";
$defjava .= "}).prop('selected', true);";
$defjava .= "$('#svstype_khn_idSelect option').filter(function(index){";
$defjava .= "	return $(this).text() === '$defsvstypename';";
$defjava .= "}).prop('selected', true);";
$defjava .= "$('#svstimekbnSelect option').filter(function(index){";
$defjava .= "	return $(this).text() === '$defsvstimekbnname';";
$defjava .= "}).prop('selected', true);";



$defjava .= "</script>";


?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（勤怠サービス）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（勤怠サービス）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（勤怠サービス） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmUser.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_user_roumusvstimelist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=SVSTIME_KHN_ID value="<?PHP echo $svstime_khn_id ?>" >



                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>勤怠サービス名</label>
                                            <input class="form-control" placeholder="一般" name="svstimename"  value="<?PHP echo $svstimename ?>">
                                        </div>

					<div class="form-group">
						<label>	プラン区分</label>
						<br>
						<!-- <input class="form-control" placeholder="10:00" name="chkintime"  value="<?PHP echo $chkintime ?>"> -->
		                                    <select id="svstimekbnSelect" name="svstimekbn">
		                                        <option value="10">休憩</option>
		                                        <option value="20">宿泊</option>
		                                    </select>

					</div>

					<div class="form-group">
						<label>	料金</label>
						<input class="form-control" placeholder="3000" name="svstimeprice"  value="<?PHP echo $svstimeprice ?>">
					</div>

					<div class="form-group">
						<label>	部屋タイプ</label>
						<br>
						<!-- <input class="form-control" placeholder="0" name="svstype_khn_id"  value="<?PHP echo $svstype_khn_id ?>"> -->
	                                        <select id="svstype_khn_idSelect" name="svstype_khn_id" style="width:280px;" >
	                                            <?php echo $svstypeoption ?>

	                                        </select>
                                                <br>     
                                                <?php echo $sysoptionhelp ?>
					</div>

					<div class="form-group">
						<label>	サービス簡易説明</label>
						<input class="form-control" placeholder="[朝早いお客様]　10:00までのチェックアウト限定　特別価格" name="svsdtl"  value="<?PHP echo $svsdtl ?>">
					</div>

					<div class="form-group">
						<label>	チェックイン（最短）時刻</label>
						<!-- <input class="form-control" placeholder="10:00" name="chkintime"  value="<?PHP echo $chkintime ?>"> -->
		                                    <select id="stimSelect" name="chkintime">
		                                        <option>00:00</option>
		                                        <option>01:00</option>
		                                        <option>02:00</option>
		                                        <option>03:00</option>
		                                        <option>04:00</option>
		                                        <option>05:00</option>
		                                        <option>06:00</option>
		                                        <option>07:00</option>
		                                        <option>08:00</option>
		                                        <option>09:00</option>
		                                        <option>10:00</option>
		                                        <option>11:00</option>
		                                        <option>12:00</option>
		                                        <option>13:00</option>
		                                        <option>14:00</option>
		                                        <option>15:00</option>
		                                        <option>16:00</option>
		                                        <option>17:00</option>
		                                        <option>18:00</option>
		                                        <option>19:00</option>
		                                        <option>20:00</option>
		                                        <option>21:00</option>
		                                        <option>22:00</option>
		                                        <option>23:00</option>
		                                    </select>

					</div>

					<div class="form-group">
						<label>	チェックイン（最長）時刻</label>
						<!-- <input class="form-control" placeholder="18:00" name="chkouttime"  value="<?PHP echo $chkouttime ?>"> -->
		                                    <select id="etimSelect" name="chkouttime">
		                                        <option>00:00</option>
		                                        <option>01:00</option>
		                                        <option>02:00</option>
		                                        <option>03:00</option>
		                                        <option>04:00</option>
		                                        <option>05:00</option>
		                                        <option>06:00</option>
		                                        <option>07:00</option>
		                                        <option>08:00</option>
		                                        <option>09:00</option>
		                                        <option>10:00</option>
		                                        <option>11:00</option>
		                                        <option>12:00</option>
		                                        <option>13:00</option>
		                                        <option>14:00</option>
		                                        <option>15:00</option>
		                                        <option>16:00</option>
		                                        <option>17:00</option>
		                                        <option>18:00</option>
		                                        <option>19:00</option>
		                                        <option>20:00</option>
		                                        <option>21:00</option>
		                                        <option>22:00</option>
		                                        <option>23:00</option>
		                                        <!-- <option>24:00</option> -->
		                                    </select>
					</div>





					<div class="form-group">
						<label>	表示指定</label>

						<br>
                                                <label class="radio-inline">
                                                    <input name="modesel" id="modesel" value="0" <?PHP echo $modeselChecked0 ?> type="radio">全期間
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="modesel" id="modesel" value="1" <?PHP echo $modeselChecked1 ?> type="radio">曜日指定
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="modesel" id="modesel" value="2" <?PHP echo $modeselChecked2 ?> type="radio">期間指定
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="modesel" id="modesel" value="3" <?PHP echo $modeselChecked3 ?> type="radio">期間内の曜日指定
                                                </label>
						<br>

					</div>

                                                <hr>     



					■表示指定に祝日や祝日前日の条件を加えるときに設定します
					<br>
					<div class="form-group">
						<label>	祝日と祝日前日限定への適用設定</label>


						<br>
                                                <label class="radio-inline">
                                                    <input name="prnholiday" id="prnholiday" value="0" <?PHP echo $prnholidayChecked0 ?> type="radio">関係なく全期間に適用する(無条件)
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="prnholiday" id="prnholiday" value="1" <?PHP echo $prnholidayChecked1 ?> type="radio">「祝日」だけに適用する
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="prnholiday" id="prnholiday" value="2" <?PHP echo $prnholidayChecked2 ?> type="radio">「祝日の前日」だけに適用する
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="prnholiday" id="prnholiday" value="3" <?PHP echo $prnholidayChecked3 ?> type="radio">「祝日と祝日の前日」だけに適用する
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="prnholiday" id="prnholiday" value="4" <?PHP echo $prnholidayChecked4 ?> type="radio">「祝日を除く」だけに適用する
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="prnholiday" id="prnholiday" value="5" <?PHP echo $prnholidayChecked5 ?> type="radio">「祝日の前日を除く」だけに適用する
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="prnholiday" id="prnholiday" value="6" <?PHP echo $prnholidayChecked6 ?> type="radio">「祝日を除く、祝日の前日を除く」だけに適用する
                                                </label>
						<br>



					</div>

                                                <hr>     




					■表示指定が「曜日指定」か「期間内の曜日指定」の場合に設定します
					<br>
					<div class="form-group">
						<label>	曜日指定</label>

		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk0" <?PHP echo $chk0sel ?>>日
		                                        </label>
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk1" <?PHP echo $chk1sel ?>>月
		                                        </label>
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk2" <?PHP echo $chk2sel ?>>火
		                                        </label>
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk3" <?PHP echo $chk3sel ?>>水
		                                        </label>
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk4" <?PHP echo $chk4sel ?>>木
		                                        </label>
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk5" <?PHP echo $chk5sel ?>>金
		                                        </label>
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk6" <?PHP echo $chk6sel ?>>土
		                                        </label>
		                                    </div>


					</div>

                                                <hr>     




					■表示指定が「期間指定」か「期間内の曜日指定」の場合に設定します
					<br>
					<div class="form-group">

		                                <div class=row">
		                                    <div class="col-xs-12">

		                                    <p>


								<label>	プラン開始日付</label>
			                                        <span class="datepicker"><input type="text" name="prnstrymd" style="width:100px;" /><span class="add-on"><i class="fa fa-calendar" style="cursor:pointer;" title="カレンダー表示"></i></span></span>   

								<label>	プラン終了日付</label>
			                                        <span class="datepicker"><input type="text" name="prnendymd" style="width:100px;" /><span class="add-on"><i class="fa fa-calendar" style="cursor:pointer;" title="カレンダー表示"></i></span></span>   





		                                    </p>
						    </div>
	                        		</div>
		                        	<!-- /. col-xs-12 -->

					</div>


                                                <hr>     

					★当日に、この勤怠サービス独自で数量を限定したい場合に設定します
					<br>
					設定しない場合は、部屋タイプの数量までが上限となります。<br>
					<br>

					<div class="form-group">
						<label>	限定数量指定</label>

						<br>
                                                <label class="radio-inline">
                                                    <input name="modesuryo" id="modesuryo" value="0" <?PHP echo $modesuryoChecked0 ?> type="radio">部屋タイプの数量上限まで予約可能にする
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="modesuryo" id="modesuryo" value="1" <?PHP echo $modesuryoChecked1 ?> type="radio">この勤怠サービス独自で数量を限定する
                                                </label>

						<br>
						■限定数量指定が「この勤怠サービス独自で数量を限定する」の場合に設定します
						<br>
						<div class="form-group">
							<div class="form-group">
								<label>	この勤怠サービス独自限定数量</label>
								<input class="form-control" placeholder="30" name="svstimesuryo"  value="<?PHP echo $svstimesuryo ?>">
								※「部屋タイプの数量上限まで予約可能にするの場合」設定時は無視されます

							</div>
						</div>

						<br>
						<br>

					</div>


					<div class="form-group">
		                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumusvstimeregok','AINS')>登録</button>

					</div>
                                </div>


                       </form>


                            </div>
                            <!-- /.row (nested) -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->

<?PHP require_once "phdsp/dsp_forml.php";?>

    <!-- Custom Theme JavaScript Futta -->
    <script src="js/scripts-futta.js"></script>

<?PHP echo $defjava;?>

<!-- Contents End -->

<!-- futta -->

<?PHP require_once "pageFootUser.php";?>
