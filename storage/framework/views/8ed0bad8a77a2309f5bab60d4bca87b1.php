<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>  <?php $__env->slot('header', null, []); ?>  <?php echo e(__('Dashboard')); ?>  <?php $__env->endSlot(); ?> <div class="py-6"> <div class="w-full mx-auto"> <!-- Pricing Plans Section --> <div class="p-4 dark: overflow-hidden shadow-sm sm:rounded-lg"> <div class="p-6 text-gray-900 "> <div class="flex justify-between items-center mb-6"> <h2 class="text-2xl font-semibold">Reset Plans Pricing --</h2> <div class="flex justify-between items-center mb-6"> <!-- <h2 class="text-2xl font-semibold">Reset Plans Pricing</h2> --> <a href="<?php echo e(route('plans.getPlansData')); ?>" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md transition duration-300 flex items-center"> Reset </a> </div> </div> </div> </div> <!-- Pricing Plans Section --> <div class="p-4 dark: overflow-hidden shadow-sm sm:rounded-lg"> <div class="p-6 text-gray-900 "> <div class="flex justify-between items-center mb-6"> <h2 class="text-2xl font-semibold">Reset Plans Pricing</h2> <button id="resetPlansBtn" class="inline-flex items-center bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md transition duration-300" type="button"> <svg id="resetSpinner" class="animate-spin -ml-1 mr-2 h-5 w-5 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"> <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
</circle> <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 10-8 10z">
</path> </svg> <span id="resetBtnText">Reset</span> </button> </div> </div> </div> <!-- Result Modal --> <div id="plansResultModal" class="fixed inset-0 z-50 hidden items-center justify-center px-4"> <div class="absolute inset-0 bg-white opacity-50">
</div> <div class="dark: rounded-lg shadow-xl max-w-lg w-full z-10 p-6"> <div class="flex items-start justify-between"> <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 ">Sync Result</h3> <button id="closeModal" class="text-gray-500 hover:text-gray-700 ">&times;</button> </div> <div class="mt-4 text-sm text-gray-700 "> <p id="modalMessage">Processing...</p> <div id="modalCounts" class="mt-4 hidden"> <ul class="space-y-1"> <li>
<strong>Inserted:</strong> <span id="countInserted">0</span>
</li> <li>
<strong>Updated:</strong> <span id="countUpdated">0</span>
</li> <li>
<strong>Total processed:</strong> <span id="countTotal">0</span>
</li> </ul> </div> </div> <div class="mt-6 text-right"> <button id="modalOkBtn" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md"> OK </button> </div> </div> </div> <!-- Content Management Section --> <div class="dark: overflow-hidden shadow-sm sm:rounded-lg mt-6"> <div class="p-6 text-gray-900 "> <div class="flex justify-between items-center mb-6"> <h2 class="text-2xl font-semibold">Content Management</h2> <div class="flex space-x-2"> <a href="<?php echo e(route('blogs.create')); ?>?type=blog" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md"> Create Blog </a> <a href="<?php echo e(route('blogs.create')); ?>?type=kb" class="bg-primary hover:bg-green-700 text-gray-900 font-medium py-2 px-4 rounded-md"> Create KB </a> </div> </div> <!-- Search & Filters --> <?php if(in_array(request('type', 'blog'), ['blog', 'kb'])): ?> <div class="mb-6 dark: p-4 rounded-lg"> <form action="<?php echo e(route('dashboard')); ?>" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4"> <div> <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search by Title</label> <input type="text" name="search" id="search" value="<?php echo e(request('search')); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary "> </div> <div> <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Filter by Category</label> <select name="category" id="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary "> <option value="">All Categories</option> <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <option value="<?php echo e($category->id); ?>" <?php echo e(request('category') == $category->id ? 'selected' : ''); ?>> <?php echo e($category->name); ?> </option> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> </select> </div> <div class="flex items-end"> <button type="submit" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md"> Apply Filters </button> <?php if(request()->has('search') || request()->has('category')): ?> <a href="<?php echo e(route('dashboard')); ?>" class="ml-2 text-primary-hover hover:text-orange-800 :text-primary"> Clear Filters </a> <?php endif; ?> </div> </form> </div> <?php endif; ?> <?php if(request('type', 'blog') == 'blog'): ?> <!-- BLOGS Section --> <div class="mb-8" id="blogsSectionWrapper"> <div class="flex items-center justify-between mb-4"> <h3 class="text-lg font-semibold">Blog Posts</h3> <button id="toggleBlogsBtn" aria-expanded="true" class="ml-4 inline-flex items-center justify-center h-7 w-7 rounded-full bg-white text-gray-700 hover:bg-white"> <span id="toggleBlogsIcon" class="text-sm font-bold">−</span> </button> </div> <div id="blogsContent"> <div class="overflow-x-auto"> <table class="min-w-full divide-y divide-gray-200 "> <thead class="bg-white "> <tr> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th> <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th> </tr> </thead> <tbody class="bg-white divide-y divide-gray-200 "> <?php $__empty_1 = true; $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <tr> <td class="px-6 py-4 whitespace-nowrap"> <div class="flex items-center"> <?php if($blog->thumbnail): ?> <div class="flex-shrink-0 h-10 w-10 mr-4"> <img class="h-10 w-10 rounded-md object-cover" src="<?php echo e(asset('storage/' . $blog->thumbnail)); ?>" alt="<?php echo e($blog->title); ?>"> </div> <?php endif; ?> <div> <div class="text-sm font-medium text-gray-900 "> <a href="<?php echo e(route('blogs.show', $blog->slug)); ?>" class="hover:text-primary-hover :text-primary"><?php echo e($blog->title); ?></a> </div> <div class="text-sm text-gray-500 "> <?php echo e(Str::limit($blog->excerpt, 50)); ?> </div> </div> </div> </td> <td class="px-6 py-4 whitespace-nowrap"> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-orange-800 "> <?php echo e($blog->category->name); ?> </span> </td> <td class="px-6 py-4 whitespace-nowrap"> <?php if($blog->published_at && $blog->published_at <= now()): ?> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 ">Published</span> <?php elseif($blog->published_at): ?> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 ">Scheduled</span> <?php else: ?> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-white text-gray-800 ">Draft</span> <?php endif; ?> </td> <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 "> <?php echo e($blog->created_at->format('M d, Y')); ?> </td> <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"> <div class="flex justify-end space-x-2"> <a href="<?php echo e(route('blogs.edit', $blog->id)); ?>" class="text-primary-hover hover:text-orange-900 :text-primary"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
</path>
</svg> </a> <form action="<?php echo e(route('blogs.destroy', $blog->id)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');"> <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?> <button type="submit" class="text-primary hover:text-red-900 :text-primary"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
</path>
</svg> </button> </form> <a href="<?php echo e(route('blogs.show', $blog->slug)); ?>" target="_blank" class="text-gray-600 hover:text-gray-900 :text-gray-700"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
</path>
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
</path>
</svg> </a> </div> </td> </tr> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr> <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 "> No blog posts found. <a href="<?php echo e(route('blogs.create')); ?>" class="text-primary-hover hover:text-orange-800 :text-primary">Create one now</a>. </td> </tr> <?php endif; ?> </tbody> </table> </div> <div class="mt-6"> <?php echo e($blogs->appends(request()->except(['blogs_page','kbs_page']))->links()); ?> </div> </div> </div> <?php endif; ?> <?php if(request('type') == 'kb'): ?> <!-- KB Section --> <div class="mb-8" id="kbsSectionWrapper"> <div class="flex items-center justify-between mb-4"> <h3 class="text-lg font-semibold">Knowledge Base (KB)</h3> <button id="toggleKbsBtn" aria-expanded="true" class="ml-4 inline-flex items-center justify-center h-7 w-7 rounded-full bg-white text-gray-700 hover:bg-white"> <span id="toggleKbsIcon" class="text-sm font-bold">−</span> </button> </div> <div id="kbsContent"> <div class="overflow-x-auto"> <table class="min-w-full divide-y divide-gray-200 "> <thead class="bg-white "> <tr> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th> <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th> </tr> </thead> <tbody class="bg-white divide-y divide-gray-200 "> <?php $__empty_1 = true; $__currentLoopData = $kbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <tr> <td class="px-6 py-4 whitespace-nowrap"> <div class="flex items-center"> <?php if($kb->thumbnail): ?> <div class="flex-shrink-0 h-10 w-10 mr-4"> <img class="h-10 w-10 rounded-md object-cover" src="<?php echo e(asset('storage/' . $kb->thumbnail)); ?>" alt="<?php echo e($kb->title); ?>"> </div> <?php endif; ?> <div> <div class="text-sm font-medium text-gray-900 "> <a href="<?php echo e(route('blogs.show', $kb->slug)); ?>" class="hover:text-primary-hover :text-primary"><?php echo e($kb->title); ?></a> </div> <div class="text-sm text-gray-500 "> <?php echo e(Str::limit($kb->excerpt, 50)); ?> </div> </div> </div> </td> <td class="px-6 py-4 whitespace-nowrap"> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-orange-800 "> <?php echo e($kb->category->name); ?> </span> </td> <td class="px-6 py-4 whitespace-nowrap"> <?php if($kb->published_at && $kb->published_at <= now()): ?> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 ">Published</span> <?php elseif($kb->published_at): ?> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 ">Scheduled</span> <?php else: ?> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-white text-gray-800 ">Draft</span> <?php endif; ?> </td> <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 "> <?php echo e($kb->created_at->format('M d, Y')); ?> </td> <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"> <div class="flex justify-end space-x-2"> <a href="<?php echo e(route('blogs.edit', $kb->id)); ?>" class="text-primary-hover hover:text-orange-900 :text-primary"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
</path>
</svg> </a> <form action="<?php echo e(route('blogs.destroy', $kb->id)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this KB item?');"> <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?> <button type="submit" class="text-primary hover:text-red-900 :text-primary"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
</path>
</svg> </button> </form> <a href="<?php echo e(route('blogs.show', $kb->slug)); ?>" target="_blank" class="text-gray-600 hover:text-gray-900 :text-gray-700"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
</path>
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
</path>
</svg> </a> </div> </td> </tr> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr> <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 "> No KB items found. <a href="<?php echo e(route('blogs.create')); ?>?type=kb" class="text-primary-hover hover:text-orange-800 :text-primary">Create one now</a>. </td> </tr> <?php endif; ?> </tbody> </table> </div> <div class="mt-6"> <?php echo e($kbs->appends(request()->except(['blogs_page','kbs_page']))->links()); ?> </div> </div> </div> <?php endif; ?> <?php if(request('type') == 'categories'): ?> <!-- Categories Management Section --> <div class="dark: overflow-hidden shadow-sm sm:rounded-lg mt-6"> <div class="p-6 text-gray-900 "> <div class="flex justify-between items-center mb-6"> <h2 class="text-2xl font-semibold">Categories Management</h2> <button onclick="openCreateModal()" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md"> Create Category </button> </div> <!-- Categories Table --> <h3 class="text-lg font-semibold mb-4">Blog Categories</h3><div class="overflow-x-auto mb-8"> <table class="min-w-full divide-y divide-gray-200 "> <thead class="bg-white "> <tr> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posts Count</th> <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th> </tr> </thead> <tbody class="bg-white divide-y divide-gray-200 " id="categoriesTableBody"> <?php $__empty_1 = true; $__currentLoopData = $blogCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <tr id="category-<?php echo e($category->id); ?>" data-category='<?php echo json_encode($category, 15, 512) ?>'> <td class="px-6 py-4 whitespace-nowrap"> <div class="text-sm font-medium text-gray-900 category-name"> <?php echo e($category->name); ?> </div> <input type="text" class="hidden w-full text-sm border rounded px-2 py-1 edit-input" value="<?php echo e($category->name); ?>" data-field="name"> </td> <td class="px-6 py-4 whitespace-nowrap"> <div class="text-sm text-gray-500 category-slug"> <?php echo e($category->slug); ?> </div> <input type="text" class="hidden w-full text-sm border rounded px-2 py-1 edit-input" value="<?php echo e($category->slug); ?>" data-field="slug"> </td> <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 "> <?php echo e($category->blogs_count); ?> </td> <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"> <div class="flex justify-end space-x-2"> <!-- Edit Button --> <button onclick="enableEdit(<?php echo e($category->id); ?>)" class="text-primary-hover hover:text-orange-900 :text-primary edit-btn"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
</path> </svg> </button> <!-- Save Button (Hidden by default) --> <button onclick="saveCategory(<?php echo e($category->id); ?>)" class="hidden text-primary hover:text-green-900 :text-primary save-btn"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
</path> </svg> </button> <!-- Cancel Button (Hidden by default) --> <button onclick="cancelEdit(<?php echo e($category->id); ?>)" class="hidden text-gray-600 hover:text-gray-900 :text-gray-700 cancel-btn"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
</path> </svg> </button> <!-- Delete Button --> <button onclick="openDeleteModal(<?php echo e($category->id); ?>, '<?php echo e($category->name); ?>')" class="text-primary hover:text-red-900 :text-primary"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
</path> </svg> </button> </div> </td> </tr> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr> <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 "> No categories found. </td> </tr> <?php endif; ?> </tbody> </table> </div> <div class="mt-6 mb-8"> <?php echo e($blogCategories->appends(request()->except(['blog_cat_page','kb_cat_page']))->links()); ?> </div> <h3 class="text-lg font-semibold mb-4">Knowledge Base Categories</h3><div class="overflow-x-auto mb-8"> <table class="min-w-full divide-y divide-gray-200 "> <thead class="bg-white "> <tr> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posts Count</th> <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th> </tr> </thead> <tbody class="bg-white divide-y divide-gray-200 " id="kbCategoriesTableBody"> <?php $__empty_1 = true; $__currentLoopData = $kbCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <tr id="category-<?php echo e($category->id); ?>" data-category='<?php echo json_encode($category, 15, 512) ?>'> <td class="px-6 py-4 whitespace-nowrap"> <div class="text-sm font-medium text-gray-900 category-name"> <?php echo e($category->name); ?> </div> <input type="text" class="hidden w-full text-sm border rounded px-2 py-1 edit-input" value="<?php echo e($category->name); ?>" data-field="name"> </td> <td class="px-6 py-4 whitespace-nowrap"> <div class="text-sm text-gray-500 category-slug"> <?php echo e($category->slug); ?> </div> <input type="text" class="hidden w-full text-sm border rounded px-2 py-1 edit-input" value="<?php echo e($category->slug); ?>" data-field="slug"> </td> <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 "> <?php echo e($category->blogs_count); ?> </td> <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"> <div class="flex justify-end space-x-2"> <!-- Edit Button --> <button onclick="enableEdit(<?php echo e($category->id); ?>)" class="text-primary-hover hover:text-orange-900 :text-primary edit-btn"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path> </svg> </button> <!-- Save Button (Hidden by default) --> <button onclick="saveCategory(<?php echo e($category->id); ?>)" class="hidden text-primary hover:text-green-900 :text-primary save-btn"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path> </svg> </button> <!-- Cancel Button (Hidden by default) --> <button onclick="cancelEdit(<?php echo e($category->id); ?>)" class="hidden text-gray-600 hover:text-gray-900 :text-gray-700 cancel-btn"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path> </svg> </button> <!-- Delete Button --> <button onclick="openDeleteModal(<?php echo e($category->id); ?>, '<?php echo e($category->name); ?>')" class="text-primary hover:text-red-900 :text-primary"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path> </svg> </button> </div> </td> </tr> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr> <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 "> No KB categories found. </td> </tr> <?php endif; ?> </tbody> </table> </div> <div class="mt-6"> <?php echo e($kbCategories->appends(request()->except(['blog_cat_page','kb_cat_page']))->links()); ?> </div> </div> </div> <!-- Create Category Modal --> <div id="createCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center px-4"> <div class="absolute inset-0 bg-white opacity-50">
</div> <div class="dark: rounded-lg shadow-xl max-w-md w-full z-10 p-6"> <div class="flex items-start justify-between mb-4"> <h3 class="text-lg font-semibold text-gray-900 ">Create New Category</h3> <button onclick="closeCreateModal()" class="text-gray-500 hover:text-gray-700 ">&times;</button> </div> <form id="createCategoryForm" action="<?php echo e(route('categories.store')); ?>" method="POST"> <?php echo csrf_field(); ?> <div class="space-y-4"> <div> <label for="categoryName" class="block text-sm font-medium text-gray-700 mb-1"> Category Name * </label> <input type="text" name="name" id="categoryName" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary "> </div> <div> <label for="categorySlug" class="block text-sm font-medium text-gray-700 mb-1"> Slug * </label> <input type="text" name="slug" id="categorySlug" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary "> </div> <div> <label for="categoryType" class="block text-sm font-medium text-gray-700 mb-1"> Type * </label> <select name="type" id="categoryType" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary "><option value="blog">Blog Category</option><option value="kb">Knowledge Base Category</option></select> </div> <div> <label for="categoryParent" class="block text-sm font-medium text-gray-700 mb-1"> Parent Category (Optional) </label> <select name="parent_id" id="categoryParent" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary "><option value="">None (Top Level)</option><optgroup label="Blog Categories"><?php $__currentLoopData = $blogParents ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>"><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></optgroup><optgroup label="KB Categories"><?php $__currentLoopData = $kbParents ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>"><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></optgroup></select> </div> </div> <div class="mt-6 flex justify-end space-x-3"> <button type="button" onclick="closeCreateModal()" class="bg-white0 hover:bg-gray-600 text-gray-900 font-medium py-2 px-4 rounded-md"> Cancel </button> <button type="submit" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md"> Create Category </button> </div> </form> </div> </div> <!-- Delete Confirmation Modal --> <div id="deleteCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center px-4"> <div class="absolute inset-0 bg-white opacity-50">
</div> <div class="dark: rounded-lg shadow-xl max-w-md w-full z-10 p-6"> <div class="flex items-start justify-between mb-4"> <h3 class="text-lg font-semibold text-gray-900 ">Delete Category</h3> <button onclick="closeDeleteModal()" class="text-gray-500 hover:text-gray-700 ">&times;</button> </div> <div class="mb-4"> <p class="text-gray-700 "> Are you sure you want to delete category "<span id="deleteCategoryName" class="font-semibold">
</span>"? </p> <p class="text-sm text-primary mt-2"> This action cannot be undone. </p> </div> <form id="deleteCategoryForm" method="POST"> <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?> <div class="flex justify-end space-x-3"> <button type="button" onclick="closeDeleteModal()" class="bg-white0 hover:bg-gray-600 text-gray-900 font-medium py-2 px-4 rounded-md"> Cancel </button> <button type="submit" class="bg-primary hover:bg-red-700 text-gray-900 font-medium py-2 px-4 rounded-md"> Delete Category </button> </div> </form> </div> </div> </div> <?php endif; ?> 

<?php if(request('type') == 'tags'): ?>
<!-- Tags Management Section -->
<div class="dark: overflow-hidden shadow-sm sm:rounded-lg mt-6">
    <div class="p-6 text-gray-900 ">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold">Tags Management</h2>
            <button onclick="openCreateTagModal()" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md"> Create Tag </button>
        </div>

        <h3 class="text-lg font-semibold mb-4">Blog Tags</h3>
        <div class="overflow-x-auto mb-8">
            <table class="min-w-full divide-y divide-gray-200 ">
                <thead class="bg-white "> <tr> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posts Count</th> <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th> </tr> </thead>
                <tbody class="bg-white divide-y divide-gray-200 ">
                    <?php if(isset($blogTags)): ?>
                    <?php $__empty_1 = true; $__currentLoopData = $blogTags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo e($tag->name); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($tag->slug); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($tag->blogs_count ?? 0); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <form action="<?php echo e(route('tags.destroy', $tag->id)); ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this tag?');"> <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?> <button type="submit" class="text-primary hover:text-red-900"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button> </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No blog tags found.</td></tr>
                    <?php endif; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h3 class="text-lg font-semibold mb-4">Knowledge Base Tags</h3>
        <div class="overflow-x-auto mb-8">
            <table class="min-w-full divide-y divide-gray-200 ">
                <thead class="bg-white "> <tr> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posts Count</th> <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th> </tr> </thead>
                <tbody class="bg-white divide-y divide-gray-200 ">
                    <?php if(isset($kbTags)): ?>
                    <?php $__empty_1 = true; $__currentLoopData = $kbTags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo e($tag->name); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($tag->slug); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($tag->blogs_count ?? 0); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <form action="<?php echo e(route('tags.destroy', $tag->id)); ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this tag?');"> <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?> <button type="submit" class="text-primary hover:text-red-900"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button> </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No layout tags found.</td></tr>
                    <?php endif; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Create Tag Modal -->
<div id="createTagModal" class="fixed inset-0 z-50 hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-white opacity-50"></div>
    <div class="dark: rounded-lg shadow-xl max-w-md w-full z-10 p-6">
        <div class="flex items-start justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 ">Create New Tag</h3>
            <button onclick="closeCreateTagModal()" class="text-gray-500 hover:text-gray-700 ">&times;</button>
        </div>
        <form id="createTagForm" action="<?php echo e(route('tags.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="space-y-4">
                <div>
                    <label for="tagName" class="block text-sm font-medium text-gray-700 mb-1"> Tag Name * </label>
                    <input type="text" name="name" id="tagName" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary ">
                </div>
                <div>
                    <label for="tagSlug" class="block text-sm font-medium text-gray-700 mb-1"> Slug * </label>
                    <input type="text" name="slug" id="tagSlug" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary ">
                </div>
                <div>
                    <label for="tagType" class="block text-sm font-medium text-gray-700 mb-1"> Type * </label>
                    <select name="type" id="tagType" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary "><option value="blog">Blog Tag</option><option value="kb">Knowledge Base Tag</option></select>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="closeCreateTagModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-900 font-medium py-2 px-4 rounded-md"> Cancel </button>
                <button type="submit" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md"> Create Tag </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /* Elements */
    const btn = document.getElementById('resetPlansBtn');
    if (!btn) return;
    const spinner = document.getElementById('resetSpinner');
    const btnText = document.getElementById('resetBtnText');
    const modal = document.getElementById('plansResultModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalMessage = document.getElementById('modalMessage');
    const modalCounts = document.getElementById('modalCounts');
    const countInserted = document.getElementById('countInserted');
    const countUpdated = document.getElementById('countUpdated');
    const countTotal = document.getElementById('countTotal');
    const modalOkBtn = document.getElementById('modalOkBtn');
    const closeModal = document.getElementById('closeModal');
    const route = "<?php echo e(route('plans.getplansdata')); ?>";
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?php echo e(csrf_token()); ?>';

    function openModal(){ modal.classList.remove('hidden'); modal.classList.add('flex'); }
    function closeModalFn(){ modal.classList.remove('flex'); modal.classList.add('hidden'); }

    /* Reset click */
    btn.addEventListener('click', async (e) => {
        e.preventDefault(); spinner.classList.remove('hidden'); btn.setAttribute('disabled','disabled'); btnText.textContent = 'Resetting...'; modalMessage.textContent = 'Processing...'; modalCounts.classList.add('hidden');
        try {
            const res = await fetch(route, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify({}) });
            let json = null; try { json = await res.json(); } catch(e){}
            if (!res.ok) { modalTitle.textContent = 'Failed'; modalMessage.textContent = json?.message || `Sync failed (HTTP ${res.status})`; }
            else if (json?.ok) { modalTitle.textContent = 'Success'; modalMessage.textContent = 'Plans synced successfully.'; countInserted.textContent = json.inserted ?? 0; countUpdated.textContent = json.updated ?? 0; countTotal.textContent = json.total_processed ?? ((json.inserted ?? 0) + (json.updated ?? 0)); modalCounts.classList.remove('hidden'); }
            else { modalTitle.textContent = 'Failed'; modalMessage.textContent = json?.message || 'Unknown response from server.'; }
        } catch (err) { console.error(err); modalTitle.textContent = 'Failed'; modalMessage.textContent = 'Network error or request blocked.'; }
        finally { spinner.classList.add('hidden'); btn.removeAttribute('disabled'); btnText.textContent = 'Reset'; openModal(); }
    });

    /* Modal controls */
    modalOkBtn.addEventListener('click', closeModalFn); closeModal.addEventListener('click', closeModalFn); document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModalFn(); });

    /* Collapsible sections */
    function setCollapsed(key, collapsed, contentEl, iconEl, btnEl) {
        if (!contentEl || !iconEl || !btnEl) return;
        if (collapsed) { contentEl.classList.add('hidden'); iconEl.textContent = '+'; btnEl.setAttribute('aria-expanded','false'); } else { contentEl.classList.remove('hidden'); iconEl.textContent = '−'; btnEl.setAttribute('aria-expanded','true'); }
        try { localStorage.setItem(key, collapsed ? '1' : '0'); } catch(e){}
    }
    const toggleBlogsBtn = document.getElementById('toggleBlogsBtn'); const toggleBlogsIcon = document.getElementById('toggleBlogsIcon'); const blogsContent = document.getElementById('blogsContent');
    const toggleKbsBtn = document.getElementById('toggleKbsBtn'); const toggleKbsIcon = document.getElementById('toggleKbsIcon'); const kbsContent = document.getElementById('kbsContent');

    /* Initialize collapse state (default expanded) */
    setCollapsed('dash_blogs_collapsed', localStorage.getItem('dash_blogs_collapsed') === '1', blogsContent, toggleBlogsIcon, toggleBlogsBtn);
    setCollapsed('dash_kbs_collapsed', localStorage.getItem('dash_kbs_collapsed') === '1', kbsContent, toggleKbsIcon, toggleKbsBtn);
    if (toggleBlogsBtn) { toggleBlogsBtn.addEventListener('click', () => { const collapsed = blogsContent.classList.contains('hidden'); setCollapsed('dash_blogs_collapsed', !collapsed, blogsContent, toggleBlogsIcon, toggleBlogsBtn); }); }
    if (toggleKbsBtn) { toggleKbsBtn.addEventListener('click', () => { const collapsed = kbsContent.classList.contains('hidden'); setCollapsed('dash_kbs_collapsed', !collapsed, kbsContent, toggleKbsIcon, toggleKbsBtn); }); }
});
</script>

<script>
    /* Modal functions */
    window.openCreateModal = function() { document.getElementById('createCategoryModal').classList.remove('hidden'); document.getElementById('createCategoryModal').classList.add('flex'); }
    window.closeCreateModal = function() { document.getElementById('createCategoryModal').classList.remove('flex'); document.getElementById('createCategoryModal').classList.add('hidden'); document.getElementById('createCategoryForm').reset(); }

    let currentDeleteId = null;
    window.openDeleteModal = function(categoryId, categoryName) { currentDeleteId = categoryId; document.getElementById('deleteCategoryName').textContent = categoryName; document.getElementById('deleteCategoryForm').action = `/categories/${categoryId}`; document.getElementById('deleteCategoryModal').classList.remove('hidden'); document.getElementById('deleteCategoryModal').classList.add('flex'); }
    window.closeDeleteModal = function() { document.getElementById('deleteCategoryModal').classList.remove('flex'); document.getElementById('deleteCategoryModal').classList.add('hidden'); currentDeleteId = null; }

    /* Inline edit functions */
    let originalData = {};
    window.enableEdit = function(categoryId) {
        const row = document.getElementById(`category-${categoryId}`);
        const categoryData = JSON.parse(row.getAttribute('data-category'));
        originalData[categoryId] = { ...categoryData };
        row.querySelectorAll('.category-name, .category-slug').forEach(el => { el.classList.add('hidden'); });
        row.querySelectorAll('.edit-input').forEach(el => { el.classList.remove('hidden'); });
        row.querySelector('.edit-btn').classList.add('hidden');
        row.querySelector('.save-btn').classList.remove('hidden');
        row.querySelector('.cancel-btn').classList.remove('hidden');
    }
    window.cancelEdit = function(categoryId) {
        const row = document.getElementById(`category-${categoryId}`);
        if (originalData[categoryId]) {
            row.querySelectorAll('.edit-input').forEach(input => { const field = input.getAttribute('data-field'); input.value = originalData[categoryId][field]; });
        }
        row.querySelectorAll('.edit-input').forEach(el => { el.classList.add('hidden'); });
        row.querySelectorAll('.category-name, .category-slug').forEach(el => { el.classList.remove('hidden'); });
        row.querySelector('.edit-btn').classList.remove('hidden');
        row.querySelector('.save-btn').classList.add('hidden');
        row.querySelector('.cancel-btn').classList.add('hidden');
        delete originalData[categoryId];
    }
    window.saveCategory = async function(categoryId) {
        const row = document.getElementById(`category-${categoryId}`); const inputs = row.querySelectorAll('.edit-input'); const formData = new FormData();
        formData.append('_token', '<?php echo e(csrf_token()); ?>'); formData.append('_method', 'PUT');
        inputs.forEach(input => { formData.append(input.getAttribute('data-field'), input.value); });
        try {
            const response = await fetch(`/categories/${categoryId}`, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const result = await response.json();
            if (result.success) {
                row.querySelector('.category-name').textContent = formData.get('name'); row.querySelector('.category-slug').textContent = formData.get('slug');
                const currentData = JSON.parse(row.getAttribute('data-category')); currentData.name = formData.get('name'); currentData.slug = formData.get('slug');
                row.setAttribute('data-category', JSON.stringify(currentData));
                window.cancelEdit(categoryId);
                window.showFlashMessage(result.message || 'Category updated successfully!', 'success');
            } else throw new Error(result.message || 'Failed to update category');
        } catch (error) { console.error('Error updating category:', error); window.showFlashMessage('Error updating category: ' + error.message, 'error'); window.cancelEdit(categoryId); }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const deleteForm = document.getElementById('deleteCategoryForm');
        if(deleteForm) {
            deleteForm.addEventListener('submit', async function(e) {
                e.preventDefault(); const form = this; const formData = new FormData(form);
                try {
                    const response = await fetch(form.action, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
                    const result = await response.json();
                    if (response.ok && result.success) {
                        const row = document.getElementById(`category-${currentDeleteId}`); if (row) row.remove();
                        window.closeDeleteModal(); window.showFlashMessage(result.message || 'Category deleted successfully!', 'success');
                        const tableBody = document.getElementById('categoriesTableBody'); if (tableBody && tableBody.children.length === 0) location.reload();
                    } else throw new Error(result.message || 'Failed to delete category');
                } catch (error) { console.error('Error deleting category:', error); window.showFlashMessage('Error deleting category: ' + error.message, 'error'); window.closeDeleteModal(); }
            });
        }
    });

    window.showFlashMessage = function(message, type = 'success') {
        const flashDiv = document.createElement('div'); flashDiv.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg ${ type === 'success' ? 'bg-primary text-gray-900' : 'bg-primary text-gray-900' }`; flashDiv.textContent = message; document.body.appendChild(flashDiv);
        setTimeout(() => { flashDiv.remove(); }, 3000);
    }

    document.addEventListener('click', function(event) {
        const createModal = document.getElementById('createCategoryModal'); const deleteModal = document.getElementById('deleteCategoryModal');
        if (event.target === createModal) window.closeCreateModal();
        if (event.target === deleteModal) window.closeDeleteModal();
    });

    document.addEventListener('DOMContentLoaded', function () {
        const catNameInput = document.getElementById('categoryName');
        if(catNameInput) {
            catNameInput.addEventListener('input', function(e) {
                const slugInput = document.getElementById('categorySlug');
                const slug = e.target.value.toLowerCase().trim().replace(/[^\w\s-]/g, '').replace(/[\s_-]+/g, '-').replace(/^-+|-+$/g, '');
                slugInput.value = slug;
            });
        }
    });

    const createTagModal = document.getElementById('createTagModal');
    window.openCreateTagModal = function() {
        if(createTagModal) { createTagModal.classList.remove('hidden'); createTagModal.classList.add('flex'); }
    }
    window.closeCreateTagModal = function() {
        if(createTagModal) { createTagModal.classList.add('hidden'); createTagModal.classList.remove('flex'); }
    }
</script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\website\resources\views/dashboard.blade.php ENDPATH**/ ?>