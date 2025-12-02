



function courseADD(){

    let lang_val  = $('#lang_val').val();

    var page_msg = (lang_val == "en") ? arr_message_en.courseadd : arr_message.courseadd;
    var user_id = $("#user_id").val();
    if(user_id == "0"){
        location.href = lang_val + "/login";
        return false;
    }

    var div_HTMLLoad         = document.getElementById("loading-pay");
    div_HTMLLoad.innerHTML   = drw_LoadingDIV();

    var inputs_text = $("input,text,select");
    var check_valid  = true;
    inputs_text.each(function() {
       data_k = $(this).attr("data-require");
       if(data_k == "true" && check_valid == true){
        check_valid = IsNullText( $(this).attr("id") , div_HTMLLoad , page_msg["err_" + $(this).attr("id") ] );
       }
    });

    var form_data = new FormData();
    form_data.append('token', 		    token.getToken());
    $("input,textarea,select").each(function() {
        data_k = $(this).attr("data-send");
        if( data_k == "true" ){
            form_data.append($(this).attr("id"), 	    $(this).val() );
        }
    });
    
    // Always send coupon data (empty if no coupon applied)
    const couponCode = document.getElementById('applied_coupon_code') ? document.getElementById('applied_coupon_code').value : '';
    const couponId = document.getElementById('applied_coupon_id') ? document.getElementById('applied_coupon_id').value : '';
    const discountAmount = document.getElementById('calculated_discount') ? document.getElementById('calculated_discount').value : '';
    const finalAmount = document.getElementById('final_price') ? document.getElementById('final_price').textContent : '';
    
    // Only send coupon data if actually has values to avoid empty string issues
    if(couponCode && couponCode.trim() !== '' && couponId && couponId.trim() !== '' && parseInt(couponId) > 0) {
        form_data.append('coupon_code', couponCode);
        form_data.append('coupon_id', couponId);
        form_data.append('discount_amount', discountAmount || '0');
        form_data.append('final_amount', finalAmount || '');
    }
    // Do not send coupon fields at all if no coupon is applied - let PHP handle defaults
    div_HTMLLoad.innerHTML = drw_LoadingDIV();
    
    $.ajax({
        url     : url.setCourse(),
        type    : "POST",
        data    : form_data,
        contentType:false,
        cache:false,
        processData:false,
        success: function (data) {
console.log(data);
            var objdata = JSON.parse(data);
            objmsg  = objdata.message;
            objdata = objdata.data;

            if (objmsg == "success") {
                div_HTMLLoad.innerHTML = "<div class='p_agree'>"+ page_msg.success_add + "<p> " + page_msg.lnkpay + " </p>" + "<div>" + drw_LoadingDIV() + "</div></div>";
                setTimeout(function(){
                   location.href = $("#web_url").val() + lang_val + "/pay-sadad/"+ $("#course_id").val();
                }, 1000);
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
                div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
            }
        },
        error: function (xhr, textStatus, errorMessage) {
            div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
        }
    });
}
