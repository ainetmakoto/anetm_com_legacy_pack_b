<?PHP require_once "pageHead.php";?>
<?PHP require_once "pageNavigation.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3015.php"); //HTL_SVSTYPE_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
       	//$mailesyohinname    = '';
       	//$mailesyohinsuryo   = '';
       	//$mailesyohinimg01   = '';

	$mailesyohin = '';
	$maileyou = '';
	$mailesyohinimg = '';
	$mailesyohincnt = '';
	$mailesyohinlastymd = '';
	$mailesyohinemail = '';


	if (strlen($AC) == 10){
		$mailesyohin_khn_id=$AC;

		$PistrKENSAK = "mailesyohin_khn_id='$mailesyohin_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM3020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
			$mailesyohin = $ref['mailesyohin'];
			$maileyou = $ref['maileyou'];
			$mailesyohinimg = $ref['mailesyohinimg'];
			$mailesyohincnt = $ref['mailesyohincnt'];
			$mailesyohinlastymd = $ref['mailesyohinlastymd'];
			$mailesyohinemail = $ref['mailesyohinemail'];

			$mailesyohinimg01=$mailesyohinimg;

		}
	}


//$Imagemainpath='uptmp/kensintmp/'.$HOSPTAL_KHN_ID.$kanja_khn_id.$kensin_khn_id.'/';
$Imagemainpath='uptmp/0000000001/'.$ROUMU_KHN_ID.'/';


?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（マイル商品）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（マイル商品）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（マイル商品） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mm.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_roumumailesyohinlist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=MAILESYOHIN_KHN_ID value="<?PHP echo $mailesyohin_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>マイル商品名</label>
                                            <input class="form-control" placeholder="商品券１０００" name="mailesyohin"  value="<?PHP echo $mailesyohin ?>">
                                        </div>

					<div class="form-group">
						<label>必要マイル数</label>
						<input class="form-control" placeholder="1000" name="maileyou"  value="<?PHP echo $maileyou ?>">
					</div>

					<div class="form-group">
						<label>オーダー用メールアドレス</label>
						<input class="form-control" placeholder="order@gmail.com" name="mailesyohinemail"  value="<?PHP echo $mailesyohinemail ?>">
					</div>

					<div class="form-group">
						<label>マイル商品画像１</label>
						<input class="form-control" placeholder="roumu_enzo_heyam01.jpg" id="mailesyohinimg01" name="mailesyohinimg01" value="<?PHP echo $mailesyohinimg01 ?>">


							<div id="photoptogress_f_mailesyohinimg01" class="photoptogress"  style="visibility:hidden;">
								<progress id="progressBar_f_mailesyohinimg01" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_mailesyohinimg01" >
								<input type="file" id="file_f_mailesyohinimg01" name="f_mailesyohinimg01" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_mailesyohinimg01">
<?php
				if (strlen($mailesyohinimg01)>0){
					$pdfimgfile       = $Imagemainpath.$mailesyohinimg01;   // 画像ファイル名
					echo "<img src='".$pdfimgfile."' name='photoimg' id='bgimg' border='1' width='100'  style='visibility:visible'>";
				}
?>
							</div>
				                       <input type="hidden" id="upload_f_mailesyohinimg01" name="upload_f_mailesyohinimg01"  value="" >

					</div>

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_roumumailesyohinregok','AINS')>登録</button>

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
