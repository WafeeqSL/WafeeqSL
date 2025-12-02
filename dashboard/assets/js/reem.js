/* ADD New Courses */
/* const firebaseConfig = {
    apiKey        : "AIzaSyDqaf0XdsI_DXpELr53WCcgqDzVSRiojVE",
    authDomain    : "wafeeq-ebab9.firebaseapp.com",
    projectId     : "wafeeq-ebab9",
    storageBucket : "wafeeq-ebab9.appspot.com",
    messagingSenderId: "901099847507",
    appId         : "1:901099847507:web:eac5143ad6f195e3e7eba6",
    measurementId : "G-YFZ9X3Q0YC"
};
firebase.initializeApp(firebaseConfig); */
try {
    const firebaseConfig = {
      apiKey: "AIzaSyDqaf0XdsI_DXpELr53WCcgqDzVSRiojVE",
      authDomain: "wafeeq-ebab9.firebaseapp.com",
      projectId: "wafeeq-ebab9",
      storageBucket: "wafeeq-ebab9.appspot.com",
      messagingSenderId: "901099847507",
      appId: "1:901099847507:web:eac5143ad6f195e3e7eba6",
      measurementId: "G-YFZ9X3Q0YC"
    };
  
    // Initialize Firebase only if it hasn't been initialized
    if (typeof firebase !== "undefined" && !firebase.apps.length) {
      firebase.initializeApp(firebaseConfig);
    }
  
  } catch (error) {
    // Firebase initialization error - handled silently
  }
$( document ).ready(function() {
    gridView("table");
function gridView(view){
    if(view == "grid"){
    $("#grid-view").css("display","flex");
    $(".table-responsive").css("display","none");
    }else{
    $("#grid-view").css("display","none");
    $(".table-responsive").css("display","flex");
    }
}

});

function Print(){
    window.print();
}

function onPrint(){
    window.print();
}

function exportExcelSheet(div_name , file_name){
    var tableToExcel = (function() {
      var uri = 'data:application/vnd.ms-excel;base64,'
        , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
        , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
        , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
      return function(table, name) {
        if (!table.nodeType) table = document.getElementById(table)
        var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
        window.location.href = uri + base64(format(template, ctx))
      }
    })();
    
    tableToExcel(div_name, file_name); //'exportTable', ' export Table');
 }

function OpenUploadFile(){
  // Try to find the file input - could be "file" or "lesson_add_file"
  let fileInput = document.getElementById("file");
  if(!fileInput) {
    fileInput = document.getElementById("lesson_add_file");
  }

  if(fileInput) {
    fileInput.click();
  } else {
    console.error("No file input found with ID 'file' or 'lesson_add_file'");
  }
}



function getFile(e){
var fileText = document.querySelector(".fileText");
fileItem = e.target.files[0];
fileName = fileItem.name;
document.getElementById("file_lesson_add").innerHTML = fileName;
//fileText.innerHTML = fileName;
}

function uploadLessonADD(){

    // Use global fileItem set by getFile() function
    // Don't redeclare fileItem as it shadows the global variable

    if (!fileItem) {
        alert('Please select a video file first');
        return;
    }

    // Show upload starting message
    var div_HTMLLoad = document.getElementById("msg_lesson_add");
    div_HTMLLoad.innerHTML = "<p style='color: blue; font-weight: bold;'>📤 Uploading video...</p>";

var uploadPercentage  = document.querySelector(".uploadPercentage");
var progress = document.querySelector(".progress");
var percentVal;

// Use Cloudflare Stream upload like edit lesson system
const proxyEndpoint = 'https://wafeeq.com/includes/upload-proxy.php';

const formData = new FormData();
formData.append('file', fileItem);

const xhr = new XMLHttpRequest();

xhr.upload.onprogress = (event) => {
    if (event.lengthComputable) {
        percentVal = Math.round((event.loaded / event.total) * 100);

        // Update progress display exactly like edit lesson
        uploadPercentage.innerHTML = percentVal + "%";
        progress.style.width = percentVal + "%";
    }
};

xhr.onload = () => {
    if (xhr.status >= 200 && xhr.status < 300) {
        const response = JSON.parse(xhr.response);
        const videoId = response.result.uid;
        $("#lesson_add_url").val(videoId);

        // Show video upload success message
        var div_HTMLLoad = document.getElementById("msg_lesson_add");
        div_HTMLLoad.innerHTML = "<p style='color: green; font-weight: bold;'>✅ Video uploaded successfully! Creating lesson...</p>";

        // Show video preview like edit lesson
        const videoPreview = `<iframe src='https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/${videoId}/iframe' style='border: none' height='200px' width='100%' allow='accelerometer; gyroscope; encrypted-media; picture-in-picture;' allowfullscreen='true'></iframe>`;
        const viewVedioDiv = document.getElementById("ViewVedio");
        if (viewVedioDiv) {
            viewVedioDiv.innerHTML = videoPreview;
        }
        var form_data = new FormData();
        form_data.append('token', token.getToken());

        $("input,textarea,select").each(function() {
            data_k = $(this).attr("data-send");
            if( data_k == "true" ){
                // Handle file inputs differently
                if($(this).attr("type") === "file") {
                    var files = $(this)[0].files;
                    console.log("DEBUG: Found file input with " + files.length + " files: " + $(this).attr("name"));
                    if(files.length > 0) {
                        // Append each file
                        for(var i = 0; i < files.length; i++) {
                            console.log("DEBUG: Appending file " + i + ": " + files[i].name);
                            form_data.append($(this).attr("name"), files[i]);
                        }
                    }
                } else {
                    // Handle regular inputs
                    console.log("DEBUG: Adding field " + $(this).attr("id") + " = " + $(this).val());
                    form_data.append($(this).attr("id"), $(this).val());
                }
            }
        });
        console.log("DEBUG: About to send AJAX request to:", apj_url.setLessonADD());
        div_HTMLLoad.innerHTML = fun_LoadingDIV();

      $.ajax({
          url     : apj_url.setLessonADD(),
          type    : "POST",
          data    : form_data,
          contentType:false,
          cache:false,
          processData:false,
          success: function (data) {
              console.log("DEBUG: AJAX Response received:", data);

              var objdata = JSON.parse(data);
              objmsg  = objdata.message;
              objdata = objdata.data;

              console.log("DEBUG: Parsed response - message:", objmsg, "data:", objdata);

              if (objmsg == "success") {
                  // Close modal immediately
                  $('.modal').modal('hide');
                  $('.modal-backdrop').remove();
                  $('body').removeClass('modal-open');

                  // Clear modal message
                  div_HTMLLoad.innerHTML = "";

                  // Show global success message
                  const globalMsgDiv = document.getElementById("msg");
                  if (globalMsgDiv) {
                      globalMsgDiv.innerHTML = "<p style='color: green; font-weight: bold;'>🎉 Lesson created successfully with video!</p>";
                      // Clear global message after 5 seconds
                      setTimeout(() => {
                          globalMsgDiv.innerHTML = "";
                      }, 5000);
                  }

                  // Refresh lesson list
                  loadLessons();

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
              console.log("DEBUG: AJAX Error - Status:", xhr.status, "Text:", textStatus, "Message:", errorMessage);
              console.log("DEBUG: Response text:", xhr.responseText);
              div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
          }
      });

    } else {
        var div_HTMLLoad = document.getElementById("msg_lesson_add");
        div_HTMLLoad.innerHTML = "<p style='color: red; font-weight: bold;'>❌ Video upload failed. Please try again.</p>";
    }
};

xhr.onerror = () => {
    var div_HTMLLoad = document.getElementById("msg_lesson_add");
    div_HTMLLoad.innerHTML = "<p style='color: red; font-weight: bold;'>❌ Video upload failed. Please check your connection and try again.</p>";
};

xhr.open("POST", proxyEndpoint, true);
xhr.send(formData);
}
function OnDeleteLesson(id_del){
  $("#id_delete_lesson").val(id_del);
}

function deleteLesson(){
  var div_HTMLLoad      = document.getElementById("msg-lessons");
  var id_delete_lesson  = document.getElementById("id_delete_lesson").value;
  var lang      = document.getElementById("lang").value;
  var form_data = new FormData();
  form_data.append('token', 		   token.getToken());
  form_data.append("lesson_del_id", 	 id_delete_lesson);

  $.ajax({
    url     : apj_url.deleteLesson(),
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
         
            div_HTMLLoad.innerHTML = "<label class='alert alert-success' style='display:block;'>Delted is Done </label>";
            document.getElementById("closeModalDeleteLesson").click();
            loadLessons();
           
        }
        else if(objmsg == "ERR00000004"){
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>"+ page_msg.ERR00000004 + "</p>";
        }
        else if (objmsg === "ERR00000009") {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>"+ page_msg.ERR00000009 + "</p>";
        } 
        else if (objmsg === "ERR00000008") {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>"+ page_msg.ERR00000008 + "</p>";
        }
        else if (objmsg === "ERR00000002") {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.token.ERR00000002 + "</p>";
        } else if (objmsg == 'ERR00000003') {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.token.ERR00000003 + "</p>";
        } else {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.general.err + "</p>";
        }
    },
    error: function (xhr, textStatus, errorMessage) {
        div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.general.err + "</p>";
    }
});
}

function loadLessons(){

  var course_id = document.getElementById("course_id").value;
  var lang      = document.getElementById("lang").value;
  var form_data = new FormData();
  form_data.append('token', 		   token.getToken());
  form_data.append("course_id", 	 course_id);

  $.ajax({
    url     : apj_url.getLessonCourseID(),
    type    : "POST",
    data    : form_data,
    contentType:false,
    cache:false,
    processData:false,
    success: function (data) {
            var objdata = JSON.parse(data);
      objmsg      = objdata.message;
      objdata     = objdata.data;

      var count   = 1;
      var html_data =  "";
      var html_lesson = document.getElementById("html_lesson");
      html_lesson.innerHTML = "<tr><td colspan='6'>" + fun_LoadingDIV() + "</td></tr>";
      if (objmsg == "success") {
        for(var i=0 ; i < objdata.length ;i++){
          var line = objdata[i];
          var name_lesson = (lang == "en") ? line["name_en"] : line["name_ar"];
          html_data +=' <tr>';
          html_data +=' <td data-label="#">'+ count + '</td>';
          html_data +=' <td data-label="[teams-details-11]">'+ name_lesson + '</td>';
          var txt_active = "";
          if(line["is_agree"] == "1" ){
            txt_active = '<span class="badge bg-label-primary me-1"><span class="en">Agree</span><span class="ar">منشور</span></span>';
          }else if(line["is_agree"] == "2" ){
            txt_active = '<span class="badge bg-label-secondary me-1"><span class="en">Disagree</span><span class="ar">غير موافق</span></span>';
          }else{
            txt_active = '<span class="badge bg-warning me-1"><span class="en">Waiting</span><span class="ar">قيد المراجعه</span></span>';
          }
	
	      html_data +=' <td data-label="[lessons-11]">'+ txt_active +'</td>';

	      // Add files column
	      html_data +=' <td data-label="Files">';
	      if(line["files"] && line["files"] !== "" && line["files"] !== "null") {
	        try {
	          var files = JSON.parse(line["files"]);
	          if(files && files.length > 0) {
	            html_data += '<div style="max-height: 60px; overflow-y: auto;">';
	            for(var f = 0; f < files.length; f++) {
	              var fileName = files[f].split('/').pop(); // Get just filename
	              html_data += '<div style="margin: 2px 0;"><a href="' + url_image + files[f] + '" target="_blank" style="font-size: 12px; text-decoration: none;">📎 ' + fileName + '</a></div>';
	            }
	            html_data += '</div>';
	          } else {
	            html_data += '<span style="color: #999; font-size: 12px;">No files</span>';
	          }
	        } catch(e) {
	          html_data += '<span style="color: #999; font-size: 12px;">No files</span>';
	        }
	      } else {
	        html_data += '<span style="color: #999; font-size: 12px;">No files</span>';
	      }
	      html_data +=' </td>';

	      html_data +=' <td data-label="[teams-details-12]">' + line["datecreated"] + '</td>';
        html_data +=' <td data-label="[teams-details-13]">';
	      html_data +=' <a class="btn-more" href="'+ lang +'/lessons-details/' + line["id"]+'" ><i class="bx bx-fullscreen"></i></a>';
	      html_data +=' <a class="btn-edit" href="'+ lang +'/lessons-edit/' + line["id"]+'"><i class="bx bx-edit-alt"></i> </a>';
        html_data += '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalDeleteLesson" onclick="OnDeleteLesson(\''+ line["id"] + '\');"><i class="bx bx-trash-alt"></i></a>';
        html_data +=' </td>';
        html_data +=' </tr>';
        count ++;
        }

        html_lesson.innerHTML = html_data;
           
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

/* Questions Sections */
var loadImageQuestion = function(event) {
    var image = document.getElementById('output-image-question');
    image.innerHTML = '';

    if(event.target.files.length > 0) {
        // Remove placeholder styling when images are added
        image.style.border = '2px solid #28a745';
        image.style.display = 'block';
        image.style.alignItems = 'flex-start';
        image.style.justifyContent = 'flex-start';
        image.style.flexWrap = 'wrap';

        for(var i = 0; i < event.target.files.length; i++){
            const file = event.target.files[i];
            if(file.type.startsWith('image/')) {
                image.innerHTML += `
                    <div style="position: relative; display: inline-block; margin: 5px;">
                        <img class='img-output' src='${URL.createObjectURL(file)}'
                             style='width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 2px solid #ddd;' />
                        <span style='position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.7); color: white; padding: 2px 5px; font-size: 10px; border-radius: 0 0 6px 6px;'>${file.name}</span>
                    </div>
                `;
            }
        }
    } else {
        // Reset to placeholder state
        image.style.border = '2px dashed #ccc';
        image.style.display = 'flex';
        image.style.alignItems = 'center';
        image.style.justifyContent = 'center';
        image.innerHTML = '<span style="color: #999;">Image preview will appear here</span>';
    }
};


var fileNameQuestion = "";
var fileItem = null;

function getFileQuestion(e){
  fileItem = e.target.files[0];
  fileNameQuestion = fileItem.name;
  document.getElementById("question_fileText").innerHTML = fileNameQuestion;

  // Show video preview
  if (fileItem && fileItem.type.startsWith('video/')) {
    const videoPreviewContainer = document.getElementById("ViewVedioQuestion");
    const videoURL = URL.createObjectURL(fileItem);

    videoPreviewContainer.innerHTML = `
      <video controls style="width: 100%; height: 100%; border-radius: 6px;">
        <source src="${videoURL}" type="${fileItem.type}">
        Your browser does not support the video tag.
      </video>
    `;
  }
}

function OpenUploadimageQuestion(){
  document.getElementById("question_add_file").click();
}

function resetQuestionModal() {
  // Reset all form fields
  document.getElementById("question_title_en").value = '';
  document.getElementById("question_title_ar").value = '';
  document.getElementById("question_lessons").value = '';
  document.getElementById("question_add_url").value = '';

  // Reset file inputs
  document.getElementById("question_add_file").value = '';
  document.getElementById("fileInp").value = '';

  // Reset image preview
  var imageContainer = document.getElementById('output-image-question');
  imageContainer.style.border = '2px dashed #ccc';
  imageContainer.style.display = 'flex';
  imageContainer.style.alignItems = 'center';
  imageContainer.style.justifyContent = 'center';
  imageContainer.innerHTML = '<span style="color: #999;">Image preview will appear here</span>';

  // Reset video preview
  var videoContainer = document.getElementById("ViewVedioQuestion");
  videoContainer.innerHTML = '<span style="color: #999;">Video preview will appear here</span>';

  // Reset progress indicators
  document.getElementById("question_uploadPercentage").innerHTML = '';
  document.getElementById("question_progress").style.width = '1px';

  // Reset file text
  document.getElementById("question_fileText").innerHTML = '';

  // Reset message
  document.getElementById("msg_question_add").innerHTML = '';

  // Reset button states
  document.getElementById("closeOneQuestion").style.display = "block";
  document.getElementById("closeModalQuestionADD").style.display = "inline";

  // Reset active status toggle
  document.getElementById("question_is_active_checkbox").checked = true;
  document.getElementById("question_is_active").value = "1";

  // Clear file variables
  fileItem = null;
  fileNameQuestion = "";
}

// Handle active status checkbox toggle
document.addEventListener('DOMContentLoaded', function() {
  const checkbox = document.getElementById('question_is_active_checkbox');
  const hiddenInput = document.getElementById('question_is_active');

  if (checkbox && hiddenInput) {
    checkbox.addEventListener('change', function() {
      hiddenInput.value = this.checked ? '1' : '0';
    });
  }
});

var fileName = "";
async function uploadVideoQuestion() {
    const buttonElement = event.target;
    const originalText = buttonElement.value;
    buttonElement.disabled = true;

    document.getElementById("closeOneQuestion").style.display = "none";
    document.getElementById("closeModalQuestionADD").style.display = "none";

    if (!fileItem) {
        // No video file selected, submit form without video
        submitQuestionForm();
        buttonElement.disabled = false;
        buttonElement.value = originalText;
        return false;
    }

    // Use Cloudflare Stream proxy endpoint (same as questions-add)
    const proxyEndpoint = 'https://wafeeq.com/includes/upload-proxy.php';

    const formData = new FormData();
    formData.append('file', fileItem);

    const xhr = new XMLHttpRequest();
    var uploadPercentage = document.getElementById("question_uploadPercentage");
    var progress = document.getElementById("question_progress");

    xhr.upload.onprogress = (event) => {
        if (event.lengthComputable) {
            const percentVal = Math.round((event.loaded / event.total) * 100);
            uploadPercentage.innerHTML = percentVal + "%";
            progress.style.width = percentVal + "%";
            buttonElement.value = `${percentVal}%`;
        }
    };

    xhr.onload = () => {
        if (xhr.status >= 200 && xhr.status < 300) {
            const response = JSON.parse(xhr.response);
            // Cloudflare Stream returns uid in response.result.uid
            $("#question_add_url").val(response.result.uid);

            // Submit the form with video URL
            submitQuestionForm();
        } else {
            console.error("Upload failed:", xhr.responseText);
            var div_HTMLLoad = document.getElementById("msg_question_add");
            div_HTMLLoad.innerHTML = "<p class='p_err'>Video upload failed. Please try again.</p>";
            document.getElementById("closeOneQuestion").style.display = "block";
            document.getElementById("closeModalQuestionADD").style.display = "inline";
        }
        buttonElement.disabled = false;
        buttonElement.value = originalText;
    };

    xhr.onerror = () => {
        console.error("Upload failed");
        var div_HTMLLoad = document.getElementById("msg_question_add");
        div_HTMLLoad.innerHTML = "<p class='p_err'>Video upload failed. Please try again.</p>";
        document.getElementById("closeOneQuestion").style.display = "block";
        document.getElementById("closeModalQuestionADD").style.display = "inline";
        buttonElement.disabled = false;
        buttonElement.value = originalText;
    };

    xhr.open("POST", proxyEndpoint, true);
    xhr.send(formData);
}

function submitQuestionForm() {
    var div_HTMLLoad = document.getElementById("msg_question_add");
    div_HTMLLoad.innerHTML = fun_LoadingDIV();
    var form_data = new FormData();
    form_data.append('token', token.getToken());

    // Add course_id from the hidden input
    form_data.append('course_id', document.getElementById("course_id").value);

    // Explicitly add lesson selection (fix for lesson not saving)
    var lessonValue = document.getElementById("question_lessons").value;
    form_data.append('question_lessons', lessonValue);

    // Add is_active status
    var isActiveValue = document.getElementById("question_is_active").value;
    form_data.append('question_is_active', isActiveValue);

    $("input,textarea,select").each(function() {
        data_k = $(this).attr("data-send");
        if( data_k == "true" ){
            form_data.append($(this).attr("id"), $(this).val() );
        }
    });

    form_data.append("question_add_file", document.getElementById('question_add_file').files[0]);

    document.getElementById("closeModalQuestionADD").style.display = "inline";
    document.getElementById("closeOneQuestion").style.display = "block";

    $.ajax({
      url     : apj_url.setQuestionADD(),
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
              div_HTMLLoad.innerHTML = "<label class='alert alert-success' style='display:block;'>Question is ADDED </label>";
              document.getElementById("msg-questions").innerHTML = "<label class='alert alert-success' style='display:block;'>Question is ADDED </label>";
              document.getElementById("closeModalQuestionADD").click();
              loadQuestions();
             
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

function OnDeleteQuestion(id_del){
  $("#id_delete_question").val(id_del);
}

function deleteQuestion(){
  var div_HTMLLoad      = document.getElementById("msg-questions");
  var id_delete_question  = document.getElementById("id_delete_question").value;
  var lang      = document.getElementById("lang").value;
  var form_data = new FormData();
  form_data.append('token', 		   token.getToken());
  form_data.append("question_del_id", 	 id_delete_question);

  $.ajax({
    url     : apj_url.deleteQuestion(),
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
         
            div_HTMLLoad.innerHTML = "<label class='alert alert-success' style='display:block;'>Delted is Done </label>";
            document.getElementById("closeModalDeleteQuestion").click();
            loadQuestions();

        }
        else if(objmsg == "ERR00000004"){
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>"+ page_msg.ERR00000004 + "</p>";
        }
        else if (objmsg === "ERR00000002") {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.token.ERR00000002 + "</p>";
        } else if (objmsg == 'ERR00000003') {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.token.ERR00000003 + "</p>";
        } else {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.general.err + "</p>";
        }
    },
    error: function (xhr, textStatus, errorMessage) {
        div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.general.err + "</p>";
    }
});
}
function loadQuestions(){

  var course_id = document.getElementById("course_id").value;
  var lang      = document.getElementById("lang").value;
  var form_data = new FormData();
  form_data.append('token', 		   token.getToken());
  form_data.append("course_id", 	 course_id);

  $.ajax({
    url     : apj_url.getQuestionCourseID(),
    type    : "POST",
    data    : form_data,
    contentType:false,
    cache:false,
    processData:false,
    success: function (data) {
            var objdata = JSON.parse(data);
      objmsg      = objdata.message;
      objdata     = objdata.data;

      var count   = 1;
      var html_data =  "";
      var html_questions = document.getElementById("html_questions");
      html_questions.innerHTML = "<tr><td colspan='6'>" + fun_LoadingDIV() + "</td></tr>";
      if (objmsg == "success") {
        for(var i=0 ; i < objdata.length ;i++){
          var line = objdata[i];
          var name_ques = (lang == "en") ? line["tite_en"] : line["title_ar"];
            html_data  += '<tr>';
            html_data  += '<td data-label="#">' + count + '</td>';
            image          =  (line["image"] == "") ? "img/no-image.svg" : "../"+line["image"] ;
            html_data  += '<td data-label="Image"><img class="img-col" src="'+  image + '" /></td>';
            html_data  += '<td data-label="[questions-8]">'+  name_ques + '</td>';
            txt_active   = "";
            if(line["is_active"] == "1" ){
              txt_active = '<span class="badge bg-label-primary me-1"><span class="en">Active</span><span class="ar">مفعل</span></span>';
            }else{
              txt_active = '<span class="badge bg-label-secondary me-1"><span class="en">NOT Active</span><span class="ar">غير مفعل</span></span>';
            }
            html_data  += '<td data-label="[questions-11]">'+  txt_active +'</td>';
            html_data  += '<td data-label="[questions-12]">' + line["datecreated"] + '</td>';
            html_data  += '<td data-label="[questions-13]">';
            
            html_data  += '<a class="btn-more"   href="'+ lang +'/questions-choose/'  + line["id"] + '"><i class="bx bx-category-alt"></i></a>';
            html_data  += '<a class="btn-more"   href="'+ lang +'/questions-details/' + line["id"] + '"><i class="bx bx-fullscreen"></i></a>';
            html_data  +=  '<a class="btn-edit"  href="'+ lang +'/questions-edit/'    + line["id"] + '"><i class="bx bx-edit-alt"></i> </a>';
            html_data  +=  '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalDeleteQuestion" onclick="OnDeleteQuestion(\''+ line["id"] + '\');"><i class="bx bx-trash-alt"></i></a>';
            html_data  += '</td>';
            html_data  += '</tr>';

        count ++;
        }

        html_questions.innerHTML = html_data;
           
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

/* Users Sections */
function OnDeleteStudent(id_del){
  $("#id_delete_user").val(id_del);
}
function saveStudentADD(){
  var div_HTMLLoad         = document.getElementById("msg_student_add");
    div_HTMLLoad.innerHTML   = fun_LoadingDIV();
    var form_data = new FormData();
    form_data.append('token', 		    token.getToken());
    $("input,textarea,select").each(function() {
        data_k = $(this).attr("data-send");
        if( data_k == "true" ){
            form_data.append($(this).attr("id"), 	    $(this).val() );
        }
    });
    var e = document.getElementById("student_add_id");
var value = e.options[e.selectedIndex].value;
form_data.append("student_add_id", 	   value );
    div_HTMLLoad.innerHTML = fun_LoadingDIV();
  $.ajax({
    url     : apj_url.setStudentADD(),
    type    : "POST",
    data    : form_data,
    contentType:false,
    cache:false,
    processData:false,
    success: function (data) {
      alert(data);

        var objdata = JSON.parse(data);
        objmsg  = objdata.message;
        objdata = objdata.data;

        if (objmsg == "success") {
            div_HTMLLoad.innerHTML = "<p class='alert alert-success'>Student is ADDED</p>";
            document.getElementById("msg-students").innerHTML = "<p class='alert alert-success'>Student is ADDED</p>";
            document.getElementById("closeModalStudentADD").click();
            loadStudents();
           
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
function deleteStudent(){
  var div_HTMLLoad    = document.getElementById("msg-students");
  var id_delete_user  = document.getElementById("id_delete_user").value;
  var lang            = document.getElementById("lang").value;
  var form_data = new FormData();
  form_data.append('token', 		   token.getToken());
  form_data.append("user_del_id",  id_delete_user);

  $.ajax({
    url     : apj_url.deleteStudent(),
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
         
            div_HTMLLoad.innerHTML = "<label class='alert alert-success' style='display:block;'>Delted is Done </label>";
            document.getElementById("closeModalDeleteStudent").click();
            loadStudents();
        }
        else if(objmsg == "ERR00000004"){
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>"+ page_msg.ERR00000004 + "</p>";
        }
        else if (objmsg === "ERR00000002") {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.token.ERR00000002 + "</p>";
        } else if (objmsg == 'ERR00000003') {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.token.ERR00000003 + "</p>";
        } else {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.general.err + "</p>";
        }
    },
    error: function (xhr, textStatus, errorMessage) {
        div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.general.err + "</p>";
    }
});
}
function loadStudents(){

  var course_id = document.getElementById("course_id").value;
  var lang      = document.getElementById("lang").value;
  var form_data = new FormData();
  form_data.append('token', 		   token.getToken());
  form_data.append("course_id", 	 course_id);

  $.ajax({
    url     : apj_url.getStudentCourseID(),
    type    : "POST",
    data    : form_data,
    contentType:false,
    cache:false,
    processData:false,
    success: function (data) {
            var objdata = JSON.parse(data);
      objmsg      = objdata.message;
      objdata     = objdata.data;

      var count   = 1;
      var html_data =  "";
      var html_students = document.getElementById("html_students");
      html_students.innerHTML = "<tr><td colspan='6'>" + fun_LoadingDIV() + "</td></tr>";
      if (objmsg == "success") {
        for(var i=0 ; i < objdata.length ;i++){
          var line = objdata[i];


	  html_data 	 +='<tr>';
	  html_data 	 +='<td data-label="#">' + count + '</td>';
	  var image     = ( line["image"] != "") ? "../" + line["image"] : "img/no-image.svg";
	  
	  html_data    += '<td data-label="[course-student-2]"><img class="card-img-top " src="' + image + '" alt="' + line["student_name"] + '"></td>';
	  html_data 	 +='<td data-label="[course-student-2]"><a href="'+ lang + '/users-details/'+ line["id"] + '">'+ line["student_name"]  +'</a></td>';
	  html_data 	 +='<td data-label="[course-student-2]">'+ line["email"]  + '</td>';
	  html_data 	 +='<td data-label="[course-student-2]">'+ line["mobile"] + '</td>';
	 
	  
	  html_data 	 +='<td data-label="[course-student-12]">' + line["datecreated"] + '</td>';
	  html_data 	 +='<td data-label="[course-student-13]">';
	  html_data 	 += '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalDeleteUser" onclick="OnDeleteStudent(\''+ line["id"] + '\');"><i class="bx bx-trash-alt"></i></a>';
	  html_data 	 +='</td>';
	  html_data 	 +='</tr>';

        count ++;
        }

        html_students.innerHTML = html_data;
           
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

/* Zoom Sections */
function OnDeleteZoom(id_del){
  $("#id_delete_zoom").val(id_del);
}
function saveZoomADD(){
  var div_HTMLLoad         = document.getElementById("msg_zoom_add");
    div_HTMLLoad.innerHTML   = fun_LoadingDIV();
    var form_data = new FormData();
    form_data.append('token', 		    token.getToken());
    $("input,textarea,select").each(function() {
        data_k = $(this).attr("data-send");
        if( data_k == "true" ){
            form_data.append($(this).attr("id"), 	    $(this).val() );
        }
    });
    var e = document.getElementById("zoom_add_id");
var value = e.options[e.selectedIndex].value;
form_data.append("zoom_add_id", 	   value );
    div_HTMLLoad.innerHTML = fun_LoadingDIV();
  $.ajax({
    url     : apj_url.setZoomADD(),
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
            div_HTMLLoad.innerHTML = "<p class='alert alert-success'>Zoom is ADDED</p>";
            document.getElementById("msg-zoom").innerHTML = "<p class='alert alert-success'>Zoom is ADDED</p>";
            document.getElementById("closeModalZoomADD").click();
            loadZoom();
           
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
function deleteZoom(){
  var div_HTMLLoad      = document.getElementById("msg-zoom");
  var id_delete_zoom  = document.getElementById("id_delete_zoom").value;
  var lang      = document.getElementById("lang").value;
  var form_data = new FormData();
  form_data.append('token', 		        token.getToken());
  form_data.append("zoom_del_id", 	 id_delete_zoom);

  $.ajax({
    url     : apj_url.deleteZoom(),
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
         
            div_HTMLLoad.innerHTML = "<label class='alert alert-success' style='display:block;'>Delted is Done </label>";
            document.getElementById("closeModalDeleteZoom").click();
            loadZoom();

        }
        else if(objmsg == "ERR00000004"){
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>"+ page_msg.ERR00000004 + "</p>";
        }
        else if (objmsg === "ERR00000002") {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.token.ERR00000002 + "</p>";
        } else if (objmsg == 'ERR00000003') {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.token.ERR00000003 + "</p>";
        } else {
            div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.general.err + "</p>";
        }
    },
    error: function (xhr, textStatus, errorMessage) {
        div_HTMLLoad.innerHTML = "<p class='alert alert-danger'>" + arr_message.general.err + "</p>";
    }
});
}
function loadZoom(){

  var course_id = document.getElementById("course_id").value;
  var lang      = document.getElementById("lang").value;
  var form_data = new FormData();
  form_data.append('token', 		   token.getToken());
  form_data.append("course_id", 	 course_id);

  $.ajax({
    url     : apj_url.getZoomCourseID(),
    type    : "POST",
    data    : form_data,
    contentType:false,
    cache:false,
    processData:false,
    success: function (data) {
            var objdata = JSON.parse(data);
      objmsg      = objdata.message;
      objdata     = objdata.data;

      var count   = 1;
      var html_data =  "";
      var html_zoom = document.getElementById("html_zoom");
      html_zoom.innerHTML = "<tr><td colspan='6'>" + fun_LoadingDIV() + "</td></tr>";
      if (objmsg == "success") {
        for(var i=0 ; i < objdata.length ;i++){
          var line = objdata[i];

          $zoom_name    = (lang == "en") ? line["obj_zoom"].name_en  : line["obj_zoom"].name_ar;
          html_data +='<tr>';
	html_data +='<td data-label="#">' + count + '</td>';
	html_data +='<td data-label="[course-zoom-2]">'+  $zoom_name  + '</td>';
	var txt_active   = "";
	if(line["is_active"] == "1" ){
	  txt_active = '<span class="badge bg-label-primary me-1"><span class="en">Active</span><span class="ar">مفعل</span></span>';
	}else{
	  txt_active= '<span class="badge bg-label-secondary me-1"><span class="en">NOT Active</span><span class="ar">غير مفعل</span></span>';
	}
	html_data +='<td data-label="[course-zoom-11]">'+ txt_active +'</td>';
  
	html_data +='<td data-label="[course-zoom-12]">' + line["datecreated"] + '</td>';
	html_data +='<td data-label="[course-zoom-13]">';
	html_data += '<a class="btn-more" href="' + lang + '/course-zoom-details/'+ line["id"] + '"><i class="bx bx-fullscreen"></i></a>';
	html_data += '<a class="btn-edit" href="'+ lang + '/course-zoom-edit/'+ line["id"]+ '"><i class="bx bx-edit-alt"></i> </a>';
	html_data += '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalDeleteZoom" onclick="OnDeleteZoom(\''+ line["id"] + '\');"><i class="bx bx-trash-alt"></i></a>';
	html_data +='</td>';
	html_data +='</tr>';


        count ++;
        }

        html_zoom.innerHTML = html_data;
           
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


$( document ).ready(function() {
  //loadZoom();
});