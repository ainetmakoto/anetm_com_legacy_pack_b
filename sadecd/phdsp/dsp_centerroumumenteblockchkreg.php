<?PHP require_once "pageHeadCenter.php";?>
<?PHP require_once "pageNavigationCenter.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4020.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4025.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN



	$PistrKENSAK = "menteblock_khn_id='$menteblock_khn_ID'";
	$PistrKENSAK .= " and sts='10'";
	SQL_CHK_RMT4020_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	//該当なし
	}else{
	//該当あり

		$ref = mysql_fetch_array($sth);
		//$roumu_khn_id = $ref['roumu_khn_id'];
	       	$menteblockkin = $ref['menteblockkin'];
	       	$menteblockname = $ref['menteblockname'];
	       	$menteblockdspjyun = $ref['menteblockdspjyun'];
	       	//$menteblockchkimg01 = $ref['menteblockchkimg01'];

	}

	//$roumu_khn_id = '';
       	$menteblockchkkin    = '';
       	$menteblockchkname   = '';
       	$menteblockchkdspjyun   = '0';
       	//$menteblockchkimg01   = '';


	if (strlen($AC) == 10){
		$menteblockchk_khn_id=$AC;

		$PistrKENSAK = "menteblockchk_khn_id='$menteblockchk_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_RMT4025_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$menteblockchkkin = $ref['menteblockchkkin'];
		       	$menteblockchkname = $ref['menteblockchkname'];
		       	$menteblockchkdspjyun = $ref['menteblockchkdspjyun'];
		       	//$menteblockchkimg01 = $ref['menteblockchkimg01'];

		}
	}




?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><?php echo $menteblockname; ?>チェックの項目の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、<?php echo $menteblockname; ?>チェックの項目登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <?php echo $menteblockname; ?>チェックの項目 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mm.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_centerroumumenteblockchklist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=MENTEBLOCK_KHN_ID value="<?PHP echo $menteblock_khn_ID ?>" >
                       <input type="hidden" name=MENTEBLOCKCHK_KHN_ID value="<?PHP echo $menteblockchk_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label><?php echo $menteblockname; ?>チェック名</label>
                                            <input class="form-control" placeholder="ベッドヘッド" name="menteblockchkname"  value="<?PHP echo $menteblockchkname ?>">
                                        </div>
<!--
					<div class="form-group">
						<label>ルームチェック金額</label>
						<input class="form-control" placeholder="500" name="menteblockchkkin"  value="<?PHP echo $menteblockchkkin ?>">
					</div>
-->
					<div class="form-group">
						<label>チェック表示順</label>
						<input class="form-control" placeholder="100" name="menteblockchkdspjyun"  value="<?PHP echo $menteblockchkdspjyun ?>">
						※半角数字 0-999999
					</div>

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_centerroumumenteblockchkregok','AINS')>登録</button>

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
