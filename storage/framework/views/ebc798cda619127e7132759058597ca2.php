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
    <?php
        $currentUrl = urlencode(url()->current());
        $title = urlencode($blog->title);
        $thumb = $blog->thumbnail ? urlencode(asset($blog->thumbnail)) : '';
        $words = str_word_count(strip_tags($blog->content));
        $minutes = max(1, round($words / 200));
    ?>

    <!-- Article Header -->
    <section class="bg-white pt-24 pb-12 mt-[72px]">
        <div class="container max-w-4xl mx-auto px-4">
            
            <a href="<?php echo e(route('blog')); ?>" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-primary transition-colors mb-8 group">
                <div class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center mr-3 group-hover:border-primary group-hover:bg-primary/5 transition-all">
                    <i class="fas fa-arrow-left text-xs"></i>
                </div>
                Back to Blog
            </a>

            <div class="flex items-center gap-3 mb-6">
                <span class="bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider"><?php echo e($blog->category->name); ?></span>
                <span class="text-gray-500 text-sm font-medium flex items-center">
                    <i class="far fa-clock mr-1.5 opacity-70"></i> <?php echo e($minutes); ?> min read
                </span>
            </div>

            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-8 leading-tight tracking-tight">
                <?php echo e($blog->title); ?>

            </h1>

            <p class="text-xl md:text-2xl text-gray-500 mb-10 leading-relaxed max-w-3xl">
                <?php echo e($blog->excerpt ?? Str::limit(strip_tags($blog->content), 120)); ?>

            </p>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between border-t border-b border-gray-100 py-6 gap-6">
                <div class="flex items-center gap-4">
                    <img src="<?php echo e($blog->user->avatar_url); ?>" alt="Author" class="w-12 h-12 rounded-full border-2 border-white shadow-md object-cover">
                    <div>
                        <div class="font-bold text-gray-900 text-lg"><?php echo e($blog->user->name); ?></div>
                        <div class="text-sm text-gray-500"><?php echo e($blog->published_at->format('F j, Y')); ?></div>
                    </div>
                </div>
                
                <!-- Share Buttons (Header) -->
                <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-500 mr-2">Share:</span>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo e($currentUrl); ?>&text=<?php echo e($title); ?>" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-50 text-gray-600 flex items-center justify-center hover:bg-black hover:text-white transition-all shadow-sm">
                        <i class="fab fa-x-twitter"></i>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo e($currentUrl); ?>" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-50 text-gray-600 flex items-center justify-center hover:bg-[#0A66C2] hover:text-white transition-all shadow-sm">
                        <i class="fab fa-linkedin-in text-sm"></i>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e($currentUrl); ?>" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-50 text-gray-600 flex items-center justify-center hover:bg-[#1877F2] hover:text-white transition-all shadow-sm">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <button class="w-9 h-9 rounded-full bg-gray-50 text-gray-600 flex items-center justify-center hover:bg-gray-200 transition-all shadow-sm" id="copyLinkBtnSmall" title="Copy Link">
                        <i class="fas fa-link text-sm"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="bg-white pb-20">
        <div class="container max-w-4xl mx-auto px-4">
            
            <?php if($blog->thumbnail): ?>
                <figure class="mb-16 -mt-4 relative rounded-3xl overflow-hidden shadow-2xl">
                    <img src="<?php echo e(asset($blog->thumbnail)); ?>" alt="<?php echo e($blog->title); ?>" class="w-full object-cover">
                    <?php if(!empty($blog->image_caption)): ?>
                        <figcaption class="absolute bottom-0 inset-x-0 p-4 bg-gradient-to-t from-gray-900/80 to-transparent text-sm text-white/90 font-medium">
                            <?php echo $blog->image_caption; ?>

                        </figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>

            <div class="flex flex-col lg:flex-row gap-12 relative">
                <!-- Sticky Sidebar Share (Desktop only) -->
                <div class="hidden lg:block w-16 shrink-0 relative">
                    <div class="sticky top-32 flex flex-col gap-3 items-center">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2" style="writing-mode: vertical-rl; transform: rotate(180deg);">Share</span>
                        <div class="w-px h-8 bg-gray-200 mb-2"></div>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo e($currentUrl); ?>&text=<?php echo e($title); ?>" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-full border border-gray-200 text-gray-600 flex items-center justify-center hover:border-black hover:text-black transition-all">
                            <i class="fab fa-x-twitter text-lg"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo e($currentUrl); ?>" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-full border border-gray-200 text-gray-600 flex items-center justify-center hover:border-[#0A66C2] hover:text-[#0A66C2] transition-all">
                            <i class="fab fa-linkedin-in text-lg"></i>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e($currentUrl); ?>" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-full border border-gray-200 text-gray-600 flex items-center justify-center hover:border-[#1877F2] hover:text-[#1877F2] transition-all">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="https://api.whatsapp.com/send?text=<?php echo e(urlencode($blog->title . ' ' . url()->current())); ?>" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-full border border-gray-200 text-gray-600 flex items-center justify-center hover:border-[#25D366] hover:text-[#25D366] transition-all">
                            <i class="fab fa-whatsapp text-lg"></i>
                        </a>
                    </div>
                </div>

                <!-- Article Body -->
                <article class="prose prose-lg max-w-none text-gray-700 bg-white prose-headings:text-gray-900 prose-headings:font-bold prose-headings:-tracking-wider prose-h2:text-3xl prose-h2:mt-12 prose-h2:border-b prose-h2:border-gray-100 prose-h2:pb-4 prose-h3:text-2xl prose-a:text-primary hover:prose-a:text-primary-hover prose-img:rounded-2xl prose-img:shadow-md prose-blockquote:bg-blue-50 prose-blockquote:border-l-4 prose-blockquote:border-primary prose-blockquote:py-2 prose-blockquote:font-serif prose-blockquote:text-gray-800 prose-blockquote:rounded-r-lg lg:flex-1 w-full" style="font-family: 'Inter', sans-serif; font-size: 1.125rem; line-height: 1.8;">
                    <?php echo $blog->content; ?>

                </article>
            </div>

            <!-- Tags & Meta -->
            <?php if(!empty($blog->tags)): ?>
                <div class="mt-16 pt-8 border-t border-gray-200 flex flex-wrap items-center gap-3">
                    <span class="text-sm font-bold text-gray-900 mr-2">Tags:</span>
                    <?php $__currentLoopData = explode(',', $blog->tags); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="#" class="px-4 py-1.5 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm font-medium transition-colors">
                            <?php echo e(trim($tag)); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <!-- Author Box -->
            <div class="mt-16 pt-8 border-t border-gray-100 flex flex-col md:flex-row gap-6 items-start">
                <img src="<?php echo e($blog->user->avatar_url); ?>" alt="<?php echo e($blog->user->name); ?>" class="w-24 h-24 rounded-full border-4 border-gray-50 shadow-md flex-shrink-0 object-cover">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Written by <?php echo e($blog->user->name); ?></h3>
                    <p class="text-gray-600 mb-4 leading-relaxed"><?php echo e($blog->user->bio ?? 'The author hasn\'t added a bio yet.'); ?></p>
                    <div class="flex gap-3">
                        <?php if($blog->user->twitter_url): ?>
                            <a href="<?php echo e($blog->user->twitter_url); ?>" target="_blank" class="w-8 h-8 rounded-full bg-gray-50 text-gray-500 flex items-center justify-center hover:bg-black hover:text-white transition-colors">
                                <i class="fab fa-x-twitter text-sm"></i>
                            </a>
                        <?php endif; ?>
                        <?php if($blog->user->linkedin_url): ?>
                            <a href="<?php echo e($blog->user->linkedin_url); ?>" target="_blank" class="w-8 h-8 rounded-full bg-gray-50 text-gray-500 flex items-center justify-center hover:bg-[#0A66C2] hover:text-white transition-colors">
                                <i class="fab fa-linkedin-in text-sm"></i>
                            </a>
                        <?php endif; ?>
                        <?php if($blog->user->facebook_url): ?>
                            <a href="<?php echo e($blog->user->facebook_url); ?>" target="_blank" class="w-8 h-8 rounded-full bg-gray-50 text-gray-500 flex items-center justify-center hover:bg-[#1877F2] hover:text-white transition-colors">
                                <i class="fab fa-facebook-f text-sm"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Feedback / Helpful Section -->
            <div class="mt-12 bg-gray-50 rounded-[2rem] p-8 md:p-12 text-center border mr-2 border-gray-100">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Did you find this article helpful?</h3>
                <p class="text-gray-600 mb-8 max-w-lg mx-auto">Your feedback helps us continuously improve our content and deliver better insights to our community.</p>
                <div class="flex justify-center gap-4">
                    <button class="group w-16 h-16 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center hover:border-green-500 hover:bg-green-50 transition-all" id="helpfulYes">
                        <i class="fas fa-thumbs-up text-xl text-gray-400 group-hover:text-green-500 transition-colors"></i>
                    </button>
                    <button class="group w-16 h-16 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center hover:border-red-500 hover:bg-red-50 transition-all" id="helpfulNo">
                        <i class="fas fa-thumbs-down text-xl text-gray-400 group-hover:text-red-500 transition-colors"></i>
                    </button>
                </div>
            </div>

        </div>
    </section>

    <!-- Related Articles -->
    <?php if($relatedBlogs->count() > 0): ?>
    <section class="bg-gray-50 py-20 border-t border-gray-200">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="flex items-center justify-between mb-12">
                <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Keep Reading</h2>
                <a href="<?php echo e(route('blog')); ?>" class="hidden md:inline-flex items-center font-medium text-primary hover:text-primary-hover transition-colors">
                    View all articles <i class="fas fa-arrow-right ml-2 text-sm"></i>
                </a>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php $__currentLoopData = $relatedBlogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group cursor-pointer hover:-translate-y-1" onclick="window.location='<?php echo e(route('single-blog', $related->slug)); ?>'">
                        <?php if($related->thumbnail): ?>
                            <div class="relative h-56 overflow-hidden bg-gray-100 flex-shrink-0">
                                <img src="<?php echo e(asset($related->thumbnail)); ?>" alt="<?php echo e($related->title); ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute top-4 left-4 z-20">
                                    <span class="bg-white/90 backdrop-blur text-gray-900 shadow-sm text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"><?php echo e($related->category->name); ?></span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="p-6 pb-0">
                                <span class="bg-blue-50 text-blue-700 shadow-sm text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"><?php echo e($related->category->name); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="p-8 flex flex-col flex-1">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors leading-snug line-clamp-2">
                                <?php echo e($related->title); ?>

                            </h3>
                            <p class="text-gray-600 mb-6 line-clamp-2 flex-1">
                                <?php echo e(Str::limit(strip_tags(str_replace('<', ' <', $related->content)), 100)); ?>

                            </p>
                            
                            <div class="mt-auto pt-6 border-t border-gray-100 flex items-center justify-between">
                                <div class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                                    <img src="<?php echo e($related->user->avatar_url); ?>" class="w-6 h-6 rounded-full object-cover" alt="author">
                                    <?php echo e($related->user->name); ?>

                                </div>
                                <div class="text-xs text-gray-500 font-medium">
                                    <?php echo e($related->published_at->format('M d, Y')); ?>

                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <div class="mt-10 text-center md:hidden">
                <a href="<?php echo e(route('blog')); ?>" class="inline-flex items-center justify-center bg-white border border-gray-200 text-gray-900 hover:bg-gray-50 font-bold px-6 py-3 rounded-xl transition-colors w-full shadow-sm">
                    View all articles
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Thanks Modal for Feedback -->
    <div id="thanksModal" class="fixed inset-0 z-[100] hidden items-center justify-center px-4 backdrop-blur-sm bg-gray-900/40 transition-opacity duration-300 opacity-0">
        <div id="thanksModalContent" class="relative max-w-sm w-full bg-white rounded-3xl shadow-2xl p-8 transform transition-all duration-300 scale-95 translate-y-4 opacity-0 text-center border mr-2 border-gray-100">
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-green-500 mx-auto mb-6">
                <i class="fas fa-check text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Thank you!</h3>
            <p class="text-gray-600 mb-8">We appreciate your feedback. It helps us make our content better.</p>
            <button id="closeThanks" class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-3 px-6 rounded-xl transition-colors shadow">
                Close
            </button>
        </div>
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        #thanksModal.show {
            opacity: 1;
        }
        #thanksModalContent.show {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Copy Link
            document.querySelectorAll('#copyLinkBtnSmall').forEach(btn => {
                btn.addEventListener('click', async function () {
                    const url = window.location.href;
                    try {
                        await navigator.clipboard.writeText(url);
                        
                        // Change icon temporarily
                        const icon = this.querySelector('i');
                        const originalClass = icon.className;
                        icon.className = 'fas fa-check text-green-500';
                        
                        setTimeout(() => {
                            icon.className = originalClass;
                        }, 2000);
                        
                        const t = document.createElement('div');
                        t.textContent = 'Link copied to clipboard!';
                        t.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] bg-gray-900 text-white px-6 py-3 rounded-full shadow-2xl text-sm font-medium transition-all duration-300 transform translate-y-4 opacity-0';
                        document.body.appendChild(t);
                        
                        // Animate in
                        requestAnimationFrame(() => {
                            t.style.transform = 'translateY(0)';
                            t.style.opacity = '1';
                        });
                        
                        // Animate out and remove
                        setTimeout(() => {
                            t.style.transform = 'translateY(4px)';
                            t.style.opacity = '0';
                            setTimeout(() => t.remove(), 300);
                        }, 3000);
                    } catch {
                        alert('Copy failed \u2014 please copy from address bar.');
                    }
                });
            });

            // Feedback Modal
            const helpfulYes = document.getElementById('helpfulYes');
            const helpfulNo = document.getElementById('helpfulNo');
            const thanksModal = document.getElementById('thanksModal');
            const thanksModalContent = document.getElementById('thanksModalContent');
            const closeThanks = document.getElementById('closeThanks');

            function showThanksModal() {
                if (!thanksModal || !thanksModalContent) return;
                
                // Set state as hidden to avoid clicking again
                helpfulYes.disabled = true;
                helpfulNo.disabled = true;
                
                thanksModal.classList.remove('hidden');
                thanksModal.classList.add('flex');
                
                requestAnimationFrame(() => {
                    thanksModal.classList.add('show');
                    thanksModalContent.classList.add('show');
                });
            }

            function hideThanksModal() {
                if (!thanksModal || !thanksModalContent) return;
                
                thanksModalContent.classList.remove('show');
                thanksModal.classList.remove('show');
                
                setTimeout(() => {
                    thanksModal.classList.remove('flex');
                    thanksModal.classList.add('hidden');
                }, 300);
            }

            if (helpfulYes) helpfulYes.addEventListener('click', showThanksModal);
            if (helpfulNo) helpfulNo.addEventListener('click', showThanksModal);
            if (closeThanks) closeThanks.addEventListener('click', hideThanksModal);
            
            // Close modal when clicking outside
            if (thanksModal) {
                thanksModal.addEventListener('click', function(e) {
                    if (e.target === thanksModal) hideThanksModal();
                });
            }
            
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && thanksModal && !thanksModal.classList.contains('hidden')) {
                    hideThanksModal();
                }
            });
        });
    </script>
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
<?php /**PATH C:\xampp\htdocs\website\resources\views/user/single-blog.blade.php ENDPATH**/ ?>