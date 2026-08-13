const fs = require('fs');
const path = require('path');

function processFile(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    // Dark backgrounds to white or light gray
    content = content.replace(/bg-\[\#111\]/g, 'bg-white');
    content = content.replace(/bg-\[\#050505\]/g, 'bg-gray-50');
    content = content.replace(/bg-\[\#1a1a1a\]/g, 'bg-gray-50');
    content = content.replace(/bg-\[\#0a0a0a\]/g, 'bg-gray-50');
    content = content.replace(/bg-\[\#1e1e1e\]/g, 'bg-white');
    content = content.replace(/bg-\[\#121212\]/g, 'bg-gray-50');
    
    // Gradients
    content = content.replace(/from-\[\#111\]/g, 'from-gray-100');
    content = content.replace(/to-\[\#0a0a0a\]/g, 'to-gray-50');
    
    // Dark texts to dark gray for visibility on white background
    content = content.replace(/text-gray-100/g, 'text-gray-900');
    content = content.replace(/text-gray-200/g, 'text-gray-800');
    content = content.replace(/text-gray-300/g, 'text-gray-700');
    content = content.replace(/text-gray-400/g, 'text-gray-600');
    content = content.replace(/text-\[\#eeeeec\]/g, 'text-gray-900');
    content = content.replace(/text-white/g, 'text-gray-900'); 
    
    // Except for buttons, we need to revert text-white for buttons if they have btn-accent or bg-primary
    // We will do a generic replacement and then fix buttons.
    // Wait, replacing all text-white might break button text!
    // Let's do it safer.

    // Let's fix specific hardcoded styles
    content = content.replace(/body\s*\{\s*color:\s*\#f3f4f6;\s*\}/g, 'body { color: #111827; }');
    content = content.replace(/background:\s*rgba\(20,\s*20,\s*20,\s*0\.6\)/g, 'background: rgba(255, 255, 255, 0.6)');
    content = content.replace(/background:\s*linear-gradient\(180deg,\s*rgba\(20,\s*20,\s*20,\s*0\.8\)/g, 'background: linear-gradient(180deg, rgba(255, 255, 255, 0.8)');
    
    // Fix border colors from dark to light
    content = content.replace(/divide-gray-800/g, 'divide-gray-200');
    
    // Replace section-darker which had a dark background (if defined in css)
    content = content.replace(/section-darker/g, 'bg-gray-50');
    content = content.replace(/dark-card/g, 'bg-white border border-gray-200 shadow-sm');
    
    // Let's fix buttons to have #146EF5
    // Find <button ... > and <a ... class="... btn ..."> 
    // And ensure they use btn-accent or bg-primary, and their text is white.
    // Actually, btn-accent is styled in app.css to be #146EF5 and text-white. 
    // Let's just make sure all btn-accent and bg-primary have text-white
    content = content.replace(/btn-accent text-gray-900/g, 'btn-accent text-white');
    content = content.replace(/bg-primary text-gray-900/g, 'bg-primary text-white');
    content = content.replace(/bg-primary-hover text-gray-900/g, 'bg-primary-hover text-white');
    content = content.replace(/btn-accent/g, 'btn-accent text-white');
    // deduplicate text-white text-white
    content = content.replace(/text-white\s+text-white/g, 'text-white');

    // Fix other hardcoded black background images if any
    
    if (content !== original) {
        fs.writeFileSync(filePath, content, 'utf8');
        console.log(`Updated ${filePath}`);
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
