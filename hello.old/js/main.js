var arNextOptions = {};

function initAccordion() {
    $(".accordion-title").click(function() {
        var accordion = $(this).parents(".accordion");
        var accordion_body = accordion.find(".accordion-body");
        var height = accordion_body.find(".accordion-body-wrap").outerHeight(true);
        if (accordion.hasClass("accordion_open")) {
            accordion.removeClass("accordion_open");
            accordion_body.css("max-height", 0 + "px");
        } else {
            accordion.addClass("accordion_open");
            accordion_body.css("max-height", height + "px");
        }
    })
    $(".accordion").each(function() {
        var accordion = $(this);
        var accordion_body = accordion.find(".accordion-body");
        var height = accordion_body.find(".accordion-body-wrap").outerHeight(true);
        if (accordion.hasClass("accordion_open")) {
            accordion_body.css("max-height", height + "px");
        }
    })
}
$(document).ready(function() {
    initAccordion();
    BX.message.JS_REQUIRED_LICENSES = '';
});