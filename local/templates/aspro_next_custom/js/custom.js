$(function () {
    $('.inline-search-show').click(function () {
        $('#title-search-input').focus()
    });

    $('[data-toggle="tooltip"]').tooltip();
    FastClick.attach(document.body);
});

//Ban Yandex Sovetink
(function (open) {
    XMLHttpRequest.prototype.open = function (method, url, async, user, pass) {

        this.addEventListener("readystatechange", function () {
            var parser = document.createElement('a')
            parser.href = url;
            if (parser.hostname == 'sovetnik.market.yandex.ru') {
                this.abort();
            }

        }, false);
        open.call(this, method, url, async, user, pass);
    };
})(XMLHttpRequest.prototype.open);

let needChangePassword = false;
let formValid = false;

$(document).on('input', '#USER_LOGIN_POPUP', checkUser);

function checkUser(){
    if($('#USER_LOGIN_POPUP').val().length > 0){
        let phone = $('#USER_LOGIN_POPUP').val().replace(/\D+/g, "");
        if (phone.length === 11) {
            let formatPhone = '+' + phone;
            $.post('/ajax/wl_check_auth_phone.php', {phone: formatPhone}, function (response) {
                $('#USER_LOGIN_CLEAR').val(response.user_login);
                $('[name="USER_ID"]').val(response.user_id);
                if (response.is_new_user === false) {
                    if (response.need_change_password) {
                        needChangePassword = true;
                    }else {
                        needChangePassword = false;
                    }
                }
                if (needChangePassword) {
                    $('.js-password-block').slideUp();
                    $('.js-new-password-block').slideDown();
                } else {
                    $('.js-new-password-block').slideUp();
                    $('.js-password-block').slideDown();
                }
            }, 'json');
        }
    }
}



$(document).on('submit', '#avtorization-form', function () {
    $('#avtorization-form .js-error').fadeOut();
    if (needChangePassword) {
        let data = {
            PHONE: $('#USER_LOGIN_POPUP').val(),
            USER_ID: $('[name="USER_ID"]').val(),
            NEW_USER_PASSWORD: $('[name="NEW_USER_PASSWORD"]').val(),
            NEW_USER_PASSWORD_CONFIRM: $('[name="NEW_USER_PASSWORD_CONFIRM"]').val(),
            type: 'send'
        };
        if(formValid){
            data.type = 'confirm';
            data.CODE = $('#LOGIN_CONFIRM_CODE').val();
            $.post('/ajax/wl_change_password.php', data, function (response) {
                if (response.success) {
                    location.reload();
                } else {
                    $('#avtorization-form .js-error').html(response.error).fadeIn();
                }
            }, 'json');
        }else {
            $.post('/ajax/wl_change_password.php', data, function (response) {
                if (response.success) {
                    $('.js-login-block').fadeOut();
                    $('.js-password-block').fadeOut();
                    $('.js-new-password-block').fadeOut();
                    $('.js-sms-code').fadeIn();
                    formValid = true;
                } else {
                    $('#avtorization-form .js-error').html(response.error).fadeIn();
                }
            }, 'json');
        }

    } else {
        $.post($(this).attr('action'), $(this).serialize(), function (html) {
            if ($(html).find('.alert').length) {
                $('#ajax_auth').html( html );
            }else {
                location.reload();
            }
        });

    }
    return false;
});

function InitPhoneMask() {
    $('input.phone').inputmask("+7 (999) 999-99-99");
}