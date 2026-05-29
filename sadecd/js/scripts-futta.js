//---- Page Futta Java Script

    // Page-Level Demo Scripts - Tables - Use for reference -->
    $(document).ready(function() {
        $('#dataTables-example').dataTable();
    });
    // Submit Dsp Selecter -->
    function doIt(stcall,act)
    {
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        document.Form.submit();
    }
    // Submit Auto Login Selecter -->
    function doItLogin(host,stcall,id,pass)
    {
        document.Forml.action = host;
        document.Forml.SC.value = stcall;
        document.Forml.username.value = id;
        document.Forml.password.value = pass;
        document.Forml.submit();
    }
    // Submit Center Dsp Selecter -->
    function doItCenter(stcall,act,cen)
    {
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        document.Form.CENTER_KHN_ID.value = cen;
        document.Form.submit();
    }
    // Submit Office Dsp Selecter -->
    function doItOffice(stcall,act,off)
    {
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        document.Form.OFFICE_KHN_ID.value = off;
        document.Form.submit();
    }
    // Submit Helper Dsp Selecter -->
    function doItHelp(stcall,act,help)
    {
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        document.Form.HELP_KHN_ID.value = help;
        document.Form.submit();
    }
    // Submit Custmer Dsp Selecter -->
    function doItCust(stcall,act,cust)
    {
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        document.Form.CUST_KHN_ID.value = cust;
        document.Form.submit();
    }
    // Submit Hotel Dsp Selecter -->
    function doItRoumu(stcall,act,help)
    {
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        document.Form.ROUMU_KHN_ID.value = help;
        document.Form.submit();
    }
    // Submit Custmer Dsp Selecter -->
    function doItUser(stcall,act,cust)
    {
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        document.Form.USER_KHN_ID.value = cust;
        document.Form.submit();
    }
    // Submit hotel Dsp Selecter -->
    function doIthtl(stcall,act,help)
    {
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        document.Form.htl.value = help;
        document.Form.submit();
    }
    // Submit Roumu Dsp Selecter -->
    function doItrom(stcall,act,help)
    {
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        document.Form.rom.value = help;
        document.Form.submit();
    }
    // Submit Dsp Target Selecter -->
    function doItTarget(stcall,act)
    {
	var tt;
        document.Form.AC.value = act;
        document.Form.SC.value = stcall;
        tt = document.Form.target;
        document.Form.target = "_blank";
        document.Form.submit();
        document.Form.target = tt;
    }



    function toHalfWidth(strVal){
      // 半角変換
      var halfVal = strVal.replace(/[！-～]/g,
        function( tmpStr ) {
          // 文字コードをシフト
          return String.fromCharCode( tmpStr.charCodeAt(0) - 0xFEE0 );
        }
      );
     
      // 文字コードシフトで対応できない文字の変換
      return halfVal.replace(/”/g, "\"")
        .replace(/’/g, "'")
        .replace(/‘/g, "`")
        .replace(/￥/g, "\\")
        .replace(/　/g, " ")
        .replace(/〜/g, "~")
        .replace(/ー/g, "-");
    
    }
    
    function toSyosuten(strVal,strTen){
    
    
       var index = strVal.indexOf(".", 0);
    
       if(strTen>0){
           if (index>-1){
               strVal=strVal+"0000000000";
               return strVal.slice(0,index+strTen+1);
           }else{
               return strVal;
           }
       }
       if(strTen==0){
           if (index>-1){
               return strVal.slice(0,index+strTen);
           }else{
               return strVal;
           }
       }
       return strVal;
    }

    function doToast(msg,title,times,errflg){
       //var toast = new Toast();
       //toast.show(msg, times);
        toastr.options = {
          "closeButton": false,
          "debug": false,
          "newestOnTop": false,
          "progressBar": false,
          "positionClass": "toast-top-right",
          "preventDuplicates": false,
          "onclick": null,
          "showDuration": "300",
          "hideDuration": "1000",
          "timeOut": "5000",
          "extendedTimeOut": "1000",
          "showEasing": "swing",
          "hideEasing": "linear",
          "showMethod": "fadeIn",
          "hideMethod": "fadeOut"
        }
        if (errflg) {
            toastr["error"](msg,title)
        }else{
            toastr["success"](msg,title)
        }
    }

