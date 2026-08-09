const fs = require('fs');
let html = fs.readFileSync('resources/views/hosting/vps.blade.php', 'utf8');

// Replace backgrounds in all <section> tags with bg-[#101010]
html = html.replace(/<section class="([^"]*)"/g, (match, classes) => {
    // Remove existing background classes
    let newClass = classes.replace(/bg-\[[^\]]+\]/g, '')
                          .replace(/bg-[a-z]+-[0-9]+(\/[0-9]+)?/g, '')
                          .replace(/\s+/g, ' ')
                          .trim();
    return `<section class="bg-[#101010] ${newClass}"`;
});

// Write the modified HTML back
fs.writeFileSync('resources/views/hosting/vps.blade.php', html);
console.log('Background updated successfully.');
