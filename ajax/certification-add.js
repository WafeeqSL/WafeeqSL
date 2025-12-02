
function saveCertification(){

    let lang_val  = $('#lang_val').val();
    var page_msg = (lang_val == "en") ? arr_message_en.certification : arr_message.certification;
    
    var div_HTMLLoad         = document.getElementById("loading-certification");
    div_HTMLLoad.innerHTML   = drw_LoadingDIV();

    var user_id = $("#user_id").val();
    if(user_id == "0"){
        location.href = lang_val + "/login";
        return false;
    }

    var form_data = new FormData();
    form_data.append('token', 		    token.getToken());
    form_data.append('user_id', 		document.getElementById("user_id").value);
    form_data.append('course_id', 		document.getElementById("course_id").value);
    div_HTMLLoad.innerHTML = drw_LoadingDIV();
    $.ajax({
        url     : url.setCertification(),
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
                    div_HTMLLoad.innerHTML = "<div class='p_agree'>"+ page_msg.success_add +"</div><a class='btn btn-out-primary btn-more' target='_blank' href='https://wafeeq.com/"+ lang_val +"/generate-pdf/"+ objdata +"' style='display: block; padding: 10px 40px; margin-top: 14px; min-width:200px;'>"+ page_msg.get_certificate +"</a>";    
                } else if (objmsg === "ERR00000002") {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.token.ERR00000002 + "</p>";
                } else if (objmsg == 'ERR00000003') {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.token.ERR00000003 + "</p>";
                } else {
                    div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
                }
        },
        error: function (xhr, textStatus, errorMessage) {
           
            HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
        }
    });
}