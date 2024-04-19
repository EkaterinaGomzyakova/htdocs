$(document).ready(function () {
    $('.js-brands-first-char').on('click', function (e) {
        e.preventDefault();

        $('.js-brands-first-char').removeClass('active');
        $(this).addClass('active');
        let symb = $(this).data('symb');
        if (symb == 'all') {
            $('.js-partner-item').show();
            return;
        }
        $('.js-partner-item').each(function () {
            let itemSymb = $(this).data('fname');
            if (itemSymb == symb) {
                $(this).show();
            } else {
                $(this).hide();
            }
        })
        return false;
    })

    $('.js-brands-nav-ru').on('click', function () {
        $('.js-brand-nav-en').hide();
        $('.js-brand-nav-ru').show();
        $(this).hide();
        $('.js-brands-nav-en').show();
        return false;
    })

    $('.js-brands-nav-en').on('click', function () {
        $('.js-brand-nav-ru').hide();
        $('.js-brand-nav-en').show();
        $(this).hide();
        $('.js-brands-nav-ru').show();
        return false;
    })
})