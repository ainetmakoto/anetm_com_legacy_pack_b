<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
	$wkoprolllv = '';
	$wkoprollscok = '';
	$wkoprollscupd = '';
	$wkoprollkintaiupd = '';
	$wkoprolltisoupd = '';
	$wkoprollteateupd = '';
	$wkoprolljyugyoupd = '';
	$wkoprollooiriupd = '';
	$wkoprollkyuryoupd = '';
	$wkoprollmaileupd = '';
	$wkoprollscsyokai = '';
	$wkoprollmailesyokai = '';


	if (strlen($AC) == 10){
		$wkoproll_khn_id=$AC;

		$PistrKENSAK = "wkoproll_khn_id='$wkoproll_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM4010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
			$wkoprolllv = $ref['wkoprolllv'];
			$wkoprollscok = $ref['wkoprollscok'];
			$wkoprollscupd = $ref['wkoprollscupd'];
			$wkoprollkintaiupd = $ref['wkoprollkintaiupd'];
			$wkoprolltisoupd = $ref['wkoprolltisoupd'];
			$wkoprollteateupd = $ref['wkoprollteateupd'];
			$wkoprolljyugyoupd = $ref['wkoprolljyugyoupd'];
			$wkoprollooiriupd = $ref['wkoprollooiriupd'];
			$wkoprollkyuryoupd = $ref['wkoprollkyuryoupd'];
			$wkoprollmaileupd = $ref['wkoprollmaileupd'];
			$wkoprollscsyokai = $ref['wkoprollscsyokai'];
			$wkoprollmailesyokai = $ref['wkoprollmailesyokai'];

			if ($wkoprollscok == "1"){
				$chk_wkoprollscok_sel = 'checked';
			}else{
				$chk_wkoprollscok_sel = '';
			}

			if ($wkoprollscupd == "1"){
				$chk_wkoprollscupd_sel = 'checked';
			}else{
				$chk_wkoprollscupd_sel = '';
			}
			if ($wkoprollkintaiupd == "1"){
				$chk_wkoprollkintaiupd_sel = 'checked';
			}else{
				$chk_wkoprollkintaiupd_sel = '';
			}
			if ($wkoprolltisoupd == "1"){
				$chk_wkoprolltisoupd_sel = 'checked';
			}else{
				$chk_wkoprolltisoupd_sel = '';
			}
			if ($wkoprollteateupd == "1"){
				$chk_wkoprollteateupd_sel = 'checked';
			}else{
				$chk_wkoprollteateupd_sel = '';
			}
			if ($wkoprolljyugyoupd == "1"){
				$chk_wkoprolljyugyoupd_sel = 'checked';
			}else{
				$chk_wkoprolljyugyoupd_sel = '';
			}
			if ($wkoprollooiriupd == "1"){
				$chk_wkoprollooiriupd_sel = 'checked';
			}else{
				$chk_wkoprollooiriupd_sel = '';
			}
			if ($wkoprollkyuryoupd == "1"){
				$chk_wkoprollkyuryoupd_sel = 'checked';
			}else{
				$chk_wkoprollkyuryoupd_sel = '';
			}
			if ($wkoprollmaileupd == "1"){
				$chk_wkoprollmaileupd_sel = 'checked';
			}else{
				$chk_wkoprollmaileupd_sel = '';
			}
			if ($wkoprollscsyokai == "1"){
				$chk_wkoprollscsyokai_sel = 'checked';
			}else{
				$chk_wkoprollscsyokai_sel = '';
			}
			if ($wkoprollmailesyokai == "1"){
				$chk_wkoprollmailesyokai_sel = 'checked';
			}else{
				$chk_wkoprollmailesyokai_sel = '';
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


                       <form role="form" action="mmUser.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_user_roumuwkoprolllist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=WKOPROLL_KHN_ID value="<?PHP echo $wkoproll_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>アクセスレベル名</label>
                                            <input class="form-control" placeholder="アクセスレベル１" name="wkoprolllv"  value="<?PHP echo $wkoprolllv ?>">
                                        </div>

					<div class="form-group">
						<label>スケジュールOK入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprollscok" <?PHP echo $chk_wkoprollscok_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>スケジュール変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprollscupd" <?PHP echo $chk_wkoprollscupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>出退勤勤怠時間変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprollkintaiupd" <?PHP echo $chk_wkoprollkintaiupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>出退勤遅刻早退変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprolltisoupd" <?PHP echo $chk_wkoprolltisoupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>出退勤手当入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprollteateupd" <?PHP echo $chk_wkoprollteateupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>従業員情報変更</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprolljyugyoupd" <?PHP echo $chk_wkoprolljyugyoupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>大入りマスタ入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprollooiriupd" <?PHP echo $chk_wkoprollooiriupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>給料マスタ入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprollkyuryoupd" <?PHP echo $chk_wkoprollkyuryoupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>マイルマスタ入力</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprollmaileupd" <?PHP echo $chk_wkoprollmaileupd_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>スケジュール照会のみ</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprollscsyokai" <?PHP echo $chk_wkoprollscsyokai_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>

					<div class="form-group">
						<label>マイルリスト照会のみ</label>
		                                    <div class="checkbox">
		                                        <label class="checkbox-inline">
		                                            <input type="checkbox" value="on" name="chk_wkoprollmailesyokai" <?PHP echo $chk_wkoprollmailesyokai_sel ?>>許可する
		                                        </label>
		                                    </div>
					</div>
					<hr>


<!--
					<div class="form-group">
						<label>アクセスレベル画像１</label>
						<input class="form-control" placeholder="roumu_enzo_heyam01.jpg" id="wkoprollimg01" name="wkoprollimg01" value="<?PHP echo $wkoprollimg01 ?>">


							<div id="photoptogress_f_wkoprollimg01" class="photoptogress"  style="visibility:hidden;">
								<progress id="progressBar_f_wkoprollimg01" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_wkoprollimg01" >
								<input type="file" id="file_f_wkoprollimg01" name="f_wkoprollimg01" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_wkoprollimg01"></div>
				                       <input type="hidden" id="upload_f_wkoprollimg01" name="upload_f_wkoprollimg01"  value="" >

					</div>
-->

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumuwkoprollregok','AINS')>登録</button>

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

<?PHP require_once "pageFootUser.php";?>
