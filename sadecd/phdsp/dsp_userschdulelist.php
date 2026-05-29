<?PHP
// require_once "pageHeadUserSc.php";
?>
<?PHP require_once "pageHeadUser.php";?>
<?PHP require_once "pageNavigationUser.php";?>

<?PHP
//指定されたIDを検索して情報を表示する

require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1010.php"); //HTL_ROUMU_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1020.php"); //HTL_RESERV_KHN

//require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM1030.php"); //HTL_SVSTIME_KHN
require_once(LB_SQLPATH."/$PC_strRDB_Database/phsql/SQLROM2010.php"); //HTL_SVSTYPE_KHN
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
		$roumu_khn_ID=$AC;
	}


?>


<!-- Contents Start -->
<script>
    //-----モーダル表示
    $(document).on('click','#btn_qr',function(){

        var center_hlp_id   = $(this).attr('center_hlp_id');
        //var item_kind = $(this).attr('item_kind');

        $.ajax({
            url: 'mmUser.php',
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
                    <h3 class="page-header"><i class="fa fa-users"></i>全体スケジュール</h3>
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
            <button type="button" class="btn btn-primary" onClick=doIt('dsp_user_roumuschdulereg','')><i class="fa fa-user-plus"></i>スケジュール 新規登録</button>
            </div>
-->

<!--
            <div class="form-group">
            <button type="button" class="btn btn-primary" onClick=doIt('dsp_user_roumuschdulelistregok','')><i class="fa fa-user-plus"></i>確定して登録</button>
            </div>
-->

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        
                        <div class="panel-heading">
                            次回出勤スケジュール
                        </div>

                        <div class="panel-body">
                            
                            <form role="form" action="mmUser.php" method=POST name=Form>
                            <input type="hidden" name=AC value="" >
                            <input type="hidden" name=SC value="dsp_user_roumuschdulelist" >

                            <input type="hidden" name=CENTER_KHN_ID value="<?PHP echo $Center_khn_ID ?>" >
                            <input type="hidden" name=CENTER_HLP_ID value="<?PHP echo $Center_hlp_ID ?>" >
                            <input type="hidden" name=ORDER_KHN_ID value="<?PHP echo $Order_khn_ID ?>" >
                            <input type="hidden" name=ROUMU_KHN_ID value="<?PHP echo $roumu_khn_id ?>" >
                            
<?PHP 
//require_once "phdsp/table_user_roumuschdulelist.php";
//require_once "phdsp/table_user_roumuschdulegread.php";
require_once "phdsp/table_userschdulespred.php";

?>


                            </form>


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
