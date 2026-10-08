const fs = require('fs');
const filePath = 'c:/xampp/htdocs/website/resources/views/hosting/wordpress.blade.php';
let content = fs.readFileSync(filePath, 'utf-8');
const startTag = '<!-- 2. Built-in reliability Section -->';
const endTag = '<!-- 3. Plans Section -->';
const start = content.indexOf(startTag);
const end = content.indexOf(endTag);
if (start !== -1 && end !== -1) {
    const newSection = `<!-- 2. Built-in reliability Section -->
<section class="bg-gray-50 py-24 relative z-10 overflow-hidden border-y border-gray-200">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-primary/10 via-transparent to-transparent"></div>
    <!-- Decorative Blobs -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-72 h-72 rounded-full bg-primary/5 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-72 h-72 rounded-full bg-purple-500/5 blur-3xl"></div>
    
    <div class="container mx-auto px-4 max-w-screen-xl relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-bold text-xs uppercase tracking-wider mb-4 border border-primary/20">Enterprise Infrastructure</span>
            <h2 class="text-3xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight">Built-in <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-purple-600">Reliability & Performance</span></h2>
            <p class="text-lg text-gray-600 leading-relaxed">Your WordPress website deserves hosting you can rely on every day. CloudCareHost combines dependable infrastructure, proactive management, and responsive support to keep websites running smoothly.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_40px_rgba(20,110,245,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary/5 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/10 to-purple-500/10 flex items-center justify-center text-primary text-2xl mb-6 relative z-10 group-hover:scale-110 transition-transform duration-300 border border-primary/10 group-hover:border-primary/30">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3 relative z-10">99.9% Uptime</h4>
                <p class="text-sm text-gray-500 leading-relaxed relative z-10">Keep your website available when visitors need it. We guarantee maximum uptime for your business.</p>
            </div>
            
            <!-- Card 2 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_40px_rgba(20,110,245,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary/5 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/10 to-purple-500/10 flex items-center justify-center text-primary text-2xl mb-6 relative z-10 group-hover:scale-110 transition-transform duration-300 border border-primary/10 group-hover:border-primary/30">
                    <i class="fas fa-lock"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3 relative z-10">Free SSL</h4>
                <p class="text-sm text-gray-500 leading-relaxed relative z-10">Protect visitor data with encrypted connections. SSL certificates are included and renewed automatically.</p>
            </div>
            
            <!-- Card 3 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_40px_rgba(20,110,245,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary/5 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/10 to-purple-500/10 flex items-center justify-center text-primary text-2xl mb-6 relative z-10 group-hover:scale-110 transition-transform duration-300 border border-primary/10 group-hover:border-primary/30">
                    <i class="fas fa-hdd"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3 relative z-10">NVMe SSD Storage</h4>
                <p class="text-sm text-gray-500 leading-relaxed relative z-10">Experience blazing fast storage for highly responsive website performance and database queries.</p>
            </div>
            
            <!-- Card 4 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_40px_rgba(20,110,245,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary/5 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/10 to-purple-500/10 flex items-center justify-center text-primary text-2xl mb-6 relative z-10 group-hover:scale-110 transition-transform duration-300 border border-primary/10 group-hover:border-primary/30">
                    <i class="fas fa-bolt"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3 relative z-10">LiteSpeed Server</h4>
                <p class="text-sm text-gray-500 leading-relaxed relative z-10">Optimized web delivery with advanced caching mechanisms for significantly quicker page loads.</p>
            </div>
            
            <!-- Card 5 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_40px_rgba(20,110,245,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary/5 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/10 to-purple-500/10 flex items-center justify-center text-primary text-2xl mb-6 relative z-10 group-hover:scale-110 transition-transform duration-300 border border-primary/10 group-hover:border-primary/30">
                    <i class="fas fa-sync"></i>
                </div>
                <h4 class=\"font-bold text-gray-900 text-xl mb-3 relative z-10\">Daily Backups</h4>
                <p class="text-sm text-gray-500 leading-relaxed relative z-10">Keep recent copies of your website safely stored and available for 1-click restoration when needed.</p>
            </div>
            
            <!-- Card 6 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_40px_rgba(20,110,245,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary/5 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/10 to-purple-500/10 flex items-center justify-center text-primary text-2xl mb-6 relative z-10 group-hover:scale-110 transition-transform duration-300 border border-primary/10 group-hover:border-primary/30">
                    <i class="fas fa-headset"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3 relative z-10">24/7 Support</h4>
                <p class="text-sm text-gray-500 leading-relaxed relative z-10">Get expert help whenever a hosting issue needs attention from our dedicated technical team.</p>
            </div>
            
            <!-- Card 7 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_40px_rgba(20,110,245,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary/5 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/10 to-purple-500/10 flex items-center justify-center text-primary text-2xl mb-6 relative z-10 group-hover:scale-110 transition-transform duration-300 border border-primary/10 group-hover:border-primary/30">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3 relative z-10">Free Migration</h4>
                <p class="text-sm text-gray-500 leading-relaxed relative z-10">Move your existing WordPress website to us without the usual hassle, downtime, or data loss.</p>
            </div>
            
            <!-- Card 8 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_40px_rgba(20,110,245,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary/5 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary/10 to-purple-500/10 flex items-center justify-center text-primary text-2xl mb-6 relative z-10 group-hover:scale-110 transition-transform duration-300 border border-primary/10 group-hover:border-primary/30">
                    <i class="fas fa-shield-virus"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-3 relative z-10">Security Protection</h4>
                <p class="text-sm text-gray-500 leading-relaxed relative z-10">Multiple proactive safeguards and firewalls help keep your website and sensitive data fully protected.</p>
            </div>
        </div>
    </div>
</section> 
`;
    content = content.substring(0, start) + newSection + content.substring(end);
    fs.writeFileSync(filePath, content, 'utf-8');
    console.log('Successfully updated the reliability section.');
} else {
    console.log('Could not find the section tags.');
}
