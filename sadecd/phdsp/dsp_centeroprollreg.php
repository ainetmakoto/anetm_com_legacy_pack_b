<?PHP require_once "pageHeadCenter.php";?>
<?PHP require_once "pageNavigationCenter.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
	$oprolllv = '';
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


	if (strlen($AC) == 10){
		$oproll_khn_id=$AC;

		$PistrKENSAK = "oproll_khn_id='$oproll_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS4010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
			$oprolllv = $ref['oprolllv'];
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

		}
	}




?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（アクセスレベル）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（アクセスレベル）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（アクセスレベル） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmCenter.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_centeroprolllist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=WKOPROLL_KHN_ID value="<?PHP echo $oproll_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>アクセスレベル名</label>
                                            <input class="form-control" placeholder="アクセスレベル１" name="oprolllv"  value="<?PHP echo $oprolllv ?>">
                                        </div>

					<div class="form-group">
						<label>スケジュールOK入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprollscok" <?PHP echo $chk_oprollscok_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>スケジュール変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprollscupd" <?PHP echo $chk_oprollscupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>出退勤勤怠時間変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprollkintaiupd" <?PHP echo $chk_oprollkintaiupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>出退勤遅刻早退変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprolltisoupd" <?PHP echo $chk_oprolltisoupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>出退勤手当入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprollteateupd" <?PHP echo $chk_oprollteateupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>従業員情報変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprolljyugyoupd" <?PHP echo $chk_oprolljyugyoupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>大入りマスタ入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprollooiriupd" <?PHP echo $chk_oprollooiriupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>給料マスタ入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprollkyuryoupd" <?PHP echo $chk_oprollkyuryoupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>マイルマスタ入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprollmaileupd" <?PHP echo $chk_oprollmaileupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>スケジュール照会のみ</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprollscsyokai" <?PHP echo $chk_oprollscsyokai_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>マイルリスト照会のみ</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_oprollmailesyokai" <?PHP echo $chk_oprollmailesyokai_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>


<!--
					<div class="form-group">
						<label>アクセスレベル画像１</label>
						<input class="form-control" placeholder="roumu_enzo_heyam01.jpg" id="oprollimg01" name="oprollimg01" value="<?PHP echo $oprollimg01 ?>">


							<div id="photoptogress_f_oprollimg01" class="photoptogress"  style="visibility:hidden;">
								<progress id="progressBar_f_oprollimg01" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_oprollimg01" >
								<input type="file" id="file_f_oprollimg01" name="f_oprollimg01" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_oprollimg01"></div>
				                       <input type="hidden" id="upload_f_oprollimg01" name="upload_f_oprollimg01"  value="" >

					</div>
-->

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_centeroprollregok','AINS')>登録</button>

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

<!-- Contents End -->

<!-- futta -->

<!-- File Upload Start -->
<?PHP require_once "sub_fileuploadscript.php";?>
<!-- File Upload End -->

<?PHP require_once "pageFootCenter.php";?>
