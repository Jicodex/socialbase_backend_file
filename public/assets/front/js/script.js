/**
 * মোবাইল মেনু টগল ফাংশন
 * সাইডবার খোলা/বন্ধ করা এবং মেনু আইকন পরিবর্তন করা।
 */
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    
    sidebar.classList.toggle('active');
    menuToggle.classList.toggle('active');
}

/**
 * ফিল্টার বাটন অ্যাক্টিভেশন ফাংশন
 * ক্লিক করা বাটনটিকে Active করে এবং অন্য বাটনগুলো থেকে Active ক্লাস সরিয়ে দেয়।
 * @param {HTMLElement} clickedButton - যে বাটনটিতে ক্লিক করা হয়েছে
 */
function selectTrend(clickedButton) {
    // ১. সকল filter-btn নির্বাচন করা
    const allButtons = document.querySelectorAll('.filter-btn');
    
    // ২. সকল বাটন থেকে 'active' ক্লাস সরানো
    allButtons.forEach(button => {
        button.classList.remove('active');
    });
    
    // ৩. ক্লিক করা বাটনটিতে 'active' ক্লাস যোগ করা
    clickedButton.classList.add('active');
    
    const trendType = clickedButton.getAttribute('data-trend-type');
    console.log(`Trend selected: ${trendType}. Now ready to call backend API.`);
    
    // এখানে আপনি আপনার Laravel প্রজেক্টে ড্যাটা রিলোড করার লজিক (যেমন Axios/Fetch কল) যোগ করতে পারেন।
}

// অন্যান্য ডামি ফাংশন (ডিজাইন ইন্টারেক্টিভ রাখতে):
function connectSocialProfile() {
    alert("Social media connection flow initiated.");
}
function generateEditorialPlan() {
    alert("Editorial Plan Generation triggered for the selected trend.");
}
function downloadPDF() {
    alert("PDF Download initiated.");
}




// ======= Single Copy Page tag Data js Start 
document.addEventListener("DOMContentLoaded", function() {
  const tagContainers = document.querySelectorAll('.copy_tag_data');

  tagContainers.forEach(container => {
    const text = container.textContent;
    
    // Split by comma, remove empty values and trim spaces
    const tags = text.split(',').map(tag => tag.trim()).filter(tag => tag !== '');
    
    // Clear original text
    container.innerHTML = '';
    
    // Create tag spans
    tags.forEach(tag => {
      const span = document.createElement('span');
      span.classList.add('tag');
      span.textContent = tag;
      container.appendChild(span);
    });
  });
});

// ======= Single Copy Page tag Data js End 


// ======= Create tooltip dynamically Start
document.addEventListener("DOMContentLoaded", function() {
  const alertTags = document.querySelectorAll('.alert_tag');

  alertTags.forEach(tag => {
    const message = tag.getAttribute('data-message');
    if (!message) return;

    const tooltip = document.createElement('span');
    tooltip.classList.add('tooltip');
    tooltip.textContent = message;
    tooltip.style.opacity = '0'; // initially hidden
    tooltip.style.pointerEvents = 'none';
    tag.appendChild(tooltip);

    const positionTooltip = () => {
      const rect = tooltip.getBoundingClientRect();
      const tagRect = tag.getBoundingClientRect();
      const screenWidth = window.innerWidth;
      const screenHeight = window.innerHeight;

      // Reset
      tooltip.style.top = '';
      tooltip.style.bottom = '';
      tooltip.style.left = '';
      tooltip.style.right = '';
      tooltip.style.transform = '';

      // Vertical position
      if (tagRect.top >= rect.height + 10) {
        tooltip.style.bottom = '120%';
      } else {
        tooltip.style.top = '120%';
      }

      // Horizontal position
      if (tagRect.left + rect.width / 2 > screenWidth) {
        tooltip.style.left = 'auto';
        tooltip.style.right = '0';
        tooltip.style.transform = 'translateX(0)';
      } else if (tagRect.left - rect.width / 2 < 0) {
        tooltip.style.left = '0';
        tooltip.style.right = 'auto';
        tooltip.style.transform = 'translateX(0)';
      } else {
        tooltip.style.left = '50%';
        tooltip.style.transform = 'translateX(-50%)';
      }
    };

    // position immediately after DOM load
    positionTooltip();

    // show/hide on hover
    tag.addEventListener('mouseenter', () => {
      tooltip.style.opacity = '1';
    });

    tag.addEventListener('mouseleave', () => {
      tooltip.style.opacity = '0';
    });

    // reposition on window resize
    window.addEventListener('resize', positionTooltip);
  });
});

// ======= Create tooltip dynamically End 
