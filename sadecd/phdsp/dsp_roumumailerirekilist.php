<?PHP require_once "pageHead.php";?>
<?PHP require_once "pageNavigation.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3010.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM3050.php"); //HTL_SVSTYPE_KHN
//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1050.php"); //HTL_USER_KHN


	//$PistrROUMU_KHN_ID=$roumu_khn_ID;
        //
        //Offce_khn_id = Roumu_khn_id とします 
        //

        $PistrKENSAK = "sts = '10' ";
        $PistrKENSAK .= " and roumu_khn_id = '$roumu_khn_ID' ";
        SQL_CHK_ROM1010_ALLKENSAK($PiobjRDB_Database);
	if ($intRet == 0){
	//該当なし
	}else{
	//該当あり

		$ref = mysql_fetch_array($sth);

       		$roumu_khn_id = $ref['roumu_khn_id'];
		$roumuname = $ref['roumuname'];
		$roumunamekana = $ref['roumunamekana'];
		$roumujtelno = $ref['roumujtelno'];
		$roumuhtelno = $ref['roumuhtelno'];
		$roumuemail = $ref['roumuemail'];
		$roumuzip = $ref['roumuzip'];
		$roumuadr1 = $ref['roumuadr1'];
		$roumuadr2 = $ref['roumuadr2'];
		$roumuadr3 = $ref['roumuadr3'];
		$roumugrp = $ref['roumugrp'];
		$roumuarea = $ref['roumuarea'];
		$roumupict = $ref['roumupict'];
		$roumucmnt = $ref['roumucmnt'];
		$roumulat = $ref['roumulat'];
		$roumulon = $ref['roumulon'];


		$Troumuname=COV_TAGSTR($roumuname);
		$Troumunamekana=COV_TAGSTR($roumunamekana);
		$Troumujtelno=COV_TAGSTR($roumujtelno);
		$Troumuhtelno=COV_TAGSTR($roumuhtelno);

		$Adr = "〒".$roumuzip." "." ".$roumuadr1." ".$roumuadr2." ".$roumuadr3;
		$TAdr=COV_TAGSTR($Adr);

		$Adrzip = "〒".$roumuzip;
		$TAdrzip=COV_TAGSTR($Adrzip);
		$Adradr1 = $roumuadr1;
		$TAdradr1=COV_TAGSTR($Adradr1);
		$Adradr2 = $roumuadr2;
		$TAdradr2=COV_TAGSTR($Adradr2);
		$Adradr3 =$roumuadr3;
		$TAdradr3=COV_TAGSTR($Adradr3);

                $KyoRiyosu = 0;
                $KyoAkisu  = 0;
                $AsuRiyosu = 0;
                $AsuAkisu  = 0;
                $NigRiyosu = 0;
                $NigAkisu  = 0;
                $SakuJisu  = 0;



	}



	if (strlen($AC) == 10){
		$user_khn_ID=$AC;
	}








	//$roumu_khn_id = '';
       	$username    = '';
       	$usersuryo   = '';
       	$userimg01   = '';

	$loginID = '';
	$pass = '';

	$wkopnamesei = '';
	$wkopnamemei = '';
	$wkopnameseikana = '';
	$wkopnamemeikana = '';
	$wkopjtelno = '';
	$wkophtelno = '';
	$wkopemail = '';
	$wkopzip = '';
	$wkopadr1 = '';
	$wkopadr2 = '';
	$wkopadr3 = '';
	$wkopnyusyaymd = '';
	$wkoppin = '';
	$wkopkosujyogen = '';
	$wkopkosujyogentuki = '';
	$wkopkosujyogenweek = '';
	$wkopjyukihon = '';
	$wkopjyujikangai = '';
	$wkopjyusinya = '';
	$wkopjyujikyu = '';
	$wkopjyujikangaijikan = '';
	$wkopjyujikangaikaisu = '';
	$wkopjyusinyajikan = '';
	$wkopjyusinyakaisu = '';
	$wkopkoutuhi = '';
	$wkopyuukyu = '';
	$wkopyuukyukin = '';
	$wkopyuukyukinkaisu = '';
	$wkopyuukyukinjikan = '';
	$wkoppatjikyu = '';
	$wkoppatjikangai = '';
	$wkoppatsinya = '';
	$wkopmailebairitu = '';
	$wkoprollscok = '';
	$wkoprollscupd = '';
	$wkoprollkintaiupd = '';
	$wkoprolltisoupd = '';
	$wkoprollteateupd = '';
	$wkoprolljyugyoupd = '';
	$wkoprollooiriupd = '';
	$wkoprollkyuryoupd = '';
	$wkoprollmaileupd = '';
	$wkoprollscsyokai = '';
	$wkoprollmailesyokai = '';
	$updworkplaceop_khn_id = '';
	$updworkplaceop_opname = '';
	$updworkplaceop_ymd = '';
	$updworkplaceop_tim = '';

	if (strlen($user_khn_ID) == 10){

		$PistrKENSAK = "user_khn_id='$user_khn_ID'";
		$PistrKENSAK .= " and sts='10'";
		SQL_CHK_ROM3010_ALLKENSAK($PiobjRDB_Database);
		if ($intRet == 0){
		//該当なし
		}else{
		//該当あり

			$ref = mysql_fetch_array($sth);
       			//$roumu_khn_id = $ref['roumu_khn_id'];
		       	$username = $ref['username'];
		       	$usersuryo = $ref['usersuryo'];
		       	$userimg01 = $ref['userimg01'];

			$loginID             = $ref['loginid'];
			$pass                = $ref['pass'];

			$wkopnamesei = $ref['wkopnamesei'];
			$wkopnamemei = $ref['wkopnamemei'];
			$wkopnameseikana = $ref['wkopnameseikana'];
			$wkopnamemeikana = $ref['wkopnamemeikana'];
			$wkopjtelno = $ref['wkopjtelno'];
			$wkophtelno = $ref['wkophtelno'];
			$wkopemail = $ref['wkopemail'];
			$wkopzip = $ref['wkopzip'];
			$wkopadr1 = $ref['wkopadr1'];
			$wkopadr2 = $ref['wkopadr2'];
			$wkopadr3 = $ref['wkopadr3'];
			$wkopnyusyaymd = $ref['wkopnyusyaymd'];
			$wkoppin = $ref['wkoppin'];
			$wkopkosujyogen = $ref['wkopkosujyogen'];
			$wkopkosujyogentuki = $ref['wkopkosujyogentuki'];
			$wkopkosujyogenweek = $ref['wkopkosujyogenweek'];
			$wkopjyukihon = $ref['wkopjyukihon'];
			$wkopjyujikangai = $ref['wkopjyujikangai'];
			$wkopjyusinya = $ref['wkopjyusinya'];
			$wkopjyujikyu = $ref['wkopjyujikyu'];
			$wkopjyujikangaijikan = $ref['wkopjyujikangaijikan'];
			$wkopjyujikangaikaisu = $ref['wkopjyujikangaikaisu'];
			$wkopjyusinyajikan = $ref['wkopjyusinyajikan'];
			$wkopjyusinyakaisu = $ref['wkopjyusinyakaisu'];
			$wkopkoutuhi = $ref['wkopkoutuhi'];
			$wkopyuukyu = $ref['wkopyuukyu'];
			$wkopyuukyukin = $ref['wkopyuukyukin'];
			$wkopyuukyukinkaisu = $ref['wkopyuukyukinkaisu'];
			$wkopyuukyukinjikan = $ref['wkopyuukyukinjikan'];
			$wkoppatjikyu = $ref['wkoppatjikyu'];
			$wkoppatjikangai = $ref['wkoppatjikangai'];
			$wkoppatsinya = $ref['wkoppatsinya'];
			$wkopmailebairitu = $ref['wkopmailebairitu'];
			$wkoprollscok = $ref['wkoprollscok'];
			$wkoprollscupd = $ref['wkoprollscupd'];
			$wkoprollkintaiupd = $ref['wkoprollkintaiupd'];
			$wkoprolltisoupd = $ref['wkoprolltisoupd'];
			$wkoprollteateupd = $ref['wkoprollteateupd'];
			$wkoprolljyugyoupd = $ref['wkoprolljyugyoupd'];
			$wkoprollooiriupd = $ref['wkoprollooiriupd'];
			$wkoprollkyuryoupd = $ref['wkoprollkyuryoupd'];
			$wkoprollmaileupd = $ref['wkoprollmaileupd'];
			$wkoprollscsyokai = $ref['wkoprollscsyokai'];
			$wkoprollmailesyokai = $ref['wkoprollmailesyokai'];
			$updworkplaceop_khn_id = $ref['updworkplaceop_khn_id'];
			$updworkplaceop_opname = $ref['updworkplaceop_opname'];
			$updworkplaceop_ymd = $ref['updworkplaceop_ymd'];
			$updworkplaceop_tim = $ref['updworkplaceop_tim'];


			if ($wkoprollscok == "1"){
				$chk_wkoprollscok_sel = 'checked';
			}else{
				$chk_wkoprollscok_sel = '';
			}

			if ($wkoprollscupd == "1"){
				$chk_wkoprollscupd_sel = 'checked';
			}else{
				$chk_wkoprollscupd_sel = '';
			}
			if ($wkoprollkintaiupd == "1"){
				$chk_wkoprollkintaiupd_sel = 'checked';
			}else{
				$chk_wkoprollkintaiupd_sel = '';
			}
			if ($wkoprolltisoupd == "1"){
				$chk_wkoprolltisoupd_sel = 'checked';
			}else{
				$chk_wkoprolltisoupd_sel = '';
			}
			if ($wkoprollteateupd == "1"){
				$chk_wkoprollteateupd_sel = 'checked';
			}else{
				$chk_wkoprollteateupd_sel = '';
			}
			if ($wkoprolljyugyoupd == "1"){
				$chk_wkoprolljyugyoupd_sel = 'checked';
			}else{
				$chk_wkoprolljyugyoupd_sel = '';
			}
			if ($wkoprollooiriupd == "1"){
				$chk_wkoprollooiriupd_sel = 'checked';
			}else{
				$chk_wkoprollooiriupd_sel = '';
			}
			if ($wkoprollkyuryoupd == "1"){
				$chk_wkoprollkyuryoupd_sel = 'checked';
			}else{
				$chk_wkoprollkyuryoupd_sel = '';
			}
			if ($wkoprollmaileupd == "1"){
				$chk_wkoprollmaileupd_sel = 'checked';
			}else{
				$chk_wkoprollmaileupd_sel = '';
			}
			if ($wkoprollscsyokai == "1"){
				$chk_wkoprollscsyokai_sel = 'checked';
			}else{
				$chk_wkoprollscsyokai_sel = '';
			}
			if ($wkoprollmailesyokai == "1"){
				$chk_wkoprollmailesyokai_sel = 'checked';
			}else{
				$chk_wkoprollmailesyokai_sel = '';
			}



		}
	}




?>


<!-- Contents Start -->
<script>
    //-----モーダル表示
    $(document).on('click','#btn_qr',function(){

        var center_hlp_id   = $(this).attr('center_hlp_id');
        //var item_kind = $(this).attr('item_kind');

        $.ajax({
            url: 'mm.php',
            type: 'POST',
            data: {
                    //act:'open_item',
                SC: 'ajax_officehelpqr',    
                AC: center_hlp_id
            },
            dataType: 'html',
            success: function( data ) {
                if( data.length > 0){

                    $('.modal').html( data );

                    //BootstrapDialog.show({
                    $('.modal').modal({
                      show: true
                    })
                }
            }
        });
    });
</script>

<div class="modal fade"></div><!-- /.modal -->

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="page-header"><i class="fa fa-users"></i><?PHP echo $wkopnamesei." ".$wkopnamemei; ?> マイル履歴</h3>
                    <?PHP if(strlen($Syorimsg)!=0):?>
                    <div class="alert alert-warning alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?PHP echo $Syorimsg ?>
                    </div> 
                    <?PHP endif;?>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
<!--
            <div class="form-group">
            <button type="button" class="btn btn-primary" onClick=doIt('dsp_roumumailerirekireg','')><i class="fa fa-user-plus"></i>マイル履歴 新規登録</button>
            </div>
-->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        
                        <div class="panel-heading">
                            マイル履歴一覧画面
                        </div>

                        <div class="panel-body">
                            
                            <form role="form" action="mm.php" method=POST name=Form>
                            <input type="hidden" name=AC value="" >
                            <input type="hidden" name=SC value="dsp_roumumailerirekilist" >

                            <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                            <input type="hidden" name=CENTER_HLP_ID value="<?PHP echo $Center_hlp_ID ?>" >
                            <input type="hidden" name=ORDER_KHN_ID value="<?PHP echo $Order_khn_ID ?>" >
                            <input type="hidden" name=roumu_khn_id value="<?PHP echo $roumu_khn_id ?>" >
                            <input type="hidden" name=user_khn_id value="<?PHP echo $user_khn_ID ?>" >
                            </form>
                            
<?PHP require_once "phdsp/table_roumumailerirekilist.php";?>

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

<?PHP require_once "pageFoot.php";?>
