const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Remove dark backgrounds
    content = content.replace(/\bbg-\[\#101010\]\b/g, 'bg-white')
                     .replace(/\bbg-\[\#111111\]\b/g, 'bg-white')
                     .replace(/\bbg-\[\#0a0e17\]\b/g, 'bg-white')
                     .replace(/\bbg-\[\#0b0f19\]\b/g, 'bg-white')
                     .replace(/\bbg-\[\#1C1C1A\]\b/g, 'bg-white')
                     .replace(/\bbg-\[\#1b1b18\]\b/g, 'bg-white')
                     .replace(/\bbg-black\b/g, 'bg-white')
                     .replace(/\bbg-gray-900(?:\/\d+)?\b/g, 'bg-gray-50')
                     .replace(/\bbg-gray-800(?:\/\d+)?\b/g, 'bg-gray-100')
                     .replace(/\bbg-slate-900(?:\/\d+)?\b/g, 'bg-gray-50')
                     .replace(/\bbg-slate-800(?:\/\d+)?\b/g, 'bg-gray-100');

    // Update text colors
    content = content.replace(/\btext-white\b/g, 'text-gray-900')
                     .replace(/\btext-gray-200\b/g, 'text-gray-800')
                     .replace(/\btext-gray-300\b/g, 'text-gray-700')
                     .replace(/\btext-gray-400\b/g, 'text-gray-600')
                     .replace(/\btext-\[\#eeeeec\]\b/g, 'text-gray-900')
                     .replace(/\btext-\[\#A1A1AA\]\b/g, 'text-gray-600');

    // Update border colors
    content = content.replace(/\bborder-gray-700(?:\/\d+)?\b/g, 'border-gray-200')
                     .replace(/\bborder-gray-800(?:\/\d+)?\b/g, 'border-gray-300')
                     .replace(/\bborder-white(?:\/\d+)?\b/g, 'border-gray-900');

    // Remove forced inline styles
    content = content.replace(/style="background:\s*#[a-fA-F0-9]{3,6};?"/gi, '');

    // Cleanup redundant classes (like `bg-white bg-white`)
    content = content.replace(/\bbg-white\s+bg-white\b/g, 'bg-white');

    // Handle layout files separately for body tag
    if (filePath.endsWith('userapp.blade.php') || filePath.endsWith('app.blade.php')) {
        content = content.replace(/style="background-color:\s*#[0-9a-fA-F]{3,6};\s*color:\s*#[0-9a-fA-F]{3,6};?"/gi, 'style="background-color: #ffffff; color: #111827;"');
        content = content.replace(/style="background-color:\s*#[0-9a-fA-F]{3,6};?"/gi, 'style="background-color: #ffffff;"');
    }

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
console.log('Done processing all blade files to white theme.');
