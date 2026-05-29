<?PHP require_once "pageHeadCenter.php";?>
<?PHP require_once "pageNavigationCenter.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
       	$roumuname    = '';
       	$roumunamekana = '';
       	$roumujtelno  = '';
       	$roumuhtelno  = '';
       	$roumutelno  = '';
       	$roumufaxno  = '';
       	$roumuemail   = '';
       	$roumuzip     = '';
       	$roumuadr1    = '';
       	$roumuadr2    = '';
       	$roumuadr3    = '';
       	$roumugrp     = '';
       	$roumuarea    = '';
       	$roumupict    = '';
       	$roumucmnt    = '';
       	$roumulat     = '';
       	$roumulon     = '';
       	$roumuimg01 = '';
       	$roumuimg02 = '';
       	$roumuimg03 = '';
       	$roumuimg04 = '';
       	$roumuimg05 = '';
	$eighteensts = 0;

	$roumusinyajikantais  = '';
	$roumusinyajikantaie  = '';

	$roumupict = '';
	$roumusimebi = '';
	$roumukyuukeijikantais = '';
	$roumukyuukeijikantaie = '';
	$jikannaikyuukeikousu8 = '';
	$jikannaikyuukeikousu6 = '';
	$jikannaikousu  = '';

	$ipaddress_01  = '';
	$ipaddress_02  = '';
	$ipaddress_03  = '';
	$ipaddress_04  = '';
	$ipaddress_05  = '';
	$ipaddress_06  = '';
	$ipaddress_07  = '';
	$syuyakutimemins_mae  = '';
	$syuyakutimemins_ato  = '';
	$syuyakutimemine_mae  = '';
	$syuyakutimemine_ato  = '';


	if (strlen($AC) == 10){
		$roumu_khn_id=$AC;

		$PistrKENSAK = "roumu_khn_id='$roumu_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$roumuname = $ref['roumuname'];
		       	$roumunamekana = $ref['roumunamekana'];
		       	$roumujtelno = $ref['roumujtelno'];
		       	$roumuhtelno = $ref['roumuhtelno'];
		       	$roumuemail = $ref['roumuemail'];
		       	$roumuzip = $ref['roumuzip'];
		       	$roumuadr1 = $ref['roumuadr1'];
		       	$roumuadr2 = $ref['roumuadr2'];
		       	$roumuadr3 = $ref['roumuadr3'];
		       	$roumugrp = $ref['roumugrp'];
		       	$roumuarea = $ref['roumuarea'];
		       	$roumupict = $ref['roumupict'];
		       	$roumucmnt = $ref['roumucmnt'];
		       	$roumulat = $ref['roumulat'];
		       	$roumulon = $ref['roumulon'];

		       	$roumuimg01 = $ref['roumuimg01'];
		       	$roumuimg02 = $ref['roumuimg02'];
		       	$roumuimg03 = $ref['roumuimg03'];
		       	$roumuimg04 = $ref['roumuimg04'];
		       	$roumuimg05 = $ref['roumuimg05'];

		       	$eighteensts = $ref['eighteensts'];

		       	$roumutelno = $ref['roumutelno'];
		       	$roumufaxno = $ref['roumufaxno'];

			$eighteenstsChecked0='checked';
			$eighteenstsChecked1='';

			$roumusinyajikantais = $ref['roumusinyajikantais'];
			$roumusinyajikantaie = $ref['roumusinyajikantaie'];

			$roumupict = $ref['roumupict'];
			$roumusimebi = $ref['roumusimebi'];
			$roumukyuukeijikantais = $ref['roumukyuukeijikantais'];
			$roumukyuukeijikantaie = $ref['roumukyuukeijikantaie'];
			$jikannaikyuukeikousu8 = $ref['jikannaikyuukeikousu8'];
			$jikannaikyuukeikousu6 = $ref['jikannaikyuukeikousu6'];
			$jikannaikousu  = $ref['jikannaikousu'];


			$ipaddress_01  = $ref['ipaddress_01'];
			$ipaddress_02  = $ref['ipaddress_02'];
			$ipaddress_03  = $ref['ipaddress_03'];
			$ipaddress_04  = $ref['ipaddress_04'];
			$ipaddress_05  = $ref['ipaddress_05'];
			$ipaddress_06  = $ref['ipaddress_06'];
			$ipaddress_07  = $ref['ipaddress_07'];
			$syuyakutimemins_mae  = $ref['syuyakutimemins_mae'];
			$syuyakutimemins_ato  = $ref['syuyakutimemins_ato'];
			$syuyakutimemine_mae  = $ref['syuyakutimemine_mae'];
			$syuyakutimemine_ato  = $ref['syuyakutimemine_ato'];

		}
	}


	if ($eighteensts === "1"){
	//
		$eighteenstsChecked0='';
		$eighteenstsChecked1='checked';
	}else{
		$eighteenstsChecked0='checked';
		$eighteenstsChecked1='';
	}

//デフォルト値は必須

	if (strlen(trim($roumusimebi))==0  ) {
		$roumusimebi="28";
	}
	if (strlen(trim($jikannaikousu))==0  ) {
		$jikannaikousu="8.00";
	}
	if (strlen(trim($roumukyuukeijikantais))==0  ) {
		$roumukyuukeijikantais="12:00";
	}
	if (strlen(trim($roumukyuukeijikantaie))==0  ) {
		$roumukyuukeijikantaie="13:00";
	}
	if (strlen(trim($roumusinyajikantais))==0  ) {
		$roumusinyajikantais="22:00";
	}
	if (strlen(trim($roumusinyajikantaie))==0  ) {
		$roumusinyajikantaie="06:00";
	}
	if (strlen(trim($jikannaikyuukeikousu8))==0  ) {
		$jikannaikyuukeikousu8="1.00";
	}
	if (strlen(trim($jikannaikyuukeikousu6))==0  ) {
		$jikannaikyuukeikousu6="0.75";
	}

	if (strlen(trim($jikannaikousu))==0  ) {
		$jikannaikousu="8.00";
	}


?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（支部）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（支部）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（支部） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmCenter.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_centerroumulist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>勤怠名</label>
                                            <input class="form-control" placeholder="勤怠ホンブ" name="roumuname"  value="<?PHP echo $roumuname ?>">
                                        </div>

					<div class="form-group">
						<label>勤怠名 カナ</label>
						<input class="form-control" placeholder="勤怠ホンブ" name="roumunamekana"  value="<?PHP echo $roumunamekana ?>">
					</div>

<!--

					<div class="form-group">
						<label>勤怠 連絡先電話(WEB表示用のみ)</label>
						<input class="form-control" placeholder="0120-000-0000" name="roumujtelno"  value="<?PHP echo $roumujtelno ?>">
					</div>

					<div class="form-group">
						<label>勤怠 携帯連絡先電話(内部管理用のみ)</label>
						<input class="form-control" placeholder="0120-000-0000" name="roumuhtelno"  value="<?PHP echo $roumuhtelno ?>">
					</div>

-->


					<div class="form-group">
						<label>勤怠 郵便番号</label>
						<input class="form-control" placeholder="811-0000" name="roumuzip"  value="<?PHP echo $roumuzip ?>">
					</div>
					<div class="form-group">
						<label>勤怠 都道府県</label>
						<input class="form-control" placeholder="岡山県" name="roumuadr1" value="<?PHP echo $roumuadr1 ?>">
					</div>
					<div class="form-group">
						<label>勤怠 市町村郡 村区</label>
						<input class="form-control" placeholder="岡山市西区3" name="roumuadr2" value="<?PHP echo $roumuadr2 ?>">
					</div>
					<div class="form-group">
						<label>勤怠 番地</label>
						<input class="form-control" placeholder="4-2" name="roumuadr3" value="<?PHP echo $roumuadr3 ?>">
					</div>

<!--

					<div class="form-group">
						<label>勤怠 位置情報 緯度</label>
						<input class="form-control" placeholder="33.123456" name="roumulat" value="<?PHP echo $roumulat ?>">
					</div>

					<div class="form-group">
						<label>勤怠 位置情報 経度</label>
						<input class="form-control" placeholder="133.123456" name="roumulon" value="<?PHP echo $roumulon ?>">
					</div>

					<div class="form-group">
						<label>勤怠 エリア</label>
						<input class="form-control" placeholder="博多区" name="roumuarea" value="<?PHP echo $roumuarea ?>">
					</div>

					<div class="form-group">
						<label>勤怠 グループ</label>
						<input class="form-control" placeholder="HAYAMA" name="roumugrp" value="<?PHP echo $roumugrp ?>">
					</div>

					<div class="form-group">
						<label>勤怠 コメント</label>
						<input class="form-control" placeholder="ＵＮＤＥＲ２９キャンペーンＳＴＡＲＴ!!" name="roumucmnt" value="<?PHP echo $roumucmnt ?>">
					</div>

-->


					<div class="form-group">
						<label>勤怠 締め日</label>
						<input class="form-control" placeholder="25" name="roumusimebi" value="<?PHP echo $roumusimebi ?>">
						※半角 (例) 28
					</div>



					<div class="form-group">
						<label>勤怠 休憩時間帯 開始時刻</label>
						<input class="form-control" placeholder="12:00" name="roumukyuukeijikantais" value="<?PHP echo $roumukyuukeijikantais ?>">
						※半角 (例) 12:00
					</div>

					<div class="form-group">
						<label>勤怠 休憩時間帯 終了時刻</label>
						<input class="form-control" placeholder="13:00" name="roumukyuukeijikantaie" value="<?PHP echo $roumukyuukeijikantaie ?>">
						※半角 (例) 13:00
					</div>

					<div class="form-group">
						<label>勤怠 深夜時間帯 開始時刻</label>
						<input class="form-control" placeholder="22:00" name="roumusinyajikantais" value="<?PHP echo $roumusinyajikantais ?>">
						※半角 (例) 22:00
					</div>

					<div class="form-group">
						<label>勤怠 深夜時間帯 終了時刻</label>
						<input class="form-control" placeholder="06:00" name="roumusinyajikantaie" value="<?PHP echo $roumusinyajikantaie ?>">
						※半角 (例) 06:00
					</div>

<br>
<div class="form-group">
休憩時間の下限としては、1日の労働時間が6時間までであれば休憩時間は与えなくても良いとされていますが、
１日の労働時間が6時間を超え8時間以下であれば45分以上の休憩、8時間を超える労働時間であれば1時間以上の休憩を業務の途中に与える必要があります。<br>
休憩時間の上限は、労働基準法では定められていませんので、先ほどの基準を上回っていれば何時間与えても良いとされています。<br>
(休憩時間) 時間内休憩工数 1時間<br>
<br>
					</div>


					<div class="form-group">
						<label>勤怠 (休憩時間) 時間内休憩工数 8時間を超える</label>
						<input class="form-control" placeholder="1.00" name="jikannaikyuukeikousu8" value="<?PHP echo $jikannaikyuukeikousu8 ?>">時間
						※半角 (例) 1.00
					</div>

					<div class="form-group">
						<label>勤怠 (休憩時間) 時間内休憩工数 6時間を超え8時間以下</label>
						<input class="form-control" placeholder="0.75" name="jikannaikyuukeikousu6" value="<?PHP echo $jikannaikyuukeikousu6 ?>">時間
						※半角 (例) 0.75
					</div>

<br>
<div class="form-group">
勤務時間とは、企業の就業規則に定められている、始業時刻から終業時刻までの時間を表しています。
たとえば、勤務時間9:00～17:00までの企業の場合は、勤務時間は8時間ということになります。
(勤務時間) 時間内工数 時間
<br>
					</div>

					<div class="form-group">
						<label>勤怠 (勤務時間) 時間内工数 時間</label>
						<input class="form-control" placeholder="8.00" name="jikannaikousu" value="<?PHP echo $jikannaikousu ?>">時間
						※半角 (例) 8.00
					</div>



					<div class="form-group">
						<label>時間工数の計算 集約時間 開始時間の前（分）</label>
						<input class="form-control" placeholder="10" name="syuyakutimemins_mae" value="<?PHP echo $syuyakutimemins_mae ?>">分前
						※半角 (例) 10 (10分早く出勤しても 10分後からの開始として工数を計算する)
					</div>
					<div class="form-group">
						<label>時間工数の計算 集約時間 開始時間の後（分）</label>
						<input class="form-control" placeholder="15" name="syuyakutimemins_ato" value="<?PHP echo $syuyakutimemins_ato ?>">分後
						※半角 (例) 15 (15分遅れて出勤しても 15分前からの開始として工数を計算する)
					</div>


					<div class="form-group">
						<label>時間工数の計算 集約時間 終了時間の前（分）</label>
						<input class="form-control" placeholder="10" name="syuyakutimemine_mae" value="<?PHP echo $syuyakutimemine_mae ?>">分前
						※半角 (例) 10 (10分早く退勤しても 10分後からの終了として工数を計算する)
					</div>
					<div class="form-group">
						<label>時間工数の計算 集約時間 終了時間の後（分）</label>
						<input class="form-control" placeholder="15" name="syuyakutimemine_ato" value="<?PHP echo $syuyakutimemine_ato ?>">分後
						※半角 (例) 15 (15分遅れ退勤しても 15分前からの終了として工数を計算する)
					</div>



					<div class="form-group">
						<label>タイムカードの設置IPアドレス１(グローバルIPです。ローカルIPは指定しないでください)</label>
						<input class="form-control" placeholder="15" name="ipaddress_01" value="<?PHP echo $ipaddress_01 ?>">分後
						※半角 (例) 163.43.31.53
					</div>
					<div class="form-group">
						<label>タイムカードの設置IPアドレス２(グローバルIPです。ローカルIPは指定しないでください)</label>
						<input class="form-control" placeholder="15" name="ipaddress_02" value="<?PHP echo $ipaddress_02 ?>">分後
						※半角 (例) 163.43.31.53
					</div>
					<div class="form-group">
						<label>タイムカードの設置IPアドレス３(グローバルIPです。ローカルIPは指定しないでください)</label>
						<input class="form-control" placeholder="15" name="ipaddress_03" value="<?PHP echo $ipaddress_03 ?>">分後
						※半角 (例) 163.43.31.53
					</div>
					<div class="form-group">
						<label>タイムカードの設置IPアドレス４(グローバルIPです。ローカルIPは指定しないでください)</label>
						<input class="form-control" placeholder="15" name="ipaddress_04" value="<?PHP echo $ipaddress_04 ?>">分後
						※半角 (例) 163.43.31.53
					</div>
					<div class="form-group">
						<label>タイムカードの設置IPアドレス５(グローバルIPです。ローカルIPは指定しないでください)</label>
						<input class="form-control" placeholder="15" name="ipaddress_05" value="<?PHP echo $ipaddress_05 ?>">分後
						※半角 (例) 163.43.31.53
					</div>
					<div class="form-group">
						<label>タイムカードの設置IPアドレス６(グローバルIPです。ローカルIPは指定しないでください)</label>
						<input class="form-control" placeholder="15" name="ipaddress_06" value="<?PHP echo $ipaddress_06 ?>">分後
						※半角 (例) 163.43.31.53
					</div>
					<div class="form-group">
						<label>タイムカードの設置IPアドレス７(グローバルIPです。ローカルIPは指定しないでください)</label>
						<input class="form-control" placeholder="15" name="ipaddress_07" value="<?PHP echo $ipaddress_07 ?>">分後
						※半角 (例) 163.43.31.53
					</div>

					<div class="form-group">
						<label>勤怠 ロゴ画像 png or jpg（幅w 200 px × 高さh 50 px）</label>

						<input class="form-control" placeholder="roumu_enzo.jpg" id="roumupict" name="roumupict" value="<?PHP echo $roumupict ?>">


							<div id="photoptogress_f_roumupict" class="photoptogress" style="visibility:hidden;">
								<progress id="progressBar_f_roumupict" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_roumupict">
								<input type="file" id="file_f_roumupict" name="f_roumupict"  class="upimg" accept="image/jpeg, image/jpg, image/png;capture=camera"  >
							</div>
							<div id="bg_f_roumupict"></div>
				                       <input type="hidden" id="upload_f_roumupict" name="upload_f_roumupict" value="" >


					</div>

<!--

					<div class="form-group">
						<label>勤怠  ロゴ画像 png or jpg（幅w 1200 px × 高さh 105 px）</label>
						<input class="form-control" placeholder="roumu_enzo_heyam01.jpg" id="roumuimg01" name="roumuimg01" value="<?PHP echo $roumuimg01 ?>">


							<div id="photoptogress_f_roumuimg01" class="photoptogress"  style="visibility:hidden;">
								<progress id="progressBar_f_roumuimg01" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_roumuimg01" >
								<input type="file" id="file_f_roumuimg01" name="f_roumuimg01" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_roumuimg01"></div>
				                       <input type="hidden" id="upload_f_roumuimg01" name="upload_f_roumuimg01"  value="" >

					</div>


					<div class="form-group">
						<label>勤怠 部屋画像２</label>
						<input class="form-control" placeholder="roumu_enzo_heyam02.jpg" id="roumuimg02" name="roumuimg02" value="<?PHP echo $roumuimg02 ?>">

							<div id="photoptogress_f_roumuimg02" class="photoptogress" style="visibility:hidden;">
								<progress id="progressBar_f_roumuimg02" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_roumuimg02" >
								<input type="file" id="file_f_roumuimg02" name="f_roumuimg02" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_roumuimg02"></div>
				                       <input type="hidden" id="upload_f_roumuimg02" name="upload_f_roumuimg02"  value="" >

					</div>

					<div class="form-group">
						<label>勤怠 部屋画像３</label>
						<input class="form-control" placeholder="roumu_enzo_heyam03.jpg" id="roumuimg03" name="roumuimg03" value="<?PHP echo $roumuimg03 ?>">

							<div id="photoptogress_f_roumuimg03" class="photoptogress" style="visibility:hidden;">
								<progress id="progressBar_f_roumuimg03" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_roumuimg03" >
								<input type="file" id="file_f_roumuimg03" name="f_roumuimg03" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_roumuimg03"></div>
				                       <input type="hidden" id="upload_f_roumuimg03" name="upload_f_roumuimg03"  value="" >

					</div>

					<div class="form-group">
						<label>勤怠 部屋画像４</label>
						<input class="form-control" placeholder="roumu_enzo_heyam04.jpg" id="roumuimg04" name="roumuimg04" value="<?PHP echo $roumuimg04 ?>">

							<div id="photoptogress_f_roumuimg04" class="photoptogress" style="visibility:hidden;">
								<progress id="progressBar_f_roumuimg04" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_roumuimg04" >
								<input type="file" id="file_f_roumuimg04" name="f_roumuimg04" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_roumuimg04"></div>
				                       <input type="hidden" id="upload_f_roumuimg04" name="upload_f_roumuimg04"  value="" >
					</div>

					<div class="form-group">
						<label>勤怠 部屋画像５</label>
						<input class="form-control" placeholder="roumu_enzo_heyam05.jpg" id="roumuimg05" name="roumuimg05" value="<?PHP echo $roumuimg05 ?>">

							<div id="photoptogress_f_roumuimg05" class="photoptogress" style="visibility:hidden;">
								<progress id="progressBar_f_roumuimg05" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_roumuimg05" >
								<input type="file" id="file_f_roumuimg05" name="f_roumuimg05" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_roumuimg05"></div>
				                       <input type="hidden" id="upload_f_roumuimg05" name="upload_f_roumuimg05"  value="" >

					</div>

-->


                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_centerroumuregok','AINS')>登録</button>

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


<?PHP require_once "pageFoot.php";?>
