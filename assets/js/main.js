/**
 * Main JavaScript File
 *
 * This file is for your project-specific JavaScript code.
 * You can use jQuery and functions from utilities.js here.
 *
 * It's loaded in the footer.
 */

(function($) {
    'use strict';

    // Document ready
    $(function() {
        
        // --- Call Utility Functions ---
        
        // Ensure all SVG icon IDs are unique to prevent rendering conflicts
        // when the same icon is used multiple times on the page.
        if (typeof uniquifySvgIds === 'function') {
            uniquifySvgIds();
        }


        // --- Project-Specific Code Goes Below ---

        console.log('Main JS for Landeseiten Design Child theme is loaded.');


    });

})(jQuery);

