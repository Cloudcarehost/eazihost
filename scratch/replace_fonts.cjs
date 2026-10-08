const fs = require('fs');
const path = require('path');

function walkDir(dir, callback) {
    fs.readdirSync(dir).forEach(f => {
        let dirPath = path.join(dir, f);
        let isDirectory = fs.statSync(dirPath).isDirectory();
        isDirectory ? walkDir(dirPath, callback) : callback(path.join(dir, f));
    });
}

// 1. Process all Blade files
walkDir('c:\\xampp\\htdocs\\website\\resources\\views', function(filePath) {
    if (filePath.endsWith('.blade.php')) {
        let content = fs.readFileSync(filePath, 'utf8');
        let newContent = content.replace(/font-montserrat/g, 'font-poppins');
        
        // Remove montserrat from google fonts string
        newContent = newContent.replace(/\|montserrat:400,500,600,700/gi, '');
        
        if (content !== newContent) {
            fs.writeFileSync(filePath, newContent);
            console.log('Updated:', filePath);
        }
    }
});

// 2. Process app.css
let cssPath = 'c:\\xampp\\htdocs\\website\\resources\\css\\app.css';
if (fs.existsSync(cssPath)) {
    let css = fs.readFileSync(cssPath, 'utf8');
    css = css.replace(/font-family:\s*'Montserrat'/g, "font-family: 'Poppins'");
    css = css.replace(/\.font-montserrat/g, '.font-poppins');
    fs.writeFileSync(cssPath, css);
    console.log('Updated app.css');
}
