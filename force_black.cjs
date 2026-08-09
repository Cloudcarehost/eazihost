const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // We want to target <section> and <div class="... py-..."> which are full-width wrappers
    content = content.replace(/<(section|div)\b([^>]*)>/gi, (match, tag, attrs) => {
        let classMatch = attrs.match(/class=["']([^"']+)["']/i);
        if (classMatch) {
            let classes = classMatch[1];
            
            // Only process if it's a section or a likely full-width wrapper (has py- or pt- or container or bg- pattern)
            if (tag.toLowerCase() === 'section' || /(py-|pt-|pb-|my-|mt-|mb-|bg-|container)/.test(classes)) {
                // Remove gradients and non-black backgrounds
                classes = classes.replace(/\bbg-gradient-to-[a-z]+\b/g, '')
                                 .replace(/\bfrom-[a-z]+-[0-9]+\b/g, '')
                                 .replace(/\bvia-[a-z]+-[0-9]+\b/g, '')
                                 .replace(/\bto-[a-z]+-[0-9]+\b/g, '')
                                 .replace(/\bbg-white\b/g, '')
                                 .replace(/\bbg-gray-[0-9]+\b/g, '')
                                 .replace(/\bbg-slate-[0-9]+\b/g, '')
                                 .replace(/\bbg-zinc-[0-9]+\b/g, '')
                                 .replace(/\bbg-neutral-[0-9]+\b/g, '')
                                 .replace(/\bbg-\[[^\]]+\]\b/g, '') // remove custom bg brackets
                                 .replace(/\bborder-[ytb](-[a-zA-Z0-9]+)?(?:-[0-9]+)?\b/g, '')
                                 .replace(/\bborder-gray-[0-9]+\b/g, '')
                                 .replace(/\bdivide-y\b/g, '')
                                 .replace(/\s+/g, ' ').trim();
                                 
                // If it's a structural wrapper, ensure it has bg-black
                if ((tag.toLowerCase() === 'section' || /(py-|pt-|pb-)/.test(classes)) && !classes.includes('bg-black') && !classes.includes('text-')) {
                     // wait, if it's a small element like a button with py-2, we shouldn't force bg-black
                     // let's just rely on stripping the other backgrounds so the body's bg-black shines through
                }
                
                // Let's just forcibly add bg-black to section tags. 
                if (tag.toLowerCase() === 'section' && !classes.includes('bg-black')) {
                    classes = 'bg-black ' + classes;
                }
            }

            let newAttrs = attrs.replace(classMatch[0], `class="${classes}"`);
            return `<${tag}${newAttrs}>`;
        }
        return match;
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
