



function lessonADD(){

    let lang_val  = $('#lang_val').val();

    var page_msg = (lang_val == "en") ? arr_message_en.courseadd : arr_message.courseadd;

    var user_id = $("#user_id").val();
    if(user_id == "0"){
        location.href = lang_val + "/login";
        return false;
    }

    var lesson_id = $("#lesson_id").val();
    if(lesson_id == "0"){
        div_HTMLLoad.innerHTML = "<p>عفوا رقم الدرس غير صحيح</p>";
        return false;
    }

    var form_data = new FormData();
    form_data.append('token', 		    token.getToken());
    form_data.append("lang", 	       lang_val);
    form_data.append("user_id", 	   user_id);
    form_data.append("lesson_id", 	   lesson_id);

    var div_HTMLLoad         = document.getElementById("loading-lesson-viwed");
    div_HTMLLoad.innerHTML   = drw_LoadingDIV();
    $.ajax({
        url     : url.setLessonViwed(),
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
                div_HTMLLoad.innerHTML = "";

                document.getElementById("video-viwed-" + lesson_id).innerHTML   = '<div class="viwed">';
                document.getElementById("video-viwed-" + lesson_id).innerHTML  += '<img src="img/check-viwed.svg" />';
                document.getElementById("video-viwed-" + lesson_id).innerHTML  += '<span class="en">Viwed</span><span class="ar">تمت المشاهدة</span>';
                document.getElementById("video-viwed-" + lesson_id).innerHTML  += '</div>';

            }else if(objmsg == "ERR00000005"){
                div_HTMLLoad.innerHTML = "<p class='p_err'>"+ page_msg.ERR00000005 + "</p>" + "<p> <a class='btn btn-out-thrid' href='" + lang_val + "/profile-personal'>" + page_msg.lnkprofile + "</a> </p>";
            }
            else if(objmsg == "ERR00000004"){
                div_HTMLLoad.innerHTML = "<p class='p_err'>"+ page_msg.ERR00000004 + "</p>";
            }
            else if (objmsg === "ERR00000009") {
                div_HTMLLoad.innerHTML = "<p class='p_err'>"+ page_msg.ERR00000009 + "</p>";
            } 
            else if (objmsg === "ERR00000008") {
                div_HTMLLoad.innerHTML = "<p class='p_err'>"+ page_msg.ERR00000008 + "</p>";
            }
            else if (objmsg === "ERR00000002") {
                div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.token.ERR00000002 + "</p>";
            } else if (objmsg == 'ERR00000003') {
                div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.token.ERR00000003 + "</p>";
            } else {
                div_HTMLLoad.innerHTML = "<p class='p_err'>" + sarr_message.general.err + "</p>";
            }
        },
        error: function (xhr, textStatus, errorMessage) {
            div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
        }
    });
}
