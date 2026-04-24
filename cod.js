document.addEventListener('DOMContentLoaded', function() {
    // Preloader
    window.addEventListener('load', function() {
        const preloader = document.querySelector('.preloader');
        setTimeout(() => {
            preloader.style.opacity = '0';
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500);
        }, 1000);
    });

    // Initialize particles.js
    if (document.getElementById('particles-js')) {
        particlesJS('particles-js', {
            particles: {
                number: { value: 80, density: { enable: true, value_area: 800 } },
                color: { value: "#ffffff" },
                shape: { type: "circle" },
                opacity: { value: 0.5, random: true },
                size: { value: 3, random: true },
                line_linked: { enable: true, distance: 150, color: "#ffffff", opacity: 0.3, width: 1 },
                move: { enable: true, speed: 3, direction: "none", random: true, straight: false, out_mode: "out" }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: { enable: true, mode: "repulse" },
                    onclick: { enable: true, mode: "push" }
                }
            }
        });
    }

    // Animate on scroll
    const animateOnScroll = function() {
        const elements = document.querySelectorAll('.animate-on-scroll');
        
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            const delay = element.dataset.delay || 0;
            
            if (elementPosition < windowHeight - 100) {
                setTimeout(() => {
                    element.classList.add('animate');
                    
                    // Animate counting numbers
                    if (element.classList.contains('stat-number') && element.dataset.count) {
                        animateCount(element);
                    }
                }, delay * 1000);
            }
        });
    };

    // Count animation for stats
    const animateCount = function(element) {
        const target = parseInt(element.dataset.count);
        const suffix = element.textContent.match(/[+%]/)?.[0] || '';
        const duration = 2000;
        const start = 0;
        const increment = target / (duration / 16);
        let current = start;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                clearInterval(timer);
                current = target;
            }
            element.textContent = Math.floor(current) + suffix;
        }, 16);
    };

    // Initialize scroll animation
    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Run once on load

    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
});


// Track button functionality
const trackBtn = document.querySelector('.heat-track-button'); // updated
const trackBox = document.getElementById('heat-trackingBox');  // updated
const input = document.getElementById('heat-trackingInput');   // updated

trackBtn.addEventListener('click', () => {
  trackBox.style.display = trackBox.style.display === 'block' ? 'none' : 'block';
  resetInputStyle();
});

function checkTracking() {
  const trackingNumber = input.value.trim();

  if (trackingNumber === 'ABC123') {
    window.location.href = 'newpage.html'; // replace with your actual page
  } else {
    input.style.border = '1px solid red';
    input.style.color = 'red';
    input.placeholder = 'Enter Your Tracking Number';
  }
}

function resetInputStyle() {
  input.style.border = '1px solid #ccc';
  input.style.color = 'black';
  input.placeholder = 'Enter Your Tracking Number';
}

// Optional duplicate toggle – only needed if you're using a separate button with ID="trackButton"
// If you're **only** using `.heat-track-button`, remove this part.
document.getElementById('trackButton')?.addEventListener('click', function () {
  trackBox.style.display = trackBox.style.display === 'block' ? 'none' : 'block';
});

// Close tracking box when clicking outside
document.addEventListener('click', function(event) {
  const trackButton = document.querySelector('.heat-track-button'); // updated

  if (
    event.target !== trackButton &&
    !trackButton.contains(event.target) &&
    event.target !== trackBox &&
    !trackBox.contains(event.target)
  ) {
    trackBox.style.display = 'none';
  }
});
