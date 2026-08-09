const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // We want to remove any background color and borders from <section> tags
    // and also remove divider lines from section tags
    content = content.replace(/<section\b([^>]*)>/gi, (match, attrs) => {
        // Find class attribute
        let classMatch = attrs.match(/class=["']([^"']+)["']/i);
        if (classMatch) {
            let classes = classMatch[1];
            // Remove any bg-* classes (except maybe specific button backgrounds inside if any, but this is only on the section tag)
            classes = classes.replace(/\bbg-\[[^\]]+\]\b/g, '')
                             .replace(/\bbg-[a-zA-Z0-9]+(?:-[0-9]+)?(?:\/[0-9]+)?\b/g, '')
                             .replace(/\bsection-dark(er)?\b/g, '')
                             // Remove border dividers
                             .replace(/\bborder-[ytb](-[a-zA-Z0-9]+)?(?:-[0-9]+)?\b/g, '')
                             .replace(/\bborder-gray-[0-9]+\b/g, '')
                             .replace(/\bdivide-[a-zA-Z0-9]+(?:-[0-9]+)?\b/g, '')
                             .replace(/\bborder\b/g, '') // remove general border class if present on section
                             .replace(/\s+/g, ' ').trim();
                             
            // Ensure bg-black is present on the section to be safe
            if (!classes.includes('bg-black')) {
                classes = 'bg-black ' + classes;
            }

            let newAttrs = attrs.replace(classMatch[0], `class="${classes}"`);
            return `<section${newAttrs}>`;
        } else {
            // No class attribute, just add class="bg-black"
            return `<section class="bg-black"${attrs}>`;
        }
    });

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
console.log('Done processing all blade files.');
