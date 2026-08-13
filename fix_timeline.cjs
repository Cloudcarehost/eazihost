const fs = require('fs');
const path = require('path');

const filePath = 'c:\\xampp\\htdocs\\website\\resources\\views\\hosting\\wordpress.blade.php';
let content = fs.readFileSync(filePath, 'utf8');

const startTag = '<!-- 6. How Managed WordPress Hosting Works -->';
const endTag = '</section>';

const startIndex = content.indexOf(startTag);
// find the first </section> after the start index
const endIndex = content.indexOf(endTag, startIndex) + endTag.length;

const newSection = `<!-- 6. How Managed WordPress Hosting Works -->
<section class="bg-white py-24 relative z-10">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-6 text-center font-poppins text-gray-900">How Managed WordPress Hosting Works</h2>
        <p class="text-gray-600 text-center text-lg mb-16 max-w-3xl mx-auto">Getting started is simple. Choose your plan, launch your WordPress website, and let CloudCareHost take care of the technical work behind it.</p>
        
        <div class="relative">
            <!-- Horizontal Connecting Line (Desktop Only) -->
            <div class="hidden md:block absolute top-8 left-[10%] right-[10%] h-0.5 bg-gradient-to-r from-transparent via-gray-200 to-transparent z-0"></div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                <!-- Step 1 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full border-4 border-white bg-primary text-white shadow-xl shadow-primary/20 mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="font-bold text-xl">01</span>
                    </div>
                    <div class="bg-gray-50/50 hover:bg-white p-6 rounded-2xl border border-gray-100 shadow-lg hover:shadow-xl group-hover:border-primary/30 transition-all w-full h-full">
                        <h3 class="font-bold text-gray-900 text-lg mb-3">Choose Your Plan</h3>
                        <p class="text-sm text-gray-600">Pick a Managed WordPress Hosting plan with the resources that fit your website.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full border-4 border-white bg-primary text-white shadow-xl shadow-primary/20 mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="font-bold text-xl">02</span>
                    </div>
                    <div class="bg-gray-50/50 hover:bg-white p-6 rounded-2xl border border-gray-100 shadow-lg hover:shadow-xl group-hover:border-primary/30 transition-all w-full h-full">
                        <h3 class="font-bold text-gray-900 text-lg mb-3">Install WordPress</h3>
                        <p class="text-sm text-gray-600">Get your WordPress website up and running without dealing with complicated server setup.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full border-4 border-white bg-primary text-white shadow-xl shadow-primary/20 mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="font-bold text-xl">03</span>
                    </div>
                    <div class="bg-gray-50/50 hover:bg-white p-6 rounded-2xl border border-gray-100 shadow-lg hover:shadow-xl group-hover:border-primary/30 transition-all w-full h-full">
                        <h3 class="font-bold text-gray-900 text-lg mb-3">We Handle the Technical Work</h3>
                        <p class="text-sm text-gray-600">CloudCareHost helps manage updates, security, backups, performance, and routine hosting tasks.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full border-4 border-white bg-primary text-white shadow-xl shadow-primary/20 mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="font-bold text-xl">04</span>
                    </div>
                    <div class="bg-gray-50/50 hover:bg-white p-6 rounded-2xl border border-gray-100 shadow-lg hover:shadow-xl group-hover:border-primary/30 transition-all w-full h-full">
                        <h3 class="font-bold text-gray-900 text-lg mb-3">Focus on Your Website</h3>
                        <p class="text-sm text-gray-600">Spend your time creating, selling, publishing, and growing while your hosting is managed in the background.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>`;

if (startIndex !== -1 && endIndex !== -1) {
    const before = content.substring(0, startIndex);
    const after = content.substring(endIndex);
    fs.writeFileSync(filePath, before + newSection + after, 'utf8');
    console.log('Successfully replaced the section with a horizontal layout.');
} else {
    console.log('Could not find the section boundaries.');
}
