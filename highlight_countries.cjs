const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Highlight countries
    const countries = [
        'New York (USA)',
        'London (UK)',
        'Singapore',
        'Mumbai (India)'
    ];

    countries.forEach(country => {
        // Find the country but avoid double wrapping if already wrapped
        // It's just plain text right now in the <p> tag
        // e.g. data centres in New York (USA), London (UK), Singapore, and Mumbai (India)
        
        let regex = new RegExp(`(?<!<span class="text-primary font-bold">)\\b${country.replace(/([()])/g, '\\$1')}\\b`, 'g');
        content = content.replace(regex, `<span class="text-primary font-bold">${country}</span>`);
    });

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
