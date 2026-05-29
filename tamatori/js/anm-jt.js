var kingaku=0;
var chkval_q01 = 0;
var chkval_q02 = 0;
var chkval_q03 = 0;
var chkval_q04 = 0;
var chkval_q05 = 0;
var chkval_q06 = 0;
var chkval_q0701 = 0;
var chkval_q0702 = 0;
var chkval_q0703 = 0;
var chkval_q0704 = 0;
var chkval_q0705 = 0;
var chkval_q0706 = 0;
var chkval_q0707 = 0;
var chkval_q0708 = 0;
var chkval_q0709 = 0;
var chkval_q0710 = 0;
var chkval_q0711 = 0;
var chkval_q0712 = 0;
var chkval_q0713 = 0;
var chkval_q0714 = 0;
var chkval_q0715 = 0;
var chkval_q0716 = 0;
var chkval_q0717 = 0;
var chkval_q0718 = 0;
var chkval_q0719 = 0;
var chkval_q0720 = 0;
var chkval_q0721 = 0;
var chkval_q0722 = 0;
var chkval_q0723 = 0;
var chkval_q0724 = 0;
var chkval_q0725 = 0;

function keisan(){

	kingaku=0;

	chkval_q01 = $('#anm-form2 [name=q01]:checked').val();
	chkval_q02 = $('#anm-form2 [name=q02]:checked').val();
	chkval_q03 = $('#anm-form2 [name=q03]:checked').val();
	chkval_q04 = $('#anm-form2 [name=q04]:checked').val();
	chkval_q05 = $('#anm-form2 [name=q05]:checked').val();
	chkval_q06 = $('#anm-form2 [name=q06]:checked').val();
	chkval_q0701 = $('#anm-form2 [name=q0701]:checked').val();
	chkval_q0702 = $('#anm-form2 [name=q0702]:checked').val();
	chkval_q0703 = $('#anm-form2 [name=q0703]:checked').val();
	chkval_q0704 = $('#anm-form2 [name=q0704]:checked').val();
	chkval_q0705 = $('#anm-form2 [name=q0705]:checked').val();
	chkval_q0706 = $('#anm-form2 [name=q0706]:checked').val();
	chkval_q0707 = $('#anm-form2 [name=q0707]:checked').val();
	chkval_q0708 = $('#anm-form2 [name=q0708]:checked').val();
	chkval_q0709 = $('#anm-form2 [name=q0709]:checked').val();
	chkval_q0710 = $('#anm-form2 [name=q0710]:checked').val();
	chkval_q0711 = $('#anm-form2 [name=q0711]:checked').val();
	chkval_q0712 = $('#anm-form2 [name=q0712]:checked').val();
	chkval_q0713 = $('#anm-form2 [name=q0713]:checked').val();
	chkval_q0714 = $('#anm-form2 [name=q0714]:checked').val();
	chkval_q0715 = $('#anm-form2 [name=q0715]:checked').val();
	chkval_q0716 = $('#anm-form2 [name=q0716]:checked').val();
	chkval_q0717 = $('#anm-form2 [name=q0717]:checked').val();
	chkval_q0718 = $('#anm-form2 [name=q0718]:checked').val();
	chkval_q0719 = $('#anm-form2 [name=q0719]:checked').val();
	chkval_q0720 = $('#anm-form2 [name=q0720]:checked').val();
	chkval_q0721 = $('#anm-form2 [name=q0721]:checked').val();
	chkval_q0722 = $('#anm-form2 [name=q0722]:checked').val();
	chkval_q0723 = $('#anm-form2 [name=q0723]:checked').val();
	chkval_q0724 = $('#anm-form2 [name=q0724]:checked').val();
	chkval_q0725 = $('#anm-form2 [name=q0725]:checked').val();

	if (chkval_q01 == "0"){
		kingaku=kingaku+0;
	}else if (chkval_q01 == "1"){
		kingaku=kingaku+25;
	}else if (chkval_q01 == "2"){
		kingaku=kingaku+25;
	}else if (chkval_q01 == "3"){
		kingaku=kingaku+30;
	}



	if (chkval_q02 == "0"){
		kingaku=kingaku+0;
	}else if (chkval_q02 == "1"){
		kingaku=kingaku+25;
	}else if (chkval_q02 == "2"){
		kingaku=kingaku+25;
	}else if (chkval_q02 == "3"){
		kingaku=kingaku+30;
	}

	if (chkval_q03 == "0"){
		kingaku=kingaku+0;
	}else if (chkval_q03 == "1"){
		kingaku=kingaku+0;
	}else if (chkval_q03 == "2"){
		kingaku=kingaku+30;
	}

	if (chkval_q04 == "0"){
		kingaku=kingaku+0;
	}else if (chkval_q04 == "1"){
		kingaku=kingaku+25;
	}

	if (chkval_q05 == "0"){
		kingaku=kingaku+0;
	}else if (chkval_q05 == "1"){
		kingaku=kingaku+20;
	}

	if (chkval_q06 == "0"){
		kingaku=kingaku+0;
	}else if (chkval_q06 == "1"){
		kingaku=kingaku+5;
	}else if (chkval_q06 == "2"){
		kingaku=kingaku+5;
	}

	if (chkval_q0701 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0702 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0703 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0704 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0705 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0706 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0707 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0708 == "on"){
		kingaku=kingaku+10;
	}
	if (chkval_q0709 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0710 == "on"){
		kingaku=kingaku+10;
	}
	if (chkval_q0711 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0712 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0713 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0714 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0715 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0716 == "on"){
		kingaku=kingaku+10;
	}
	if (chkval_q0717 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0718 == "on"){
		kingaku=kingaku+20;
	}
	if (chkval_q0719 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0720 == "on"){
		kingaku=kingaku+40;
	}
	if (chkval_q0721 == "on"){
		kingaku=kingaku+80;
	}
	if (chkval_q0722 == "on"){
		kingaku=kingaku+5;
	}
	if (chkval_q0723 == "on"){
		kingaku=kingaku+15;
	}
	if (chkval_q0724 == "on"){
		kingaku=kingaku+10;
	}
	if (chkval_q0725 == "on"){
		kingaku=kingaku+10;
	}


	$("#mt01").val(kingaku);
	$("#mt02").val(kingaku);

//alert(kingaku);

}





