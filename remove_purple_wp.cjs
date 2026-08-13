const fs = require('fs');
const file = 'resources/views/hosting/wordpress.blade.php';
let content = fs.readFileSync(file, 'utf8');

// 1. Remove purple hex codes from styles
content = content.replace(/#a855f7/g, '#146EF5');
content = content.replace(/#d8b4fe/g, '#60A5FA');
content = content.replace(/168, 85, 247/g, '20, 110, 245');
content = content.replace(/139, 92, 246/g, '20, 110, 245');

// 2. Replace tailwind purple classes
content = content.replace(/bg-purple-900\/5/g, 'bg-primary/5');
content = content.replace(/bg-purple-900\/10/g, 'bg-primary/5');
content = content.replace(/bg-purple-900\/20/g, 'bg-primary/10');
content = content.replace(/bg-purple-900\/30/g, 'bg-primary/10');
content = content.replace(/bg-purple-100\/50/g, 'bg-primary/10');
content = content.replace(/text-purple-600/g, 'text-primary');
content = content.replace(/from-purple-900\/10/g, 'from-primary/10');
content = content.replace(/shadow-purple-600\/30/g, 'shadow-primary/30');

// 3. Redesign Built-in reliability section
const oldReliabilitySection = `<div class="flex flex-wrap justify-center gap-6 md:gap-10 text-center text-sm md:text-base">
 <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xl border border-primary/20"><i class="fas fa-shield-alt"></i></div><span class="font-bold text-gray-900">99.9% Uptime</span><span class="text-xs text-gray-500">Keep your website available when visitors need it.</span></div>
 <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xl border border-primary/20"><i class="fas fa-lock"></i></div><span class="font-bold text-gray-900">Free SSL</span><span class="text-xs text-gray-500">Protect visitor data with encrypted connections.</span></div>
 <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xl border border-primary/20"><i class="fas fa-hdd"></i></div><span class="font-bold text-gray-900">NVMe SSD Storage</span><span class="text-xs text-gray-500">Faster storage for responsive website performance.</span></div>
 <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xl border border-primary/20"><i class="fas fa-bolt"></i></div><span class="font-bold text-gray-900">LiteSpeed Web Server</span><span class="text-xs text-gray-500">Optimized web delivery for quicker page loads.</span></div>
 <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xl border border-primary/20"><i class="fas fa-sync"></i></div><span class="font-bold text-gray-900">Daily Backups</span><span class="text-xs text-gray-500">Keep recent copies of your website available when needed.</span></div>
 <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xl border border-primary/20"><i class="fas fa-headset"></i></div><span class="font-bold text-gray-900">24/7 Support</span><span class="text-xs text-gray-500">Get help whenever a hosting issue needs attention.</span></div>
 <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xl border border-primary/20"><i class="fas fa-exchange-alt"></i></div><span class="font-bold text-gray-900">Free Migration</span><span class="text-xs text-gray-500">Move your existing WordPress website without the usual hassle.</span></div>
 <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xl border border-primary/20"><i class="fas fa-shield-virus"></i></div><span class="font-bold text-gray-900">Security Protection</span><span class="text-xs text-gray-500">Multiple safeguards help keep your website and data protected.</span></div>
 </div>`;

const newReliabilitySection = `<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Card 1 -->
    <div class="bg-gray-50 hover:bg-white p-6 rounded-2xl border border-gray-100 hover:border-primary/30 shadow-sm hover:shadow-xl transition-all hover-lift flex flex-col items-center text-center">
        <div class="w-14 h-14 bg-primary/10 text-primary flex items-center justify-center rounded-xl mb-5 text-2xl shadow-inner border border-primary/20">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h4 class="font-bold text-gray-900 mb-2 text-lg">99.9% Uptime</h4>
        <p class="text-sm text-gray-600 leading-relaxed">Keep your website available when visitors need it most.</p>
    </div>
    <!-- Card 2 -->
    <div class="bg-gray-50 hover:bg-white p-6 rounded-2xl border border-gray-100 hover:border-primary/30 shadow-sm hover:shadow-xl transition-all hover-lift flex flex-col items-center text-center">
        <div class="w-14 h-14 bg-primary/10 text-primary flex items-center justify-center rounded-xl mb-5 text-2xl shadow-inner border border-primary/20">
            <i class="fas fa-lock"></i>
        </div>
        <h4 class="font-bold text-gray-900 mb-2 text-lg">Free SSL</h4>
        <p class="text-sm text-gray-600 leading-relaxed">Protect visitor data with robust encrypted connections.</p>
    </div>
    <!-- Card 3 -->
    <div class="bg-gray-50 hover:bg-white p-6 rounded-2xl border border-gray-100 hover:border-primary/30 shadow-sm hover:shadow-xl transition-all hover-lift flex flex-col items-center text-center">
        <div class="w-14 h-14 bg-primary/10 text-primary flex items-center justify-center rounded-xl mb-5 text-2xl shadow-inner border border-primary/20">
            <i class="fas fa-hdd"></i>
        </div>
        <h4 class="font-bold text-gray-900 mb-2 text-lg">NVMe SSD Storage</h4>
        <p class="text-sm text-gray-600 leading-relaxed">Blazing fast storage for highly responsive website performance.</p>
    </div>
    <!-- Card 4 -->
    <div class="bg-gray-50 hover:bg-white p-6 rounded-2xl border border-gray-100 hover:border-primary/30 shadow-sm hover:shadow-xl transition-all hover-lift flex flex-col items-center text-center">
        <div class="w-14 h-14 bg-primary/10 text-primary flex items-center justify-center rounded-xl mb-5 text-2xl shadow-inner border border-primary/20">
            <i class="fas fa-bolt"></i>
        </div>
        <h4 class="font-bold text-gray-900 mb-2 text-lg">LiteSpeed Server</h4>
        <p class="text-sm text-gray-600 leading-relaxed">Optimized web delivery for significantly quicker page loads.</p>
    </div>
    <!-- Card 5 -->
    <div class="bg-gray-50 hover:bg-white p-6 rounded-2xl border border-gray-100 hover:border-primary/30 shadow-sm hover:shadow-xl transition-all hover-lift flex flex-col items-center text-center">
        <div class="w-14 h-14 bg-primary/10 text-primary flex items-center justify-center rounded-xl mb-5 text-2xl shadow-inner border border-primary/20">
            <i class="fas fa-sync"></i>
        </div>
        <h4 class="font-bold text-gray-900 mb-2 text-lg">Daily Backups</h4>
        <p class="text-sm text-gray-600 leading-relaxed">Keep recent copies of your website safely available when needed.</p>
    </div>
    <!-- Card 6 -->
    <div class="bg-gray-50 hover:bg-white p-6 rounded-2xl border border-gray-100 hover:border-primary/30 shadow-sm hover:shadow-xl transition-all hover-lift flex flex-col items-center text-center">
        <div class="w-14 h-14 bg-primary/10 text-primary flex items-center justify-center rounded-xl mb-5 text-2xl shadow-inner border border-primary/20">
            <i class="fas fa-headset"></i>
        </div>
        <h4 class="font-bold text-gray-900 mb-2 text-lg">24/7 Support</h4>
        <p class="text-sm text-gray-600 leading-relaxed">Get expert help around the clock whenever a hosting issue arises.</p>
    </div>
    <!-- Card 7 -->
    <div class="bg-gray-50 hover:bg-white p-6 rounded-2xl border border-gray-100 hover:border-primary/30 shadow-sm hover:shadow-xl transition-all hover-lift flex flex-col items-center text-center">
        <div class="w-14 h-14 bg-primary/10 text-primary flex items-center justify-center rounded-xl mb-5 text-2xl shadow-inner border border-primary/20">
            <i class="fas fa-exchange-alt"></i>
        </div>
        <h4 class="font-bold text-gray-900 mb-2 text-lg">Free Migration</h4>
        <p class="text-sm text-gray-600 leading-relaxed">Move your existing WordPress website without the usual hassle.</p>
    </div>
    <!-- Card 8 -->
    <div class="bg-gray-50 hover:bg-white p-6 rounded-2xl border border-gray-100 hover:border-primary/30 shadow-sm hover:shadow-xl transition-all hover-lift flex flex-col items-center text-center">
        <div class="w-14 h-14 bg-primary/10 text-primary flex items-center justify-center rounded-xl mb-5 text-2xl shadow-inner border border-primary/20">
            <i class="fas fa-shield-virus"></i>
        </div>
        <h4 class="font-bold text-gray-900 mb-2 text-lg">Security Protection</h4>
        <p class="text-sm text-gray-600 leading-relaxed">Multiple robust safeguards help keep your website data completely protected.</p>
    </div>
</div>`;

const replaced = content.replace(oldReliabilitySection, newReliabilitySection);
if (replaced === content) {
    console.log("Could not find the exact old HTML snippet for reliability section.");
} else {
    content = replaced;
    console.log("Reliability section replaced successfully.");
}

fs.writeFileSync(file, content);
console.log("Completed!");
