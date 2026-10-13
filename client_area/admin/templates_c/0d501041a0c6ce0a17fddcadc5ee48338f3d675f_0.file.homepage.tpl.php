<?php
/* Smarty version 4.5.3, created on 2026-10-13 21:26:42
  from 'C:\Users\Public\CloudCare\staging\client_area\admin\templates\twenty-one\homepage.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6ace85f2f39671_27601200',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0d501041a0c6ce0a17fddcadc5ee48338f3d675f' => 
    array (
      0 => 'C:\\Users\\Public\\CloudCare\\staging\\client_area\\admin\\templates\\twenty-one\\homepage.tpl',
      1 => 1791919540,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6ace85f2f39671_27601200 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/cch-site.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
if (!empty($_smarty_tpl->tpl_vars['productGroups']->value) || $_smarty_tpl->tpl_vars['registerdomainenabled']->value || $_smarty_tpl->tpl_vars['transferdomainenabled']->value) {?>
    <section class="cch-home-section">
        <h2 class="cch-home-heading"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'clientHomePanels.productsAndServices'),$_smarty_tpl ) );?>
</h2>
        <p class="cch-home-sub">Reliable hosting solutions designed for your success.</p>
        <div class="cch-product-grid">
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['productGroups']->value, 'productGroup');
$_smarty_tpl->tpl_vars['productGroup']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['productGroup']->value) {
$_smarty_tpl->tpl_vars['productGroup']->do_else = false;
?>
                <?php $_smarty_tpl->_assignInScope('cchName', mb_strtolower((string) $_smarty_tpl->tpl_vars['productGroup']->value->name, 'UTF-8'));?>
                <?php $_smarty_tpl->_assignInScope('cchIcon', "fas fa-server");?>
                <?php $_smarty_tpl->_assignInScope('cchMark', '');?>
                <?php if (strstr($_smarty_tpl->tpl_vars['cchName']->value,"wordpress")) {?>
                    <?php $_smarty_tpl->_assignInScope('cchIcon', "fab fa-wordpress");?>
                <?php } elseif (strstr($_smarty_tpl->tpl_vars['cchName']->value,"woo")) {?>
                    <?php $_smarty_tpl->_assignInScope('cchIcon', "fab fa-woocommerce");?>
                <?php } elseif (strstr($_smarty_tpl->tpl_vars['cchName']->value,"node")) {?>
                    <?php $_smarty_tpl->_assignInScope('cchIcon', "fab fa-node-js");?>
                <?php } elseif (strstr($_smarty_tpl->tpl_vars['cchName']->value,"django")) {?>
                    <?php $_smarty_tpl->_assignInScope('cchMark', "dj");?>
                <?php } elseif (strstr($_smarty_tpl->tpl_vars['cchName']->value,"ssl")) {?>
                    <?php $_smarty_tpl->_assignInScope('cchIcon', "fas fa-shield-halved");?>
                <?php } elseif (strstr($_smarty_tpl->tpl_vars['cchName']->value,"reseller")) {?>
                    <?php $_smarty_tpl->_assignInScope('cchIcon', "fas fa-user");?>
                <?php } elseif (strstr($_smarty_tpl->tpl_vars['cchName']->value,"vps")) {?>
                    <?php $_smarty_tpl->_assignInScope('cchIcon', "fas fa-server");?>
                <?php }?>
                <article class="cch-product-card">
                    <div class="cch-product-icon">
                        <?php if ($_smarty_tpl->tpl_vars['cchMark']->value) {?>
                            <span class="cch-mark"><?php echo $_smarty_tpl->tpl_vars['cchMark']->value;?>
</span>
                        <?php } else { ?>
                            <i class="<?php echo $_smarty_tpl->tpl_vars['cchIcon']->value;?>
"></i>
                        <?php }?>
                    </div>
                    <h3><?php echo $_smarty_tpl->tpl_vars['productGroup']->value->name;?>
</h3>
                    <p><?php echo $_smarty_tpl->tpl_vars['productGroup']->value->tagline;?>
</p>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['productGroup']->value->getRoutePath();?>
" class="btn btn-outline-primary">
                        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'browseProducts'),$_smarty_tpl ) );?>
 <i class="fas fa-arrow-right"></i>
                    </a>
                </article>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

            <?php if ($_smarty_tpl->tpl_vars['registerdomainenabled']->value) {?>
                <article class="cch-product-card">
                    <div class="cch-product-icon"><i class="fas fa-globe"></i></div>
                    <h3><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'orderregisterdomain'),$_smarty_tpl ) );?>
</h3>
                    <p><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'secureYourDomain'),$_smarty_tpl ) );?>
</p>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/cart.php?a=add&domain=register" class="btn btn-outline-primary">
                        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'navdomainsearch'),$_smarty_tpl ) );?>
 <i class="fas fa-arrow-right"></i>
                    </a>
                </article>
            <?php }?>
            <?php if ($_smarty_tpl->tpl_vars['transferdomainenabled']->value) {?>
                <article class="cch-product-card">
                    <div class="cch-product-icon"><i class="fas fa-right-left"></i></div>
                    <h3><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'transferYourDomain'),$_smarty_tpl ) );?>
</h3>
                    <p><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'transferExtend'),$_smarty_tpl ) );?>
</p>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/cart.php?a=add&domain=transfer" class="btn btn-outline-primary">
                        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'transferYourDomain'),$_smarty_tpl ) );?>
 <i class="fas fa-arrow-right"></i>
                    </a>
                </article>
            <?php }?>
        </div>
    </section>
<?php }?>

<section class="cch-home-section">
    <h2 class="cch-home-heading"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'howCanWeHelp'),$_smarty_tpl ) );?>
</h2>
    <div class="cch-action-grid">
        <a href="<?php echo routePath('announcement-index');?>
" class="cch-tile cch-tile-blue">
            <span class="cch-tile-icon"><i class="fas fa-bullhorn"></i></span>
            <span class="cch-tile-copy">
                <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'announcementstitle'),$_smarty_tpl ) );?>
</strong>
                <small>View the latest news and updates.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="serverstatus.php" class="cch-tile cch-tile-green">
            <span class="cch-tile-icon"><i class="fas fa-server"></i></span>
            <span class="cch-tile-copy">
                <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'networkstatustitle'),$_smarty_tpl ) );?>
</strong>
                <small>Check live network and service status.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/knowledge-base" class="cch-tile cch-tile-amber">
            <span class="cch-tile-icon"><i class="fas fa-book"></i></span>
            <span class="cch-tile-copy">
                <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'knowledgebasetitle'),$_smarty_tpl ) );?>
</strong>
                <small>Find answers to common questions.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="<?php echo routePath('download-index');?>
" class="cch-tile cch-tile-violet">
            <span class="cch-tile-icon"><i class="fas fa-download"></i></span>
            <span class="cch-tile-copy">
                <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'downloadstitle'),$_smarty_tpl ) );?>
</strong>
                <small>Get useful files and resources.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="submitticket.php" class="cch-tile cch-tile-rose">
            <span class="cch-tile-icon"><i class="fas fa-life-ring"></i></span>
            <span class="cch-tile-copy">
                <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'homepage.submitTicket'),$_smarty_tpl ) );?>
</strong>
                <small>Get support from our team.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
    </div>
</section>

<section class="cch-home-section">
    <h2 class="cch-home-heading"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'homepage.yourAccount'),$_smarty_tpl ) );?>
</h2>
    <div class="cch-action-grid">
        <a href="clientarea.php" class="cch-tile cch-tile-blue">
            <span class="cch-tile-icon"><i class="fas fa-house"></i></span>
            <span class="cch-tile-copy">
                <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'homepage.yourAccount'),$_smarty_tpl ) );?>
</strong>
                <small>Manage your profile and account details.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="clientarea.php?action=services" class="cch-tile cch-tile-green">
            <span class="cch-tile-icon"><i class="fas fa-cubes"></i></span>
            <span class="cch-tile-copy">
                <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'homepage.manageServices'),$_smarty_tpl ) );?>
</strong>
                <small>View and manage your active services.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <?php if ($_smarty_tpl->tpl_vars['registerdomainenabled']->value || $_smarty_tpl->tpl_vars['transferdomainenabled']->value || $_smarty_tpl->tpl_vars['numberOfDomains']->value) {?>
            <a href="clientarea.php?action=domains" class="cch-tile cch-tile-amber">
                <span class="cch-tile-icon"><i class="fas fa-globe"></i></span>
                <span class="cch-tile-copy">
                    <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'homepage.manageDomains'),$_smarty_tpl ) );?>
</strong>
                    <small>Manage your domain names.</small>
                </span>
                <i class="fas fa-chevron-right cch-tile-go"></i>
            </a>
        <?php }?>
        <a href="supporttickets.php" class="cch-tile cch-tile-violet">
            <span class="cch-tile-icon"><i class="fas fa-comments"></i></span>
            <span class="cch-tile-copy">
                <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'homepage.supportRequests'),$_smarty_tpl ) );?>
</strong>
                <small>View your existing tickets.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
        <a href="clientarea.php?action=masspay&all=true" class="cch-tile cch-tile-rose">
            <span class="cch-tile-icon"><i class="fas fa-credit-card"></i></span>
            <span class="cch-tile-copy">
                <strong><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'homepage.makeAPayment'),$_smarty_tpl ) );?>
</strong>
                <small>Pay for your services quickly and securely.</small>
            </span>
            <i class="fas fa-chevron-right cch-tile-go"></i>
        </a>
    </div>
</section>
<?php }
}
