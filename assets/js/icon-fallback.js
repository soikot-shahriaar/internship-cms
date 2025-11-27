// Font Awesome Icon Fallback Script
// This script ensures Font Awesome icons work properly

(function() {
    'use strict';
    
    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        // Check if Font Awesome is loaded by testing a specific icon
        setTimeout(function() {
            checkFontAwesome();
        }, 1000); // Wait 1 second for Font Awesome to load
    });
    
    function checkFontAwesome() {
        // Create a test element with Font Awesome
        const testElement = document.createElement('i');
        testElement.className = 'fas fa-test';
        testElement.style.position = 'absolute';
        testElement.style.left = '-9999px';
        document.body.appendChild(testElement);
        
        // Check if the icon is visible (Font Awesome loaded)
        const isFontAwesomeLoaded = testElement.offsetWidth > 0;
        
        // Remove test element
        document.body.removeChild(testElement);
        
        if (!isFontAwesomeLoaded) {
            console.log('Font Awesome not loaded, applying fallback styles');
            applyFallbackStyles();
        } else {
            console.log('Font Awesome loaded successfully');
        }
    }
    
    function applyFallbackStyles() {
        // Add Font Awesome font family to all icon elements
        const iconElements = document.querySelectorAll('[class*="fa-"]');
        
        iconElements.forEach(function(element) {
            // Add Font Awesome font family
            element.style.fontFamily = '"Font Awesome 6 Free", "Font Awesome 6 Pro", "Font Awesome 6 Brands"';
            element.style.fontWeight = '900';
            
            // Ensure proper display
            element.style.display = 'inline-block';
            element.style.width = '1em';
            element.style.height = '1em';
            element.style.verticalAlign = 'middle';
            element.style.textAlign = 'center';
            element.style.lineHeight = '1';
        });
        
        console.log('Fallback styles applied to', iconElements.length, 'icon elements');
    }
    
    // Fallback for immediate replacement if needed
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', checkFontAwesome);
    } else {
        checkFontAwesome();
    }
})();
