const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    content = content.replace(/btn\.classList\.add\('bg-primary',\s*'text-gray-900'\);/g, "btn.classList.add('bg-primary-hover', 'text-white');");
    content = content.replace(/btn\.classList\.add\('bg-primary-hover',\s*'text-gray-900'\);/g, "btn.classList.add('bg-primary-hover', 'text-white');");
    
    content = content.replace(/btn\.classList\.remove\('bg-primary',\s*'text-gray-900'\);/g, "btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white');");
    content = content.replace(/btn\.classList\.remove\('bg-primary-hover',\s*'text-gray-900'\);/g, "btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white');");

    content = content.replace(/btn\.classList\.remove\('text-gray-600',\s*'hover:text-gray-900'\);/g, "btn.classList.remove('text-gray-600', 'hover:text-gray-900', 'bg-primary-hover', 'bg-primary', 'text-white');");
    content = content.replace(/btn\.classList\.add\('text-gray-600',\s*'hover:text-gray-900'\);/g, "btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white'); btn.classList.add('text-gray-600', 'hover:text-gray-900');");

    content = content.replace(/btn\.classList\.remove\('bg-transparent',\s*'text-gray-600'\);/g, "btn.classList.remove('bg-transparent', 'text-gray-600', 'bg-primary-hover', 'bg-primary', 'text-white');");
    content = content.replace(/btn\.classList\.add\('bg-transparent',\s*'text-gray-600'\);/g, "btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white'); btn.classList.add('bg-transparent', 'text-gray-600');");

    content = content.replace(/bg-primary text-gray-900 text-\[10px\]/g, "bg-primary text-white text-[10px]");

    if (content !== original) {
        fs.writeFileSync(filePath, content, 'utf8');
        console.log('Fixed JS in: ' + path.basename(filePath));
    }
}

const dir = 'c:\\xampp\\htdocs\\website\\resources\\views\\hosting';
fs.readdirSync(dir).forEach(file => {
    if (file.endsWith('.blade.php')) {
        processFile(path.join(dir, file));
    }
});
