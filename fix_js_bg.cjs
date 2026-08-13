const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Fix the accordion JS that was broken by bg-[#111] replacement
    // Now it probably has btn.classList.contains('bg-white');
    // Let's replace the JS parts
    
    content = content.replace(/btn\.classList\.contains\('bg-white'\)/g, "btn.classList.contains('bg-primary-50')");
    content = content.replace(/classList\.remove\('bg-white'/g, "classList.remove('bg-primary-50'");
    content = content.replace(/classList\.add\('bg-white'/g, "classList.add('bg-primary-50'");
    
    // Actually in tailwind, there's no bg-primary-50 unless defined. Let's use bg-blue-50 or bg-gray-50
    content = content.replace(/bg-primary-50/g, 'bg-gray-50');

    // Make sure we didn't miss inline styles
    content = content.replace(/background-color:\s*\#111/gi, 'background-color: #fff');
    content = content.replace(/background-color:\s*\#050505/gi, 'background-color: #f9fafb');
    content = content.replace(/background:\s*\#111/gi, 'background: #fff');
    content = content.replace(/background:\s*\#050505/gi, 'background: #f9fafb');

    if (content !== original) {
        fs.writeFileSync(filePath, content, 'utf8');
        console.log(`Fixed JS in ${filePath}`);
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
