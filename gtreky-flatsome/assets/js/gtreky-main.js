(function ($) {
  'use strict';

  /* ── Sticky Header ── */
  const $header = $('#header');
  const $body   = $('body');

  $(window).on('scroll', function () {
    const scrollY = $(this).scrollTop();
    if (scrollY > 80) {
      $header.addClass('sticky');
      $body.addClass('header-sticky');
    } else {
      $header.removeClass('sticky');
      $body.removeClass('header-sticky');
    }
  });

  /* ── Animated Counter ── */
  function animateCounter($el) {
    const target   = parseInt($el.data('target'), 10);
    const duration = 2000;
    const step     = 50;
    const increment = target / (duration / step);
    let current = 0;

    const timer = setInterval(function () {
      current += increment;
      if (current >= target) {
        clearInterval(timer);
        current = target;
      }
      $el.text(Math.floor(current).toLocaleString('vi-VN'));
    }, step);
  }

  // Trigger counter when stats section enters viewport
  const $stats = $('.stat-number[data-target]');
  if ($stats.length) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCounter($(entry.target));
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    $stats.each(function () { observer.observe(this); });
  }

  /* ── Smooth Scroll ── */
  $('a[href^="#"]').on('click', function (e) {
    const target = $(this.getAttribute('href'));
    if (target.length) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: target.offset().top - 90 }, 600);
    }
  });

  /* ── Hero Parallax ── */
  const $heroBg = $('.gtreky-hero-bg');
  if ($heroBg.length) {
    $(window).on('scroll', function () {
      const scrolled = $(this).scrollTop();
      $heroBg.css('transform', 'translateY(' + scrolled * 0.3 + 'px)');
    });
  }

  /* ── Tour Search AJAX ── */
  $('#gtreky-search-form').on('submit', function (e) {
    e.preventDefault();
    const formData = $(this).serialize();
    const $results = $('#tour-results');

    $results.addClass('loading').html('<div class="gtreky-spinner"></div>');

    $.ajax({
      url: gtrekyData.ajaxUrl,
      type: 'POST',
      data: formData + '&action=gtreky_search_tours&nonce=' + gtrekyData.nonce,
      success: function (res) {
        $results.removeClass('loading').html(res.data || res);
      },
      error: function () {
        $results.removeClass('loading').html('<p>Có lỗi xảy ra. Vui lòng thử lại.</p>');
      },
    });
  });

  /* ── Testimonials Slider ── */
  if ($.fn.slick) {
    $('.testimonials-slider').slick({
      dots: true,
      arrows: false,
      infinite: true,
      speed: 500,
      autoplay: true,
      autoplaySpeed: 5000,
      slidesToShow: 3,
      slidesToScroll: 1,
      responsive: [
        { breakpoint: 1024, settings: { slidesToShow: 2 } },
        { breakpoint: 600,  settings: { slidesToShow: 1 } },
      ],
    });
  }

  /* ── Destination Hover ── */
  $('.destination-card').on('mouseenter', function () {
    $(this).find('.destination-overlay').css('background',
      'linear-gradient(to top, rgba(0,119,182,0.75) 0%, transparent 60%)');
  }).on('mouseleave', function () {
    $(this).find('.destination-overlay').css('background',
      'linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 60%)');
  });

  /* ── Mobile Menu Toggle ── */
  $('.gtreky-mobile-toggle').on('click', function () {
    $('.gtreky-mobile-nav').toggleClass('active');
    $(this).toggleClass('active');
  });

  /* ── Animate on scroll (AOS fallback) ── */
  if (typeof AOS === 'undefined') {
    const fadeEls = document.querySelectorAll('.animate-fadein');
    if (fadeEls.length) {
      const fadeObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.style.opacity   = '1';
            entry.target.style.transform = 'translateY(0)';
            fadeObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });

      fadeEls.forEach(function (el) {
        el.style.opacity   = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        fadeObserver.observe(el);
      });
    }
  }

  /* ── Wishlist toggle ── */
  $(document).on('click', '.tour-card-wishlist', function () {
    $(this).toggleClass('active');
    const icon = $(this).find('i');
    icon.toggleClass('far fa-heart fas fa-heart');
  });

}(jQuery));
