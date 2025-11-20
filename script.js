// Trigger animation when section comes into view
const observer = new IntersectionObserver((entries) => {
	entries.forEach(entry => {
		if (entry.isIntersecting) {
			entry.target.classList.add('animate');
			observer.unobserve(entry.target); // animate only once
		}
	});
}, { threshold: 0.5 });

// Observe all gradient text elements
document.querySelectorAll('.gradient-text').forEach(el => {
	observer.observe(el);
});

window.addEventListener("load", () => {
    setTimeout(() => {
        document.querySelectorAll(".wait-for-few").forEach(el => {
            el.classList.add("animate");
        });
    }, 1000);
})

// Sticky shrink header JS for Astra
document.addEventListener("scroll", function () {
  const header = document.querySelector(".main-header-bar");
  if (!header) return;

  if (window.scrollY > 80) {
    header.classList.add("is-sticky");
  } else {
    header.classList.remove("is-sticky");
  }
});

jQuery(document).ready(function($) {
    // Function to update the video area based on screen size
    function updateVideoArea() {
        const isMobile = window.innerWidth <= 767;

        $('.cea-accordion-item.active').each(function() {
            var item = $(this);
            var video = item.data('video');

            if (video) {
                var newHtml = `
                    <div id="graphic-container">
                        <div class="phone-box">
                            <video width="500" autoplay muted loop playsinline>
                                <source src="${video}" type="video/mp4">
                            </video>
                        </div>
                        <img src="/wp-content/uploads/2025/11/Dot-Container.svg" class="dots-pattern">
                        <img src="/wp-content/uploads/2025/11/Avatar-Video-1.svg" class="icon icon-top">
                        <img src="/wp-content/uploads/2025/11/Avatar-Video-2.svg" class="icon icon-bottom">
                    </div>
                `;
                
                if (isMobile) {
                    $('.cea-accordion-mobile').html(newHtml);
                } else {
                    $('.cea-accordion-left').html(newHtml);
                }
            }
        });
    }

    // Accordion item click behavior
    $('.cea-accordion-title').on('click', function() {
        var item = $(this).closest('.cea-accordion-item');

        // Accordion open/close
        $('.cea-accordion-item').removeClass('active');
        $('.cea-accordion-desc').slideUp();
        item.addClass('active');
        item.find('.cea-accordion-desc').slideDown();

        // Update video area after the click
        updateVideoArea();
    });

    // Handle mobile/desktop accordion layout
    function updateAccordionForMobile() {
        const isMobile = window.innerWidth <= 767;

        if (isMobile) {
            if (jQuery('.cea-accordion-left').length > 0) {
                jQuery('.cea-accordion-left').removeClass('cea-accordion-left').addClass('cea-accordion-mobile');
            }
            if (jQuery('.cea-accordion-mobile').length > 0 &&
                jQuery('.cea-accordion-item.active').length > 0) {
                jQuery('.cea-accordion-mobile').insertAfter(jQuery('.cea-accordion-item.active'));
            }
        } else {
            if (jQuery('.cea-accordion-mobile').length > 0) {
                jQuery('.cea-accordion-mobile').removeClass('cea-accordion-mobile').addClass('cea-accordion-left');
				jQuery('.cea-accordion-left').insertBefore(jQuery('.cea-accordion-right'));
            }
        }
    }

    // Initial load
    updateAccordionForMobile();
    updateVideoArea(); // Update video area initially

    // Re-run on window resize
    $(window).on('resize', function() {
        updateAccordionForMobile();
        updateVideoArea(); // Update video area when screen size changes
    });

    // Also call this function after accordion item click for mobile view adjustment
    jQuery('.cea-accordion-title').on('click', function () {
        setTimeout(() => {
            updateAccordionForMobile();
        }, 10);
    });
});


// jQuery(document).ready(function($) {
// 	$('.cea-accordion-title').on('click', function() {

// 		var item = $(this).closest('.cea-accordion-item');

// 		// Accordion open/close
// 		$('.cea-accordion-item').removeClass('active');
// 		$('.cea-accordion-desc').slideUp();
// 		item.addClass('active');
// 		item.find('.cea-accordion-desc').slideDown();

// 		// Update video area
// 		var video = item.data('video');

// 		if (video) {
// 			var newHtml = `
// 				<div id="graphic-container">
// 					<div class="phone-box">
// 						<video width="500" autoplay muted loop playsinline>
// 							<source src="${video}" type="video/mp4">
// 						</video>
// 					</div>
// 					<img src="/wp-content/uploads/2025/11/Dot-Container.svg" class="dots-pattern">
// 					<img src="/wp-content/uploads/2025/11/Avatar-Video-1.svg" class="icon icon-top">
// 					<img src="/wp-content/uploads/2025/11/Avatar-Video-2.svg" class="icon icon-bottom">
// 				</div>
// 			`;
// 			const isMobile = window.innerWidth <= 767;

//           	if (isMobile) {
// 			    $('.cea-accordion-mobile').html(newHtml);
// 			}else{
// 				$('.cea-accordion-left').html(newHtml);
// 			}
// 		}
// 	});
// });

// document.addEventListener("DOMContentLoaded", () => {

//     function updateAccordionForMobile() {
//         const isMobile = window.innerWidth <= 767;

//         if (isMobile) {
//             if (jQuery('.cea-accordion-left').length > 0) {
//                 jQuery('.cea-accordion-left').removeClass('cea-accordion-left').addClass('cea-accordion-mobile');
//             }
//             if (jQuery('.cea-accordion-mobile').length > 0 &&
//                 jQuery('.cea-accordion-item.active').length > 0) {
//                 jQuery('.cea-accordion-mobile').insertAfter(jQuery('.cea-accordion-item.active'));
//             }
//         } else {
//             if (jQuery('.cea-accordion-mobile').length > 0) {
// 				jQuery('.cea-accordion-mobile').removeClass('cea-accordion-mobile').addClass('cea-accordion-left');
//             }
//         }
//     }
//     updateAccordionForMobile();

//     jQuery('.cea-accordion-title').on('click', function () {
//         setTimeout(() => {
//             updateAccordionForMobile();
//         }, 10);
//     });

// });


