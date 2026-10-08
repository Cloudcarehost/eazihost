<?php
$f = "resources/views/hosting/shared.blade.php";
$c = file_get_contents($f);

$start_tag = "{{-- 5. WHAT IS SHARED HOSTING --}}";
$end_tag = "{{-- 7. POWERFUL FEATURES & PERFORMANCE & SECURITY & MANAGEMENT --}}";

$start_pos = strpos($c, $start_tag);
$end_pos = strpos($c, $end_tag);

if ($start_pos === false || $end_pos === false) {
    die("Could not find the start or end tags.");
}

$new_html = <<<'HTML'
    {{-- 5. WHAT IS SHARED HOSTING --}}
    <section class="py-16 md:py-24 bg-white relative overflow-hidden">
        <!-- Abstract background elements -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-sky-50 rounded-full blur-3xl opacity-60 -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-indigo-50 rounded-full blur-3xl opacity-60 translate-y-1/2 -translate-x-1/2 pointer-events-none"></div>

        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <!-- Header section -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-700 mb-6 shadow-sm">
                    <i class="fas fa-server text-sky-500"></i> The Basics
                </div>
                <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-6 leading-tight">What Is Shared Hosting?</h2>
                <p class="text-lg text-slate-600 leading-relaxed mb-6">Shared hosting is a type of web hosting where multiple websites use the resources of the same physical server. Instead of paying for an entire server, you share the server infrastructure with other websites.</p>
                <p class="text-lg text-slate-600 leading-relaxed">This makes shared hosting a practical and affordable choice for personal websites, blogs, startups, and small businesses. With cloudcarehost, the technical side is handled for you, so you can focus on building your website.</p>
            </div>
            
            <!-- How it works: Premium Step-by-Step Box -->
            <div class="bg-slate-900 rounded-[2rem] p-8 lg:p-12 mb-24 relative overflow-hidden shadow-2xl border border-slate-800">
                <!-- Decorative Glows -->
                <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-sky-500/10 blur-[100px] rounded-full pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-indigo-500/10 blur-[80px] rounded-full pointer-events-none"></div>
                
                <div class="relative z-10 text-center mb-12">
                    <h3 class="text-2xl lg:text-3xl font-bold text-white mb-4">How Does Shared Hosting Work?</h3>
                    <p class="text-slate-400 text-sm lg:text-base max-w-2xl mx-auto">Think of shared hosting like an apartment building. The building provides the main infrastructure, while each resident has their own private space and locked door.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative z-10">
                    <!-- Connecting Line for Desktop -->
                    <div class="hidden md:block absolute top-[40%] left-[10%] right-[10%] h-[2px] bg-gradient-to-r from-transparent via-slate-700 to-transparent z-0"></div>
                    
                    @foreach([
                        ['fa-hdd', '1. The Server', 'A powerful physical server provides the computing power and network connection.'],
                        ['fa-cubes', '2. Shared Resources', 'Resources are distributed safely among multiple isolated hosting accounts.'],
                        ['fa-globe', '3. Multiple Websites', 'Websites operate smoothly side-by-side without seeing each other\'s files.'],
                        ['fa-user-shield', '4. Individual Control', 'You get your own control panel to manage just your website securely.']
                    ] as $index => $item)
                    <div class="bg-slate-800/80 backdrop-blur-md border border-slate-700 text-center p-6 rounded-2xl z-10 hover:-translate-y-2 hover:border-sky-500/50 hover:shadow-[0_10px_30px_rgba(14,165,233,0.15)] transition-all duration-300 group">
                        <div class="w-16 h-16 mx-auto bg-slate-900 border border-slate-700 rounded-full flex justify-center items-center text-slate-300 text-2xl mb-4 group-hover:text-sky-400 group-hover:border-sky-500/30 transition-colors shadow-inner relative z-10">
                            <i class="fas {{ $item[0] }}"></i>
                        </div>
                        <h4 class="font-bold text-white mb-2">{{ $item[1] }}</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">{{ $item[2] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Why Is Shared Hosting Affordable & Is it Right For You -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 max-w-7xl mx-auto">
                <!-- Left: Affordable -->
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Why Is Shared Hosting Affordable?</h2>
                    <p class="text-slate-600 mb-8">By sharing infrastructure, we keep costs low while maintaining premium performance.</p>
                    <div class="space-y-6">
                        @foreach([
                            ['Infrastructure costs are shared', 'The cost of server hardware, networking, data center facilities, and other infrastructure is spread across multiple hosting accounts.'],
                            ['Server management is handled by us', 'cloudcarehost takes care of essential server maintenance, allowing you to manage your website without becoming an administrator.'],
                            ['No dedicated hardware is required', 'You get the hosting resources needed for your website without the massive expense of renting a complete physical server.'],
                            ['No advanced administration needed', 'You can manage common website tasks through our intuitive control panel instead of dealing with complex server commands.']
                        ] as $item)
                        <div class="bg-slate-50 border border-slate-200 p-6 rounded-2xl hover:border-sky-300 hover:shadow-md transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-10 h-10 bg-white rounded-lg border border-slate-200 shadow-sm flex items-center justify-center flex-shrink-0 group-hover:bg-sky-50 group-hover:border-sky-200 transition-colors">
                                <i class="fas fa-check text-sky-500"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 mb-1">{{ $item[0] }}</h4>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item[1] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right: Right for You -->
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Is Shared Hosting Right for You?</h2>
                    <p class="text-slate-600 mb-8">A good starting point when you need dependable website hosting without the cost or technical work of a VPS.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach([
                            ['Personal Websites', 'fa-user', 'Create a website for your portfolio, personal projects, or hobbies.'],
                            ['Blogs', 'fa-pen', 'Publish articles and content with hosting that is simple to manage.'],
                            ['Small Business', 'fa-store', 'Professional online presence with hosting for company websites.'],
                            ['Freelancers', 'fa-code', 'Host portfolio websites and client projects straightforwardly.'],
                            ['Startups', 'fa-rocket', 'Get your new business online without committing to high costs.'],
                            ['WordPress', 'fab fa-wordpress', 'Run WordPress websites with tools needed for installation.']
                        ] as $item)
                        <div class="flex flex-col items-start gap-3 bg-white p-6 rounded-2xl border border-slate-200 hover:border-sky-300 hover:shadow-md transition-all duration-300">
                            <div class="w-10 h-10 rounded-xl bg-sky-50 flex justify-center items-center text-sky-600 shadow-sm shrink-0">
                                <i class="fas {{ $item[1] }}"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 mb-1 text-sm">{{ $item[0] }}</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $item[2] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    
HTML;

$c = substr($c, 0, $start_pos) . $new_html . substr($c, $end_pos);
file_put_contents($f, $c);
echo "Upgraded What Is Shared Hosting section.";
?>
