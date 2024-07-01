$(function () {
    const bannerTopSwiper = new Swiper('.banner-top-swiper', {
        direction: 'horizontal',
        loop: true,

        pagination: {
            el: '.banner-top-swiper__pagination',
            clickable: true,
        },

        navigation: {
            nextEl: '.banner-top-swiper__button-next',
            prevEl: '.banner-top-swiper__button-prev',
        }
    });
});
