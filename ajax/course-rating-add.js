$( document ).ready(function() {
document.getElementById('divRating').addEventListener('click', function(event) {
    if (event.target.tagName.toLowerCase() != 'span') return;
  
      if (event.target.classList.contains('rated')) {
        event.target.classList.remove('rated');
      } else {
        Array.prototype.forEach.call(document.getElementsByClassName('rated'), function(el) {
          el.classList.remove('rated');
        });
        event.target.classList.add('rated');
      }
  });
});

function ADDRatingCourse(){

    let lang_val  = $('#lang_val').val();
    var page_msg = (lang_val == "en") ? arr_message_en.course_ratingadd : arr_message.course_ratingadd;

    var div_HTMLLoad         = document.getElementById("loading-comment");
    div_HTMLLoad.innerHTML   = drw_LoadingDIV();

    var inputs_text = $(".comx-form input,.comx-form text,.comx-form select");
    var check_valid  = true;
    inputs_text.each(function() {
       data_k = $(this).attr("data-require");
       if(data_k == "true" && check_valid == true){
        check_valid = IsNullText( $(this).attr("id") , div_HTMLLoad , page_msg["err_"+$(this).attr("id") ] );
       }
    });


    var numrating    = $(".rated").attr('title');
    if (typeof(numrating) == "undefined"){
      HTMLLoad.innerHTML = "<p class='err'> عفوا ، يجب ان تقوم بتقيم النجوم </p>";
      return false;
    }
    else if(numrating.length <= 0){
      HTMLLoad.innerHTML = "<p class='err'> عفوا ، يجب ان تقوم بتقيم النجوم </p>";
      return false;
    }

    var form_data = new FormData();
    form_data.append('token', 		    token.getToken());
    $("input,textarea,select").each(function() {
        data_k = $(this).attr("data-send");
        if( data_k == "true" ){
            form_data.append($(this).attr("id"), 	    $(this).val() );
        }
    });
    
    form_data.append('rating',     numrating);
    div_HTMLLoad.innerHTML = drw_LoadingDIV();
    $.ajax({
        url     : url.setCourseRating(),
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
            }
            else if(objmsg == "ERR00000004"){
                div_HTMLLoad.innerHTML = "<p class='p_err'>"+ arr_message.token.ERR00000004 + "</p>";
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
           
            HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
        }
    });
}