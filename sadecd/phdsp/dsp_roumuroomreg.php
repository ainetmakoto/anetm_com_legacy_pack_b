<?PHP require_once "pageHead.php";?>
<?PHP require_once "pageNavigation.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLRMT4030.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN

	//$roumu_khn_id = '';
       	$roomkin    = '';
       	$roomname   = '';
       	$roommemo   = '';
       	$roomdspjyun   = '0';
       	//$roomimg01   = '';


	if (strlen($AC) == 10){
		$room_khn_id=$AC;

		$PistrKENSAK = "room_khn_id='$room_khn_id'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_RMT4030_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$roomkin = $ref['roomkin'];
		       	$roomname = $ref['roomname'];
		       	$roommemo = $ref['roommemo'];
		       	$roomdspjyun = $ref['roomdspjyun'];
		       	//$roomimg01 = $ref['roomimg01'];

		}
	}




?>

<!-- Contents Start -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">部屋の登録</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

                                      <div class="form-group">
                                            <label>こちらは、部屋登録画面になります。</label>
                                            <p class="form-control-static">下記のフォームをご入力の上、「登録」ボタンを押してください。</p>
                                        </div>
 
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            部屋 登録変更画面
                        </div>
                        <div class="panel-body">
                            <div class="row">


                       <form role="form" action="mm.php" method=POST name=Form>
                       <input type="hidden" name=AC value="" >
                       <input type="hidden" name=SC value="dsp_roumuroomlist" >

                       <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" name=OFFICE_KHN_ID value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" name=ROOM_KHN_ID value="<?PHP echo $room_khn_id ?>" >

                       <input type="hidden" id="cs" name="cs" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="of" name="of" value="<?PHP echo $Office_khn_ID ?>" >
                       <input type="hidden" id="hi" name="hi" value="<?PHP echo $roumu_khn_id ?>" >
                       <input type="hidden" id="md" name="md" value="<?PHP echo $Center_khn_ID ?>" >
                       <input type="hidden" id="sd" name="sd" value="<?PHP echo $roumu_khn_id ?>" >

                                <div class="col-lg-6">


                                        <div class="form-group">
                                            <label>部屋名</label>
                                            <input class="form-control" placeholder="２０１号室" name="roomname"  value="<?PHP echo $roomname ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>部屋メモ</label>
                                            <input class="form-control" placeholder="和室" name="roommemo"  value="<?PHP echo $roommemo ?>">
                                        </div>

<!--
					<div class="form-group">
						<label>部屋金額</label>
						<input class="form-control" placeholder="500" name="roomkin"  value="<?PHP echo $roomkin ?>">
					</div>
-->

                                        <div class="form-group">
                                            <label>部屋 表示順</label>
                                            <input class="form-control" placeholder="200" name="roomdspjyun"  value="<?PHP echo $roomdspjyun ?>">
                                        </div>

                                        <button type="button" class="btn btn-info"  onClick=doIt('dsp_roumuroomregok','AINS')>登録</button>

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
