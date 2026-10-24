<!doctype html>
<html lang="en">
<head>
    <meta charset="{$charset}" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{if $kbarticle.title}{$kbarticle.title} - {/if}{$pagetitle} - {$companyname}</title>
    {include file="$template/includes/head.tpl"}
    {$headoutput}
</head>
<body class="primary-bg-color{if $templatefile == 'homepage'} cch-home{/if}" data-phone-cc-input="{$phoneNumberInputStyle}">
    {if $captcha}{$captcha->getMarkup()}{/if}
    {$headeroutput}

    {include file="$template/includes/cch-site.tpl"}
    <header id="header" class="header">
        {if $loggedin}
            <div class="topbar">
                <div class="cch-chrome">
                    <div class="d-flex">
                        <div class="mr-auto">
                            <button type="button" class="btn" data-toggle="popover" id="accountNotifications" data-placement="bottom">
                                <i class="far fa-flag"></i>
                                {if count($clientAlerts) > 0}
                                    {count($clientAlerts)}
                                    <span class="d-none d-sm-inline">{lang key='notifications'}</span>
                                {else}
                                    <span class="d-sm-none">0</span>
                                    <span class="d-none d-sm-inline">{lang key='nonotifications'}</span>
                                {/if}
                            </button>
                            <div id="accountNotificationsContent" class="w-hidden">
                                <ul class="client-alerts">
                                {foreach $clientAlerts as $alert}
                                    <li>
                                        <a href="{$alert->getLink()}">
                                            <i class="fas fa-fw fa-{if $alert->getSeverity() == 'danger'}exclamation-circle{elseif $alert->getSeverity() == 'warning'}exclamation-triangle{elseif $alert->getSeverity() == 'info'}info-circle{else}check-circle{/if}"></i>
                                            <div class="message">{$alert->getMessage()}</div>
                                        </a>
                                    </li>
                                {foreachelse}
                                    <li class="none">
                                        {lang key='notificationsnone'}
                                    </li>
                                {/foreach}
                                </ul>
                            </div>
                        </div>

                        <div class="ml-auto">
                            <div class="input-group active-client" role="group">
                                <div class="input-group-prepend d-none d-md-inline">
                                    <span class="input-group-text">{lang key='loggedInAs'}:</span>
                                </div>
                                <div class="btn-group">
                                    <a href="{$WEB_ROOT}/clientarea.php?action=details" class="btn btn-active-client">
                                        <span>
                                            {if $client.companyname}
                                                {$client.companyname}
                                            {else}
                                                {$client.fullName}
                                            {/if}
                                        </span>
                                    </a>
                                    <a href="{routePath('user-accounts')}" class="btn" data-toggle="tooltip" data-placement="bottom" title="Switch Account">
                                        <i class="fad fa-random"></i>
                                    </a>
                                    {if $adminMasqueradingAsClient || $adminLoggedIn}
                                        <a href="{$WEB_ROOT}/logout.php?returntoadmin=1" class="btn btn-return-to-admin" data-toggle="tooltip" data-placement="bottom" title="{if $adminMasqueradingAsClient}{lang key='adminmasqueradingasclient'} {lang key='logoutandreturntoadminarea'}{else}{lang key='adminloggedin'} {lang key='returntoadminarea'}{/if}">
                                            <i class="fas fa-redo-alt"></i>
                                            <span class="d-none d-md-inline-block">{lang key="admin.returnToAdmin"}</span>
                                        </a>
                                    {/if}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        {/if}

        <div class="navbar navbar-expand-xl navbar-light cch-site-nav">
            <div class="cch-chrome">
                <a class="navbar-brand" href="{$cchSite}/">
                    <img src="{$WEB_ROOT}/assets/img/cloudcarehost-logo.jpeg" alt="{$companyname}" class="logo-img">
                </a>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul id="cch-nav" class="navbar-nav cch-main-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{$cchSite}/domains">Domain</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="cchHostingMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Cloud Hosting</a>
                            <div class="dropdown-menu" aria-labelledby="cchHostingMenu">
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/shared-hosting"><i class="fas fa-server"></i><span><strong>Shared Hosting</strong><small>Perfect for small websites and blogs</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/managed-wordpress-hosting"><i class="fab fa-wordpress"></i><span><strong>WordPress Hosting</strong><small>Optimized for WordPress performance</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/vps-hosting"><i class="fas fa-cloud"></i><span><strong>VPS Hosting</strong><small>Dedicated resources for growing sites</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/dedicated-server"><i class="fas fa-tachometer-alt"></i><span><strong>Dedicated Hosting</strong><small>Full server control for high traffic</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/nodejs-hosting"><i class="fas fa-code"></i><span><strong>Node.js Hosting</strong><small>Blazing fast and developer-friendly</small></span></a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="cchBusinessMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Business</a>
                            <div class="dropdown-menu" aria-labelledby="cchBusinessMenu">
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/woocommerce-hosting"><i class="fab fa-wordpress-simple"></i><span><strong>WooCommerce Hosting</strong><small>Optimized for online stores</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/reseller-hosting"><i class="fas fa-users"></i><span><strong>Reseller Hosting</strong><small>Start your own hosting business</small></span></a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link cch-ai-link" href="{$cchSite}/ai-website-builder"><i class="fas fa-magic"></i> AI Builder <span class="cch-new">New</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{$cchSite}/development">Development</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="cchHelpMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Help</a>
                            <div class="dropdown-menu" aria-labelledby="cchHelpMenu">
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/knowledge-base"><i class="fas fa-book"></i><span><strong>Knowledgebase</strong><small>Guides, tutorials and FAQs</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/contact"><i class="fas fa-headset"></i><span><strong>Contact Us</strong><small>24/7 expert support</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="{$cchSite}/blog"><i class="fas fa-newspaper"></i><span><strong>Blog</strong><small>Latest news and tips</small></span></a>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="cch-nav-actions">
                    <ul class="navbar-nav toolbar">
                        <li class="nav-item">
                            <a class="nav-link cart-btn" href="{$WEB_ROOT}/cart.php?a=view">
                                <i class="far fa-shopping-cart fa-fw"></i>
                                <span id="cartItemCount" class="badge badge-info">{$cartitemcount}</span>
                                <span class="sr-only">{lang key="carttitle"}</span>
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav cch-account-nav">
                        {include file="$template/includes/navbar.tpl" navbar=$secondaryNavbar rightDrop=true}
                    </ul>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Open menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    {include file="$template/includes/network-issues-notifications.tpl"}

    <nav class="master-breadcrumb" aria-label="breadcrumb">
        <div class="cch-chrome">
            {include file="$template/includes/breadcrumb.tpl"}
        </div>
    </nav>

    {include file="$template/includes/validateuser.tpl"}
    {include file="$template/includes/verifyemail.tpl"}

    {if $templatefile == 'homepage'}
        {if $registerdomainenabled || $transferdomainenabled}
            {include file="$template/includes/domain-search.tpl"}
        {/if}
    {/if}

    <section id="main-body">
        <div class="{if $templatefile == 'homepage'}cch-home-wrap{elseif !$skipMainBodyContainer}container{/if}">
            <div class="{if !$inShoppingCart && ($primarySidebar->hasChildren() || $secondarySidebar->hasChildren())}row{/if}">

            {if !$inShoppingCart && ($primarySidebar->hasChildren() || $secondarySidebar->hasChildren())}
                <div class="col-lg-4 col-xl-3">
                    <div class="sidebar">
                        {include file="$template/includes/sidebar.tpl" sidebar=$primarySidebar}
                    </div>
                    {if !$inShoppingCart && $secondarySidebar->hasChildren()}
                        <div class="d-none d-lg-block sidebar">
                            {include file="$template/includes/sidebar.tpl" sidebar=$secondarySidebar}
                        </div>
                    {/if}
                </div>
            {/if}
            <div class="{if !$inShoppingCart && ($primarySidebar->hasChildren() || $secondarySidebar->hasChildren())}col-lg-8 col-xl-9{/if} primary-content">
