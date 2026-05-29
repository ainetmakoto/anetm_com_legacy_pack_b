<?PHP require_once "pageHeadAdmin.php";?>
<?PHP require_once "pageNavigationAdmin.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2010.php");
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLSPS2011.php");

       	$centername = '';
       	$centernamekana = '';
       	//$centerop_khn_id = $ref['centerop_khn_id'];
       	$center_khn_id = '';
       	$centerjtelno = '';
       	$centerhtelno = '';
       	$centerzip = '';
       	$centeradr1 = '';
       	$centeradr2 = '';
       	$centeradr3 = '';
       	$centeremail = '';
/*
	$centerusehelpercall = '0';
	$centerskypeaccount='';
*/
       	$centersitename = '';
       	$centersitedir  = '';
       	$centertelemail = '';



       	$centerpkgtaikin = '0';
       	$centerpkgrmt = '0';

       	$centerpkgtaikinstaymd = '';
       	$centerpkgtaikinendymd = '';
       	$centerpkgrmtstaymd    = '';
       	$centerpkgrmtendymd    = '';

	if (strlen($AC) == 10){
		$center_khn_id=$AC;

		$PistrKENSAK = "center_khn_id='$center_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_SPS2010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
		       	$centername = $ref['centername'];
		       	$centernamekana = $ref['centernamekana'];
		       	//$centerop_khn_id = $ref['centerop_khn_id'];
		       	$center_khn_id = $ref['center_khn_id'];
		       	$centerjtelno = $ref['centerjtelno'];
		       	$centerhtelno = $ref['centerhtelno'];
		       	$centerzip = $ref['centerzip'];
		       	$centeradr1 = $ref['centeradr1'];
		       	$centeradr2 = $ref['centeradr2'];
		       	$centeradr3 = $ref['centeradr3'];
		       	$centeremail = $ref['centeremail'];

			/*
			$centerusehelpercall = $ref['centerusehelpercall'];
			$usehelpercallchecked0='checked';
			$usehelpercallchecked1='';
			$usehelpercallchecked2='';

			$centerskypeaccount = $ref['centerskypeaccount'];
			*/

		       	$centersitename  = $ref['centersitename'];
		       	$centersitedir   = $ref['centersitedir'];
		       	$centertelemail  = $ref['centertelemail'];


		       	$centerpkgtaikin = $ref['centerpkgtaikin'];
		       	$centerpkgrmt = $ref['centerpkgrmt'];

		       	$centerpkgtaikinstaymd = $ref['centerpkgtaikinstaymd'];
		       	$centerpkgtaikinendymd = $ref['centerpkgtaikinendymd'];
		       	$centerpkgrmtstaymd    = $ref['centerpkgrmtstaymd'];
		       	$centerpkgrmtendymd    = $ref['centerpkgrmtendymd'];

		}
	}

	
	if ($centerpkgtaikin === "10"){
	//使用する（期限付き）
		$centerpkgtaikinChecked0='';
		$centerpkgtaikinChecked10='checked';
		$centerpkgtaikinChecked20='';
		$centerpkgtaikinChecked30='';
		$centerpkgtaikinChecked40='';
	}else if ($centerpkgtaikin === "40"){
	//使用する（無期限）
		$centerpkgtaikinChecked0='';
		$centerpkgtaikinChecked10='';
		$centerpkgtaikinChecked20='';
		$centerpkgtaikinChecked30='';
		$centerpkgtaikinChecked40='checked';
	}else if ($centerpkgtaikin === "30"){
	//停止する（期限切れ）
		$centerpkgtaikinChecked0='';
		$centerpkgtaikinChecked10='';
		$centerpkgtaikinChecked20='';
		$centerpkgtaikinChecked30='checked';
		$centerpkgtaikinChecked40='';
	}else if ($centerpkgtaikin === "20"){
	//停止する（入金待ち）
		$centerpkgtaikinChecked0='';
		$centerpkgtaikinChecked10='';
		$centerpkgtaikinChecked20='checked';
		$centerpkgtaikinChecked30='';
		$centerpkgtaikinChecked40='';
	}else{
		$centerpkgtaikinChecked0='checked';
		$centerpkgtaikinChecked10='';
		$centerpkgtaikinChecked20='';
		$centerpkgtaikinChecked30='';
		$centerpkgtaikinChecked40='';
	}





	if ($centerpkgrmt === "10"){
	//使用する（期限付き）
		$centerpkgrmtChecked0='';
		$centerpkgrmtChecked10='checked';
		$centerpkgrmtChecked20='';
		$centerpkgrmtChecked30='';
		$centerpkgrmtChecked40='';
	}else if ($centerpkgrmt === "40"){
	//使用する（無期限）
		$centerpkgrmtChecked0='';
		$centerpkgrmtChecked10='';
		$centerpkgrmtChecked20='';
		$centerpkgrmtChecked30='';
		$centerpkgrmtChecked40='checked';
	}else if ($centerpkgrmt === "30"){
	//停止する（期限切れ）
		$centerpkgrmtChecked0='';
		$centerpkgrmtChecked10='';
		$centerpkgrmtChecked20='';
		$centerpkgrmtChecked30='checked';
		$centerpkgrmtChecked40='';
	}else if ($centerpkgrmt === "20"){
	//停止する（入金待ち）
		$centerpkgrmtChecked0='';
		$centerpkgrmtChecked10='';
		$centerpkgrmtChecked20='checked';
		$centerpkgrmtChecked30='';
		$centerpkgrmtChecked40='';
	}else{
		$centerpkgrmtChecked0='checked';
		$centerpkgrmtChecked10='';
		$centerpkgrmtChecked20='';
		$centerpkgrmtChecked30='';
		$centerpkgrmtChecked40='';
	}

	


//20180202 プラン開始日付 終了日付
$defjava = "<script language=JavaScript>";

$defsymd = $year."/".$mon."/".$mday;
$defeymd = $year."/".$mon."/".$mday;

if (strlen($centerpkgtaikinstaymd) == 8){
	$defsymd = substr($centerpkgtaikinstaymd,0,4)."/".substr($centerpkgtaikinstaymd,4,2)."/".substr($centerpkgtaikinstaymd,6,2);
	$defeymd = substr($centerpkgtaikinendymd,0,4)."/".substr($centerpkgtaikinendymd,4,2)."/".substr($centerpkgtaikinendymd,6,2);
}else{
	$centerpkgtaikinstaymd = $defsymd;
	$centerpkgtaikinendymd = $defeymd;
}

$defjava .= "document.Form.centerpkgtaikinstaymd.value = '$defsymd';";
$defjava .= "document.Form.centerpkgtaikinendymd.value = '$defeymd';";



if (strlen($centerpkgrmtstaymd) == 8){
	$defsymd = substr($centerpkgrmtstaymd,0,4)."/".substr($centerpkgrmtstaymd,4,2)."/".substr($centerpkgrmtstaymd,6,2);
	$defeymd = substr($centerpkgrmtendymd,0,4)."/".substr($centerpkgrmtendymd,4,2)."/".substr($centerpkgrmtendymd,6,2);
}else{
	$centerpkgrmtstaymd = $defsymd;
	$centerpkgrmtendymd = $defeymd;
}

$defjava .= "document.Form.centerpkgrmtstaymd.value = '$defsymd';";
$defjava .= "document.Form.centerpkgrmtendymd.value = '$defeymd';";


$defjava .= "</script>";

//20180202 プラン開始日付 終了日付


?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><i class="fa fa-plus-square"></i>本部の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

            <div class="form-group">
                <label><i class="fa fa-info-circle"></i>サービス本部を登録または変更します。</label>
            </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            下記にご入力の上、「登録」ボタンを押してください。
                        </div>
                        <div class="panel-body">
                            <div class="row">

                                <form role="form" action="mmAdmin.php" method=POST name=Form>
                                    <input type="hidden" name=AC value="" >
                                    <input type="hidden" name=SC value="dsp_centerlist" >

                                    <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $center_khn_id ?>" >
                                    <input type="hidden" name=CENTEROP_KHN_ID value="<?PHP echo $centerop_khn_id ?>" >

                                        <div class="col-xs-6">

                                            <div class="form-group">
                                                <label>本部名</label>
                                                <input class="form-control" placeholder="本部" name="centername"  value="<?PHP echo $centername ?>">
                                            </div>

                                            <div class="form-group">
                                                    <label>本部名 カナ</label>
                                                    <input class="form-control" placeholder="ホンブ" name="centernamekana"  value="<?PHP echo $centernamekana ?>">
                                            </div>
                                            <div class="form-group">
                                                    <label>本部 連絡先電話</label>
                                                    <input class="form-control" placeholder="0120-000-0000" name="centerjtelno"  value="<?PHP echo $centerjtelno ?>">
                                            </div>
                                            <div class="form-group">
                                                    <label>本部 携帯連絡先電話</label>
                                                    <input class="form-control" placeholder="0120-000-0000" name="centerhtelno"  value="<?PHP echo $centerhtelno ?>">
                                            </div>
                                            <div class="form-group">
                                                    <label>本部 メールアドレス</label>
                                                    <input class="form-control" placeholder="email@exmple.net" name="centeremail"  value="<?PHP echo $centeremail ?>">
                                            </div>
                                            <div class="form-group">
                                                    <label>本部 郵便番号<i class="fa fa-search fa-lg" onClick="AjaxZip2.zip2addr('centerzip','centeradr1','centeradr2');" style="cursor:pointer;"></i></label>
                                                    <input class="form-control" placeholder="811-0000" name="centerzip"  value="<?PHP echo $centerzip ?>">
                                            </div>
                                            <div class="form-group">
                                                    <label>本部 都道府県</label>
                                                    <input class="form-control" placeholder="福岡県" name="centeradr1" value="<?PHP echo $centeradr1 ?>">
                                            </div>
                                            <div class="form-group">
                                                    <label>本部 市町村郡 村区</label>
                                                    <input class="form-control" placeholder="福岡市西区3" name="centeradr2" value="<?PHP echo $centeradr2 ?>">
                                            </div>
                                            <div class="form-group">
                                                    <label>本部 番地</label>
                                                    <input class="form-control" placeholder="4-2" name="centeradr3" value="<?PHP echo $centeradr3 ?>">
                                            </div>


                                            <div class="form-group">
                                                    <label>本部 サイト名前</label>
                                                    <input class="form-control" placeholder="葉山" name="centersitename" value="<?PHP echo $centersitename ?>">
                                            </div>
                                            <div class="form-group">
                                                    <label>本部 サイトディレクトリ</label>
                                                    <input class="form-control" placeholder="hayama" name="centersitedir" value="<?PHP echo $centersitedir ?>">
                                            </div>

<!--
                                            <div class="form-group">
                                                    <label>本部 サイトメールアドレス</label>
                                                    <input class="form-control" placeholder="telyoyaku.hotelnow@gmail.com" name="centertelemail" value="<?PHP echo $centertelemail ?>">
                                            </div>
-->


<!--
                                            <div class="form-group">
                                                    <label>本部 Skype アカウント名(コール先になります)</label>
                                                    <input class="form-control" placeholder="sapls.test1" name="Centerskypeaccount"  value="<?PHP echo $Centerskypeaccount ?>">
                                            </div>
-->


<!--
                                            <div class="form-group">
                                                <label>ヘルパーコール機能</label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="Centerusehelpercall" id="useHelperCall" value="1" <?PHP echo $useHelperCallChecked1 ?> type="radio">使用する(電話)
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="Centerusehelpercall" id="useHelperCall" value="2" <?PHP echo $useHelperCallChecked2 ?> type="radio">使用する(Skype)
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="Centerusehelpercall" id="useHelperCall" value="0" <?PHP echo $useHelperCallChecked0 ?> type="radio">使用しない
                                                </label>
                                            </div>
-->



                                            <div class="form-group">
                                                <label>パッケージ　出退勤 機能</label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgtaikin" id="centerpkgtaikin" value="10" <?PHP echo $centerpkgtaikinChecked10 ?> type="radio">使用する(期限付き)
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgtaikin" id="centerpkgtaikin" value="40" <?PHP echo $centerpkgtaikinChecked40 ?> type="radio">使用する(無期限)
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgtaikin" id="centerpkgtaikin" value="0" <?PHP echo $centerpkgtaikinChecked0 ?> type="radio">使用しない
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgtaikin" id="centerpkgtaikin" value="30" <?PHP echo $centerpkgtaikinChecked30 ?> type="radio">停止（期限切れ）
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgtaikin" id="centerpkgtaikin" value="20" <?PHP echo $centerpkgtaikinChecked20 ?> type="radio">停止（入金待ち）
                                                </label>
                                            </div>


					<br>
					<div class="form-group">

		                                <div class=row">
		                                    <div class="col-xs-12">

		                                    <p>


								<label>	パッケージ　出退勤 機能 開始日付</label>
			                                        <span class="datepicker"><input type="text" name="centerpkgtaikinstaymd" style="width:100px;" /><span class="add-on"><i class="fa fa-calendar" style="cursor:pointer;" title="カレンダー表示"></i></span></span>   

								<label>	パッケージ　出退勤 機能 終了日付</label>
			                                        <span class="datepicker"><input type="text" name="centerpkgtaikinendymd" style="width:100px;" /><span class="add-on"><i class="fa fa-calendar" style="cursor:pointer;" title="カレンダー表示"></i></span></span>   





		                                    </p>
						    </div>
	                        		</div>
		                        	<!-- /. col-xs-12 -->

					</div>


					<br>
                                                <hr>     



                                            <div class="form-group">
                                                <label>パッケージ　労務管理 機能</label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgrmt" id="centerpkgrmt" value="10" <?PHP echo $centerpkgrmtChecked10 ?> type="radio">使用する(期限付き)
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgrmt" id="centerpkgrmt" value="40" <?PHP echo $centerpkgrmtChecked40 ?> type="radio">使用する(無期限)
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgrmt" id="centerpkgrmt" value="0" <?PHP echo $centerpkgrmtChecked0 ?> type="radio">使用しない
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgrmt" id="centerpkgrmt" value="30" <?PHP echo $centerpkgrmtChecked30 ?> type="radio">停止（期限切れ）
                                                </label>
						<br>
                                                <label class="radio-inline">
                                                    <input name="centerpkgrmt" id="centerpkgrmt" value="20" <?PHP echo $centerpkgrmtChecked20 ?> type="radio">停止（入金待ち）
                                                </label>
                                            </div>


					<br>
					<div class="form-group">

		                                <div class=row">
		                                    <div class="col-xs-12">

		                                    <p>


								<label>	パッケージ　労務管理 機能 開始日付</label>
			                                        <span class="datepicker"><input type="text" name="centerpkgrmtstaymd" style="width:100px;" /><span class="add-on"><i class="fa fa-calendar" style="cursor:pointer;" title="カレンダー表示"></i></span></span>   

								<label>	パッケージ　労務管理 機能 終了日付</label>
			                                        <span class="datepicker"><input type="text" name="centerpkgrmtendymd" style="width:100px;" /><span class="add-on"><i class="fa fa-calendar" style="cursor:pointer;" title="カレンダー表示"></i></span></span>   





		                                    </p>
						    </div>
	                        		</div>
		                        	<!-- /. col-xs-12 -->

					</div>


					<br>
					<br>
					<br>
                                                <hr>     

                                            <button type="button" class="btn btn-info"  onClick=doIt('dsp_centerregok','AINS')><i class="fa fa-save fa-lg"></i>登録</button>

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

<?PHP require_once "pageFoot.php";?>
