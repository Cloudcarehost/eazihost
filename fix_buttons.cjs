const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Fix button texts that were accidentally changed to dark
    content = content.replace(/(class="[^"]*btn-accent[^"]*)text-gray-900([^"]*")/gi, '$1text-white$2')
                     .replace(/(class="[^"]*btn-accent[^"]*)text-gray-800([^"]*")/gi, '$1text-white$2')
                     .replace(/(class="[^"]*btn-accent[^"]*)text-gray-700([^"]*")/gi, '$1text-white$2');

    // Fix bg-primary with dark texts
    content = content.replace(/(class="[^"]*bg-primary(?:\s|-)[^"]*)text-gray-900([^"]*")/gi, '$1text-white$2')
                     .replace(/(class="[^"]*\bbg-primary\b[^"]*)text-gray-900([^"]*")/gi, '$1text-white$2')
                     .replace(/(class="[^"]*\bbg-primary-hover\b[^"]*)text-gray-900([^"]*")/gi, '$1text-white$2');

    // Fix a tags or buttons with bg-primary and dark text
    content = content.replace(/(<a[^>]*bg-primary[^>]*class="[^"]*)text-gray-900([^"]*")/gi, '$1text-white$2')
                     .replace(/(<button[^>]*bg-primary[^>]*class="[^"]*)text-gray-900([^"]*")/gi, '$1text-white$2');

    if (content !== original) {
        fs.writeFileSync(filePath, content);
        console.log(`Fixed buttons in: ${filePath}`);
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
console.log('Done fixing buttons.');
