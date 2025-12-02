var apj_url             = "https://wafeeq.com/dashboard/api/";
var url_image           = "https://wafeeq.com/";
var lang_name           = "pos";
var net_name            = "pos_net";
//localhost
//var apj_url          		 = "http://localhost/wafeeq/dashboard/api/";
//var url_image    	       = "http://localhost/wafeeq/";

var apj_url = {
  apj_url             : apj_url ,
  setLessonADD        : function(){ return this.apj_url + "ajax-lesson-add.php"; },
  deleteLesson        : function(){ return this.apj_url + "ajax-lesson-delete.php"; },
  getLessonCourseID   : function(){ return this.apj_url + "ajax-lesson-view-courseid.php"; },

  
  setQuestionADD      : function(){ return this.apj_url   + "ajax-question-add.php"; },
  getQuestionCourseID : function(){ return this.apj_url   + "ajax-question-view-courseid.php"; },
  deleteQuestion      : function(){ return this.apj_url   + "ajax-question-delete.php"; },

  setStudentADD       : function(){ return this.apj_url + "ajax-student-add.php"; },
  getStudentCourseID  : function(){ return this.apj_url + "ajax-student-view-courseid.php"; },
  deleteStudent       : function(){ return this.apj_url + "ajax-student-delete.php"; },

  setZoomADD          : function(){ return this.apj_url + "ajax-zoom-add.php"; },
  getZoomCourseID     : function(){ return this.apj_url + "ajax-zoom-view-courseid.php"; },
  deleteZoom          : function(){ return this.apj_url + "ajax-zoom-delete.php"; },

};

function OpenUploadimage(){
  document.getElementById("image").click();
}

function openUpload(file_input){
  document.getElementById(file_input).click();
}

function OpenUploadimageEn(){
  document.getElementById("images_en").click();
}

function OpenUploadimageApp(){
  document.getElementById("image-app").click();
}

function OpenUploadVideo(id_html){
  document.getElementById(id_html).click();
}

var loadVideo = function(event) {
  $("#video_container").css("display" , "block");
  var $source = $('#video_here');
  $source[0].src = URL.createObjectURL(event.target.files[0]);
  $source.parent()[0].load();  
};

function OpenUploadvideo(){
  document.getElementById("video").click();
}

function OnDelete(id_del){
  $("#id_delete").val(id_del);
}

var loadImage = function(event) {
	var image = document.getElementById('output-image');
    image.innerHTML = '';
    for(var i=0;i< event.target.files.length;i++){
        image.innerHTML += "<img class='img-output' src='"+ URL.createObjectURL(event.target.files[i])  +"' />";
    }
};

var loadImage_output = function(event) {
	var image = document.getElementById('output-image-ar');
    image.innerHTML = '';
    for(var i=0;i< event.target.files.length;i++){
        image.innerHTML += "<img class='img-output' src='"+ URL.createObjectURL(event.target.files[i])  +"' />";
    }
};

var loadImageApp = function(event) {
	var image = document.getElementById('output-image-app');
    image.innerHTML = '';
    for(var i=0;i< event.target.files.length;i++){
        image.innerHTML += "<img class='img-output' src='"+ URL.createObjectURL(event.target.files[i])  +"' />";
    }
};


var loadImage_en = function(event) {
	var image = document.getElementById('output-image-en');
    image.innerHTML = '';
    for(var i=0;i< event.target.files.length;i++){
        image.innerHTML += "<img class='img-output' src='"+ URL.createObjectURL(event.target.files[i])  +"' />";
    }
};

var lang = {
  getLang: function () {
      var lang = localStorage.getItem(lang_name); if (lang == null) return "ar";
      else return lang; 
  },
  setLang: function (lg) {
      localStorage.setItem(lang_name, lg);
  }   
};


function getDate(date){
    var d = new Date(date);
    return (  d.getDate() + "/" + ( d.getMonth() + 1 )  + "/" + d.getFullYear() );
}

function getUserId(){
    var user_data = localStorage.getItem(user_data_key);
    var ObjUser = JSON.parse(user_data);
    return ObjUser.id;
}

function getUserName(){
    var user_data = localStorage.getItem(user_data_key);
    var ObjUser   = JSON.parse(user_data);
    return ObjUser.name;
}

function getUserObjectName(key){
  var user_data = localStorage.getItem(user_data_key);
  if(user_data == null) { location.href = "login.html"; return false;}
  var ObjUser   = JSON.parse(user_data);
  return ObjUser[key];
}

function getUrlVars() {
    var vars = {};
    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi,
    function (m, key, value) {
        vars[key] = value;
    });
    return vars;
}

function myFunction() {
    // Get the snackbar DIV
    var x = document.getElementById("snackbar");

    x.className = "show";

    // After 3 seconds, remove the show class from DIV
    setTimeout(function () { x.className = x.className.replace("show", ""); }, 3000);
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

function IsURL(ulr_val){
  var exp = /(\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/ig;
  return exp.test(ulr_val);  
}

function IsSelectZero(TextName, HTMLLoad, TextMsgErr ,default_val = 0) {
    var Select = document.getElementById(TextName);
    var value  = Select.options[Select.selectedIndex].value;
    if (value == "0") {
        HTMLLoad.innerHTML = "<p class='p_err'>"+ TextMsgErr +"</p>";
        return false;
    }else{
      return true;
    }
}

function IsName(TextName , HTMLLoad , ErrEmptry , ErrNumber , ErrLength){
  var re_num = new RegExp(/\d/);
  var Name = document.getElementById(TextName);
  if (Name.value == "") {
      HTMLLoad.innerHTML = "<p class='p_err'>" + ErrEmptry + "</p>";
      return false;
  } else if (re_num.test(Name.value) == true) {
    HTMLLoad.innerHTML = "<p class='p_err'>" + ErrNumber + "</p>";
    return false;
  } else if(Name.value.length <= 3) {
    HTMLLoad.innerHTML = "<p class='p_err'>" + ErrLength + "</p>";
    return false;
  } else {
      HTMLLoad.innerHTML = "";
      return true;
  }
}

function Logout() {
  localStorage.removeItem(user_data_key);
  sessionStorage.removeItem(user_data_key);
  location.href = "login.html";
}
function SaveUserData(objdata){
  if (typeof objdata.id != 'undefined') {
      localStorage.setItem("user_email",    JSON.stringify(objdata.email));
      localStorage.setItem("user_mobile",   JSON.stringify(objdata.mobile));
      localStorage.setItem("user_password", JSON.stringify(objdata.password));
      localStorage.setItem("user_isverify", objdata.isverify);
      localStorage.setItem(user_data_key,   JSON.stringify(objdata));
  }
}

function LoadSearch(){
  obj_search = JSON.parse( sessionStorage.getItem("data_search") );
  if(obj_search == null ){
    var search  = {
      user_id           :  null,
      city_id           :  null,
      city_name         :  null,
      category_id       :  null,
      category_name     :  null,
      category_icon     :  null,
      area_id           :  null,
      area_name         :  null,
    };
    sessionStorage.setItem("data_search" , JSON.stringify(search) );
    return search;
  }else{
    return obj_search;
  }
 
}

function LoadUserData(){
  obj_user = JSON.parse( localStorage.getItem("data_user") );
  if(obj_user == null ){
    var itembasket  = {
      country_id       :  null,
      country_name     :  null,
      city_id          :  null,
      city_name        :  null,
      area_id          :  null,
      area_name        :  null,
      crane_name        :  null,
      crane_whatsapp    :  null,
      crane_mobile      :  null,
      user_mobile       :  null,
      category_id       :  null,
      category_name     :  null,
      service_24        :  "0",
      username          :  null,
      email             :  null,
      password          :  null,
      price             : "0",
      imgwinch          : [],
    };
    localStorage.setItem("data_user" , JSON.stringify(itembasket) );
    return itembasket;
  }else{
    return obj_user;
  }
}


function goBack() {
    window.history.back();
}

function SearchByWord(e) {
     if (e.keyCode === 13) {
         e.preventDefault(); // Ensure it is only this code that rusn
         var Word = document.getElementById("keywords");
         sessionStorage.setItem('Search_Word', JSON.stringify(Word.value));
         location.href = "search.html?word=" + Word.value;
     }
}

function getObjectName(id_value , ObjectName){
  var obj = localStorage.getItem(ObjectName);   // "data_cities"
  if(obj != null){
    var arr =   JSON.parse( obj );
    for(var i=0;i<arr.length; i++){
      if(arr[i].id == id_value) 
        
          if(lang.getLang() == "en")
            return arr[i].name_en;
          else
            return arr[i].name_ar;
        
    }
  }else{
      if(ObjectName == "data_cities" )
        getList( url.getBasicView() , ObjectName , id_value);
      else if(ObjectName == "data_parties" )
        getList( url.getBasicView() , ObjectName , id_value);
      else if(ObjectName == "data_places" )
        getList( url.getBasicView() , ObjectName , id_value);
      else if(ObjectName == "data_modules" )
        getList( url.getBasicView() , ObjectName , id_value);
      else if(ObjectName == "data_types" )
        getList( url.getBasicView() , ObjectName , id_value);
  }

  return "";
}

var token = {
    setToken : function(token){ sessionStorage.setItem("token", token); },
    getToken: function () {
        return "REEMSHWKY";
    }
}

function fun_LoadingDIV(){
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


var arr_message = {
    general :{
      errloadingindex : "انت غير متصل بشبكة الإنترنت ٫ ارجوا الاتصال بالانترنت و الدخول مره اخري",
      errloading      : "نرجوا المحاوله فى وقت لاحقا",
      err             : "عفوا ، انت غير متصل بشبكة الإنترنت",
      errloadalwinch  : "انت غير متصل بالانترنت يمكنك البحث باستخدام العنوان",
      errInsert       : "عفوا حصلت مشكله اثناء عمليه تسجيل البيانات ارجو المحاوله فى وقتا لاحقا",
      errUpdate       : "عفوا حدث مشكله اثناء تعديل البيانات ارجوا المحاوله فى وقتا لاحقا",
      errSelect       : "عفوا حدث مشكله اثناء استرجاع البيانات",
    },
    token : {
      "ERR00000002" : "عفوا توجد مشكله فى ارسال البيانات",
      "ERR00000003" : "غير مصرح بدخول",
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
    register:{
      errNameEmpty      : "الاسم فارغ",
      errNameNumber     : "عفوا ، الاسم لا يمكن ان يحتوى على ارقام",
      errNameLength     : "عفوا ، يجب ان يكون الاسم اطول من 3 حروف",
      errCountry        : "يجب إختيار الدوله",
      errArea           : "يجب إختيار المنطقة",
      errAreaEmpty      : "عفوا ، لا توجد اى مناطق خاصه بهذه المحافظة",
      errCity           : "يجب إختيار المحافظة",
      errCityEmpty      : "عفوا ، لا توجد اى محافظات خاصه بهذه الدوله",
      errCategory       : "يجب اختيار نوع الخدمه المقدمه",
      errEmailEmpty     : "البريد الالكترونى فارغ",
      errPasswordEmpty  : "كلمه المرور فارغ ",
      errConfirmPassword : "عفوا ، تاكيد كلمه المرور فارغ",
      errNotMatchedPass : "كلمه المرور و تاكيد كلمه المرور غير متطابقتين",
      errPhoneEmpty     : "رقم الهاتف فارغ",
      errAddressEmpty   : "العنوا فارغ",
      errEmailInValid   : "البريد الالكترونى غير صحيح",
      errEmailNotVerify : "عفوا هذا البريد الالكترونى موجود مسبقا ولكن غير مفعل <a href='code-activiation.html'>الذهاب الى التفعيل</a>",
      errEmailExists    : "البريد الالكترونى موجود مسبقا",
      errPhoneExists    : "رقم الهاتف موجود مسبقا",
      errGmailExists    : "حساب جوجل موجود مسبقا",
      errAppleExists    : "حساب ابل موجود مسبقا",
      errTwitterNotVerify : "حساب تويتر موجود مسبقا",
      errFacebookExists : "حساب الفيس بوك موجود مسبقا",
      errPhoto          : "عفوا، يجب رفع صوره للبروفيل الخاص بك",
      errWhatapp        :  "يجب إدخال رقم الواتس اب",
      errLicense        :  "عفوا، يجب رفع صوره الترخيص الخاص بك",
      msg_1             : "لقد تم تسجيل حسابك بنجاح، يمكنك الان الاستمتاع بجميع مميزات تطبيق كرين",
      msg_8             : "لقد تم تسجيل اعلانك بنجاح، يمكنك الان الاستمتاع بجميع مميزات تطبيق كرين",
      msg_2             : "تم تسجيلك بنجاح",
      msg_3             : "مبروووك",
      msg_4             : "مبروووك",
      msg_5             : "الذهاب الى التفعيــل",
      msg_6             : "الذهاب الى اعلانتي",
      msg_7             : "تم تسجيلك بنجاح فى انتظار التفعيل من جانب الادارة",
      errAccountNotActive : "عفوا هذا الحساب موجود مسبقا و لكن غير مفعل",
      errInsertData     : "عفوا حصلت مشكله اثناء اضافه البيانـــات",
	    errAppleLogin   : "عفوا هذا الحساب غير مسجل",
      errApple        : "عفوا حدث خطاء اثناءالتسجيل باستخدام الابل",
    },
    codeactivation : {
      errCode1  : "ارجوا قم بإدخال الرقم الاول",
      errCode2  :  "ارجوا قم بإدخال الرقم الثانى",
      errCode3  :  "ارجوا قم بإدخال الرقم الثالث",
      errCode4  :  "ارجوا قم بإدخال الرقم الربع",
      errCodeNotFound : "عفوا كود التفعيل غير صحيح",
      errCodeEmpty     : "كود التفعيل فارغ",
    },
    contactus :{
      errSubject        : "إدخال عنوان الرســاله",
      errMessage        : "إدخال نص الرسـاله",
      errNameEmpty      : "الاسم فارغ",
      errNameNumber     : "عفوا ، الاسم لا يمكن ان يحتوى على ارقام",
      errNameLength     : "عفوا ، يجب ان يكون الاسم اطول من 3 حروف",
      errPhone          : "رقم هاتف فارغ",
      errEmailEmpty     : "البريد الالكترونى فارغ",
      errEmailInValid   : "البريد الالكترونى غير صحيح",
      success           : "تم حفظ الرساله بنجاح",
    },
    category:{
      err_name_en       : "عفوا ، يجب ادخال الاسم بالانجليزي",
      err_name_ar       : "عفوا ، يجب ادخال الاسم بالعربي",
      success_add       : "اضافه الفئه بنجاح",
      notfound          : "( 0 ) عدد الفئات ",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      errPhoto          : "يجب رفع الصوره",
    },
    employee:{
      err_name          : "عفوا ، يجب ادخال الاسم ",
      err_job           : "عفوا ، يجب ادخال اسم الوظيفه ",
      err_phone         : "عفوا ، يجب ادخال رقم الهاتف  ",
      err_email         : "عفوا ، يجب ادخال البريد الالكتروني ",
      err_whatsapp      : "عفوا ، يجب ادخال الواتس اب  ",
      err_cretification : "عفوا ، يجب ادخال الشهادات  ",
      success_add       : "اضافه موظف بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد الموظفين ",
      errPhoto          : "يجب رفع الصوره",
    },
    employee_permssion  : {
      success_add       : "اضافه صلاحيه بنجاح",
    },
    bill : {
      err_product_id    : "يجب اختيار المنتج",
      err_user_id       : "يجب اختيار المستخدم",
      err_user_name     : "عفوا يجب اختيار صاحب الفاتوره",
      err_amount        : "عفوا ٫ يجب ادخال كميه المنتج",
      err_price         : "يجب ادخال سعر المنتج",
      err_used_userpoints : "يجب ادخال قيمه النقاط المستخدمه عند اختيار طريقه الدفع عن طريق النقاط",
      success_add       : "اضافه الفاتوره بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد الفواتير ",
      errPhoto          : "يجب رفع الصوره",
      err_discount      : "لا يمكن ان يكون سعر الخصم اكبر من السعر المطلوب",
    },
    rating : {
      success_add       : "اضافه التقيم بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد التقيمات ",
    },
    survey : {
      success_add       : "اضافه الاستبيان بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد الاستبيان ",
    },
    question : {
      success_add       : "اضافه سؤال الاستبيان بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد اسئله الاستبيان ",
    },
    
    question_choose : {
      success_add       : "اضافه الاختيارات للسؤال  بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد اختيارات الاسئله الاستبيان ",
    },

    service : {
      success_add       : "اضافه الخدمه الجديده بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد الخدمات ",
      errPhoto          : "يجب رفع الصوره",
    },

    offer : {
      success_add       : "اضافه النشره الاخباريه الجديده بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد النشره الاخباريه ",
    },
    users :{
      err_name          : "عفوا ، يجب ادخال الاسم ",
      err_mobile        : "عفوا ، يجب ادخال الهاتــف ",
      err_email         : "عفوا ، يجب ادخال البريد الالكتروني ",
      err_password      : "عفوا ، يجب ادخال كلمه المرور ",
      err_address       : "عفوا ، يجب ادخال العنوان  ",
      success_add       : "اضافه المستخدم بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد اختيارات المستخدمين ",
      errPhoto          : "يجب رفع الصوره",
    },
   
    point :{
      success_add       : "اضافه اضافه نقاط بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد نقاط المستخدمين ",
    },

    filter :{
      errArea           : "يجب إختيار المنطقة",
      errCity           : "يجب إختيار المحافظة",
      notfound          : " ( 0 ) عدد الاوناش المعروضه للبيع  ",
    },
    itemdetails : {
      errCommentEmpty  : "عفوا حقل التعليق فارغ",
      successcomment   : "تم اضافه التعليق بنجاح",
      successfavorties : "تم اضافه العنصر بنجاح الى المفضله ليك",
      notfound         : "لم تحدد",
      notfounddesc     : "لا يوجد وصف",
      notfounddetails  : "عفوا لا يوجد اى اعلانات مشابه",
      notfoundImg      : "عفوا لا توجد اى صور للمنتج",
      loading          : " جارى التحميل ",
      notLogin         : "يجب عليك التسجيل اولا",
      namelogin        : "تسجيل دخول",
      errMessagePlace  : "عفوا ، يجب إدخال تعليق عن المكان",
      errMessageFood   : "عفوا ، يجب إدخال تعليق عن الوليمة",
      errMessageFormat : "عفوا ، يجب إدخال تعليق عن التنسيق",
    },
    
    profile : {
      notfoundaddress : "لا توجد",
      errNameEmpty    : "الاسم فارغ",
      errPhoneEmpty   : "رقم الجوال فارغ",
      errEmailEmpty   : "البريد الالكترون فارغ",
      datacreated_txt   : "بدايه التسجيل",
      datalastlogin_txt : "اخر تسجيل",
      txt_1           : "مستخدم عميل",
    },
    
    profileedit : {
      notfoundaddress : "لا توجد",
      errNameEmpty    : "الاسم فارغ",
      errNameNumber     : "عفوا ، الاسم لا يمكن ان يحتوى على ارقام",
      errNameLength     : "عفوا ، يجب ان يكون الاسم اطول من 3 حروف",
      errPhoneEmpty   : "رقم الجوال فارغ",
      errEmailEmpty   : "البريد الالكترون فارغ",
      errEmailNotValid : "عفوا ، البريد الالكترونى غير صحيح",
      success         : "لقد تم حفظ البيانات بنجاح",
      errNotFoundUser : "عفوا هذا المستخدم غير صالح",
      errCityEmpty    : "عفوا يجب ان تختار المدينة",
      errService      : "عفوا ، يجب اختيار هل الخدمه 24 ساعه",
      success         : "لقد تم حفظ البيانات بنجاح",
    },
   
    home :{
      errEmailEmpty     : "البريد الالكترونى فارغ",
      errEmailInvalid   : "البريد الالكترونى غير موجود",
      errNotFoundNetProduct : "عفوا لا يمكنك استعراض المنتجات المستعلة لحين الاتصال بشبكه الانترنت",
      errCountNetProduct : "(0) عدد المنتجات المستعملة فى التطبيق",
    },
    forgetnewpass : {
      errPasswordEmpty : "عفوا ، كلمه المرور الجديده فارغه",
      errPasswordConfirmEmpty : "عفوا ، تاكيد كلمه المرور الجديدة فارغه",
      errNotMatched    : "كلمه المرور الجديده و تاكيد كلمه المرور غير متطابقتين",
      success          : "لقد تم تاكيد كلمه المرور بنجاح",
      errAcoountNotExists   : "عفوا هذا الحساب غير موجود",
    },
    forgetrecovery : {
      txt_5 : "لقد تمت حفظ التعديلات بنجاح",
      txt_6 : "جارى حفظ البيانات ارجوا الانتظار قليلا ",
      txt_7 : "عفوا لم يميز استراك بنجاح لانك لم تقوم بالدفع",
      txt_8 : "ارجو الانتظار جارى تحديث ملفك الشخصى",
      errInvalidAccount : "عفوا ، هذا الحساب غير صالح",
      errInvalidCode    : "عفوا كود التفعيل غير صحيح",
    },
    profilechangepass:{
      errOldPassEmpty : "كلمه المرور القديمه فارغه",
      errNewPassEmpty : "كلمه المرور الجديد فارغه",
      errOldPasswordNotCorrect : "كلمه المرور القديمه غير صحيحه",
      success : "لقد تم تغيد كلمه المرور بنجاح",
    },
    forgetpassword : {
      errPhoneEmpty   : "رقم الهاتف فارغ",
      errEmailEmpty   : "البريد الالكترونى فارغ",
      errNotEmail     : "البريد الالكترونى غير موجود",
      errPhoneExists  : "عفوا رقم الهاتف غير موجود",
      success : 'لقد تغير كلمه المرور بنجاح ، ارجو اعاده <a href="login.html">التسجيل </a> مره اخرى',
      errInvalidAccount : "عفوا ، هذا الحساب غير صالح",
    },
    product :{
      err_category_id   : "عفوا ، يجب اختيار الفئه للمنتج",
      err_name_en       : "عفوا ، يجب ادخال الاسم بالانجليزي",
      err_name_ar       : "عفوا ، يجب ادخال الاسم بالعربي",
      err_desc_en       : "عفوا ٫ يجب ادخال الوصف باللغه الانجليزيه",
      err_desc_ar       : "عفوا ٫ يجب ادخال الوصف باللغه العربيه",
      err_category_id   : "عفوا ٫ يجب اختيار بالفئه",
      err_size          : "عفوا ، يجب ادخال بالحجم",
      err_color         : "عفوا ، يجب ادخال باللون",
      err_rent_price    : "عفوا ، يجب ادخال سعر الايجار",
      err_price         : "يجب ادخال سعر الفاتوره",
      err_amount        : "يجب ادخال الكميه ",
      err_address       : "يجب فتح الخريطه لتحديد مكانك",
      success_add       : "اضافه المنتج الجديده بنجاح",
      success_edit      : "تم حفظ التعديلات بنجاح",
      success_delete    : "تم الحــذف بنجاح",
      notfound          : "( 0 ) عدد المنتجات  ",
      err_photo         : "يجب رفع صور المنتج",
      err_photo_bill    : "يجب رفع صور الفاتوره",
   
    },
    report : {
      notfound  : "( 0 ) عدد الصفوف  ",
    },
    lessonadd: {
      uploading: "جاري رفع الفيديو...",
      video_success: "تم رفع الفيديو بنجاح!",
      complete_success: "تم رفع الفيديو وإنشاء الدرس بنجاح!",
      upload_failed: "فشل رفع الفيديو. يرجى المحاولة مرة أخرى.",
      upload_error: "حدث خطأ في الرفع. يرجى التحقق من اتصالك والمحاولة مرة أخرى.",
      video_required: "يجب اختيار ملف فيديو"
    },
}

var arr_message_en = {
    general: {
      errloadingindex: "You are not connected to the internet, please connect and try again",
      errloading: "Please try again later",
      err: "Sorry, you are not connected to the internet",
      errloadalwinch: "You are not connected to the internet, you can search using the address",
      errInsert: "Sorry, there was a problem during data registration, please try again later",
      errUpdate: "Sorry, there was a problem updating the data, please try again later",
      errSelect: "Sorry, there was a problem retrieving the data",
    },
    lessonadd: {
      uploading: "Uploading video...",
      video_success: "Video uploaded successfully!",
      complete_success: "Video uploaded and lesson created successfully!",
      upload_failed: "Video upload failed. Please try again.",
      upload_error: "Upload error occurred. Please check your connection and try again.",
      video_required: "Video file is required"
    },
}

function goLogout_Profile(){
	localStorage.removeItem(user_data_key);
	sessionStorage.removeItem(user_data_key);
	window.location.reload();
}

function search_word(text, word){
  // Initialize variables x and y to track occurrences of the word
  var x = 0, y=0;
 if(text != ""){
 
  // Loop through the characters of the text string
  for (i=0;i< text.length;i++)
      {
      // Check if the current character matches the first character of the word
      if(text[i] == word[0])
          {
          // If a potential match is found, iterate through the characters of the word
          for(j=i;j< i+word.length;j++)
             {
              // Check if the characters of the text match the characters of the word
              if(text[j]==word[j-i])
                {
                 
                  y++;
                }
              if (y==word.length){
                  x++;
              }
          }
          y=0;
      }
  }
}
 // Return the result indicating how many times the word was found in the text
 return x; //"'"+word+"' was found "+x+" times.";
}