const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Hex codes
    content = content.replace(/#ea580c/gi, '#146EF5'); // orange-600
    content = content.replace(/#f97316/gi, '#146EF5'); // orange-500
    content = content.replace(/#f59e0b/gi, '#146EF5'); // amber-500
    content = content.replace(/#c2410c/gi, '#1059c4'); // orange-700
    content = content.replace(/#fb923c/gi, '#3b82f6'); // orange-400

    // RGBA with spaces
    content = content.replace(/rgba\(249,\s*115,\s*22/gi, 'rgba(20, 110, 245');
    content = content.replace(/rgba\(234,\s*88,\s*12/gi, 'rgba(20, 110, 245');
    
    // RGBA without spaces
    content = content.replace(/rgba\(249,115,22/gi, 'rgba(20,110,245');
    content = content.replace(/rgba\(234,88,12/gi, 'rgba(20,110,245');

    if (content !== original) {
        fs.writeFileSync(filePath, content, 'utf8');
        console.log(`Replaced orange with #146EF5 in ${filePath}`);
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
