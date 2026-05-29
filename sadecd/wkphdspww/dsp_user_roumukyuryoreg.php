<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM4030.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
	$kyuryolv = '';
	$jyukihon = '';
	$jyujikangai = '';
	$jyusinya = '';
	$jyujikyu = '';
	$jyujikangaijikan = '';
	$jyujikangaikaisu = '';
	$jyusinyajikan = '';
	$jyusinyakaisu = '';
	$koutuhi = '';
	$yuukyu = '';
	$yuukyukin = '';
	$yuukyukinkaisu = '';
	$yuukyukinjikan = '';
	$patjikyu = '';
	$patjikangai = '';
	$patsinya = '';
       	//$kyuryoimg01   = '';


	if (strlen($AC) == 10){
		$kyuryo_khn_id=$AC;

		$PistrKENSAK = "kyuryo_khn_id='$kyuryo_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM4030_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
			$kyuryolv = $ref['kyuryolv'];
			$jyukihon = $ref['jyukihon'];
			$jyujikangai = $ref['jyujikangai'];
			$jyusinya = $ref['jyusinya'];
			$jyujikyu = $ref['jyujikyu'];
			$jyujikangaijikan = $ref['jyujikangaijikan'];
			$jyujikangaikaisu = $ref['jyujikangaikaisu'];
			$jyusinyajikan = $ref['jyusinyajikan'];
			$jyusinyakaisu = $ref['jyusinyakaisu'];
			$koutuhi = $ref['koutuhi'];
			$yuukyu = $ref['yuukyu'];
			$yuukyukin = $ref['yuukyukin'];
			$yuukyukinkaisu = $ref['yuukyukinkaisu'];
			$yuukyukinjikan = $ref['yuukyukinjikan'];
			$patjikyu = $ref['patjikyu'];
			$patjikangai = $ref['patjikangai'];
			$patsinya = $ref['patsinya'];
		       	//$kyuryoimg01 = $ref['kyuryoimg01'];

		}
	}




?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（給料）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（給料）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（給料） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmUser.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_user_roumukyuryolist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=KYURYO_KHN_ID value="<?PHP echo $kyuryo_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>給料名</label>
                                            <input class="form-control" placeholder="一般職A" name="kyuryolv"  value="<?PHP echo $kyuryolv ?>">
                                        </div>

					<div class="form-group">
						<label>従業員基本給料</label>
						<input class="form-control" placeholder="130000" name="jyukihon"  value="<?PHP echo $jyukihon ?>">
					</div>

					<div class="form-group">
						<label>従業員時間外手当</label>
						<input class="form-control" placeholder="1000" name="jyujikangai"  value="<?PHP echo $jyujikangai ?>">
					</div>

					<div class="form-group">
						<label>従業員深夜手当</label>
						<input class="form-control" placeholder="2000" name="jyusinya"  value="<?PHP echo $jyusinya ?>">
					</div>

					<div class="form-group">
						<label>従業員時給</label>
						<input class="form-control" placeholder="13000" name="jyujikyu"  value="<?PHP echo $jyujikyu ?>">
					</div>

<!--
					<div class="form-group">
						<label>従業員時間外手当１時間</label>
						<input class="form-control" placeholder="1000" name="jyujikangaijikan"  value="<?PHP echo $jyujikangaijikan ?>">
					</div>

					<div class="form-group">
						<label>従業員時間外手当１回</label>
						<input class="form-control" placeholder="1000" name="jyujikangaikaisu"  value="<?PHP echo $jyujikangaikaisu ?>">
					</div>

					<div class="form-group">
						<label>従業員深夜手当１時間</label>
						<input class="form-control" placeholder="1000" name="jyusinyakaisu"  value="<?PHP echo $jyusinyajikan ?>">
					</div>

					<div class="form-group">
						<label>従業員深夜手当１回</label>
						<input class="form-control" placeholder="1000" name="jyukihon"  value="<?PHP echo $jyusinyakaisu ?>">
					</div>
-->

					<div class="form-group">
						<label>交通費</label>
						<input class="form-control" placeholder="3000" name="koutuhi"  value="<?PHP echo $koutuhi ?>">
					</div>

					<div class="form-group">
						<label>有給</label>
						<input class="form-control" placeholder="13000" name="yuukyu"  value="<?PHP echo $yuukyu ?>">
					</div>

					<div class="form-group">
						<label>有給金</label>
						<input class="form-control" placeholder="15000" name="yuukyukin"  value="<?PHP echo $yuukyukin ?>">
					</div>

<!--
					<div class="form-group">
						<label>有給金１回数</label>
						<input class="form-control" placeholder="130000" name="yuukyukinkaisu"  value="<?PHP echo $yuukyukinkaisu ?>">
					</div>

					<div class="form-group">
						<label>有給金１時間</label>
						<input class="form-control" placeholder="130000" name="yuukyukinjikan"  value="<?PHP echo $yuukyukinjikan ?>">
					</div>
-->

					<div class="form-group">
						<label>パート時給</label>
						<input class="form-control" placeholder="850" name="patjikyu"  value="<?PHP echo $patjikyu ?>">
					</div>

					<div class="form-group">
						<label>パート時間外</label>
						<input class="form-control" placeholder="1000" name="patjikangai"  value="<?PHP echo $patjikangai ?>">
					</div>

					<div class="form-group">
						<label>パート深夜</label>
						<input class="form-control" placeholder="1000" name="patsinya"  value="<?PHP echo $patsinya ?>">
					</div>

<!--
					<div class="form-group">
						<label>給料画像１</label>
						<input class="form-control" placeholder="roumu_enzo_heyam01.jpg" id="kyuryoimg01" name="kyuryoimg01" value="<?PHP echo $kyuryoimg01 ?>">


							<div id="photoptogress_f_kyuryoimg01" class="photoptogress"  style="visibility:hidden;">
								<progress id="progressBar_f_kyuryoimg01" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_kyuryoimg01" >
								<input type="file" id="file_f_kyuryoimg01" name="f_kyuryoimg01" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_kyuryoimg01"></div>
				                       <input type="hidden" id="upload_f_kyuryoimg01" name="upload_f_kyuryoimg01"  value="" >

					</div>
-->

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumukyuryoregok','AINS')>登録</button>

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
