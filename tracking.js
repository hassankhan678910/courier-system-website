// Animate progress bars on page load
document.addEventListener('DOMContentLoaded', function() {
    // Main progress bar animation
    setTimeout(function() {
        document.querySelector('.progress-bar').style.width = '60%';
    }, 300);
    
    // Timeline progress bar animation
    setTimeout(function() {
        document.querySelector('.timeline-progress .progress-bar').style.height = '60%';
    }, 500);
    
    // Add animation to tracking items
    const items = document.querySelectorAll('.tracking-item');
    items.forEach((item, index) => {
        setTimeout(() => {
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        }, 200 * index);
    });

    // Simulate package movement on map
    const marker = document.querySelector('.map-marker');
    let pos = 60;
    let direction = 1;
    
    function animateMarker() {
        pos += direction;
        if (pos > 80 || pos < 40) direction *= -1;
        marker.style.left = pos + '%';
        requestAnimationFrame(animateMarker);
    }
    
    setTimeout(animateMarker, 1000);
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
