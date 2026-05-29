<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4050.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4052.php"); //HTL_SVSTYPE_KHN

	//$roumu_khn_id = '';
	$menteorder_khn_id = "";
	$roomname = "";
	$menteblockname = "";
	$menteorderkin = "";
	$menteordermemo = "";
	$menteorderimage01 = "";
	$menteordermemo01 = "";
	$menteorderimage02 = "";
	$menteordermemo02 = "";
	$menteorderimage03 = "";
	$menteordermemo03 = "";
	$menteorderimage04 = "";
	$menteordermemo04 = "";
	$menteorderimage05 = "";
	$menteordermemo05 = "";
	$menteorderimage06 = "";
	$menteordermemo06 = "";
	$menteorderimage07 = "";
	$menteordermemo07 = "";
	$menteorderimage08 = "";
	$menteordermemo08 = "";
	$menteorderimage09 = "";
	$menteordermemo09 = "";
	$menteorderimage10 = "";
	$menteordermemo10 = "";
	$menteorderlv = "";
	$menteorder_uketukeopid = "";
	$menteorder_uketukeopname = "";
	$menteorder_uketukeopymd = "";
	$menteorder_uketukeoptim = "";
	$menteorder_chkopid = "";
	$menteorder_chkopname = "";
	$menteorder_chkopymd = "";
	$menteorder_chkoptim = "";
	$menteorder_runopid = "";
	$menteorder_runopname = "";
	$menteorder_runopymd = "";
	$menteorder_runoptim = "";
	$menteorder_kanryoopid = "";
	$menteorder_kanryoopname = "";
	$menteorder_kanryoopymd = "";
	$menteorder_kanryooptim = "";
	$menteorder_canopid = "";
	$menteorder_canopname = "";
	$menteorder_canopymd = "";
	$menteorder_canoptim = "";
	//$nkyymd = "";
	//$nkytim = "";
	//$sts = "";
	//$center_khn_id = "";
	//$roumu_khn_id = "";
	//$menteblock_khn_id = "";
	//$room_khn_id = "";

	//$menteblockkin = "";
	//$menteblockname = "";

	//$roomname = "";
	//$roommemo = "";



       	//$menteorderimg01   = '';


	if (strlen($AC) == 10){
		$menteorder_khn_id=$AC;

		$PistrKENSAK = "menteorder_khn_id='$menteorder_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_RMT4010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		      // 	$menteorderkin = $ref['menteorderkin'];
		      // 	$menteorderkinmemo = $ref['menteorderkinmemo'];
		       	//$menteorderimg01 = $ref['menteorderimg01'];


			$menteorder_khn_id        = $ref['menteorder_khn_id'];
			//$trkymd                   = $ref['trkymd'];
			//$trktim                   = $ref['trktim'];
			$roomname                 = $ref['roomname'];
			$menteblockname           = $ref['menteblockname'];
			$menteorderkin            = $ref['menteorderkin'];
			$menteordermemo           = $ref['menteordermemo'];
			$menteorderimage01        = $ref['menteorderimage01'];
			$menteordermemo01         = $ref['menteordermemo01'];
			$menteorderimage02        = $ref['menteorderimage02'];
			$menteordermemo02         = $ref['menteordermemo02'];
			$menteorderimage03        = $ref['menteorderimage03'];
			$menteordermemo03         = $ref['menteordermemo03'];
			$menteorderimage04        = $ref['menteorderimage04'];
			$menteordermemo04         = $ref['menteordermemo04'];
			$menteorderimage05        = $ref['menteorderimage05'];
			$menteordermemo05         = $ref['menteordermemo05'];
			$menteorderimage06        = $ref['menteorderimage06'];
			$menteordermemo06         = $ref['menteordermemo06'];
			$menteorderimage07        = $ref['menteorderimage07'];
			$menteordermemo07         = $ref['menteordermemo07'];
			$menteorderimage08        = $ref['menteorderimage08'];
			$menteordermemo08         = $ref['menteordermemo08'];
			$menteorderimage09        = $ref['menteorderimage09'];
			$menteordermemo09         = $ref['menteordermemo09'];
			$menteorderimage10        = $ref['menteorderimage10'];
			$menteordermemo10         = $ref['menteordermemo10'];
			$menteorderlv             = $ref['menteorderlv'];
			$menteorder_uketukeopid   = $ref['menteorder_uketukeopid'];
			$menteorder_uketukeopname = $ref['menteorder_uketukeopname'];
			$menteorder_uketukeopymd  = $ref['menteorder_uketukeopymd'];
			$menteorder_uketukeoptim  = $ref['menteorder_uketukeoptim'];
			$menteorder_chkopid       = $ref['menteorder_chkopid'];
			$menteorder_chkopname     = $ref['menteorder_chkopname'];
			$menteorder_chkopymd      = $ref['menteorder_chkopymd'];
			$menteorder_chkoptim      = $ref['menteorder_chkoptim'];
			$menteorder_runopid       = $ref['menteorder_runopid'];
			$menteorder_runopname     = $ref['menteorder_runopname'];
			$menteorder_runopymd      = $ref['menteorder_runopymd'];
			$menteorder_runoptim      = $ref['menteorder_runoptim'];
			$menteorder_kanryoopid    = $ref['menteorder_kanryoopid'];
			$menteorder_kanryoopname  = $ref['menteorder_kanryoopname'];
			$menteorder_kanryoopymd   = $ref['menteorder_kanryoopymd'];
			$menteorder_kanryooptim   = $ref['menteorder_kanryooptim'];
			$menteorder_canopid       = $ref['menteorder_canopid'];
			$menteorder_canopname     = $ref['menteorder_canopname'];
			$menteorder_canopymd      = $ref['menteorder_canopymd'];
			$menteorder_canoptim      = $ref['menteorder_canoptim'];
			//$nkyymd                   = $ref['nkyymd'];
			//$nkytim                   = $ref['nkytim'];
			//$sts                      = $ref['sts'];
			//$center_khn_id            = $ref['center_khn_id'];
			//$roumu_khn_id             = $ref['roumu_khn_id'];
			//$menteblock_khn_id        = $ref['menteblock_khn_id'];
			//$room_khn_id              = $ref['room_khn_id'];

			//$menteblockkin            = $ref['menteblockkin'];
			//$menteblockname           = $ref['menteblockname'];


			//$roomname                 = $ref['roomname'];
			//$roommemo                 = $ref['roommemo'];


		}
	}




?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">部屋チェックの登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
<!--
                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（部屋チェック）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
<!--
                            部屋チェック 登録変更画面
 -->
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmUser.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_user_rmtchklist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=KOUTUHI_KHN_ID value="<?PHP echo $menteorder_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">

<!--

                                        <div class="form-group">
                                            <label>部屋チェック名</label>
                                            <input class="form-control" placeholder="１ｋｍ" name="menteorderkinmemo"  value="<?PHP echo $menteorderkinmemo ?>">
                                        </div>
					<div class="form-group">
						<label>部屋チェック金額</label>
						<input class="form-control" placeholder="500" name="menteorderkin"  value="<?PHP echo $menteorderkin ?>">
					</div>
-->

<!--
                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_rmtchklistregok','AINS')>登録</button>
-->
                                        <button type="button" class="btn btn-info" onClick=doIt('dsp_user_rmtchklist','AINS') >登録</button>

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
