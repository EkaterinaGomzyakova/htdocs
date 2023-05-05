$(document).ready(function(){
	$('.owl-carousel').owlCarousel({
		loop: true,
		margin: 10,
		nav: true,
		autopWidth: true,
		navText: [
			'<div class="flex-nav-next"><a class="flex-next" href="#"></a></div>',
			'<div class="flex-nav-prev"><a class="flex-prev" href="#"></a></div>'
		],
		responsive:{
			0:{
				items:1
			},
			280:{
				items:2
			}
		}
	});
});