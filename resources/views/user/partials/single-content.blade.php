@php
    $isGuide = $content->type === 'kb';
    $listingRoute = $isGuide ? 'knowledge-base' : 'blog';
    $listingLabel = $isGuide ? 'Knowledge Base' : 'Blog';
    $slotPrefix = $isGuide ? 'kb' : 'blog';
    $authorName = $content->user?->name ?: 'CloudCareHost Team';
    $shareUrl = rawurlencode($seo['canonical']);
@endphp
<link rel="stylesheet" href="{{ asset('css/article-layout.css') }}?v=20261004">
<div class="cch-article-page">
    <div class="article-navigation">
        <div class="article-container article-navigation-inner">
            <nav aria-label="Breadcrumb" class="article-breadcrumb">
                <a href="{{ route('user.home') }}">Home</a><span aria-hidden="true">/</span>
                <a href="{{ route($listingRoute) }}">{{ $listingLabel }}</a>
                @if($content->category)
                    <span aria-hidden="true">/</span><a href="{{ route($listingRoute, ['category' => $content->category_id]) }}">{{ $content->category->name }}</a>
                @endif
            </nav>
            <form method="GET" action="{{ route($listingRoute) }}" class="article-search" role="search">
                <label class="sr-only" for="article-search">Search {{ $listingLabel }}</label>
                <input id="article-search" name="search" placeholder="Search {{ strtolower($listingLabel) }}">
                <button aria-label="Search" type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
            </form>
        </div>
    </div>
    <header class="article-container article-hero {{ $content->thumbnail ? '' : 'article-hero-without-image' }}">
        <div class="article-hero-copy">
            <a class="article-category" href="{{ route($listingRoute, ['category' => $content->category_id]) }}">{{ $content->category?->name ?: $listingLabel }}</a>
            <h1>{{ $content->title }}</h1>
            @if($content->excerpt)<p class="article-introduction">{{ $content->excerpt }}</p>@endif
            <div class="article-meta">
                <a href="#article-author" class="article-author-chip"><span class="article-author-initial" aria-hidden="true">{{ Str::upper(Str::substr($authorName, 0, 1)) }}</span>{{ $authorName }}</a>
                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ $content->published_at->format('M j, Y') }}</span>
                <span><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $content->reading_time ?: 1 }} min read</span>
            </div>
            @if($content->content_updated_at || ($isGuide && $content->reviewed_at))
                <p class="article-updated">{{ $isGuide && $content->reviewed_at ? 'Reviewed' : 'Updated' }} {{ ($isGuide && $content->reviewed_at ? $content->reviewed_at : $content->content_updated_at)->format('M j, Y') }}</p>
            @endif
            @if($isGuide && ($content->difficulty || $content->estimated_minutes))
                <div class="article-guide-meta">
                    @if($content->difficulty)<span>{{ ucfirst($content->difficulty) }}</span>@endif
                    @if($content->estimated_minutes)<span>{{ $content->estimated_minutes }} min to complete</span>@endif
                </div>
            @endif
            <div class="article-sharing" aria-label="Share this article">
                <span>Share this guide</span>
                <button type="button" data-copy-link aria-label="Copy article link"><i class="fa-solid fa-link" aria-hidden="true"></i></button>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ rawurlencode($content->title) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X"><span aria-hidden="true">𝕏</span></a>
                <span data-copy-message role="status" class="article-copy-status"></span>
            </div>
        </div>
        @if($content->thumbnail)
            <figure class="article-featured-image">
                <img src="{{ asset($content->thumbnail) }}" alt="{{ $content->title }}" fetchpriority="high" onerror="this.hidden=true; this.nextElementSibling.hidden=false;">
                <div class="article-image-fallback" hidden><i class="fa-solid fa-book-open" aria-hidden="true"></i><span>CloudCareHost {{ $listingLabel }}</span><p>{{ $content->title }}</p></div>
            </figure>
        @endif
    </header>
    <div class="article-container article-reading-layout">
        <aside class="article-sidebar" aria-label="Article navigation and resources">
            <div class="article-sidebar-inner">
                @include('user.partials.content-toc')
                <div class="article-sidebar-extra">
                    <x-content-promotion :slot-key="$slotPrefix.'_sidebar'" :content="$content" />
                    <div class="article-support-card"><span>CloudCareHost</span><h2>{{ $isGuide ? 'Need a hand?' : 'Hosting that grows with you' }}</h2><p>{{ $isGuide ? 'Our support team is here to help with your hosting, website or domain.' : 'Fast, secure hosting with a team ready to help at every step.' }}</p><a href="{{ $isGuide ? route('contact') : route('hosting.shared') }}">{{ $isGuide ? 'Contact support' : 'Explore hosting' }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
                </div>
            </div>
        </aside>
        <article class="article-reading-column">
            @if($content->quick_answer)
                <aside class="article-callout"><strong><i class="fa-regular fa-lightbulb" aria-hidden="true"></i> Quick answer</strong><p>{{ $content->quick_answer }}</p></aside>
            @endif
            <x-content-promotion :slot-key="$slotPrefix.'_top'" :content="$content" />
            @if($isGuide && $content->prerequisites)
                <aside class="article-callout article-prerequisites"><strong>Before you begin</strong><p>{{ $content->prerequisites }}</p></aside>
            @endif
            <div class="article-body {{ $isGuide ? 'kb-article' : 'blog-article' }}">{!! $articleContent !!}</div>
            @unless($isGuide)<div class="article-inline-promotion"><x-content-promotion slot-key="blog_inline" :content="$content" /></div>@endunless
            @if($content->tags->isNotEmpty())
                <div class="article-tags" aria-label="Article topics">
                    @foreach($content->tags as $tag)<a href="{{ route($listingRoute, $isGuide ? ['search' => $tag->name] : ['tag' => $tag->slug]) }}">#{{ $tag->name }}</a>@endforeach
                </div>
            @endif
            <section id="article-author" class="article-author-card"><span class="article-author-initial" aria-hidden="true">{{ Str::upper(Str::substr($authorName, 0, 1)) }}</span><div><p class="article-eyebrow">About the author</p><h2>{{ $authorName }}</h2><p>{{ $content->user?->bio ?: 'The CloudCareHost team shares practical guides to help you build, manage and grow your website with confidence.' }}</p></div></section>
            <section class="article-feedback"><div><h2>Was this {{ $isGuide ? 'guide' : 'article' }} helpful?</h2><p>Your feedback helps us make our content better.</p></div><div class="article-feedback-buttons"><button type="button" data-feedback="1"><i class="fa-regular fa-thumbs-up" aria-hidden="true"></i> Yes</button><button type="button" data-feedback="0"><i class="fa-regular fa-thumbs-down" aria-hidden="true"></i> No</button></div><p data-feedback-message role="status" hidden></p></section>
        </article>
    </div>
    <div class="article-container article-bottom">
        @if($relatedContent->isNotEmpty())
            <section class="article-related"><div class="article-related-heading"><div><p class="article-eyebrow">Keep exploring</p><h2>Related {{ $isGuide ? 'guides' : 'articles' }}</h2></div><a href="{{ route($listingRoute) }}">View all <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div><div class="grid gap-6 md:grid-cols-3">@foreach($relatedContent as $relatedItem) @include('user.partials.content-card', ['content' => $relatedItem]) @endforeach</div></section>
        @endif
        <x-content-promotion :slot-key="$slotPrefix.'_bottom'" :content="$content" />
    </div>
</div>
<script>
(() => {
    const root = document.querySelector('.cch-article-page');
    root.querySelector('[data-copy-link]')?.addEventListener('click', async () => {
        const message = root.querySelector('[data-copy-message]');
        try { await navigator.clipboard.writeText(window.location.href); message.textContent = 'Link copied'; }
        catch (_) { message.textContent = 'Copy the URL from your address bar.'; }
    });
    root.querySelectorAll('[data-feedback]').forEach(button => button.addEventListener('click', async () => {
        const buttons = root.querySelectorAll('[data-feedback]');
        const message = root.querySelector('[data-feedback-message]');
        buttons.forEach(item => item.disabled = true);
        try {
            const response = await fetch({{ Illuminate\Support\Js::from(route('content.feedback', $content)) }}, {
                method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify({is_helpful: button.dataset.feedback === '1'})
            });
            if (!response.ok) throw new Error();
            message.textContent = 'Thank you for your feedback.';
        } catch (_) { message.textContent = 'Unable to send feedback. Please try again.'; buttons.forEach(item => item.disabled = false); }
        message.hidden = false;
    }));
    root.querySelectorAll('.article-body table').forEach(table => {
        const wrapper = document.createElement('div'); wrapper.className = 'article-table-scroll';
        wrapper.tabIndex = 0; wrapper.setAttribute('role', 'region'); wrapper.setAttribute('aria-label', 'Scrollable article table');
        table.before(wrapper); wrapper.append(table);
    });
    const links = [...root.querySelectorAll('.article-toc a')];
    const headings = links.map(link => document.getElementById(decodeURIComponent(link.hash.slice(1)))).filter(Boolean);
    if (headings.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.filter(entry => entry.isIntersecting).forEach(entry => links.forEach(link => {
                const active = decodeURIComponent(link.hash.slice(1)) === entry.target.id;
                link.classList.toggle('is-active', active);
                if (active) link.setAttribute('aria-current', 'location'); else link.removeAttribute('aria-current');
            }));
        }, {rootMargin: '-15% 0px -65% 0px'});
        headings.forEach(heading => observer.observe(heading));
    }
})();
</script>
