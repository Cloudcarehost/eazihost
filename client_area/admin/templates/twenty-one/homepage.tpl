{include file="$template/includes/cch-site.tpl"}
{if !empty($productGroups) || $registerdomainenabled || $transferdomainenabled}
    <section class="cch-home-section">
        <h2 class="cch-home-heading">{lang key='clientHomePanels.productsAndServices'}</h2>
        <p class="cch-home-sub">Reliable hosting solutions designed for your success.</p>
        <div class="cch-product-grid">
            {foreach $productGroups as $productGroup}
                {assign var="cchName" value=$productGroup->name|lower}
                {assign var="cchIcon" value="fas fa-server"}
                {assign var="cchMark" value=""}
                {if $cchName|strstr:"wordpress"}
                    {assign var="cchIcon" value="fab fa-wordpress"}
                {elseif $cchName|strstr:"woo"}
                    {assign var="cchIcon" value="fab fa-wordpress-simple"}
                {elseif $cchName|strstr:"node"}
                    {assign var="cchIcon" value="fab fa-node-js"}
                {elseif $cchName|strstr:"django"}
                    {assign var="cchMark" value="dj"}
                {elseif $cchName|strstr:"ssl"}
                    {assign var="cchIcon" value="fas fa-shield-halved"}
                {elseif $cchName|strstr:"reseller"}
                    {assign var="cchIcon" value="fas fa-user"}
                {elseif $cchName|strstr:"vps"}
                    {assign var="cchIcon" value="fas fa-server"}
                {/if}
                <article class="cch-product-card">
                    <div class="cch-product-icon">
                        {if $cchMark}
                            <span class="cch-mark">{$cchMark}</span>
                        {else}
                            <i class="{$cchIcon}"></i>
                        {/if}
                    </div>
                    <h3>{$productGroup->name}</h3>
                    <p>{$productGroup->tagline}</p>
                    <a href="{$productGroup->getRoutePath()}" class="btn btn-outline-primary">
                        {lang key='browseProducts'} <i class="fas fa-arrow-right"></i>
                    </a>
                </article>
            {/foreach}

            {if $registerdomainenabled}
                <article class="cch-product-card">
                    <div class="cch-product-icon"><i class="fas fa-globe"></i></div>
                    <h3>{lang key='orderregisterdomain'}</h3>
                    <p>{lang key='secureYourDomain'}</p>
                    <a href="{$WEB_ROOT}/cart.php?a=add&domain=register" class="btn btn-outline-primary">
                        {lang key='navdomainsearch'} <i class="fas fa-arrow-right"></i>
                    </a>
                </article>
            {/if}
            {if $transferdomainenabled}
                <article class="cch-product-card">
                    <div class="cch-product-icon"><i class="fas fa-right-left"></i></div>
                    <h3>{lang key='transferYourDomain'}</h3>
                    <p>{lang key='transferExtend'}</p>
                    <a href="{$WEB_ROOT}/cart.php?a=add&domain=transfer" class="btn btn-outline-primary">
                        {lang key='transferYourDomain'} <i class="fas fa-arrow-right"></i>
                    </a>
                </article>
            {/if}
        </div>
    </section>
{/if}

<section class="cch-home-section">
    <h2 class="cch-home-heading">{lang key='howCanWeHelp'}</h2>
    <div class="cch-action-grid">
        <a href="{routePath('announcement-index')}" class="cch-tile cch-tile-blue">
            <span class="cch-tile-icon"><i class="fas fa-bullhorn"></i></span>
            <span class="cch-tile-copy">
                <strong>{lang key='announcementstitle'}</strong>
                <small>View the latest news and updates.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="serverstatus.php" class="cch-tile cch-tile-green">
            <span class="cch-tile-icon"><i class="fas fa-server"></i></span>
            <span class="cch-tile-copy">
                <strong>{lang key='networkstatustitle'}</strong>
                <small>Check live network and service status.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="{$cchSite}/knowledge-base" class="cch-tile cch-tile-amber">
            <span class="cch-tile-icon"><i class="fas fa-book"></i></span>
            <span class="cch-tile-copy">
                <strong>{lang key='knowledgebasetitle'}</strong>
                <small>Find answers to common questions.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="{routePath('download-index')}" class="cch-tile cch-tile-violet">
            <span class="cch-tile-icon"><i class="fas fa-download"></i></span>
            <span class="cch-tile-copy">
                <strong>{lang key='downloadstitle'}</strong>
                <small>Get useful files and resources.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="submitticket.php" class="cch-tile cch-tile-rose">
            <span class="cch-tile-icon"><i class="fas fa-life-ring"></i></span>
            <span class="cch-tile-copy">
                <strong>{lang key='homepage.submitTicket'}</strong>
                <small>Get support from our team.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
    </div>
</section>

<section class="cch-home-section">
    <h2 class="cch-home-heading">{lang key='homepage.yourAccount'}</h2>
    <div class="cch-action-grid">
        <a href="clientarea.php" class="cch-tile cch-tile-blue">
            <span class="cch-tile-icon"><i class="fas fa-house"></i></span>
            <span class="cch-tile-copy">
                <strong>{lang key='homepage.yourAccount'}</strong>
                <small>Manage your profile and account details.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="clientarea.php?action=services" class="cch-tile cch-tile-green">
            <span class="cch-tile-icon"><i class="fas fa-cubes"></i></span>
            <span class="cch-tile-copy">
                <strong>{lang key='homepage.manageServices'}</strong>
                <small>View and manage your active services.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        {if $registerdomainenabled || $transferdomainenabled || $numberOfDomains}
            <a href="clientarea.php?action=domains" class="cch-tile cch-tile-amber">
                <span class="cch-tile-icon"><i class="fas fa-globe"></i></span>
                <span class="cch-tile-copy">
                    <strong>{lang key='homepage.manageDomains'}</strong>
                    <small>Manage your domain names.</small>
                </span>
                <i class="fas fa-chevron-right cch-tile-go"></i>
            </a>
        {/if}
        <a href="supporttickets.php" class="cch-tile cch-tile-violet">
            <span class="cch-tile-icon"><i class="fas fa-comments"></i></span>
            <span class="cch-tile-copy">
                <strong>{lang key='homepage.supportRequests'}</strong>
                <small>View your existing tickets.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="clientarea.php?action=masspay&all=true" class="cch-tile cch-tile-rose">
            <span class="cch-tile-icon"><i class="fas fa-credit-card"></i></span>
            <span class="cch-tile-copy">
                <strong>{lang key='homepage.makeAPayment'}</strong>
                <small>Pay for your services quickly and securely.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
    </div>
</section>
