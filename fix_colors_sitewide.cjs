const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Replace all colorful icon classes with primary classes to make it sitewide blue
    const colors = ['purple', 'green', 'red', 'yellow', 'indigo', 'orange', 'amber', 'rose', 'pink', 'teal', 'cyan', 'emerald', 'fuchsia', 'violet', 'sky'];
    
    colors.forEach(color => {
        // bg-{color}-400/20 -> bg-primary/20
        let regexBg = new RegExp(`bg-${color}-[3456]00\\/([0-9]+)`, 'g');
        content = content.replace(regexBg, 'bg-primary/$1');
        
        // bg-{color}-500 -> bg-primary
        let regexBgSolid = new RegExp(`bg-${color}-[456]00(?!\\/)`, 'g');
        content = content.replace(regexBgSolid, 'bg-primary');
        
        // text-{color}-400 -> text-primary
        let regexText = new RegExp(`text-${color}-[3456]00`, 'g');
        content = content.replace(regexText, 'text-primary');

        // border-{color}-400 -> border-primary
        let regexBorder = new RegExp(`border-${color}-[3456]00`, 'g');
        content = content.replace(regexBorder, 'border-primary');

        // ring-{color}-400 -> ring-primary
        let regexRing = new RegExp(`ring-${color}-[3456]00`, 'g');
        content = content.replace(regexRing, 'ring-primary');
    });

    if (content !== original) {
        fs.writeFileSync(filePath, content, 'utf8');
        console.log(`Updated colors in ${filePath}`);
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
