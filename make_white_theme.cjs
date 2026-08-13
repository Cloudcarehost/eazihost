const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Remove background colors and force a light theme
    // We target <section> and structural elements

    // Backgrounds: Dark -> Light
    content = content.replace(/\bbg-black\b/g, 'bg-white')
                     .replace(/\bbg-\[#101010\]\b/g, 'bg-white')
                     .replace(/\bbg-\[#050505\]\b/g, 'bg-white')
                     .replace(/\bbg-\[#111\]\b/g, 'bg-gray-50')
                     .replace(/\bbg-\[#0a0a0a\]\b/g, 'bg-white')
                     .replace(/\bbg-\[#1a1a1a\]\b/g, 'bg-white');

    // Text Colors: Light -> Dark
    content = content.replace(/\btext-white\b/g, 'text-gray-900')
                     .replace(/\btext-gray-100\b/g, 'text-gray-900')
                     .replace(/\btext-gray-200\b/g, 'text-gray-800')
                     .replace(/\btext-gray-300\b/g, 'text-gray-700')
                     .replace(/\btext-gray-400\b/g, 'text-gray-600');

    // Border Colors
    content = content.replace(/\bborder-gray-700\b/g, 'border-gray-200')
                     .replace(/\bborder-gray-800\b/g, 'border-gray-200')
                     .replace(/\bborder-gray-900\b/g, 'border-gray-200');

    // Accents: Orange -> Primary (#146EF5)
    content = content.replace(/\bbg-orange-600\b/g, 'bg-primary')
                     .replace(/\bbg-orange-500\b/g, 'bg-primary')
                     .replace(/\btext-orange-500\b/g, 'text-primary')
                     .replace(/\btext-orange-600\b/g, 'text-primary')
                     .replace(/\bborder-orange-500\b/g, 'border-primary')
                     .replace(/\bfrom-orange-600\b/g, 'from-primary')
                     .replace(/\bto-amber-500\b/g, 'to-primary-hover');

    // Remove glowing artifacts and heavy blurs that don't fit white theme
    // We use a regex to aggressively strip out blur-[...] if it's accompanied by some glowing color
    // A simpler way: remove typical classes used for blobs
    content = content.replace(/\bbg-orange-[0-9]+\/[0-9]+\s+blur-\[[^\]]+\]\b/g, 'hidden') // hide blobs
                     .replace(/bg-\[radial-gradient[^\]]+\]/g, '') // remove radial gradients
                     .replace(/shadow-\[0_0_[\w_]+rgba\(234,88,12,[0-9.]+\)\]/g, 'shadow-lg'); // simplify shadows

    // Handle hardcoded <style> tags (e.g. body { background-color: #050505; color: #f3f4f6; })
    content = content.replace(/body\s*\{\s*background-color:\s*#[0-9a-fA-F]+;\s*color:\s*#[0-9a-fA-F]+;\s*\}/g, 
                              'body { background-color: #ffffff; color: #111827; }');

    // Layout files specific
    if (filePath.endsWith('userapp.blade.php') || filePath.endsWith('app.blade.php')) {
        content = content.replace(/background-color:\s*#101010/g, 'background-color: #ffffff');
        content = content.replace(/<body[^>]*>/gi, (match) => {
             return match.replace(/\bbg-\[#101010\]\b/g, 'bg-white').replace(/\bbg-black\b/g, 'bg-white');
        });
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
