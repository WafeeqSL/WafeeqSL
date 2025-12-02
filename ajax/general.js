var url                 = "https://wafeeq.com/api/";
var url_image           = "https://wafeeq.com/";

//var url                 = "http://localhost/wafeeq/api/";
//var url_image           = "http://localhost/wafeeq/";
var url = {
    url                 : url ,
    setContact          : function(){ return this.url + "message-add.php"; },
    setCourse           : function(){ return this.url + "course-add.php";  },
    checkCourse         : function(){ return this.url + "course-check.php";  },
    setLessonViwed      : function(){ return this.url + "lesson-viwed-add.php";  },
    setEventViwed       : function(){ return this.url + "event-viwed-add.php";  },
    setCourseRating     : function(){ return this.url + "course-rating-add.php";  },
    setAnswerQuestion   : function(){ return this.url + "question-user-add.php";  },
    setCertification    : function(){ return this.url + "certification-user-add.php";  },
    searchCourses       : function(){ return this.url + "course-search.php";  },
    getCorsesView       : function(){ return this.url + "courses-view.php";  },
};

var token = {
    setToken : function(token){ sessionStorage.setItem("token", token); },
    getToken : function () {
        return "REEMSHWKY";
    }
}

function drw_LoadingDIV(){
    var creator = "<div style='display:block; text-align:center'>";
    creator += '<div class="loader loader--style3" title="2">';
    creator += '<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" style="fill:#ffde7d !important;"';
    creator += 'width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve">';
    creator += '<path fill="#000" d="M43.935,25.145c0-10.318-8.364-18.683-18.683-18.683c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615c8.072,0,14.615,6.543,14.615,14.615H43.935z">';
    creator += '<animateTransform attributeType="xml"';
    creator += 'attributeName="transform"';
    creator += 'type="rotate"';
    creator += 'from="0 25 25"';
    creator += 'to="360 25 25"';
    creator += 'dur="0.6s"';
    creator += 'repeatCount="indefinite"/>';
    creator += '</path>';
    creator += '</svg>';
    creator += '</div>';
    creator += '</div>';
    return creator;
}

function IsNullText(TextName, HTMLLoad, TextMsgErr) {
    var Name = document.getElementById(TextName);
    if (Name.value == "") {
        HTMLLoad.innerHTML = "<p class='p_err'>" + TextMsgErr + "</p>";
        return false;
    } else {
        HTMLLoad.innerHTML = "";
        return true;
    }
}

function IsEmail(TextName, HTMLLoad, TextMsgErr1, TextMsgErr2) {
    var re = new RegExp("^[-!#$%&\'*+\\./0-9=?A-Z^_`a-z{|}~]+@[-!#$%&\'*+\\/0-9=?A-Z^_`a-z{|}~]+\.[-!#$%&\'*+\\./0-9=?A-Z^_`a-z{|}~]+$");

    var Email = document.getElementById(TextName);
    if (Email.value == "") {
        HTMLLoad.innerHTML = "<p class='p_err'>" + TextMsgErr1 + "</p>";
        return false;
    } else if (re.test(Email.value) == false) {
        HTMLLoad.innerHTML = "<p class='p_err'>" + TextMsgErr2 + "</p>";
        return false;
    } else {
        HTMLLoad.innerHTML = "";
        return true;
    }
}

var arr_message = {
    general : {
        err : "عفوا توجد مشكله فى استرجاع البيانات",
    },
    token : {
        "ERR00000002" : "عفوا توجد مشكله فى ارسال البيانات",
        "ERR00000003" : "غير مصرح بدخول",
        "ERR00000004"       : "عفوا ٫ لا يوجد بيانات لهـذا الحساب ارجو التسجيل مره اخري",
    },
    login : {
        errAccountEmpty   : "عفوا اسم المستخدم فارغ",
        errEmailEmpty     : "البريد الالكترونى فارغ",
        errEmailInvalid   : "البريد الالكترونى غير موجود",
        errMobileEmpty    : "رقم الهاتــف فارغه",
        errPasswordEmpty  : "كلمه المرور فارغ ",
        errPasswordInvalid: "كلمه المرور غير صحيحه",
        errEmpty          : "عفوا الاميل و البريد الالكترونى فارغين",
        err               : "عفوا حصلت مشكله اثناء عمليه التسجيل ارجوا المحاوله فى وقت لاحقا",
        errInvalidAccount : "عفوا هذا الحساب غير موجود من فضلك تاكد من معلومات البريد الالكتروني المسجل بيه",
        errAppleLogin     : "عفوا هذا الحساب غير مسجل",
        errApple          : "عفوا حدث خطاء اثناءالتسجيل باستخدام الابل",
        errAccountNotActive : "عفوا هذا الحساب موجود و لكن غير مفعل",
    },
    users :{
        err_name          : "عفوا ، يجب ادخال الاسم ",
        err_mobile        : "عفوا ، يجب ادخال الهاتــف ",
        err_email         : "عفوا ، يجب ادخال البريد الالكتروني ",
        err_password      : "عفوا ، يجب ادخال كلمه المرور ",
        err_address       : "عفوا ، يجب ادخال العنوان  ",
        success_add       : "لقد تم انشاء حسابك بنجاح",
        success_edit      : "تم حفظ التعديلات بنجاح",
        success_delete    : "تم الحــذف بنجاح",
        notfound          : "( 0 ) عدد المستخدمين ",
        errPhoto          : "يجب رفع الصوره",
    },

    contactus :{
        err_name          : "عفوا ، يجب ادخال الاسم ",
        err_email         : "عفوا ، يجب ادخال البريد الالكتروني ",
        err_subject       : "عفوا ، يجب ادخال العنوان  ",
        err_message       : "عفوا ، يجب ادخال الرساله  ",
        success_add       : "تم حفظ التعديلات بنجاح",
    },

    courseadd :{
        success_add       :"لقد تم انضمامك للدوره التدريبية بنجاح",
        ERR00000005       : "عفوا ٫ حسابك الشخصي غير مكتمل ارجو تكملة ثم الرجوع مره اخري للاشتراك الدوره التدربيه",
        ERR00000004       : "عفوا ٫ لا يوجد بيانات لهـذا الحساب ارجو التسجيل مره اخري",
        ERR00000009       : "عفوا ٫ لقد قمت بالاشتراك مسبقا في هـذه الدوره التدريبية",
        ERR00000008       : "عفوا ٫ حدثت مشكله اثناء الاشتراك في هـذه الدوره التدريبية",
        lnkpay            : "جاري تحضير الرابط الدفع",
        lnkprofile        : "الحساب الشخصي",
    },

    course_ratingadd :{
        success_add                 : "لقد تم تقييمك للدوره بنجاح",
        err_user_rating_id          :"يجب عليك التسجيل لكي استطيع كتابه تعليق",
        err_course_rating_id        : "حدث مشكله في اختيار الدوره",
    },

    certification : {
        success_add                 : "أنت مؤهل الآن للحصول على شهادة الدورة",
        get_certificate             : "احصل على شهادتك",
    },
}

var arr_message_en = {
    general : {
        err : "Sorry, there is a problem retrieving data.",
    },
    token : {
        "ERR00000002" : "عفوا توجد مشكله فى ارسال البيانات",
        "ERR00000003" : "غير مصرح بدخول",
        ERR00000004       : "Sorry, there is no data for this account. Please register again.",
    },

    courseadd :{
        success_add       : "You have successfully joined the training course.",
        ERR00000005       : "Sorry, your personal account is incomplete. Please complete it and then come back again to subscribe to the training course.",
        ERR00000004       : "Sorry, there is no data for this account. Please register again.",
        ERR00000009       : "Sorry, I have already subscribed to this training course.",
        ERR00000008       : "Sorry, there was a problem while subscribing to this training course.",
        lnkpay            : "Payment link is being prepared",
        lnkprofile        : "Profile",
    },

    course_ratingadd :{
        success_add             : "You have been successfully evaluated for the course.",
        err_user_rating_id      : "You must register in order to write a comment.",
        err_course_rating_id    : "There was a problem selecting the course.",
    },

    certification : {
        success_add             : "You have been successfully certified for the course.",
        get_certificate             : "Get Your Certification",
    },

    contactus :{
        err_name    : "Sorry, you must enter a name",
        err_email   : "Sorry, you must enter an email",
        err_subject : "Sorry, you must enter an address",
        err_message : "Sorry, you must enter a message",
        success_add : "Your changes were saved successfully",
    },
}

function __short(txt , len = 200){
	var new_txt = txt;
	if(  txt.length  > len){
		var ind = txt.indexOf( " " , len);
        if(ind == "") ind = txt.length ;
		new_txt = txt .substring(0 , ind ) + " ... ";
	}
	return new_txt;
}