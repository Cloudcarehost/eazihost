@if(!empty($tableOfContents))
    <details class="article-toc" open>
        <summary>In this article</summary>
        <nav aria-label="Table of contents">
            <ol>
                @foreach($tableOfContents as $item)
                    <li class="{{ $item['level'] === 3 ? 'article-toc-nested' : '' }}"><a href="#{{ $item['id'] }}">{{ $item['text'] }}</a></li>
                @endforeach
            </ol>
        </nav>
    </details>
@endif
