<?PHP require_once "pageHeadCenter.php";?>
<?PHP require_once "pageNavigationCenter.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_ROUMUOP_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_ROUMUOP_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS4010.php"); //HTL_SVSTYPE_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1012.php"); //HTL_ROUMUOP_KHN

	//$roumu_khn_id = '';
       	$opnamesei    = '';
       	$opnamemei   = '';
       	$opnameseikana   = '';
       	$opnamemeikana   = '';
       	$opjtelno   = '';
       	$ophtelno   = '';
       	$opemail   = '';
       	$opzip   = '';
       	$opadr1   = '';
       	$opadr2   = '';
       	$opadr3   = '';
       	$loginid   = '';
       	$pass   = '';

	$oprollscok = '';
	$oprollscupd = '';
	$oprollkintaiupd = '';
	$oprolltisoupd = '';
	$oprollteateupd = '';
	$oprolljyugyoupd = '';
	$oprollooiriupd = '';
	$oprollkyuryoupd = '';
	$oprollmaileupd = '';
	$oprollscsyokai = '';
	$oprollmailesyokai = '';
	$oprollsifttypeupd = '';
	$oprollkoutuhiupd = '';
	$oprollsyohinupd = '';
	$oprollhassouupd = '';


	if (strlen($AC) == 10){
		$roumuop_khn_id=$AC;

		$PistrKENSAK = "roumuop_khn_id='$roumuop_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1012_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$opnamesei = $ref['opnamesei'];
		       	$opnamemei = $ref['opnamemei'];
		       	$opnameseikana = $ref['opnameseikana'];
		       	$opnamemeikana = $ref['opnamemeikana'];
		       	$opjtelno = $ref['opjtelno'];
		       	$ophtelno = $ref['ophtelno'];
		       	$opemail = $ref['opemail'];
		       	$opzip = $ref['opzip'];
		       	$opadr1 = $ref['opadr1'];
		       	$opadr2 = $ref['opadr2'];
		       	$opadr3 = $ref['opadr3'];
		       	$loginid = $ref['loginid'];
		       	$pass = $ref['pass'];


			$oprollscok = $ref['oprollscok'];
			$oprollscupd = $ref['oprollscupd'];
			$oprollkintaiupd = $ref['oprollkintaiupd'];
			$oprolltisoupd = $ref['oprolltisoupd'];
			$oprollteateupd = $ref['oprollteateupd'];
			$oprolljyugyoupd = $ref['oprolljyugyoupd'];
			$oprollooiriupd = $ref['oprollooiriupd'];
			$oprollkyuryoupd = $ref['oprollkyuryoupd'];
			$oprollmaileupd = $ref['oprollmaileupd'];
			$oprollscsyokai = $ref['oprollscsyokai'];
			$oprollmailesyokai = $ref['oprollmailesyokai'];
			$oprollsifttypeupd = $ref['oprollsifttypeupd'];
			$oprollkoutuhiupd = $ref['oprollkoutuhiupd'];
			$oprollsyohinupd = $ref['oprollsyohinupd'];
			$oprollhassouupd = $ref['oprollhassouupd'];




			if ($oprollscok == "1"){
				$chk_oprollscok_sel = 'checked';
			}else{
				$chk_oprollscok_sel = '';
			}

			if ($oprollscupd == "1"){
				$chk_oprollscupd_sel = 'checked';
			}else{
				$chk_oprollscupd_sel = '';
			}
			if ($oprollkintaiupd == "1"){
				$chk_oprollkintaiupd_sel = 'checked';
			}else{
				$chk_oprollkintaiupd_sel = '';
			}
			if ($oprolltisoupd == "1"){
				$chk_oprolltisoupd_sel = 'checked';
			}else{
				$chk_oprolltisoupd_sel = '';
			}
			if ($oprollteateupd == "1"){
				$chk_oprollteateupd_sel = 'checked';
			}else{
				$chk_oprollteateupd_sel = '';
			}
			if ($oprolljyugyoupd == "1"){
				$chk_oprolljyugyoupd_sel = 'checked';
			}else{
				$chk_oprolljyugyoupd_sel = '';
			}
			if ($oprollooiriupd == "1"){
				$chk_oprollooiriupd_sel = 'checked';
			}else{
				$chk_oprollooiriupd_sel = '';
			}
			if ($oprollkyuryoupd == "1"){
				$chk_oprollkyuryoupd_sel = 'checked';
			}else{
				$chk_oprollkyuryoupd_sel = '';
			}
			if ($oprollmaileupd == "1"){
				$chk_oprollmaileupd_sel = 'checked';
			}else{
				$chk_oprollmaileupd_sel = '';
			}
			if ($oprollscsyokai == "1"){
				$chk_oprollscsyokai_sel = 'checked';
			}else{
				$chk_oprollscsyokai_sel = '';
			}
			if ($oprollmailesyokai == "1"){
				$chk_oprollmailesyokai_sel = 'checked';
			}else{
				$chk_oprollmailesyokai_sel = '';
			}


			if ($oprollsifttypeupd == "1"){
				$chk_oprollsifttypeupd_sel = 'checked';
			}else{
				$chk_oprollsifttypeupd_sel = '';
			}
			if ($oprollkoutuhiupd == "1"){
				$chk_oprollkoutuhiupd_sel = 'checked';
			}else{
				$chk_oprollkoutuhiupd_sel = '';
			}
			if ($oprollsyohinupd == "1"){
				$chk_oprollsyohinupd_sel = 'checked';
			}else{
				$chk_oprollsyohinupd_sel = '';
			}
			if ($oprollhassouupd == "1"){
				$chk_oprollhassouupd_sel = 'checked';
			}else{
				$chk_oprollhassouupd_sel = '';
			}


		}
	}



$defjavacolerrchk = "<script>";
//$defjavacolerrchk .= '$'."(function() {";






	$PistrORDERBY  = "  center_khn_id desc";
	$PistrORDERBY .= " ,oproll_khn_id desc";
        $PistrKENSAK   = "sts = '10' ";
        $PistrKENSAK  .= " and center_khn_id = '$Center_khn_ID' ";
//echo "PistrKENSAK=$PistrKENSAK";
//echo "intRet=$intRet";
//echo "lib";
	SQL_CHK_SPS4010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	}else{

		$defjavacolerrchk .= '$'."(function() {";
		$defjavacolerrchk .= "  ".'$'."('#"."opoprolllv". $Voproll_khn_id."Select').change(function() {";

		$defjavacolerrchk .= "  var str = $(this).val();";


		$sthroop=$sth;
		$r=0;
		while($ref = mysql_fetch_array($sthroop)) {

       			$Vcenter_khn_id   = $ref['center_khn_id'];
                        $Voproll_khn_id = $ref['oproll_khn_id'];

                        //$Voprollsuryo   = $ref['oprollsuryo'];
                        $Voprolllv    = $ref['oprolllv'];
			$Voprollscok = $ref['oprollscok'];
			$Voprollscupd = $ref['oprollscupd'];
			$Voprollkintaiupd = $ref['oprollkintaiupd'];
			$Voprolltisoupd = $ref['oprolltisoupd'];
			$Voprollteateupd = $ref['oprollteateupd'];
			$Voprolljyugyoupd = $ref['oprolljyugyoupd'];
			$Voprollooiriupd = $ref['oprollooiriupd'];
			$Voprollkyuryoupd = $ref['oprollkyuryoupd'];
			$Voprollmaileupd = $ref['oprollmaileupd'];
			$Voprollscsyokai = $ref['oprollscsyokai'];
			$Voprollmailesyokai = $ref['oprollmailesyokai'];


			$defjavacolerrchk .= "  if (str == '$Voproll_khn_id'){";

			//Voprollscok
			//$defjavacolerrchk .= "    alert('$Voproll_khn_id');";
			if ($Voprollscok == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollscok').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollscok').prop('checked', false);";
			}

			//Voprollscupd
			if ($Voprollscupd == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollscupd').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollscupd').prop('checked', false);";
			}

			//Voprollkintaiupd
			if ($Voprollkintaiupd == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollkintaiupd').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollkintaiupd').prop('checked', false);";
			}

			//Voprolltisoupd
			if ($Voprolltisoupd == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprolltisoupd').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprolltisoupd').prop('checked', false);";
			}

			//Voprollteateupd
			if ($Voprollteateupd == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollteateupd').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollteateupd').prop('checked', false);";
			}

			//Voprolljyugyoupd
			if ($Voprolljyugyoupd == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprolljyugyoupd').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprolljyugyoupd').prop('checked', false);";
			}



			if ($Voprollooiriupd == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollooiriupd').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollooiriupd').prop('checked', false);";
			}

			if ($Voprollkyuryoupd == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollkyuryoupd').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollkyuryoupd').prop('checked', false);";
			}



			if ($Voprollmaileupd == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollmaileupd').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollmaileupd').prop('checked', false);";
			}


			if ($Voprollscsyokai == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollscsyokai').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollscsyokai').prop('checked', false);";
			}


			if ($Voprollmailesyokai == "1"){
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollmailesyokai').prop('checked', true);";
			}else{
				$defjavacolerrchk .= "    ".'$'."('#chk_oprollmailesyokai').prop('checked', false);";
			}

			$defjavacolerrchk .= "  }";
		}

		$defjavacolerrchk .= "  });";
		$defjavacolerrchk .= "});";

	}


?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（勤怠フロントオペレータ）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（勤怠フロントオペレータ）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（勤怠フロントオペレータ） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmCenter.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_roumuoplist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=ROUMUOP_KHN_ID value="<?PHP echo $roumuop_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>勤怠フロントオペレータ名 姓</label>
                                            <input class="form-control" placeholder="姓" name="opnamesei"  value="<?PHP echo $opnamesei ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>勤怠フロントオペレータ名 名</label>
                                            <input class="form-control" placeholder="名" name="opnamemei"  value="<?PHP echo $opnamemei ?>">
                                        </div>

					<div class="form-group">
						<label>	ログインID</label>
						<input class="form-control" placeholder="loginid" name="loginid"  value="<?PHP echo $loginid ?>">
					</div>

					<div class="form-group">
						<label>	パスワード</label>
						<input class="form-control" placeholder="password" name="pass"  value="<?PHP echo $pass ?>">
					</div>





                                        <div class="form-group">
                                            <label>アクセスレベル</label>
<!--
                                            <input class="form-control" placeholder="20190415" name="opjyukihon"  value="<?PHP echo $opjyukihon ?>">
-->
<?PHP
//			require("phdsp/drp_centeroproll.php"); //

			$VColname="opoprolllv";

			$VColnamedropdown = "oproll"; //str_replace('drp_roumu','',$VCdropdownlist);


			$VColnamedropdownname= $VColnamedropdown."_name";
			$$VColnamedropdownname=$val;

			require("phdsp/drp_centeroproll.php"); //

			$def_selectname='def_'.$VColnamedropdown.'name';
			$VColnameoption = $VColnamedropdown."option";
			$VColnamehelp = $VColnamedropdown."optionhelp";


			$puthtml = "<select id=\"$VColname"."Select\" class=\"inputfocus\" name=\"$VColname\" style=\"$selectstyle\" >\n";
			$puthtml .= "    ".$$VColnameoption."\n";
			$puthtml .= "</select>\n";

			echo $puthtml;

?>

                                        </div>

					<div class="form-group">
						<label>スケジュールOK入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprollscok" name="chk_oprollscok" <?PHP echo $chk_oprollscok_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>スケジュール変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprollscupd" name="chk_oprollscupd" <?PHP echo $chk_oprollscupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>出退勤勤怠時間変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprollkintaiupd" name="chk_oprollkintaiupd" <?PHP echo $chk_oprollkintaiupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>出退勤遅刻早退変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprolltisoupd" name="chk_oprolltisoupd" <?PHP echo $chk_oprolltisoupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>出退勤手当入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprollteateupd" name="chk_oprollteateupd" <?PHP echo $chk_oprollteateupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>従業員情報変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprolljyugyoupd" name="chk_oprolljyugyoupd" <?PHP echo $chk_oprolljyugyoupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>大入りマスタ入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprollooiriupd" name="chk_oprollooiriupd" <?PHP echo $chk_oprollooiriupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>給料マスタ入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprollkyuryoupd" name="chk_oprollkyuryoupd" <?PHP echo $chk_oprollkyuryoupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>マイルマスタ入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprollmaileupd" name="chk_oprollmaileupd" <?PHP echo $chk_oprollmaileupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>スケジュール照会のみ</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprollscsyokai" name="chk_oprollscsyokai" <?PHP echo $chk_oprollscsyokai_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>マイルリスト照会のみ</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" id="chk_oprollmailesyokai" name="chk_oprollmailesyokai" <?PHP echo $chk_oprollmailesyokai_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>



                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_roumuopregok','AINS')>登録</button>
                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_roumuopregok','ADEL')>削除</button>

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
<?PHP 
	//$defjavacolerrchk .= "});";
	$defjavacolerrchk .= "</script>";
?>

<?PHP require_once "phdsp/dsp_forml.php";?>

    <!-- Custom Theme JavaScript Futta -->
    <script src="js/scripts-futta.js"></script>

<!-- Contents End -->
<?PHP echo $defjavacolerrchk ;?>

<!-- futta -->

<?PHP require_once "pageFoot.php";?>
