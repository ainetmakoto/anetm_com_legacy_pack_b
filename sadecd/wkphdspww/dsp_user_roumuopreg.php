<?PHP require_once "pageHeadUserCenter.php";?>
<?PHP require_once "pageNavigationUserCenter.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_ROUMUOP_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_ROUMUOP_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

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

		}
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
                       <input type="hidden" name=SC value="dsp_user_roumuoplist" >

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


                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumuopregok','AINS')>登録</button>
                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumuopregok','ADEL')>削除</button>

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
