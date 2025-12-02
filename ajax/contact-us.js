
function sendData(){
    
    let lang_val  = $('#lang_val').val();
    var page_msg = (lang_val == "en") ? arr_message_en.contactus : arr_message.contactus;
    

    var div_HTMLLoad    = document.getElementById("loading");
    div_HTMLLoad.innerHTML   = drw_LoadingDIV();

    var inputs_text = $("input,text,select");
    var check_valid  = true;
    inputs_text.each(function() {
       data_k = $(this).attr("data-require");
       if(data_k == "true" && check_valid == true){
        check_valid = IsNullText( $(this).attr("id") , div_HTMLLoad , page_msg["err_"+$(this).attr("id") ] );
       }
    });

    var form_data = new FormData();
    form_data.append('token', 		    token.getToken());
    $("input,textarea,select").each(function() {
        data_k = $(this).attr("data-send");
        if( data_k == "true" ){
            console.log ( "'" + $(this).attr("id") + "'", 	    $(this).val() );
            form_data.append($(this).attr("id"), 	    $(this).val() );
        }
    });
    div_HTMLLoad.innerHTML = drw_LoadingDIV();
    $.ajax({
        url     : url.setContact(),
        type    : "POST",
        data    : form_data,
        contentType:false,
        cache:false,
        processData:false,
        success: function (data) {

            var objdata = JSON.parse(data);
            objmsg  = objdata.message;
            objdata = objdata.data;

                if (objmsg == "success") {
                    div_HTMLLoad.innerHTML = "<div class='p_agree'>"+ page_msg.success_add +"</div>";
                     
                } else if (objmsg === "ERR00000002") {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.token.ERR00000002 + "</p>";
                } else if (objmsg == 'ERR00000003') {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.token.ERR00000003 + "</p>";
                } else if (objmsg == 'ERR00000009') {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + page.errPhoneExists   + "</p>";
                } else if (objmsg == 'ERR00000006' || objmsg == 'ERR00000008') {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + page.errAccountNotActive + "</p>";
                } else if (objmsg == 'ERR00000013') {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + page.errInsertData + "</p>";
                } else if (objmsg == 'ERR00000007') {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + page.errEmailExists + "</p>";
                } else if (objmsg == 'ERR00000010') {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + page.errGmailExists + "</p>";
                   
                } else if (objmsg == 'ERR00000011') {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + page.errTwitterNotVerify + "</p>";
                   
                } else if (objmsg == 'ERR00000012') {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + page.errAppleExists + "</p>";
                    
                } else {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + sarr_message.general.err + "</p>";
                }
        },
        error: function (xhr, textStatus, errorMessage) {
           
            HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
        }
    });
}