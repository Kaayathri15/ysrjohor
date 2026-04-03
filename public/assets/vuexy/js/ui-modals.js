/**
 * UI Modals
 */

'use strict';

(function () {
  // Animation Dropdown
  const animationDropdown = document.querySelector('#animation-dropdown'),
    animationModal = document.querySelector('#animationModal');
  if (animationDropdown) {
    animationDropdown.onchange = function () {
      animationModal.classList = '';
      animationModal.classList.add('modal', 'animate__animated', this.value);
    };
  }

  // On hiding modal, remove iframe video/audio to stop playing
  const youTubeModal = document.querySelector('#youTubeModal'),
    youTubeModalVideo = youTubeModal.querySelector('iframe');
  youTubeModal.addEventListener('hidden.bs.modal', function () {
    youTubeModalVideo.setAttribute('src', '');
  });

  // Function to get and auto play youTube video
  const autoPlayYouTubeModal = function () {
    const modalTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="modal"]'));
    modalTriggerList.map(function (modalTriggerEl) {
      modalTriggerEl.onclick = function () {
        const theModal = this.getAttribute('data-bs-target'),
          videoSRC = this.getAttribute('data-theVideo'),
          videoSRCauto = `${videoSRC}?autoplay=1`,
          modalVideo = document.querySelector(`${theModal} iframe`);
        if (modalVideo) {
          modalVideo.setAttribute('src', videoSRCauto);
        }
      };
    });
  };

  // Calling function on load
  autoPlayYouTubeModal();

  // Onboarding modal carousel height animation - Optimized to prevent forced reflows
  document.querySelectorAll('.carousel').forEach(carousel => {
    carousel.addEventListener('slide.bs.carousel', event => {
      // Ensure next slide exists
      if (!event.relatedTarget) {
        console.error('Next slide not found');
        return;
      }
      
      // Batch reads and writes to prevent forced reflow
      if (typeof window.batchDOM !== 'undefined') {
        var relatedTarget = event.relatedTarget;
        var carouselParent = carousel.querySelector('.active.carousel-item')?.parentElement;
        
        if (!carouselParent) return;
        
        window.batchDOM.execute(
          // Read phase: get all layout properties
          function() {
            var nextHeight = Math.max(
              relatedTarget.offsetHeight,
              relatedTarget.scrollHeight,
              relatedTarget.getBoundingClientRect().height
            );
            var currentHeight = carouselParent.offsetHeight;
            
            // Store for write phase
            carouselParent._animationData = {
              currentHeight: currentHeight,
              nextHeight: nextHeight
            };
          },
          // Write phase: apply animation
          function() {
            if (carouselParent._animationData) {
              var data = carouselParent._animationData;
              if (data.nextHeight > 0) {
                carouselParent.animate([
                  { height: data.currentHeight + 'px' }, 
                  { height: data.nextHeight + 'px' }
                ], {
                  duration: 500,
                  easing: 'ease',
                  fill: 'forwards'
                });
              }
              delete carouselParent._animationData;
            }
          }
        );
      } else {
        // Fallback: use double requestAnimationFrame to batch reads/writes
        requestAnimationFrame(() => {
          // Read phase
          const nextHeight = Math.max(
            event.relatedTarget.offsetHeight,
            event.relatedTarget.scrollHeight,
            event.relatedTarget.getBoundingClientRect().height
          );
          const carouselParent = carousel.querySelector('.active.carousel-item')?.parentElement;
          
          if (nextHeight > 0 && carouselParent) {
            const currentHeight = carouselParent.offsetHeight;
            
            // Write phase in next frame
            requestAnimationFrame(() => {
              carouselParent.animate([
                { height: currentHeight + 'px' }, 
                { height: nextHeight + 'px' }
              ], {
                duration: 500,
                easing: 'ease',
                fill: 'forwards'
              });
            });
          }
        });
      }
    });
  });
})();
