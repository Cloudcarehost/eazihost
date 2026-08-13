const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    content = content.replace(/New York \(USA\)/g, '<span class="text-primary font-bold">New York (USA)</span>');
    content = content.replace(/London \(UK\)/g, '<span class="text-primary font-bold">London (UK)</span>');
    content = content.replace(/Mumbai \(India\)/g, '<span class="text-primary font-bold">Mumbai (India)</span>');
    
    // Prevent double wrapping if it was already wrapped
    content = content.replace(/<span class="text-primary font-bold"><span class="text-primary font-bold">/g, '<span class="text-primary font-bold">');
    content = content.replace(/<\/span><\/span>/g, '</span>');

    if (content !== original) {
        fs.writeFileSync(filePath, content, 'utf8');
        console.log(`Highlighted countries in ${filePath}`);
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
