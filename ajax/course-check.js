



function courseCheck(){
    console.log("start");

    let lang_val  = $('#lang_val').val();
    var user_id = parseInt($("#user_id").val(), 10);
    var course_id = parseInt($("#course_id").val(), 10);
    if (isNaN(user_id) || user_id <= 0 || isNaN(course_id) || course_id <= 0) {
        return false;
    }
    console.log(typeof token); // Should be 'object'
    console.log(typeof token.getToken); // Should be 'function'
    console.log("Token value:", token.getToken());    
    var postData = {
        newtoken: token.getToken(),
        user_id: user_id,
        course_id: course_id
    };
    console.log(postData.newtoken);
    console.log("before ajax");
    $.ajax({
        url     : url.checkCourse(),
        type    : "POST",
        data    : postData,
        //contentType:false,
        cache:false,
        //processData:false,
        success: function (data) {
            var objdata = JSON.parse(data);
            objmsg  = objdata.message;
            objlog  = objdata.log;
            console.log(objlog);
            console.log(objmsg);
            if (objmsg == "success") {
                console.log("success");
                location.reload();
            } else {
                openPay();
            }
        },
        error: function (xhr, textStatus, errorMessage) {
            div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
        }
    });
}
