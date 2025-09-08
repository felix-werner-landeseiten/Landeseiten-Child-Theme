/**
 * Utility Functions
 *
 * This file is for your reusable helper functions that you use
 * from project to project.
 *
 * This script is loaded before main.js.
 */

/**
 * Finds all SVG elements on the page and ensures that their internal IDs
 * for gradients, clip paths, masks, etc., are unique. This prevents
 * conflicts when the same SVG icon is used multiple times on a single page.
 */
function uniquifySvgIds() {
  const svgs = document.querySelectorAll('svg');

  svgs.forEach((svg, index) => {
    // Generate a unique suffix for each SVG instance on the page.
    const suffix = '-' + index + '-' + Math.random().toString(36).substring(2, 8);
    const idMap = {};

    // 1. Find all elements with an ID and update them with the unique suffix.
    svg.querySelectorAll('[id]').forEach(element => {
      const oldId = element.id;
      const newId = oldId + suffix;
      element.id = newId;
      idMap[oldId] = newId;
    });

    // 2. Find all references to those IDs and update them.
    const elementsWithRefs = svg.querySelectorAll(
      '[clip-path], [fill*="url(#"], [stroke*="url(#"], [mask], [filter], [marker-start], [marker-mid], [marker-end], use[*|href]'
    );
    
    elementsWithRefs.forEach(element => {
      // Attributes that use url(#id) syntax
      const urlAttributes = ['clip-path', 'fill', 'stroke', 'mask', 'filter', 'marker-start', 'marker-mid', 'marker-end'];
      urlAttributes.forEach(attr => {
        const value = element.getAttribute(attr);
        if (value && value.includes('url(#')) {
          const idMatch = value.match(/url\(#([^)]+)\)/);
          if (idMatch && idMap[idMatch[1]]) {
            const newRef = `url(#${idMap[idMatch[1]]})`;
            element.setAttribute(attr, newRef);
          }
        }
      });

      // Handle <use> tags with href or xlink:href
      const href = element.getAttribute('href') || element.getAttribute('xlink:href');
      if (href && href.startsWith('#')) {
        const id = href.substring(1);
        if (idMap[id]) {
          const newHref = '#' + idMap[id];
          if (element.getAttribute('href')) {
            element.setAttribute('href', newHref);
          }
          if (element.getAttribute('xlink:href')) {
            element.setAttribute('xlink:href', newHref);
          }
        }
      }
    });
  });
}

