// Mark lesson as viewed
function markLessonAsViewed(lesson_id, user_id) {
    if(!lesson_id || !user_id || user_id == 0) {
        return;
    }
    
    // Check if already marked as completed to avoid duplicate calls
    if($('#lesson-' + lesson_id).hasClass('list-group-item-success')) {
        console.log('Lesson already marked as viewed');
        return;
    }
    
    $.ajax({
        url: '/api/lesson-viwed-add.php',
        type: 'POST',
        data: {
            token: 'REEMSHWKY',
            lesson_id: lesson_id,
            user_id: user_id
        },
        success: function(response) {
            try {
                var result = JSON.parse(response);
                if(result.message === 'success') {
                    console.log('Lesson marked as viewed');
                    // Update UI to show lesson as completed
                    $('#lesson-' + lesson_id).addClass('list-group-item-success');
                    // Update button appearance
                    var btn = $('#lesson-' + lesson_id).find('.watch-lesson');
                    btn.removeClass('btn-primary').addClass('btn-success');
                    btn.html('<i class="fa fa-check-circle"></i>');
                    updateCourseProgress();
                }
            } catch(e) {
                console.error('Error parsing response:', e);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error marking lesson as viewed:', error);
        }
    });
}

// Update course progress bar
function updateCourseProgress() {
    var totalLessons = $('.list-group-item[id^="lesson-"]').not('.disabled').length; // Only count unlocked lessons
    var completedLessons = $('.list-group-item-success').not('.disabled').length;
    
    if(totalLessons > 0) {
        var progress = Math.round((completedLessons / totalLessons) * 100);
        $('.progress-bar').css('width', progress + '%').attr('aria-valuenow', progress);
        
        // Update progress text
        $('small').filter(function() {
            return $(this).text().includes('lessons completed') || $(this).text().includes('دروس');
        }).html(
            '<span class="en">' + completedLessons + ' of ' + totalLessons + ' lessons completed</span>' +
            '<span class="ar">تم إكمال ' + completedLessons + ' من ' + totalLessons + ' دروس</span>'
        );
        
        // Only reload if truly all accessible lessons are completed and certificate section not already showing
        if(completedLessons === totalLessons && !$('#certificateSection').is(':visible')) {
            console.log('All lessons completed! Reloading to show certificate...');
            setTimeout(function() {
                location.reload();
            }, 2000);
        }
    }
}