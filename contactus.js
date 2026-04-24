const mobileMenu = document.getElementById("mobile-menu");
    const navLinks = document.getElementById("nav-links");

    mobileMenu.addEventListener("click", () => {
      navLinks.classList.toggle("active");
    });

    // Optional: close menu on link click
    document.querySelectorAll(".nav-links a, .nav-links button").forEach(link => {
      link.addEventListener("click", () => {
        navLinks.classList.remove("active");
      });
    });

    // Highlight clicked nav item
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
      document.querySelectorAll('.nav-links a').forEach(item => item.classList.remove('active'));
      link.classList.add('active');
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
