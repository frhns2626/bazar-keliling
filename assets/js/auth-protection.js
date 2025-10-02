/**
 * Authentication Protection Script
 * Prevents browser back/forward navigation issues
 */

// Prevent browser back/forward navigation issues for authenticated pages
document.addEventListener('DOMContentLoaded', function() {
    // Disable browser cache
    if (window.history && window.history.pushState) {
        window.history.pushState('forward', null, './');
        window.addEventListener('popstate', function() {
            window.history.pushState('forward', null, './');
        });
    }
    
    // Prevent back button issues
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
    
    // Set session flag
    sessionStorage.setItem('authenticated', 'true');
});

// Override browser back functionality
history.pushState(null, null, location.href);
window.addEventListener('popstate', function() {
    history.pushState(null, null, location.href);
});

// Check authentication status periodically
function checkAuthStatus() {
    // Determine the correct path based on current location
    const basePath = window.location.pathname.includes('/') && !window.location.pathname.endsWith('/') 
        ? '../' : '';
    
    fetch(basePath + 'includes/check_session.php')
        .then(response => response.json())
        .then(data => {
            if (!data.authenticated) {
                sessionStorage.clear();
                window.location.replace(basePath + 'index.php');
            }
        })
        .catch(() => {
            // If check fails, redirect to login
            sessionStorage.clear();
            window.location.replace(basePath + 'index.php');
        });
}

// Check authentication status on page visibility change
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        checkAuthStatus();
    }
});

// Check authentication status every 5 minutes
setInterval(checkAuthStatus, 300000); // 5 minutes

// Prevent right-click context menu (optional security measure)
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
});

// Prevent F12, Ctrl+Shift+I, Ctrl+U (optional security measure)
document.addEventListener('keydown', function(e) {
    // F12
    if (e.keyCode === 123) {
        e.preventDefault();
        return false;
    }
    // Ctrl+Shift+I
    if (e.ctrlKey && e.shiftKey && e.keyCode === 73) {
        e.preventDefault();
        return false;
    }
    // Ctrl+U
    if (e.ctrlKey && e.keyCode === 85) {
        e.preventDefault();
        return false;
    }
});
