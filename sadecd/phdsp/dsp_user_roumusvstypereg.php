<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1040.php"); //HTL_SVSTYPE_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
       	$svstypename    = '';
       	$svstypesuryo   = '';
       	$svstypeimg01   = '';


	if (strlen($AC) == 10){
		$svstype_khn_id=$AC;

		$PistrKENSAK = "svstype_khn_id='$svstype_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM1040_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$svstypename = $ref['svstypename'];
		       	$svstypesuryo = $ref['svstypesuryo'];
		       	$svstypeimg01 = $ref['svstypeimg01'];

		}
	}




?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（部屋タイプ）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（部屋タイプ）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（部屋タイプ） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmUser.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_user_roumusvstypelist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=SVSTYPE_KHN_ID value="<?PHP echo $svstype_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>部屋タイプ名</label>
                                            <input class="form-control" placeholder="A TYPE" name="svstypename"  value="<?PHP echo $svstypename ?>">
                                        </div>

					<div class="form-group">
						<label>室数</label>
						<input class="form-control" placeholder="99" name="svstypesuryo"  value="<?PHP echo $svstypesuryo ?>">
					</div>

					<div class="form-group">
						<label>部屋タイプ画像１</label>
						<input class="form-control" placeholder="roumu_enzo_heyam01.jpg" id="svstypeimg01" name="svstypeimg01" value="<?PHP echo $svstypeimg01 ?>">


							<div id="photoptogress_f_svstypeimg01" class="photoptogress"  style="visibility:hidden;">
								<progress id="progressBar_f_svstypeimg01" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_svstypeimg01" >
								<input type="file" id="file_f_svstypeimg01" name="f_svstypeimg01" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_svstypeimg01"></div>
				                       <input type="hidden" id="upload_f_svstypeimg01" name="upload_f_svstypeimg01"  value="" >

					</div>

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumusvstyperegok','AINS')>登録</button>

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
