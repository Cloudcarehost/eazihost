const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Enforce bg-black (#000000) on all sections, remove #101010 and other bg colors
    content = content.replace(/<section\b([^>]*)>/gi, (match, attrs) => {
        let classMatch = attrs.match(/class=["']([^"']+)["']/i);
        if (classMatch) {
            let classes = classMatch[1];
            classes = classes.replace(/\bbg-\[[^\]]+\]\b/g, '')
                             .replace(/\bbg-[a-zA-Z0-9]+(?:-[0-9]+)?(?:\/[0-9]+)?\b/g, '')
                             .replace(/\s+/g, ' ').trim();
                             
            if (!classes.includes('bg-black')) {
                classes = 'bg-black ' + classes;
            }

            let newAttrs = attrs.replace(classMatch[0], `class="${classes}"`);
            return `<section${newAttrs}>`;
        } else {
            return `<section class="bg-black"${attrs}>`;
        }
    });

    // Also update body in layouts
    if (filePath.endsWith('userapp.blade.php') || filePath.endsWith('app.blade.php')) {
        content = content.replace(/background-color:\s*#[0-9a-fA-F]{3,6}/g, 'background-color: #000000');
        // also replace any bg-[#...] on body
        content = content.replace(/<body[^>]*>/gi, (match) => {
             return match.replace(/\bbg-\[[^\]]+\]\b/g, 'bg-black');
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
console.log('Done processing all blade files to bg-black.');
