//Date Time Function
function updateDateTime() {
            const now = new Date();
            
            // Get day of the week
            const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const dayName = days[now.getDay()];
            
            // Get month name
            const months = ['January', 'February', 'March', 'April', 'May', 'June',
                          'July', 'August', 'September', 'October', 'November', 'December'];
            const monthName = months[now.getMonth()];
            
            // Format date
            const day = now.getDate();
            const year = now.getFullYear();
            const dateString = `${monthName} ${day}, ${year}`;
            
            // Format time in 12-hour format
            let hours = now.getHours();
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const seconds = now.getSeconds().toString().padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';
            
            hours = hours % 12;
            hours = hours ? hours : 12; // 0 should be 12
            const hoursFormatted = hours.toString().padStart(2, '0');
            
            const timeString = `${hoursFormatted}:${minutes}:${seconds} ${ampm}`;
            
            // Update the display
            const displayElement = document.getElementById('datetime-display');
            displayElement.textContent = `${dayName} | ${dateString} | ${timeString}`;
        }
        
        // Update immediately when page loads
        updateDateTime();
        
        // Update every second
        setInterval(updateDateTime, 1000);


// Mobile menu functionality
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('nav-menu');
const navClose = document.getElementById('nav-close');

// Show mobile menu
if (hamburger && navMenu) {
    hamburger.addEventListener('click', () => {
        navMenu.classList.remove('translate-x-full');
        navMenu.classList.add('translate-x-0');
        document.body.style.overflow = 'hidden';
    });
}

// Hide mobile menu
function closeMobileMenu() {
    if (navMenu) {
        navMenu.classList.add('translate-x-full');
        navMenu.classList.remove('translate-x-0');
        document.body.style.overflow = 'auto';
    }
}

if (navClose) {
    navClose.addEventListener('click', closeMobileMenu);
}

// Page navigation system
function initializePageNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');
    const mNavLinks = document.querySelectorAll('.m-nav-link');
    
    // Get current page from URL
    const currentPath = window.location.pathname;
    const currentPage = currentPath.split('/').pop() || 'index.php';
    
    // Function to set active state based on current page
    function setActiveState() {
        // Remove active classes from all links first
        [...navLinks, ...mNavLinks].forEach(link => {
            if (link.classList.contains('nav-link')) {
                // Desktop navigation
                link.classList.remove('text-[#009000]', 'border-[#009000]');
                link.classList.add('text-black', 'border-transparent');
            } else {
                // Mobile navigation
                link.classList.remove('text-[#009000]', 'bg-green-50');
                link.classList.add('text-black');
            }
        });
        
        // Set active state for current page
        [...navLinks, ...mNavLinks].forEach(link => {
            const href = link.getAttribute('href');
            if (!href) return;
            
            const linkPage = href.split('/').pop();
            
            // Check if this link matches the current page
            if (linkPage === currentPage || 
                (currentPage === '' && linkPage === 'index.php') ||
                (currentPage === 'index.html' && linkPage === 'index.php')) {
                
                if (link.classList.contains('nav-link')) {
                    // Desktop active state - green text and underline
                    link.classList.remove('text-black', 'border-transparent');
                    link.classList.add('text-[#009000]', 'border-[#009000]');
                } else {
                    // Mobile active state - green text and background
                    link.classList.remove('text-black');
                    link.classList.add('text-[#009000]', 'bg-green-50');
                }
            }
        });
    }
    
    // Set active state when page loads
    setActiveState();
    
    // Handle desktop navigation clicks - NO preventDefault(), allow normal navigation
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Don't prevent default - let the browser navigate to the page
            const href = link.getAttribute('href');
            
            // Optional: Add visual feedback that link was clicked
            link.style.opacity = '0.7';
            setTimeout(() => {
                link.style.opacity = '1';
            }, 150);
            
            // Browser will automatically navigate to href (about.php, services.php, etc.)
        });
    });
    
    // Handle mobile navigation clicks - close menu and navigate
    mNavLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Don't prevent default - let the browser navigate to the page
            const href = link.getAttribute('href');
            
            // Close mobile menu before navigation
            closeMobileMenu();
            
            // Optional: Add visual feedback
            link.style.opacity = '0.7';
            setTimeout(() => {
                link.style.opacity = '1';
            }, 150);
            
            // Browser will automatically navigate to href
        });
    });
}

// Close mobile menu when clicking outside
document.addEventListener('click', (e) => {
    if (navMenu && hamburger && 
        !navMenu.contains(e.target) && 
        !hamburger.contains(e.target)) {
        closeMobileMenu();
    }
});

// Close mobile menu on window resize to desktop
window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) {
        closeMobileMenu();
    }
});

// Close mobile menu with Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeMobileMenu();
    }
});

// Profile dropdown functionality (if it exists)
const userMenuButton = document.getElementById('userMenuButton');
const userDropdown = document.getElementById('userDropdown');
const closeDropdown = document.getElementById('closeDropdown');

if (userMenuButton && userDropdown) {
    // Toggle dropdown when clicking the user button
    userMenuButton.addEventListener('click', (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle('hidden');
    });
    
    // Close dropdown when clicking the X button
    if (closeDropdown) {
        closeDropdown.addEventListener('click', (e) => {
            e.stopPropagation();
            userDropdown.classList.add('hidden');
        });
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!userDropdown.contains(e.target) && !userMenuButton.contains(e.target)) {
            userDropdown.classList.add('hidden');
        }
    });
    
    // Close dropdown when pressing Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            userDropdown.classList.add('hidden');
        }
    });
}

// Initialize everything when page loads
document.addEventListener('DOMContentLoaded', initializePageNavigation);