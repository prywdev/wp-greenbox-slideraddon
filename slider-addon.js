jQuery(document).ready(function ($) {
  if (typeof Swiper !== "undefined") {
    $(".green-box-slider-addon").each(function () {
      const delay = parseInt($(this).attr("data-delay")) || 10000;
      new Swiper(this, {
        loop: true,
        pagination: {
          el: $(this).find(".swiper-pagination")[0],
          clickable: true,
        },
        navigation: {
          nextEl: $(this).find(".swiper-button-next")[0],
          prevEl: $(this).find(".swiper-button-prev")[0],
        },
        autoplay: {
          delay: delay,
          disableOnInteraction: false,
        },
        slidesPerView: 1,
        spaceBetween: 10,
      });
    });
  }
});
