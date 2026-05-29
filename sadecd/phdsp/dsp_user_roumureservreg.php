<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_RESERV_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_RESERV_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
       	$reservorder    = '';
       	$reservcmnt   = '';
       	$user_khn_id   = '';
       	$svstime_khn_id   = '';
       	$svstype_khn_id   = '';
       	$roumu_khn_id   = '';
       	$reservlat   = '';
       	$reservlon   = '';
       	$reservacc   = '';
       	$strymd   = '';
       	$strtim   = '';
       	$endymd   = '';
       	$endtim   = '';


	if (strlen($AC) == 10){
		$reserv_khn_id=$AC;

		$PistrKENSAK = "reserv_khn_id='$reserv_khn_id'";
		//$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$reservorder = $ref['reservorder'];
		       	$reservcmnt = $ref['reservcmnt'];
		       	$user_khn_id = $ref['user_khn_id'];
		       	$svstime_khn_id = $ref['svstime_khn_id'];
		       	$svstype_khn_id = $ref['svstype_khn_id'];
		       	$roumu_khn_id = $ref['roumu_khn_id'];
		       	$reservlat = $ref['reservlat'];
		       	$reservlon = $ref['reservlon'];
		       	$reservacc = $ref['reservacc'];
		       	$strymd = $ref['strymd'];
		       	$strtim = $ref['strtim'];
		       	$endymd = $ref['endymd'];
		       	$endtim = $ref['endtim'];

		}
	}




?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（勤怠予約）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（勤怠予約）登録画面になります。</label>
<!--
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
-->
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（勤怠予約） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmUser.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_user_roumureservlist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=RESERV_KHN_ID value="<?PHP echo $reserv_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>勤怠予約名</label>
                                            <input class="form-control" placeholder="" name="reservorder"  value="<?PHP echo $reservorder ?>">
                                        </div>

					<div class="form-group">
						<label>	メッセージ</label>
						<input class="form-control" placeholder="" name="reservcmnt"  value="<?PHP echo $reservcmnt ?>">
					</div>

					<div class="form-group">
						<label>	チェックイン　日付</label>
						<input class="form-control" placeholder="0" name="strymd"  value="<?PHP echo $strymd ?>">
					</div>

					<div class="form-group">
						<label>	チェックイン　時刻</label>
						<input class="form-control" placeholder="30" name="strtim"  value="<?PHP echo $strtim ?>">
					</div>

					<div class="form-group">
						<label>	チェックアウト　日付</label>
						<input class="form-control" placeholder="0" name="endymd"  value="<?PHP echo $endymd ?>">
					</div>

					<div class="form-group">
						<label>	チェックアウト　時刻</label>
						<input class="form-control" placeholder="30" name="endtim"  value="<?PHP echo $endtim ?>">
					</div>
<!--
                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumureservregok','AINS')>変更</button>
-->
                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumureservregok','AOK')>予約</button>
                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumureservregok','ADEL')>キャンセル</button>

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

<?PHP require_once "pageFootUser.php";?>
