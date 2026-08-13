const fs = require('fs');
const file = 'resources/views/hosting/wordpress.blade.php';
let content = fs.readFileSync(file, 'utf8');

// Regex to match the Built-in reliability section's grid
// From `<div class="flex flex-wrap justify-center gap-6 md:gap-10 text-center text-sm md:text-base">`
// To the closing `</div>` before `</div> </section>`

const regex = /<div class="flex flex-wrap justify-center gap-6 md:gap-10 text-center text-sm md:text-base">.*?<\/div>\s*<\/div>\s*<\/section>/is;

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
</div>
</div>
</section>`;

if (regex.test(content)) {
    content = content.replace(regex, newReliabilitySection);
    fs.writeFileSync(file, content);
    console.log("Successfully replaced reliability section with regex.");
} else {
    console.log("Regex did not match.");
}
