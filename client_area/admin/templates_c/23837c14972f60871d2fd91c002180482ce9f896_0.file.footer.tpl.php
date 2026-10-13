<?php
/* Smarty version 4.5.3, created on 2026-10-13 21:58:26
  from 'C:\Users\Public\CloudCare\staging\client_area\admin\templates\twenty-one\footer.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6ace8d624c1d69_33848949',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '23837c14972f60871d2fd91c002180482ce9f896' => 
    array (
      0 => 'C:\\Users\\Public\\CloudCare\\staging\\client_area\\admin\\templates\\twenty-one\\footer.tpl',
      1 => 1791921378,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6ace8d624c1d69_33848949 (Smarty_Internal_Template $_smarty_tpl) {
?>                    </div>

                    </div>
                    <?php if (!$_smarty_tpl->tpl_vars['inShoppingCart']->value && $_smarty_tpl->tpl_vars['secondarySidebar']->value->hasChildren()) {?>
                        <div class="d-lg-none sidebar sidebar-secondary">
                            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/sidebar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('sidebar'=>$_smarty_tpl->tpl_vars['secondarySidebar']->value), 0, true);
?>
                        </div>
                    <?php }?>
                <div class="clearfix"></div>
            </div>
        </div>
    </section>

    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/cch-site.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
    <footer id="footer" class="footer cch-site-footer">
        <div class="cch-chrome">
            <div class="row cch-footer-links">
                <div class="col-6 col-lg">
                    <h3>Hosting Solutions</h3>
                    <ul>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/shared-hosting">Shared Hosting</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/managed-wordpress-hosting">WordPress Hosting</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/vps-hosting">VPS Hosting</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/nodejs-hosting">Node.js Hosting</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/dedicated-server">Dedicated Server</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/reseller-hosting">Reseller Hosting</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/woocommerce-hosting">WooCommerce Hosting</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/domains">Domain Names</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/ssl-certificates">SSL Certificates</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/website-migration">Website Migration</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/backups-security">Backups &amp; Security</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/development">Development</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/about-us">About CloudCareHost</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/contact">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/knowledge-base">Knowledge Base</a></li>
                        <li><a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/blog">Blogs</a></li>
                    </ul>
                </div>
                <div class="col-12 col-lg">
                    <h3>Get in Touch</h3>
                    <ul class="cch-footer-contact">
                        <li><a href="tel:+918788217891"><i class="fas fa-phone-alt"></i> +91 8788217891</a></li>
                        <li><a href="mailto:support@cloudcarehost.com"><i class="fas fa-envelope"></i> support@cloudcarehost.com</a></li>
                    </ul>
                    <h4>Follow Us</h4>
                    <div class="cch-social">
                        <a href="https://www.facebook.com/share/1AztuATB6S/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/cloudcarehost" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/company/cloud-care-host/" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="cch-footer-bar">
            <div class="cch-chrome cch-footer-bar-row">
                <p class="copyright mb-0">&copy; <?php echo $_smarty_tpl->tpl_vars['date_year']->value;?>
 <?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
. All Rights Reserved.</p>
                <div class="cch-footer-legal">
                    <a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/terms-of-service">Terms of Service</a>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/privacy-policy">Privacy Policy</a>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['cchSite']->value;?>
/refund-policy">Refund Policy</a>
                </div>
                <div class="cch-footer-end">
                    <div class="cch-pay" aria-hidden="true">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-amex"></i>
                        <i class="fab fa-cc-paypal"></i>
                    </div>
                    <?php if ($_smarty_tpl->tpl_vars['languagechangeenabled']->value && count($_smarty_tpl->tpl_vars['locales']->value) > 1 || $_smarty_tpl->tpl_vars['currencies']->value) {?>
                        <button type="button" class="btn cch-locale-btn" data-toggle="modal" data-target="#modalChooseLanguage">
                            <div class="d-inline-block align-middle">
                                <div class="iti-flag <?php if ($_smarty_tpl->tpl_vars['activeLocale']->value['countryCode'] === '001') {?>us<?php } else {
echo mb_strtolower((string) $_smarty_tpl->tpl_vars['activeLocale']->value['countryCode'], 'UTF-8');
}?>"></div>
                            </div>
                            <?php echo $_smarty_tpl->tpl_vars['activeLocale']->value['localisedName'];?>

                            /
                            <?php echo $_smarty_tpl->tpl_vars['activeCurrency']->value['prefix'];?>

                            <?php echo $_smarty_tpl->tpl_vars['activeCurrency']->value['code'];?>

                        </button>
                    <?php }?>
                </div>
            </div>
        </div>
    </footer>

    <div id="fullpage-overlay" class="w-hidden">
        <div class="outer-wrapper">
            <div class="inner-wrapper">
                <img src="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/assets/img/overlay-spinner.svg" alt="">
                <br>
                <span class="msg"></span>
            </div>
        </div>
    </div>

    <div class="modal system-modal fade" id="modalAjax" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                        <span class="sr-only"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'close'),$_smarty_tpl ) );?>
</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'loading'),$_smarty_tpl ) );?>

                </div>
                <div class="modal-footer">
                    <div class="float-left loader">
                        <i class="fas fa-circle-notch fa-spin"></i>
                        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'loading'),$_smarty_tpl ) );?>

                    </div>
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'close'),$_smarty_tpl ) );?>

                    </button>
                    <button type="button" class="btn btn-primary modal-submit">
                        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'submit'),$_smarty_tpl ) );?>

                    </button>
                </div>
            </div>
        </div>
    </div>

    <form method="get" action="<?php echo $_smarty_tpl->tpl_vars['currentpagelinkback']->value;?>
">
        <div class="modal modal-localisation" id="modalChooseLanguage" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="close text-light" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>

                        <?php if ($_smarty_tpl->tpl_vars['languagechangeenabled']->value && count($_smarty_tpl->tpl_vars['locales']->value) > 1) {?>
                            <h5 class="h5 pt-5 pb-3"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'chooselanguage'),$_smarty_tpl ) );?>
</h5>
                            <div class="row item-selector">
                                <input type="hidden" name="language" data-current="<?php echo $_smarty_tpl->tpl_vars['language']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['language']->value;?>
" />
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['locales']->value, 'locale');
$_smarty_tpl->tpl_vars['locale']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['locale']->value) {
$_smarty_tpl->tpl_vars['locale']->do_else = false;
?>
                                    <div class="col-4">
                                        <a href="#" class="item<?php if ($_smarty_tpl->tpl_vars['language']->value == $_smarty_tpl->tpl_vars['locale']->value['language']) {?> active<?php }?>" data-value="<?php echo $_smarty_tpl->tpl_vars['locale']->value['language'];?>
">
                                            <?php echo $_smarty_tpl->tpl_vars['locale']->value['localisedName'];?>

                                        </a>
                                    </div>
                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            </div>
                        <?php }?>
                        <?php if (!$_smarty_tpl->tpl_vars['loggedin']->value && $_smarty_tpl->tpl_vars['currencies']->value) {?>
                            <p class="h5 pt-5 pb-3"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'choosecurrency'),$_smarty_tpl ) );?>
</p>
                            <div class="row item-selector">
                                <input type="hidden" name="currency" data-current="<?php echo $_smarty_tpl->tpl_vars['activeCurrency']->value['id'];?>
" value="">
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['currencies']->value, 'selectCurrency');
$_smarty_tpl->tpl_vars['selectCurrency']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['selectCurrency']->value) {
$_smarty_tpl->tpl_vars['selectCurrency']->do_else = false;
?>
                                    <div class="col-4">
                                        <a href="#" class="item<?php if ($_smarty_tpl->tpl_vars['activeCurrency']->value['id'] == $_smarty_tpl->tpl_vars['selectCurrency']->value['id']) {?> active<?php }?>" data-value="<?php echo $_smarty_tpl->tpl_vars['selectCurrency']->value['id'];?>
">
                                            <?php echo $_smarty_tpl->tpl_vars['selectCurrency']->value['prefix'];?>
 <?php echo $_smarty_tpl->tpl_vars['selectCurrency']->value['code'];?>

                                        </a>
                                    </div>
                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            </div>
                        <?php }?>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-default"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'apply'),$_smarty_tpl ) );?>
</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <?php if (!$_smarty_tpl->tpl_vars['loggedin']->value && $_smarty_tpl->tpl_vars['adminLoggedIn']->value) {?>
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

    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/generate-password.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

    <?php echo $_smarty_tpl->tpl_vars['footeroutput']->value;?>


</body>
</html>
<?php }
}
