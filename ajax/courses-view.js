var lang = "en";
jQuery(document).ready(function($) {
    var show = "all";
    lang = $("#langVal").val();
    var searchInput     = $('#search-keyword');
    //search-keyword

    searchInput.on('keyup', function() {
        var searchTerm = searchInput.val();
        if (searchTerm.length >= 3) {
            loadData(searchContainer , searchContainerFull  , show);
        }
    });

    var searchContainer     = $("#courseColumnsView");
    var searchContainerFull = $("#courseColumnsViewFull");
    $(".chk_categories").on('change', function () {
        categories_values = $.map($('input[name="categories"]:checked'), function(c){return c.value; });
        show = (categories_values == "") ? "all" : "not-all";
        loadData(searchContainer , searchContainerFull  , show);
    });

    $(".chk_teams").on('change', function () {
        categories_values = $.map($('input[name="teams"]:checked'), function(c){return c.value; });
        show = (categories_values == "") ? "all" : "not-all";
        loadData(searchContainer , searchContainerFull  , show);
    });

    $(".price").on('change', function () {
        price_value = $.map($('input[name="price"]:checked'), function(c){return c.value; });
        show = (price_value == "") ? "all" : "not-all";
        loadData(searchContainer , searchContainerFull  , show);
    });

    loadData(searchContainer , searchContainerFull  , show);
});

function loadData(searchContainer ,searchContainerFull  ,  show = 'all' , lang = "en"){
    lang = $("#langVal").val();

    var categories_values   = $.map($('input[name="categories"]:checked'), function(c){return c.value; });
    var teams_values        = $.map($('input[name="teams"]:checked'), function(c){return c.value; });
    var price_value         = $.map($('input[name="price"]:checked'), function(c){return c.value; });
    var searchInput         = $('#search-keyword');

    var div_HTMLLoad         = document.getElementById("loading-courses");
    div_HTMLLoad.innerHTML   = drw_LoadingDIV();
    var form_data = new FormData();
    form_data.append('token', 		        token.getToken());
    form_data.append('show',                show);
    form_data.append("categories_values",   categories_values);
    form_data.append("teams_values",        teams_values);
    form_data.append("price_value",         price_value);
    form_data.append("name",                searchInput.val());
    
    $.ajax({
        url     : url.getCorsesView(),
        type    : "POST",
        data    : form_data,
        contentType:false,
        cache:false,
        processData:false,
        success: function (data) {

            // Drawing data
            var objdata = JSON.parse(data);
            objmsg  = objdata.message;
            objdata = objdata.data;
var html_courses = "";
var html_courses_full = "";


for(var i=0;i<objdata.length;i++){
    //console.log(objdata[i]);

    var row_course = objdata[i];
    var name   = (lang == "en") ? row_course.name_en : row_course.name_ar;
	var short  = (lang == "en") ? row_course.short_en : row_course.short_ar;

	var image = (lang == "en") ? row_course.images_en :  row_course.images ;
    
  	var team_name       = (lang == "en") ? row_course.obj_team.name_en : row_course.obj_team.name_ar;
  	var team_image      =  row_course.obj_team.image;

  	$category_name      = (lang == "en") ? row_course.obj_category.name_en : row_course.obj_category.name_ar;

	html_courses  += '<div class="col-md-4">';
    html_courses  += '<a href="'+lang+'/course-details/'+row_course.id+'">';

    html_courses  += '<div class="item">';
	html_courses  += '<div class="col-img" style="height: 153px;"> <img src="'+ image[0]+ '" alt="'+ name +'" style="width: 100%; height: 153px; object-fit: cover; border-radius: 15px 15px 0px 0px;" /> </div>';
	html_courses  += '<div class="col-data">';
    html_courses  += '<span class="tag-span">' + $category_name + '</span>';
	html_courses  += '<h3 style="margin-top:15px !important;">'+  __short( name  ,100 )  +'</h3>';
	html_courses  += '<p>'+   __short( short , 200 ) +'</p>';
	html_courses  += '<h5 class="price" style="display: flex; justify-content: flex-start; align-items: center;">';
      if (row_course.price == "0") {
          html_courses  += (lang == "en") ? "FREE" : "مجاني";
      } else {
          html_courses  += '<strong style="color:#000;">' + row_course.price + ' $</strong>';
          html_courses  += ' <span style="text-decoration: line-through; color: gray; font-size: 0.9em; margin-left:5px;">'+row_course.price*2 + '$</span>';
      }
      html_courses  += '</h5>';


    var keyword_lessons = (lang == "en") ? "Lessons" : "الدروس";
    var keyword_btn = (lang == "en") ? "Join Now" : "انضم الان";

	html_courses  += '<div class="more">';
	html_courses  += '<span> <img src="img/user.svg" /> '+ team_name +' </span>';
	html_courses  += '<span> <img src="img/video.svg" /> ' + row_course.count_lessons + ' ' + keyword_lessons +'</span>';
	html_courses  += '</div>';
	html_courses  += '</div>';
	var url_link = lang + '/course-details/'+ row_course.id ;
	html_courses  += '<div><a class="btn btn-out-thrid" href="' + url_link + '">'+ keyword_btn +'</a></div>';
	html_courses  += '</div>';
    html_courses  += '</a>';
	html_courses  += '</div>';


	html_courses_full += '<div class="tp-course-filter-item mb-25 d-flex">';
	html_courses_full += '<div class="tp-course-list-thumb">';
	html_courses_full += '<a href="' + lang + '/course-details/' + row_course.id + '"><img class="course-pink" src="' + image[0] + '" alt="'+ name + '" style="width: 370px; height: 300px; object-fit: cover; border-radius: 8px;"></a>';
	html_courses_full += '</div>';
	html_courses_full += '<div class="tp-course-filter-content">';
	html_courses_full += '<div class="tp-course-filter-tag mb-10">';
	html_courses_full += '<span class="tag-span">' + $category_name + '</span>';
	html_courses_full += '</div>';
	html_courses_full += '<h4 class="tp-course-list-title">';
	html_courses_full += '<a href="' + lang + '/course-details/' + row_course.id + '">' + name + '</a>';
	html_courses_full += '</h4>';
	html_courses_full += '<div class="tp-course-filter-meta">';
	html_courses_full += '<span><img src="' + team_image + '" alt="">'+ team_name +'</span>';

    html_courses_full += '</div>';
	html_courses_full += ' <div class="tp-course-list-p">';
	html_courses_full += '<p>'+ __short( short , 400 ) + '</p>';
	html_courses_full += '</div>';
	html_courses_full += '<div class="tp-course-filter-pricing d-flex align-items-center justify-content-between">';
	html_courses_full += '<div class="tp-course-rating-star">';
	html_courses_full += '<p>5.0<span> /5</span></p>';
	html_courses_full += '<div class="tp-course-rating-icon">';
	html_courses_full += '<i class="fa-solid fa-star"></i>';
	html_courses_full += '<i class="fa-solid fa-star"></i>';
	html_courses_full += '<i class="fa-solid fa-star"></i>';
	html_courses_full += ' <i class="fa-solid fa-star"></i>';
	html_courses_full += '<i class="fa-solid fa-star"></i>';
	html_courses_full += '</div>';
	html_courses_full += '</div>';
	html_courses_full += '<span>';
	if(row_course.price == "0")
	    html_courses_full	+= (lang == "en") ? "FREE" : "مجاني";
    else 
        html_courses_full	+= row_course.price+ " $";
	html_courses_full += '</span>';
	html_courses_full += '</div>';
	html_courses_full += '</div>';
	html_courses_full += '</div>';
}
div_HTMLLoad.innerHTML   = "";
searchContainer.html(html_courses);
searchContainerFull.html(html_courses_full);


            
            
        }, error: function (xhr, textStatus, errorMessage) {
            div_HTMLLoad.innerHTML = "<p class='p_err'>" + arr_message.general.err + "</p>";
        }
     });
     

}