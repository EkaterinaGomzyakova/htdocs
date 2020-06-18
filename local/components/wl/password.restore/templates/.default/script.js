$(document).ready(function () {
    $('#formForgotPassword').on('submit', 'form', function () {
        $.post('', $(this).serialize(), function (response) {
            $('#formForgotPassword').html(response);
        })
        return false;
    })
    // $('.js-send-again').on('click', function () {
    //     $.get('', {action: 'send_confirm_code'}, function (response) {
    //         $('#modalMainBody').html(response);
    //         $('#modalMain').modal('show');
    //         initPhoneMask();
    //
    //     });
    //     return false;
    // });
});

// $('#modalMainBody').on('submit', 'form', function () {
//     $.post('/local/ajax/restore_password.php', $(this).serialize(), function (response) {
//         $('#modalMainBody').html(response);
//         initPhoneMask();
//         Recaptchafree.reset();
//     });
//     return false;
// });
//
// $('#modalMainBody').on('click', '#btnPROK',function () {
//     location.reload();
// });


