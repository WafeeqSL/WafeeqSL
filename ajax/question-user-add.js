
function answerADD(course_id , question_id , user_id , choose_id){
    //var page_msg             = arr_message.courseadd;
    //var div_HTMLLoad         = document.getElementById("loading-msg");
    //div_HTMLLoad.innerHTML   = drw_LoadingDIV();
    var form_data = new FormData();
    form_data.append('token', 		    token.getToken());
    form_data.append('user_id', 		user_id);
    form_data.append('course_id', 		course_id);
    form_data.append('question_id', 	question_id);
    form_data.append('choose_id', 	    choose_id);
    
    //div_HTMLLoad.innerHTML = drw_LoadingDIV();
    $.ajax({
        url     : url.setAnswerQuestion(),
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
                    //div_HTMLLoad.innerHTML = "<div class='p_agree'>"+ page_msg.success_add +"</div>";
                } else if (objmsg === "ERR00000002") {
                    //div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.token.ERR00000002 + "</p>";
                } else if (objmsg == 'ERR00000003') {
                    //div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.token.ERR00000003 + "</p>";
                } else {
                    //div_HTMLLoad.innerHTML = "<p class='p_err'>" + sarr_message.general.err + "</p>";
                }
        },
        error: function (xhr, textStatus, errorMessage) {
           
            //HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
        }
    });
}