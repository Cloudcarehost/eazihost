const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Backgrounds - remove specific dark hex codes explicitly (ignoring boundaries since they caused issues)
    content = content.replace(/bg-\[\#101010\]/gi, 'bg-white')
                     .replace(/bg-\[\#111111\]/gi, 'bg-white')
                     .replace(/bg-\[\#0a0e17\]/gi, 'bg-white')
                     .replace(/bg-\[\#0b0f19\]/gi, 'bg-white')
                     .replace(/bg-\[\#1C1C1A\]/gi, 'bg-white')
                     .replace(/bg-\[\#1b1b18\]/gi, 'bg-white')
                     .replace(/bg-\[\#0a0a0a\]/gi, 'bg-white')
                     .replace(/bg-\[\#161615\]/gi, 'bg-white')
                     .replace(/bg-\[\#1D0002\]/gi, 'bg-white')
                     .replace(/bg-\[\#eeeeec\]/gi, 'bg-white')
                     .replace(/\bbg-black\b/g, 'bg-white')
                     .replace(/bg-\[\#232323\]/gi, 'bg-white')
                     .replace(/bg-\[\#3E3E3A\]/gi, 'bg-gray-200');

    // Text colors that were missed
    content = content.replace(/text-\[\#eeeeec\]/gi, 'text-gray-900')
                     .replace(/text-\[\#A1A1AA\]/gi, 'text-gray-600')
                     .replace(/text-\[\#EDEDEC\]/gi, 'text-gray-900')
                     .replace(/text-\[\#1b1b18\]/gi, 'text-gray-900')
                     .replace(/text-\[\#1C1C1A\]/gi, 'text-gray-900')
                     .replace(/\btext-white\b/g, 'text-gray-900')
                     .replace(/\btext-gray-200\b/g, 'text-gray-800')
                     .replace(/\btext-gray-300\b/g, 'text-gray-700')
                     .replace(/\btext-gray-400\b/g, 'text-gray-600');

    // Remove dark mode variants entirely since this is a light theme
    content = content.replace(/\bdark:[a-z0-9-\[\]\#]+\b/g, '');

    // Convert orange accents to primary
    content = content.replace(/\borange-500\b/g, 'primary')
                     .replace(/\borange-400\b/g, 'primary')
                     .replace(/\borange-600\b/g, 'primary-hover')
                     .replace(/\borange-300\b/g, 'primary')
                     .replace(/\borange-200\b/g, 'blue-200') 
                     .replace(/\borange-100\b/g, 'blue-100')
                     .replace(/\borange-50\b/g, 'blue-50')
                     .replace(/\bfrom-orange-[0-9]+\b/g, 'from-primary')
                     .replace(/\bvia-orange-[0-9]+\b/g, 'via-primary')
                     .replace(/\bto-orange-[0-9]+\b/g, 'to-primary');

    // Custom text and backgrounds that might be hardcoded to orange or dark grays
    content = content.replace(/text-\[\#F55214\]/gi, 'text-primary')
                     .replace(/bg-\[\#F55214\]/gi, 'bg-primary')
                     .replace(/border-\[\#F55214\]/gi, 'border-primary');

    // Clean up duplicate classes created by the replacements
    content = content.replace(/\bbg-white\s+bg-white\b/g, 'bg-white')
                     .replace(/\btext-gray-900\s+text-gray-900\b/g, 'text-gray-900')
                     .replace(/\s{2,}/g, ' ');

    if (content !== original) {
        fs.writeFileSync(filePath, content);
        console.log(`Updated: ${filePath}`);
    }
}

function walkDir(dir) {
    const files = fs.readdirSync(dir);
    for (const file of files) {
        const fullPath = path.join(dir, file);
        const stat = fs.statSync(fullPath);
        if (stat.isDirectory()) {
            walkDir(fullPath);
        } else if (fullPath.endsWith('.blade.php')) {
            processFile(fullPath);
        }
    }
}

const viewsDir = path.join(__dirname, 'resources', 'views');
walkDir(viewsDir);
console.log('Done fixing white theme and accent color.');
