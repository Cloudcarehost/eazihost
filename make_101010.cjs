const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Remove bg-black and any bg-[#...] and enforce bg-[#101010] on sections
    content = content.replace(/<section\b([^>]*)>/gi, (match, attrs) => {
        let classMatch = attrs.match(/class=["']([^"']+)["']/i);
        if (classMatch) {
            let classes = classMatch[1];
            classes = classes.replace(/\bbg-black\b/g, '')
                             .replace(/\bbg-\[[^\]]+\]\b/g, '')
                             .replace(/\bbg-[a-zA-Z0-9]+(?:-[0-9]+)?(?:\/[0-9]+)?\b/g, '')
                             .replace(/\s+/g, ' ').trim();
                             
            if (!classes.includes('bg-[#101010]')) {
                classes = 'bg-[#101010] ' + classes;
            }

            let newAttrs = attrs.replace(classMatch[0], `class="${classes}"`);
            return `<section${newAttrs}>`;
        } else {
            return `<section class="bg-[#101010]"${attrs}>`;
        }
    });

    // Also check if it's the layout file and update the body tag
    if (filePath.endsWith('userapp.blade.php') || filePath.endsWith('app.blade.php')) {
        content = content.replace(/background-color:\s*#[0-9a-fA-F]{3,6}/g, 'background-color: #101010');
        // also replace any bg-black on body
        content = content.replace(/<body[^>]*>/gi, (match) => {
             return match.replace(/\bbg-black\b/g, 'bg-[#101010]');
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
console.log('Done processing all blade files to #101010.');
