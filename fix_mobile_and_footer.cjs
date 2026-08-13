const fs = require('fs');
const path = require('path');

// 1. Fix navigation.blade.php
let navPath = 'c:\\xampp\\htdocs\\website\\resources\\views\\user\\partials\\navigation.blade.php';
if (fs.existsSync(navPath)) {
    let navContent = fs.readFileSync(navPath, 'utf8');
    navContent = navContent.replace('<header class="sticky top-0 z-50 border-b"', '<header class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b shadow-sm"');
    navContent = navContent.replace('max-h-[calc(100vh-64px)]" id="mobileMenu"', 'max-h-[calc(100vh-64px)] bg-white" id="mobileMenu"');
    fs.writeFileSync(navPath, navContent, 'utf8');
    console.log('Fixed navigation.blade.php');
}

// 2. Fix footer.blade.php
let footerPath = 'c:\\xampp\\htdocs\\website\\resources\\views\\user\\partials\\footer.blade.php';
if (fs.existsSync(footerPath)) {
    let footerContent = fs.readFileSync(footerPath, 'utf8');
    // Remove black background styles
    footerContent = footerContent.replace(/<footer style="background: #0a0e17;[^"]*">/g, '<footer class="bg-gray-50 border-t border-gray-200">');
    footerContent = footerContent.replace(/<div class="py-6" style="background: #070a12;[^"]*">/g, '<div class="py-6 bg-gray-100 border-t border-gray-200">');
    
    fs.writeFileSync(footerPath, footerContent, 'utf8');
    console.log('Fixed footer.blade.php');
}

// 3. Fix broken FAQ accordion backgrounds across all blade files
function walkDir(dir) {
    let list = fs.readdirSync(dir);
    list.forEach(file => {
        let filePath = path.join(dir, file);
        let stat = fs.statSync(filePath);
        if (stat && stat.isDirectory()) {
            walkDir(filePath);
        } else if (filePath.endsWith('.blade.php')) {
            let content = fs.readFileSync(filePath, 'utf8');
            let original = content;
            
            // Replaces `class="/60 border rounded-lg...` with `class="bg-gray-50 border rounded-lg...`
            content = content.replace(/class="\s*\/60\s/g, 'class="bg-gray-50 ');
            
            if (content !== original) {
                fs.writeFileSync(filePath, content, 'utf8');
                console.log('Fixed accordion backgrounds in ' + file);
            }
        }
    });
}
walkDir('c:\\xampp\\htdocs\\website\\resources\\views');
