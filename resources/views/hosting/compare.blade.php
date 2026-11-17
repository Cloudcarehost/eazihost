<x-hosting-layout>
    <!-- cch-page-presentation:v2 -->
    @section('title', 'Hosting Plan Comparison | CloudCareHost')
    @section('meta_title', 'Hosting Plan Comparison | CloudCareHost')
    @section('meta_description', 'Browse CloudCareHost hosting options and choose a plan for your website.')
    @section('meta_robots', 'noindex, nofollow, noarchive')

    <section class="cch-page-section bg-slate-50 px-4 py-16 sm:py-24">
        <div class="mx-auto max-w-3xl rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-sm sm:p-12">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-50 text-xl text-sky-700" aria-hidden="true">
                <i class="fas fa-layer-group"></i>
            </span>
            <h1 class="mt-6 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Compare Hosting Plans</h1>
            <p class="mx-auto mt-4 max-w-xl text-base leading-7 text-slate-600">Browse our hosting options to find the right fit for your website, store, or application.</p>
            <a href="{{ route('hosting.index') }}" class="cch-btn mt-7">Browse Hosting Options</a>
        </div>
    </section>
</x-hosting-layout>
