<?php if (isset($component)) { $__componentOriginal951024bfcf58033c82ac11d797616473 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal951024bfcf58033c82ac11d797616473 = $attributes; } ?>
<?php $component = App\View\Components\UserLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\UserLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <!-- Hero Section -->
    <section class="bg-gray-900 relative pt-24 pb-16 md:pt-32 md:pb-24 overflow-hidden border-b border-gray-800">
        <!-- Abstract gradient blobs -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary/20 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[100px] translate-y-1/3 -translate-x-1/4 pointer-events-none"></div>
        
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-white text-sm font-medium mb-6">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    Latest from CloudCareHost
                </div>
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 tracking-tight leading-tight">
                    Insights for the <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-blue-300">Modern Web</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-400 mb-10 max-w-2xl mx-auto">
                    Expert tutorials, tech insights, and product updates to help you build and scale faster.
                </p>
                
                <!-- Search Form -->
                <div class="max-w-xl mx-auto">
                    <form action="<?php echo e(route('blog')); ?>" method="GET" class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400 group-focus-within:text-primary transition-colors"></i>
                        </div>
                        <input type="text" name="search" placeholder="Search insights, tutorials, updates..." value="<?php echo e(request('search')); ?>" class="w-full pl-12 pr-4 py-4 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white/10 transition-all backdrop-blur-sm shadow-2xl">
                        <?php if(request('category')): ?>
                            <input type="hidden" name="category" value="<?php echo e(request('category')); ?>">
                        <?php endif; ?>
                        <button type="submit" class="absolute right-2 top-2 bottom-2 bg-primary hover:bg-primary-hover text-white px-6 rounded-lg font-medium transition-colors shadow-lg">
                            Search
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Nav -->
    <section class="bg-white border-b border-gray-200 sticky top-[72px] z-40 shadow-sm">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="flex items-center overflow-x-auto py-4 scrollbar-hide hide-scroll-bar gap-3">
                <a href="<?php echo e(route('blog')); ?>" class="whitespace-nowrap flex items-center px-4 py-2 rounded-full border <?php echo e(!request('category') ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-700 hover:border-gray-300 hover:bg-gray-50'); ?> font-medium text-sm transition-all">
                    All Articles
                    <span class="ml-2 <?php echo e(!request('category') ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500'); ?> text-[10px] px-2 py-0.5 rounded-full">
                        <?php echo e($categories->sum('blogs_count')); ?>

                    </span>
                </a>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('blog', ['category' => $category->id])); ?>" class="whitespace-nowrap flex items-center px-4 py-2 rounded-full border <?php echo e(request('category') == $category->id ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-700 hover:border-gray-300 hover:bg-gray-50'); ?> font-medium text-sm transition-all">
                        <?php echo e($category->name); ?>

                        <span class="ml-2 <?php echo e(request('category') == $category->id ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500'); ?> text-[10px] px-2 py-0.5 rounded-full">
                            <?php echo e($category->blogs_count); ?>

                        </span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Main Content Grid -->
    <section class="bg-gray-50 py-16 md:py-24">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <?php if(request('search')): ?>
                <div class="mb-10 text-center">
                    <h2 class="text-2xl font-bold text-gray-900">Search results for "<?php echo e(request('search')); ?>"</h2>
                    <p class="text-gray-600 mt-2">Found <?php echo e($blogs->total()); ?> articles</p>
                </div>
            <?php endif; ?>

            <?php if($blogs->isEmpty()): ?>
                <div class="text-center py-20 bg-white rounded-3xl border border-gray-200 shadow-sm max-w-2xl mx-auto">
                    <div class="w-20 h-20 bg-blue-50 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No articles found</h3>
                    <p class="text-gray-500 mb-6">We couldn't find any articles matching your current filters.</p>
                    <a href="<?php echo e(route('blog')); ?>" class="inline-flex items-center text-primary hover:text-primary-hover font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back to all articles
                    </a>
                </div>
            <?php else: ?>

                <!-- Main Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($index === 0 && $blogs->onFirstPage() && !request('search') && !request('category')): ?>
                            <!-- Featured Post (Spans 2 columns if large screen) -->
                            <article class="col-span-1 md:col-span-2 lg:col-span-3 bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl transition-all duration-300 md:flex group cursor-pointer" onclick="window.location='<?php echo e(route('single-blog', $blog->slug)); ?>'">
                                <?php if($blog->thumbnail): ?>
                                    <div class="md:w-1/2 lg:w-3/5 relative overflow-hidden bg-gray-100">
                                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/40 to-transparent z-10 md:bg-none"></div>
                                        <img src="<?php echo e(asset($blog->thumbnail)); ?>" alt="<?php echo e($blog->title); ?>" class="w-full h-64 md:h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                                        
                                        <!-- Mobile-only meta superimposed on image -->
                                        <div class="absolute bottom-4 left-4 z-20 md:hidden flex items-center gap-2">
                                            <span class="bg-white/90 backdrop-blur text-gray-900 text-xs font-bold px-3 py-1 rounded-full"><?php echo e($blog->category->name); ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="p-8 lg:p-12 md:w-1/2 lg:w-2/5 flex flex-col justify-center relative">
                                    <div class="hidden md:flex items-center gap-3 mb-6">
                                        <span class="bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"><?php echo e($blog->category->name); ?></span>
                                        <span class="text-gray-500 text-sm font-medium flex items-center"><i class="far fa-calendar mr-1.5"></i><?php echo e($blog->published_at->format('M d, Y')); ?></span>
                                    </div>
                                    <h2 class="text-2xl lg:text-4xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors leading-tight">
                                        <?php echo e($blog->title); ?>

                                    </h2>
                                    <p class="text-gray-600 mb-8 line-clamp-3 text-lg">
                                        <?php echo e(Str::limit(strip_tags(str_replace('<', ' <', $blog->content)), 200)); ?>

                                    </p>
                                    <div class="mt-auto flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($blog->user->name)); ?>&background=random" alt="Author" class="w-10 h-10 rounded-full">
                                            <div>
                                                <div class="text-sm font-bold text-gray-900"><?php echo e($blog->user->name); ?></div>
                                                <div class="text-xs text-gray-500">Author</div>
                                            </div>
                                        </div>
                                        <div class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center text-gray-400 group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-all">
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php else: ?>
                            <!-- Standard Grid Card -->
                            <article class="bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group cursor-pointer hover:-translate-y-1" onclick="window.location='<?php echo e(route('single-blog', $blog->slug)); ?>'">
                                <?php if($blog->thumbnail): ?>
                                    <div class="relative h-56 overflow-hidden bg-gray-100 flex-shrink-0">
                                        <img src="<?php echo e(asset($blog->thumbnail)); ?>" alt="<?php echo e($blog->title); ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                                        <div class="absolute top-4 left-4 z-20">
                                            <span class="bg-white/90 backdrop-blur text-gray-900 shadow-sm text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"><?php echo e($blog->category->name); ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="p-6 md:p-8 flex flex-col flex-1">
                                    <?php if(!$blog->thumbnail): ?>
                                        <div class="flex items-center gap-3 mb-4">
                                            <span class="bg-blue-50 text-blue-700 shadow-sm text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"><?php echo e($blog->category->name); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors leading-snug line-clamp-2">
                                        <?php echo e($blog->title); ?>

                                    </h3>
                                    <p class="text-gray-600 mb-6 line-clamp-3 flex-1">
                                        <?php echo e(Str::limit(strip_tags(str_replace('<', ' <', $blog->content)), 120)); ?>

                                    </p>
                                    
                                    <div class="mt-auto pt-6 border-t border-gray-100 flex items-center justify-between">
                                        <div class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                                            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($blog->user->name)); ?>&background=random" class="w-6 h-6 rounded-full" alt="author">
                                            <?php echo e($blog->user->name); ?>

                                        </div>
                                        <div class="text-xs text-gray-500 font-medium whitespace-nowrap">
                                            <?php echo e($blog->published_at->format('M d, Y')); ?>

                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Pagination -->
                <?php if($blogs->hasPages()): ?>
                    <div class="mt-16 flex justify-center">
                        <?php echo e($blogs->appends(request()->query())->links()); ?>

                    </div>
                <?php endif; ?>
                
            <?php endif; ?>
            
            <!-- Newsletter / CTA Bottom -->
            <div class="mt-24 bg-gray-900 rounded-[2.5rem] p-10 md:p-16 relative overflow-hidden shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-primary/20"></div>
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-10">
                    <div class="md:w-1/2">
                        <h3 class="text-3xl font-bold text-white mb-4">Never miss an update</h3>
                        <p class="text-gray-400 text-lg">Get the latest web hosting insights, development tutorials, and tips delivered straight to your inbox.</p>
                    </div>
                    <div class="md:w-1/2 w-full">
                        <form class="relative flex" onsubmit="event.preventDefault(); alert('Subscribed!');">
                            <input type="email" placeholder="Enter your email address" class="w-full pl-6 pr-32 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary backdrop-blur-md" required>
                            <button type="submit" class="absolute right-2 top-2 bottom-2 bg-primary hover:bg-primary-hover text-white px-6 rounded-lg font-medium transition-colors shadow">
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <style>
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .hide-scroll-bar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal951024bfcf58033c82ac11d797616473)): ?>
<?php $attributes = $__attributesOriginal951024bfcf58033c82ac11d797616473; ?>
<?php unset($__attributesOriginal951024bfcf58033c82ac11d797616473); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal951024bfcf58033c82ac11d797616473)): ?>
<?php $component = $__componentOriginal951024bfcf58033c82ac11d797616473; ?>
<?php unset($__componentOriginal951024bfcf58033c82ac11d797616473); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\website\resources\views/user/blog.blade.php ENDPATH**/ ?>