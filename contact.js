document.addEventListener('DOMContentLoaded', function() {
  const contactForm = document.getElementById('contact-form');
  
  // Form submission handler
  contactForm.addEventListener('submit', function(event) {
    event.preventDefault();
    
    // Validate form
    if (validateForm()) {
      // Simulate form submission
      simulateSubmission();
    }
  });
  
  // Form validation
  function validateForm() {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const subject = document.getElementById('subject').value.trim();
    const message = document.getElementById('message').value.trim();
    
    // Simple validation
    if (!name || !email || !subject || !message) {
      alert('Please fill in all fields');
      return false;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      alert('Please enter a valid email address');
      return false;
    }
    
    return true;
  }
  
  // Simulate form submission with loading state
  function simulateSubmission() {
    const submitBtn = contactForm.querySelector('.submit-btn');
    const originalBtnText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    submitBtn.disabled = true;
    
    // Simulate API call delay
    setTimeout(function() {
      // Show success popup
      showPopup();
      
      // Reset form
      contactForm.reset();
      
      // Reset button
      submitBtn.innerHTML = originalBtnText;
      submitBtn.disabled = false;
    }, 2000);
  }
  
  // Show popup function
  function showPopup() {
    const popup = document.getElementById('popup');
    popup.style.display = 'flex';
    
    // Close popup when clicking outside
    popup.addEventListener('click', function(e) {
      if (e.target === popup) {
        closePopup();
      }
    });
  }
  
  // Close popup function (also exposed globally)
  window.closePopup = function() {
    document.getElementById('popup').style.display = 'none';
  };
  
  // Add animation to form elements on scroll
  const animateOnScroll = function() {
    const formElements = document.querySelectorAll('.form-group, .contact-method');
    
    formElements.forEach((element, index) => {
      const elementPosition = element.getBoundingClientRect().top;
      const screenPosition = window.innerHeight / 1.3;
      
      if (elementPosition < screenPosition) {
        setTimeout(() => {
          element.style.opacity = '1';
          element.style.transform = 'translateY(0)';
        }, index * 100);
      }
    });
  };
  
  // Set initial state for animation
  document.querySelectorAll('.form-group, .contact-method').forEach(element => {
    element.style.opacity = '0';
    element.style.transform = 'translateY(20px)';
    element.style.transition = 'all 0.5s ease';
  });
  
  // Run animation on load and scroll
  window.addEventListener('load', animateOnScroll);
  window.addEventListener('scroll', animateOnScroll);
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
