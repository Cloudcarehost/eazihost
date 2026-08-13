const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Fix orphaned opacity classes like "/40", "/80", " /50", " /20"
    // that might have been left over when we removed 'bg-black' or 'bg-gray-900'
    content = content.replace(/(?:\s|^)\/[0-9]{2}(?=\s|$)/g, ' ');

    // Change light text colors to dark text colors for white backgrounds
    content = content.replace(/text-blue-100\/[0-9]+/g, 'text-gray-600');
    content = content.replace(/text-blue-100/g, 'text-gray-600');
    content = content.replace(/text-blue-200\/[0-9]+/g, 'text-gray-600');
    content = content.replace(/text-blue-200/g, 'text-gray-600');
    
    content = content.replace(/text-white\/[0-9]+/g, 'text-gray-600');
    
    content = content.replace(/text-gray-300\/[0-9]+/g, 'text-gray-600');
    content = content.replace(/text-gray-300/g, 'text-gray-600');
    
    content = content.replace(/text-gray-400\/[0-9]+/g, 'text-gray-600');
    content = content.replace(/text-gray-400/g, 'text-gray-600');
    
    content = content.replace(/text-blue-300\/[0-9]+/g, 'text-gray-600');
    content = content.replace(/text-blue-300/g, 'text-gray-600');
    
    // Also, the user wants all gray backgrounds to be white
    content = content.replace(/bg-gray-50/g, 'bg-white');
    content = content.replace(/bg-gray-100/g, 'bg-white');
    content = content.replace(/bg-gray-200/g, 'bg-white');
    content = content.replace(/bg-slate-50/g, 'bg-white');
    content = content.replace(/bg-slate-100/g, 'bg-white');
    content = content.replace(/bg-slate-200/g, 'bg-white');
    content = content.replace(/bg-zinc-50/g, 'bg-white');
    content = content.replace(/bg-zinc-100/g, 'bg-white');
    content = content.replace(/bg-zinc-200/g, 'bg-white');

    // In vps.blade.php there's bg-white/40 for badges. On a white background, they need to be slightly gray or colored.
    // e.g. <span class="bg-white/40 text-primary px-3 py-1 rounded text-xs font-bold border border-primary/30">
    content = content.replace(/bg-white\/[0-9]+/g, 'bg-blue-50'); 

    // Replace text-blue-100/70 with text-gray-600 if it was missed
    content = content.replace(/text-blue-100\/70/g, 'text-gray-600');

    // Clean up multiple spaces
    content = content.replace(/\s{2,}/g, ' ');

    if (content !== original) {
        fs.writeFileSync(filePath, content, 'utf8');
        console.log(`Updated ${filePath}`);
    }
}

function walkDir(dir) {
    let list = fs.readdirSync(dir);
    list.forEach(file => {
        let filePath = path.join(dir, file);
        let stat = fs.statSync(filePath);
        if (stat && stat.isDirectory()) {
            walkDir(filePath);
        } else if (filePath.endsWith('.blade.php')) {
            processFile(filePath);
        }
    });
}

walkDir(path.join(__dirname, 'resources/views'));
