<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
       	$username    = '';
       	$usersuryo   = '';
       	$userimg01   = '';

	$loginID = '';
	$pass = '';

	$wkopnamesei = '';
	$wkopnamemei = '';
	$wkopnameseikana = '';
	$wkopnamemeikana = '';
	$wkopjtelno = '';
	$wkophtelno = '';
	$wkopemail = '';
	$wkopzip = '';
	$wkopadr1 = '';
	$wkopadr2 = '';
	$wkopadr3 = '';
	$wkopnyusyaymd = '';
	$wkoppin = '';
	$wkopkosujyogen = '';
	$wkopkosujyogentuki = '';
	$wkopkosujyogenweek = '';
	$wkopjyukihon = '';
	$wkopjyujikangai = '';
	$wkopjyusinya = '';
	$wkopjyujikyu = '';
	$wkopjyujikangaijikan = '';
	$wkopjyujikangaikaisu = '';
	$wkopjyusinyajikan = '';
	$wkopjyusinyakaisu = '';
	$wkopkoutuhi = '';
	$wkopyuukyu = '';
	$wkopyuukyukin = '';
	$wkopyuukyukinkaisu = '';
	$wkopyuukyukinjikan = '';
	$wkoppatjikyu = '';
	$wkoppatjikangai = '';
	$wkoppatsinya = '';
	$wkopmailebairitu = '';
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
	$updworkplaceop_khn_id = '';
	$updworkplaceop_opname = '';
	$updworkplaceop_ymd = '';
	$updworkplaceop_tim = '';

	if (strlen($AC) == 10){
		$user_khn_id=$AC;

		$PistrKENSAK = "user_khn_id='$user_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$username = $ref['username'];
		       	$usersuryo = $ref['usersuryo'];
		       	$userimg01 = $ref['userimg01'];

			$loginID             = $ref['loginid'];
			$pass                = $ref['pass'];

			$wkopnamesei = $ref['wkopnamesei'];
			$wkopnamemei = $ref['wkopnamemei'];
			$wkopnameseikana = $ref['wkopnameseikana'];
			$wkopnamemeikana = $ref['wkopnamemeikana'];
			$wkopjtelno = $ref['wkopjtelno'];
			$wkophtelno = $ref['wkophtelno'];
			$wkopemail = $ref['wkopemail'];
			$wkopzip = $ref['wkopzip'];
			$wkopadr1 = $ref['wkopadr1'];
			$wkopadr2 = $ref['wkopadr2'];
			$wkopadr3 = $ref['wkopadr3'];
			$wkopnyusyaymd = $ref['wkopnyusyaymd'];
			$wkoppin = $ref['wkoppin'];
			$wkopkosujyogen = $ref['wkopkosujyogen'];
			$wkopkosujyogentuki = $ref['wkopkosujyogentuki'];
			$wkopkosujyogenweek = $ref['wkopkosujyogenweek'];
			$wkopjyukihon = $ref['wkopjyukihon'];
			$wkopjyujikangai = $ref['wkopjyujikangai'];
			$wkopjyusinya = $ref['wkopjyusinya'];
			$wkopjyujikyu = $ref['wkopjyujikyu'];
			$wkopjyujikangaijikan = $ref['wkopjyujikangaijikan'];
			$wkopjyujikangaikaisu = $ref['wkopjyujikangaikaisu'];
			$wkopjyusinyajikan = $ref['wkopjyusinyajikan'];
			$wkopjyusinyakaisu = $ref['wkopjyusinyakaisu'];
			$wkopkoutuhi = $ref['wkopkoutuhi'];
			$wkopyuukyu = $ref['wkopyuukyu'];
			$wkopyuukyukin = $ref['wkopyuukyukin'];
			$wkopyuukyukinkaisu = $ref['wkopyuukyukinkaisu'];
			$wkopyuukyukinjikan = $ref['wkopyuukyukinjikan'];
			$wkoppatjikyu = $ref['wkoppatjikyu'];
			$wkoppatjikangai = $ref['wkoppatjikangai'];
			$wkoppatsinya = $ref['wkoppatsinya'];
			$wkopmailebairitu = $ref['wkopmailebairitu'];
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
			$updworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
			$updworkplaceop_opname = $ref['updworkplaceop_opname'];
			$updworkplaceop_ymd = $ref['updworkplaceop_ymd'];
			$updworkplaceop_tim = $ref['updworkplaceop_tim'];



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


	if (trim($pass)==''){
		$RndoderID= mt_rand(0, 65536);
		$RndoderID=$RndoderID+100000;
		//８文字マックスだった $Pass=$Trkymd.$hour.$min.$sec.$RndoderID.'fp';
		$reservorder=$RndoderID."-".$min.$Trkymd."-".$sec.$hour;
		$pass=$reservorder;
	}



?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（従業員）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（従業員）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（従業員） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmUser.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_user_roumuuserlist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=USER_KHN_ID value="<?PHP echo $user_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>従業員名(姓)</label>
                                            <input class="form-control" placeholder="山田" name="wkopnamesei"  value="<?PHP echo $wkopnamesei ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>従業員名(名)</label>
                                            <input class="form-control" placeholder="太郎" name="wkopnamemei"  value="<?PHP echo $wkopnamemei ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>従業員名カナ(姓)</label>
                                            <input class="form-control" placeholder="ヤマダ" name="wkopnameseikana"  value="<?PHP echo $wkopnameseikana ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>従業員名カナ(名)</label>
                                            <input class="form-control" placeholder="タロウ" name="wkopnamemeikana"  value="<?PHP echo $wkopnamemeikana ?>">
                                        </div>



                                        <div class="form-group">
                                            <label>自宅電話番号</label>
                                            <input class="form-control" placeholder="0921231234" name="wkopjtelno"  value="<?PHP echo $wkopjtelno ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>携帯電話番号</label>
                                            <input class="form-control" placeholder="0907897890" name="wkophtelno"  value="<?PHP echo $wkophtelno ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>メールアドレス</label>
                                            <input class="form-control" placeholder="user@gmail.com" name="wkopemail"  value="<?PHP echo $wkopemail ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>郵便番号</label>
                                            <input class="form-control" placeholder="8120000" name="wkopzip"  value="<?PHP echo $wkopzip ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>住所１</label>
                                            <input class="form-control" placeholder="福岡県" name="wkopadr1"  value="<?PHP echo $wkopadr1 ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>住所２</label>
                                            <input class="form-control" placeholder="福岡市西区" name="wkopadr2"  value="<?PHP echo $wkopadr2 ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>住所３</label>
                                            <input class="form-control" placeholder="３－４" name="wkopadr3"  value="<?PHP echo $wkopadr3 ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>入社日付</label>
                                            <input class="form-control" placeholder="20190415" name="wkopnyusyaymd"  value="<?PHP echo $wkopnyusyaymd ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>出退勤PIN</label>
                                            <input class="form-control" placeholder="1234" name="wkoppin"  value="<?PHP echo $wkoppin ?>">
                                        </div>

<!--
                                        <div class="form-group">
                                            <label>時間上限</label>
                                            <input class="form-control" placeholder="100" name="wkopkosujyogen"  value="<?PHP echo $wkopkosujyogen ?>">
                                        </div>
-->

                                        <div class="form-group">
                                            <label>時間上限月</label>
                                            <input class="form-control" placeholder="180" name="wkopkosujyogentuki"  value="<?PHP echo $wkopkosujyogentuki ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>時間上限週</label>
                                            <input class="form-control" placeholder="50" name="wkopkosujyogenweek"  value="<?PHP echo $wkopkosujyogenweek ?>">
                                        </div>


                                        <div class="form-group">
                                            <label>給料レベル</label>
<!--
                                            <input class="form-control" placeholder="20190415" name="wkopjyukihon"  value="<?PHP echo $wkopjyukihon ?>">
-->

                                        </div>

                                        <div class="form-group">
                                            <label>従業員基本給料</label>
                                            <input class="form-control" placeholder="130000" name="wkopjyukihon"  value="<?PHP echo $wkopjyukihon ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>従業員時間外手当</label>
                                            <input class="form-control" placeholder="1000" name="wkopjyujikangai"  value="<?PHP echo $wkopjyujikangai ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>従業員深夜手当</label>
                                            <input class="form-control" placeholder="2000" name="wkopjyusinya"  value="<?PHP echo $wkopjyusinya ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>従業員時給</label>
                                            <input class="form-control" placeholder="1800" name="wkopjyujikyu"  value="<?PHP echo $wkopjyujikyu ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>従業員時間外手当１時間</label>
                                            <input class="form-control" placeholder="1000" name="wkopjyujikangaijikan"  value="<?PHP echo $wkopjyujikangaijikan ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>従業員時間外手当１回</label>
                                            <input class="form-control" placeholder="1000" name="wkopjyujikangaikaisu"  value="<?PHP echo $wkopjyujikangaikaisu ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>従業員深夜手当１時間</label>
                                            <input class="form-control" placeholder="1000" name="wkopjyusinyajikan"  value="<?PHP echo $wkopjyusinyajikan ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>従業員深夜手当１回</label>
                                            <input class="form-control" placeholder="1000" name="wkopjyusinyakaisu"  value="<?PHP echo $wkopjyusinyakaisu ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>交通費</label>
                                            <input class="form-control" placeholder="500" name="wkopkoutuhi"  value="<?PHP echo $wkopkoutuhi ?>">
                                        </div>


                                        <div class="form-group">
                                            <label>有給</label>
                                            <input class="form-control" placeholder="1000" name="wkopyuukyu"  value="<?PHP echo $wkopyuukyu ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>有給金</label>
                                            <input class="form-control" placeholder="2000" name="wkopyuukyukin"  value="<?PHP echo $wkopyuukyukin ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>有給金１回</label>
                                            <input class="form-control" placeholder="2000" name="wkopyuukyukinkaisu"  value="<?PHP echo $wkopyuukyukinkaisu ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>有給金１時間</label>
                                            <input class="form-control" placeholder="2000" name="wkopyuukyukinjikan"  value="<?PHP echo $wkopyuukyukinjikan ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>パート時給</label>
                                            <input class="form-control" placeholder="850" name="wkoppatjikyu"  value="<?PHP echo $wkoppatjikyu ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>パート時間外</label>
                                            <input class="form-control" placeholder="950" name="wkoppatjikangai"  value="<?PHP echo $wkoppatjikangai ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>パート深夜</label>
                                            <input class="form-control" placeholder="200" name="wkoppatsinya"  value="<?PHP echo $wkoppatsinya ?>">
                                        </div>


                                        <div class="form-group">
                                            <label>マイルレベル</label>
<!--
                                            <input class="form-control" placeholder="20190415" name="wkopjyukihon"  value="<?PHP echo $wkopjyukihon ?>">
-->

                                        </div>

                                        <div class="form-group">
                                            <label>マイル倍率</label>
                                            <input class="form-control" placeholder="1.5" name="wkopmailebairitu"  value="<?PHP echo $wkopmailebairitu ?>">
                                        </div>


                                        <div class="form-group">
                                            <label>アクセスレベル</label>
<!--
                                            <input class="form-control" placeholder="20190415" name="wkopjyukihon"  value="<?PHP echo $wkopjyukihon ?>">
-->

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
						<label>従業員画像１</label>
						<input class="form-control" placeholder="roumu_enzo_heyam01.jpg" id="userimg01" name="userimg01" value="<?PHP echo $userimg01 ?>">


							<div id="photoptogress_f_userimg01" class="photoptogress"  style="visibility:hidden;">
								<progress id="progressBar_f_userimg01" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_userimg01" >
								<input type="file" id="file_f_userimg01" name="f_userimg01" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_userimg01"></div>
				                       <input type="hidden" id="upload_f_userimg01" name="upload_f_userimg01"  value="" >

					</div>
-->





<br>

					<div class="form-group">
						<label>従業員パート（ログインID）</label>
						<input class="form-control inputfocus" placeholder="1-12345678" name="loginid"  style="<?PHP echo $boxstyle_m ?>" value="<?PHP echo $loginID ?>">
<br>
※半角英数字のみ。８文字以上です。未入力ではデフォルトで「<?PHP echo $roumu_khn_id*1 ?>-電話番号」になります。

					<div>
<br>
					<div class="form-group">
						<label>従業員パート（ログインパスワード）</label>
						<input class="form-control inputfocus" placeholder="12345678" name="pass"  style="<?PHP echo $boxstyle_m ?>" value="<?PHP echo $pass ?>">
					<div>
<br>
※半角英数字のみ。８文字以上です。未入力ではデフォルトでシステムが勝手に作成します。
<br>

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumuuserregok','AINS')>登録</button>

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
