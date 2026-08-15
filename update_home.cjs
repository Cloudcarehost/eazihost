const fs = require('fs');
let content = fs.readFileSync('c:/xampp/htdocs/website/resources/views/user/home.blade.php', 'utf8');

// Section 6: Performance
content = content.replace('<section class="py-24 bg-[#0a0a0a] relative overflow-hidden text-white">', '<section class="py-24 bg-white relative overflow-hidden text-gray-900 border-b border-gray-100">');
content = content.replace('bg-gradient-to-tr from-gray-800 to-gray-900 border border-gray-700', 'bg-white border border-gray-200');
content = content.replace(/bg-black\/40 p-4 rounded-2xl border border-gray-800/g, 'bg-gray-50/50 p-4 rounded-2xl border border-gray-100');

// Section 7: Security
content = content.replace('<section class="py-24 bg-[#FDEDD6] relative border-y-4 border-black">', '<section class="py-24 bg-white relative border-b border-gray-100">');
content = content.replace('text-[#FDEDD6]', 'text-gray-900');

// Section 8: Infrastructure
content = content.replace('<section class="py-24 bg-[#111] relative overflow-hidden text-neutral-300 border-b border-white/10">', '<section class="py-24 bg-white relative overflow-hidden text-gray-700 border-b border-gray-100">');
content = content.replace('<h2 class="text-4xl md:text-5xl font-extrabold text-white font-poppins leading-[1.2]">', '<h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins leading-[1.2]">');
content = content.replace(/<strong class="text-white block">/g, '<strong class="text-gray-900 block">');
content = content.replace(/bg-gray-800 rounded-xl border-t border-l border-white\/20 shadow-\[20px_20px_0px_rgba\(0,0,0,0.5\)\]/g, 'bg-white rounded-xl border border-gray-200 shadow-[20px_20px_0px_rgba(37,99,235,0.15)]');
content = content.replace(/w-32 h-2 bg-gray-700 rounded-full/g, 'w-32 h-2 bg-gray-100 rounded-full');
content = content.replace(/bg-white\/5 p-4 rounded-xl border border-white\/10 backdrop-blur-md hover:bg-white\/10 transition-colors/g, 'bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow');

// Section 9: Industries
content = content.replace('<section class="py-24 bg-[#f8fafc]">', '<section class="py-24 bg-white border-b border-gray-100">');

// Section 11: Comparison
content = content.replace('<section class="py-24 bg-gray-50 border-t border-gray-200">', '<section class="py-24 bg-white border-t border-b border-gray-100">');

// Section 12: Testimonials
content = content.replace('<section class="py-24 relative overflow-hidden text-center bg-[#0a0a0a]">', '<section class="py-24 relative overflow-hidden text-center bg-white border-b border-gray-100">');
content = content.replace('<h2 class="text-4xl md:text-5xl font-extrabold text-white font-poppins">', '<h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins">');
content = content.replace(/glass-panel bg-white\/5 border border-white\/10 rounded-3xl p-8 text-left h-full/g, 'glass-panel bg-white border border-gray-100 shadow-lg rounded-3xl p-8 text-left h-full');
content = content.replace(/text-neutral-300 italic mb-6/g, 'text-gray-600 italic mb-6');
content = content.replace(/font-bold text-white text-sm/g, 'font-bold text-gray-900 text-sm');

// Section 13: Support
content = content.replace('<section class="py-24 bg-white relative">', '<section class="py-24 bg-white relative border-b border-gray-100">');

// Section 15: Numbers
content = content.replace('<section class="py-20 bg-gray-900 border-t border-gray-800 relative z-20">', '<section class="py-20 bg-white border-b border-gray-100 relative z-20">');
content = content.replace(/divide-gray-800\/50/g, 'divide-gray-200');

// Section 16: FAQ
content = content.replace('<section class="py-24 bg-gray-50">', '<section class="py-24 bg-white border-b border-gray-100">');

fs.writeFileSync('c:/xampp/htdocs/website/resources/views/user/home.blade.php', content, 'utf8');
console.log('Successfully updated background and text colors to pure white page.');
