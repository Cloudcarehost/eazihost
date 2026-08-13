const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Remove or fix inline dark styles that were overriding tailwind classes
    content = content.replace(/style="[^"]*background:\s*rgba\(\s*(?:30,\s*41,\s*59|11,\s*15,\s*25|0,\s*0,\s*0)[^"]*"/gi, '')
                     .replace(/style="[^"]*background:\s*\#1e293b[^"]*"/gi, '')
                     .replace(/background:\s*rgba\(\s*30,\s*41,\s*59[^;]+;/gi, 'background: #ffffff;')
                     .replace(/background:\s*\#1e293b;/gi, 'background: #ffffff;')
                     .replace(/background-color:\s*\#[0-9a-fA-F]+;/gi, '')
                     .replace(/border-color:\s*rgba\(\s*55,\s*65,\s*81.*?\)/gi, 'border-color: rgba(229, 231, 235, 1)');

    // Additional dark mode hardcodes
    content = content.replace(/bg-\[\#1e293b\]/gi, 'bg-white')
                     .replace(/bg-slate-800(?:\/\d+)?/g, 'bg-gray-50')
                     .replace(/bg-slate-900(?:\/\d+)?/g, 'bg-gray-100')
                     .replace(/bg-gray-800(?:\/\d+)?/g, 'bg-gray-50')
                     .replace(/bg-gray-900(?:\/\d+)?/g, 'bg-gray-100');

    // Fix remaining text colors that might have been skipped or reintroduced
    content = content.replace(/\btext-white\b/g, 'text-gray-900')
                     .replace(/\btext-gray-300\b/g, 'text-gray-700')
                     .replace(/\btext-gray-400\b/g, 'text-gray-600')
                     .replace(/\btext-gray-200\b/g, 'text-gray-800');

    // Change logos to the standard one which is usually for light background (assuming logo.png is dark text)
    content = content.replace(/cloudcare-logo\.png/g, 'logo.png')
                     .replace(/cloudcare-logo-white\.png/g, 'logo.png');

    // Clean up duplicate style attributes that might have been left empty
    content = content.replace(/style=""/g, '');
    
    // Fix any remaining orange text colors
    content = content.replace(/text-orange-500/g, 'text-primary')
                     .replace(/text-orange-400/g, 'text-primary')
                     .replace(/text-orange-600/g, 'text-primary-hover')
                     .replace(/border-orange-500/g, 'border-primary');

    if (content !== original) {
        fs.writeFileSync(filePath, content);
        console.log(`Updated styles/images in: ${filePath}`);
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
console.log('Done fixing styles and images.');
