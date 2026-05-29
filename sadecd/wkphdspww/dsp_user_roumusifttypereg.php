<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2020.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
	$sifttypename = '';
	$sifttypefromtim = '';
	$sifttypetotim = '';
	$sifttypefromtimglay = '';
	$sifttypetotimglay = '';
	$sifttypecolor = '';


	if (strlen($AC) == 10){
		$sifttype_khn_id=$AC;

		$PistrKENSAK = "sifttype_khn_id='$sifttype_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM2020_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
			$sifttypename = $ref['sifttypename'];
			$sifttypefromtim = $ref['sifttypefromtim'];
			$sifttypetotim = $ref['sifttypetotim'];
			$sifttypefromtimglay = $ref['sifttypefromtimglay'];
			$sifttypetotimglay = $ref['sifttypetotimglay'];
			$sifttypecolor = $ref['sifttypecolor'];

		}
	}


$defjava = "<script language=JavaScript>";
$defstim = "00".":"."00";
$defetim = "24".":"."00";


if (strlen($sifttypefromtim) == 5){
	//$defsymd = $symd;
	$defstim = $sifttypefromtim;
	//$defeymd = $eymd;
	$defetim = $sifttypetotim;
}else{
	//$symd = $defsymd;
	$sifttypefromtim = $defstim;
	//$eymd = $defeymd;
	$sifttypetotim = $defetim;
}


$defjava .= "$('#stimSelect option').filter(function(index){";
$defjava .= "	return $(this).text() === '$defstim';";
$defjava .= "}).prop('selected', true);";
$defjava .= "$('#etimSelect option').filter(function(index){";
$defjava .= "	return $(this).text() === '$defetim';";
$defjava .= "}).prop('selected', true);";

$defjava .= "</script>";

?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">勤怠（シフトタイプ）の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、「勤怠」（シフトタイプ）登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            勤怠（シフトタイプ） 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mmUser.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_user_roumusifttypelist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=SIFTTYPE_KHN_ID value="<?PHP echo $sifttype_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>シフトタイプ名</label>
                                            <input class="form-control" placeholder="シフトタイプ１" name="sifttypename"  value="<?PHP echo $sifttypename ?>">
                                        </div>

					<div class="form-group">
						<label>FROMTIM</label>

		                                    <select id="stimSelect" name="sifttypefromtim">
		                                        <option>00:00</option>
		                                        <option>01:00</option>
		                                        <option>02:00</option>
		                                        <option>03:00</option>
		                                        <option>04:00</option>
		                                        <option>05:00</option>
		                                        <option>06:00</option>
		                                        <option>07:00</option>
		                                        <option>08:00</option>
		                                        <option>09:00</option>
		                                        <option>10:00</option>
		                                        <option>11:00</option>
		                                        <option>12:00</option>
		                                        <option>13:00</option>
		                                        <option>14:00</option>
		                                        <option>15:00</option>
		                                        <option>16:00</option>
		                                        <option>17:00</option>
		                                        <option>18:00</option>
		                                        <option>19:00</option>
		                                        <option>20:00</option>
		                                        <option>21:00</option>
		                                        <option>22:00</option>
		                                        <option>23:00</option>
		                                    </select>


					</div>


					<div class="form-group">
						<label>TOTIM</label>

		                                    <select id="etimSelect" name="sifttypetotim">
		                                        <option>00:00</option>
		                                        <option>01:00</option>
		                                        <option>02:00</option>
		                                        <option>03:00</option>
		                                        <option>04:00</option>
		                                        <option>05:00</option>
		                                        <option>06:00</option>
		                                        <option>07:00</option>
		                                        <option>08:00</option>
		                                        <option>09:00</option>
		                                        <option>10:00</option>
		                                        <option>11:00</option>
		                                        <option>12:00</option>
		                                        <option>13:00</option>
		                                        <option>14:00</option>
		                                        <option>15:00</option>
		                                        <option>16:00</option>
		                                        <option>17:00</option>
		                                        <option>18:00</option>
		                                        <option>19:00</option>
		                                        <option>20:00</option>
		                                        <option>21:00</option>
		                                        <option>22:00</option>
		                                        <option>23:00</option>
		                                    </select>


					</div>


<!--

					<div class="form-group">
						<label>FROMTIMグレー</label>
						<input class="form-control" placeholder="15" name="sifttypefromtimglay"  value="<?PHP echo $sifttypefromtimglay ?>">
					</div>
					<div class="form-group">
						<label>TOTIMグレー</label>
						<input class="form-control" placeholder="15" name="sifttypetotimglay"  value="<?PHP echo $sifttypetotimglay ?>">
					</div>
					<div class="form-group">
						<label>カラー</label>
						<input class="form-control" placeholder="red" name="sifttypecolor"  value="<?PHP echo $sifttypecolor ?>">
					</div>

-->


<!--
					<div class="form-group">
						<label>シフトタイプ画像１</label>
						<input class="form-control" placeholder="roumu_enzo_heyam01.jpg" id="sifttypeimg01" name="sifttypeimg01" value="<?PHP echo $sifttypeimg01 ?>">


							<div id="photoptogress_f_sifttypeimg01" class="photoptogress"  style="visibility:hidden;">
								<progress id="progressBar_f_sifttypeimg01" class="progressBar" value="0" max="100" style="width:200px;"></progress>
							</div>
							<div id="photosel_f_sifttypeimg01" >
								<input type="file" id="file_f_sifttypeimg01" name="f_sifttypeimg01" class="upimg"  accept="image/jpeg, image/jpg, image/png;capture=camera" >
							</div>
							<div id="bg_f_sifttypeimg01"></div>
				                       <input type="hidden" id="upload_f_sifttypeimg01" name="upload_f_sifttypeimg01"  value="" >

					</div>
-->

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_user_roumusifttyperegok','AINS')>登録</button>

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
<?PHP echo $defjava;?>

<!-- futta -->

<!-- File Upload Start -->
<?PHP require_once "sub_fileuploadscript.php";?>
<!-- File Upload End -->

<?PHP require_once "pageFootUser.php";?>
