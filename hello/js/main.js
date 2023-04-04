$(document).ready(function(){
    $('.questions-ask').on('click', function(e) {
        $(e.target).closest('.questions-question').find('.question-answer').slideDown();
    });
});

function scrollToDavinesForm() {

    let $target = $('.davines_form_content');
    $target.slideDown();

    $('html, body').animate({
        scrollTop: $target.offset().top
    }, 2000);

    return false;
}