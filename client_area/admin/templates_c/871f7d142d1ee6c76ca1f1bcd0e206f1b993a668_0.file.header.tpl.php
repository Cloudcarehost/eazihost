<?php
/* Smarty version 4.5.3, created on 2026-10-13 21:58:25
  from 'C:\Users\Public\CloudCare\staging\client_area\admin\templates\twenty-one\header.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6ace8d61062855_18079807',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '871f7d142d1ee6c76ca1f1bcd0e206f1b993a668' => 
    array (
      0 => 'C:\\Users\\Public\\CloudCare\\staging\\client_area\\admin\\templates\\twenty-one\\header.tpl',
      1 => 1791921367,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6ace8d61062855_18079807 (Smarty_Internal_Template $_smarty_tpl) {
?><!doctype html>
<html lang="en">
<head>
    <meta charset="<?php echo $_smarty_tpl->tpl_vars['charset']->value;?>
" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php if ($_smarty_tpl->tpl_vars['kbarticle']->value['title']) {
echo $_smarty_tpl->tpl_vars['kbarticle']->value['title'];?>
 - <?php }
echo $_smarty_tpl->tpl_vars['pagetitle']->value;?>
 - <?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
</title>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/head.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
    <?php echo $_smarty_tpl->tpl_vars['headoutput']->value;?>

</head>
<body class="primary-bg-color<?php if ($_smarty_tpl->tpl_vars['templatefile']->value == 'homepage') {?> cch-home<?php }?>" data-phone-cc-input="<?php echo $_smarty_tpl->tpl_vars['phoneNumberInputStyle']->value;?>
">
    <?php if ($_smarty_tpl->tpl_vars['captcha']->value) {
echo $_smarty_tpl->tpl_vars['captcha']->value->getMarkup();
}?>
    <?php echo $_smarty_tpl->tpl_vars['headeroutput']->value;?>


    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/cch-site.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
    <header id="header" class="header">
        <?php if ($_smarty_tpl->tpl_vars['loggedin']->value) {?>
            <div class="topbar">
                <div class="cch-chrome">
                    <div class="d-flex">
                        <div class="mr-auto">
                            <button type="button" class="btn" data-toggle="popover" id="accountNotifications" data-placement="bottom">
                                <i class="far fa-flag"></i>
                                <?php if (count($_smarty_tpl->tpl_vars['clientAlerts']->value) > 0) {?>
                                    <?php echo count($_smarty_tpl->tpl_vars['clientAlerts']->value);?>

                                    <span class="d-none d-sm-inline"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'notifications'),$_smarty_tpl ) );?>
</span>
                                <?php } else { ?>
                                    <span class="d-sm-none">0</span>
                                    <span class="d-none d-sm-inline"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'nonotifications'),$_smarty_tpl ) );?>
</span>
                                <?php }?>
                            </button>
                            <div id="accountNotificationsContent" class="w-hidden">
                                <ul class="client-alerts">
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['clientAlerts']->value, 'alert');
$_smarty_tpl->tpl_vars['alert']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['alert']->value) {
$_smarty_tpl->tpl_vars['alert']->do_else = false;
?>
                                    <li>
                                        <a href="<?php echo $_smarty_tpl->tpl_vars['alert']->value->getLink();?>
">
                                            <i class="fas fa-fw fa-<?php if ($_smarty_tpl->tpl_vars['alert']->value->getSeverity() == 'danger') {?>exclamation-circle<?php } elseif ($_smarty_tpl->tpl_vars['alert']->value->getSeverity() == 'warning') {?>exclamation-triangle<?php } elseif ($_smarty_tpl->tpl_vars['alert']->value->getSeverity() == 'info') {?>info-circle<?php } else { ?>check-circle<?php }?>"></i>
                                            <div class="message"><?php echo $_smarty_tpl->tpl_vars['alert']->value->getMessage();?>
</div>
                                        </a>
                                    </li>
                                <?php
}
if ($_smarty_tpl->tpl_vars['alert']->do_else) {
?>
                                    <li class="none">
                                        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'notificationsnone'),$_smarty_tpl ) );?>

                                    </li>
                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                                </ul>
                            </div>
                        </div>

                        <div class="ml-auto">
                            <div class="input-group active-client" role="group">
                                <div class="input-group-prepend d-none d-md-inline">
                                    <span class="input-group-text"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'loggedInAs'),$_smarty_tpl ) );?>
:</span>
                                </div>
                                <div class="btn-group">
                                    <a href="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/clientarea.php?action=details" class="btn btn-active-client">
                                        <span>
                                            <?php if ($_smarty_tpl->tpl_vars['client']->value['companyname']) {?>
                                                <?php echo $_smarty_tpl->tpl_vars['client']->value['companyname'];?>

                                            <?php } else { ?>
                                                <?php echo $_smarty_tpl->tpl_vars['client']->value['fullName'];?>

                                            <?php }?>
                                        </span>
                                    </a>
                                    <a href="<?php echo routePath('user-accounts');?>
" class="btn" data-toggle="tooltip" data-placement="bottom" title="Switch Account">
                                        <i class="fad fa-random"></i>
                                    </a>
                                    <?php if ($_smarty_tpl->tpl_vars['adminMasqueradingAsClient']->value || $_smarty_tpl->tpl_vars['adminLoggedIn']->value) {?>
                                        <a href="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/logout.php?returntoadmin=1" class="btn btn-return-to-admin" data-toggle="tooltip" data-placement="bottom" title="<?php if ($_smarty_tpl->tpl_vars['adminMasqueradingAsClient']->value) {
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'adminmasqueradingasclient'),$_smarty_tpl ) );?>
 <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'logoutandreturntoadminarea'),$_smarty_tpl ) );
} else {
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'adminloggedin'),$_smarty_tpl ) );?>
 <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'returntoadminarea'),$_smarty_tpl ) );
}?>">
                                            <i class="fas fa-redo-alt"></i>
                                            <span class="d-none d-md-inline-block"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"admin.returnToAdmin"),$_smarty_tpl ) );?>
</span>
                                        </a>
                                    <?php }?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php }?>

        <div class="navbar navbar-expand-xl navbar-light cch-site-nav">
            <div class="cch-chrome">
                <a class="navbar-brand" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/">
                    <img src="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/assets/img/cloudcarehost-logo.jpeg" alt="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
" class="logo-img">
                </a>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul id="cch-nav" class="navbar-nav cch-main-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/domains">Domain</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="cchHostingMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Cloud Hosting</a>
                            <div class="dropdown-menu" aria-labelledby="cchHostingMenu">
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/shared-hosting"><i class="fas fa-server"></i><span><strong>Shared Hosting</strong><small>Perfect for small websites and blogs</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/managed-wordpress-hosting"><i class="fab fa-wordpress"></i><span><strong>WordPress Hosting</strong><small>Optimized for WordPress performance</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/vps-hosting"><i class="fas fa-cloud"></i><span><strong>VPS Hosting</strong><small>Dedicated resources for growing sites</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/dedicated-server"><i class="fas fa-tachometer-alt"></i><span><strong>Dedicated Hosting</strong><small>Full server control for high traffic</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/nodejs-hosting"><i class="fas fa-code"></i><span><strong>Node.js Hosting</strong><small>Blazing fast and developer-friendly</small></span></a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="cchBusinessMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Business</a>
                            <div class="dropdown-menu" aria-labelledby="cchBusinessMenu">
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/woocommerce-hosting"><i class="fab fa-woocommerce"></i><span><strong>WooCommerce Hosting</strong><small>Optimized for online stores</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/reseller-hosting"><i class="fas fa-users"></i><span><strong>Reseller Hosting</strong><small>Start your own hosting business</small></span></a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link cch-ai-link" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/ai-website-builder"><i class="fas fa-magic"></i> AI Builder <span class="cch-new">New</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/development">Development</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="cchHelpMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Help</a>
                            <div class="dropdown-menu" aria-labelledby="cchHelpMenu">
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/knowledge-base"><i class="fas fa-book"></i><span><strong>Knowledgebase</strong><small>Guides, tutorials and FAQs</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/contact"><i class="fas fa-headset"></i><span><strong>Contact Us</strong><small>24/7 expert support</small></span></a>
                                <a class="dropdown-item cch-drop-item" href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/blog"><i class="fas fa-newspaper"></i><span><strong>Blog</strong><small>Latest news and tips</small></span></a>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="cch-nav-actions">
                    <ul class="navbar-nav toolbar">
                        <li class="nav-item">
                            <a class="nav-link cart-btn" href="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/cart.php?a=view">
                                <i class="far fa-shopping-cart fa-fw"></i>
                                <span id="cartItemCount" class="badge badge-info"><?php echo $_smarty_tpl->tpl_vars['cartitemcount']->value;?>
</span>
                                <span class="sr-only"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"carttitle"),$_smarty_tpl ) );?>
</span>
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav cch-account-nav">
                        <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('navbar'=>$_smarty_tpl->tpl_vars['secondaryNavbar']->value,'rightDrop'=>true), 0, true);
?>
                    </ul>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Open menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/network-issues-notifications.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

    <nav class="master-breadcrumb" aria-label="breadcrumb">
        <div class="cch-chrome">
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/breadcrumb.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
        </div>
    </nav>

    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/validateuser.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/verifyemail.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

    <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == 'homepage') {?>
        <?php if ($_smarty_tpl->tpl_vars['registerdomainenabled']->value || $_smarty_tpl->tpl_vars['transferdomainenabled']->value) {?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/domain-search.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
        <?php }?>
    <?php }?>

    <section id="main-body">
        <div class="<?php if ($_smarty_tpl->tpl_vars['templatefile']->value == 'homepage') {?>cch-home-wrap<?php } elseif (!$_smarty_tpl->tpl_vars['skipMainBodyContainer']->value) {?>container<?php }?>">
            <div class="<?php if (!$_smarty_tpl->tpl_vars['inShoppingCart']->value && ($_smarty_tpl->tpl_vars['primarySidebar']->value->hasChildren() || $_smarty_tpl->tpl_vars['secondarySidebar']->value->hasChildren())) {?>row<?php }?>">

            <?php if (!$_smarty_tpl->tpl_vars['inShoppingCart']->value && ($_smarty_tpl->tpl_vars['primarySidebar']->value->hasChildren() || $_smarty_tpl->tpl_vars['secondarySidebar']->value->hasChildren())) {?>
                <div class="col-lg-4 col-xl-3">
                    <div class="sidebar">
                        <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/sidebar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('sidebar'=>$_smarty_tpl->tpl_vars['primarySidebar']->value), 0, true);
?>
                    </div>
                    <?php if (!$_smarty_tpl->tpl_vars['inShoppingCart']->value && $_smarty_tpl->tpl_vars['secondarySidebar']->value->hasChildren()) {?>
                        <div class="d-none d-lg-block sidebar">
                            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/sidebar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('sidebar'=>$_smarty_tpl->tpl_vars['secondarySidebar']->value), 0, true);
?>
                        </div>
                    <?php }?>
                </div>
            <?php }?>
            <div class="<?php if (!$_smarty_tpl->tpl_vars['inShoppingCart']->value && ($_smarty_tpl->tpl_vars['primarySidebar']->value->hasChildren() || $_smarty_tpl->tpl_vars['secondarySidebar']->value->hasChildren())) {?>col-lg-8 col-xl-9<?php }?> primary-content">
<?php }
}
