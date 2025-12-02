jQuery(document).ready(function($) {
    var searchInput     = $('#search-input');
    var searchResults   = $('#search-results');
    var loadingSpinner  = $('#loading-search');
    let lang_val  = $('#lang_val').val();

    searchInput.on('keyup', function() {
        var searchTerm = searchInput.val();
        if (searchTerm.length >= 3) {
            loadingSpinner.show();

            $.ajax({
                url     : url.searchCourses(),
                type: 'POST',
                data: {
                    token       : token.getToken(),
                    search_term : searchTerm,
                    lang        : lang_val,
                },
                success: function(response) {
                    var objdata = JSON.parse(response);
                    objmsg  = objdata.message;
                    objdata = objdata.data;

                    searchResults.html(objdata);
                    
                    searchResults.show();
                    loadingSpinner.hide();
                }
            });
        } else {
            searchResults.hide();
            loadingSpinner.hide();
        }
    });
    $("#btn-search-header").click(function() {
        location.href= lang_val + "/courses/?q=" + searchInput.val();
    });

    $('#search-input').keypress(function(event){
	
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if(keycode == '13'){
            location.href= url_image + lang_val + "/courses/?q=" + searchInput.val();
        }
    
    });

    $(document).on('click', function(event) {
        if (!$(event.target).closest('#search-input, #search-results').length) {
            searchResults.hide();
        }
    });
});
