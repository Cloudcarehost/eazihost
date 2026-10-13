<?php
/* Smarty version 4.5.3, created on 2026-10-13 21:26:40
  from 'C:\Users\Public\CloudCare\staging\client_area\admin\templates\twenty-one\includes\domain-search.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6ace85f0ad0457_85058507',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f4d55e8ee6a07c05b36e906fb7332101d4ef88c8' => 
    array (
      0 => 'C:\\Users\\Public\\CloudCare\\staging\\client_area\\admin\\templates\\twenty-one\\includes\\domain-search.tpl',
      1 => 1791919527,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6ace85f0ad0457_85058507 (Smarty_Internal_Template $_smarty_tpl) {
?><form method="post" action="domainchecker.php" id="frmDomainHomepage" class="cch-home-hero">
    <div class="cch-home-hero-art cch-home-hero-art-left" aria-hidden="true">
        <svg viewBox="0 0 220 220" width="220" height="220">
            <circle cx="110" cy="110" r="78" fill="#dbeafe" stroke="#93c5fd" stroke-width="8"/>
            <ellipse cx="110" cy="110" rx="34" ry="78" fill="none" stroke="#60a5fa" stroke-width="4"/>
            <path d="M40 110h140M52 78h116M52 142h116" fill="none" stroke="#60a5fa" stroke-width="4" stroke-linecap="round"/>
            <circle cx="110" cy="110" r="78" fill="none" stroke="#3b82f6" stroke-width="6"/>
        </svg>
        <span class="cch-www">WWW.</span>
    </div>
    <div class="cch-home-hero-art cch-home-hero-art-right" aria-hidden="true">
        <svg viewBox="0 0 260 180" width="260" height="180">
            <rect x="18" y="28" width="70" height="130" rx="10" fill="#dbeafe" stroke="#60a5fa" stroke-width="4"/>
            <rect x="98" y="8" width="70" height="150" rx="10" fill="#bfdbfe" stroke="#3b82f6" stroke-width="4"/>
            <rect x="178" y="40" width="64" height="118" rx="10" fill="#dbeafe" stroke="#60a5fa" stroke-width="4"/>
            <g fill="#3b82f6">
                <circle cx="36" cy="52" r="4"/><circle cx="50" cy="52" r="4"/><circle cx="64" cy="52" r="4"/>
                <circle cx="116" cy="32" r="4"/><circle cx="130" cy="32" r="4"/><circle cx="144" cy="32" r="4"/>
                <circle cx="196" cy="64" r="4"/><circle cx="210" cy="64" r="4"/><circle cx="224" cy="64" r="4"/>
            </g>
            <g stroke="#93c5fd" stroke-width="4" stroke-linecap="round">
                <path d="M32 78h42M32 98h42M32 118h42"/>
                <path d="M112 58h42M112 78h42M112 98h42M112 118h42"/>
                <path d="M192 90h36M192 110h36M192 130h36"/>
            </g>
        </svg>
    </div>
    <div class="cch-home-hero-inner">
        <h2 class="text-center"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"secureYourDomainShort"),$_smarty_tpl ) );?>
</h2>
        <p class="cch-home-lead">Find your perfect domain name and get online with CloudCareHost.</p>
        <div class="cch-search-card">
            <input type="hidden" name="transfer" />
            <div class="cch-search-row">
                <?php if ($_smarty_tpl->tpl_vars['showAdvancedSearchOptions']->value) {?>
                    <textarea name="message"
                              id="message"
                              class="cch-search-field"
                              title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'domainSearch.domainOrAiPrompt'),$_smarty_tpl ) );?>
"
                              data-placement="left"
                              data-trigger="manual"
                              placeholder="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'domainSearch.domainOrAiInstruction'),$_smarty_tpl ) );?>
"></textarea>
                <?php } else { ?>
                    <input type="text" class="form-control cch-search-field" name="domain" placeholder="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"exampledomain"),$_smarty_tpl ) );?>
" autocapitalize="none">
                <?php }?>
                <div class="cch-search-actions">
                    <?php if ($_smarty_tpl->tpl_vars['registerdomainenabled']->value) {?>
                        <button type="submit" class="btn btn-primary<?php echo $_smarty_tpl->tpl_vars['captcha']->value->getButtonClass($_smarty_tpl->tpl_vars['captchaForm']->value);?>
" id="btnDomainSearch">
                            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"search"),$_smarty_tpl ) );
if ($_smarty_tpl->tpl_vars['showAdvancedSearchOptions']->value) {?> <i class="fa-regular fa-sparkles"></i><?php }?>
                        </button>
                    <?php }?>
                    <?php if ($_smarty_tpl->tpl_vars['transferdomainenabled']->value) {?>
                        <button type="submit" id="btnTransfer" data-domain-action="transfer" class="btn btn-outline-primary<?php echo $_smarty_tpl->tpl_vars['captcha']->value->getButtonClass($_smarty_tpl->tpl_vars['captchaForm']->value);?>
">
                            <i class="fas fa-right-left"></i> <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"domainstransfer"),$_smarty_tpl ) );?>

                        </button>
                    <?php }?>
                </div>
            </div>
            <?php if ($_smarty_tpl->tpl_vars['showAdvancedSearchOptions']->value) {?>
                <div class="cch-search-filters">
                    <select name="tlds[]" class="multiselect multiselect-filter" multiple="multiple" data-placeholder="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'domainSearch.tlds'),$_smarty_tpl ) );?>
" data-min-selection="1">
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['tlds']->value, 'tld');
$_smarty_tpl->tpl_vars['tld']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['tld']->value) {
$_smarty_tpl->tpl_vars['tld']->do_else = false;
?>
                            <option<?php if (in_array($_smarty_tpl->tpl_vars['tld']->value,$_smarty_tpl->tpl_vars['selectedTlds']->value)) {?> selected <?php if (count($_smarty_tpl->tpl_vars['selectedTlds']->value) <= 1) {?>disabled="disabled"<?php }
}?> value="<?php echo $_smarty_tpl->tpl_vars['tld']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['tld']->value;?>
</option>
                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                    </select>
                    <select name="maxLength" class="multiselect" data-placeholder="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'domainSearch.maxLength'),$_smarty_tpl ) );?>
">
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['searchLengths']->value, 'len');
$_smarty_tpl->tpl_vars['len']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['len']->value) {
$_smarty_tpl->tpl_vars['len']->do_else = false;
?>
                            <option value="<?php echo $_smarty_tpl->tpl_vars['len']->value;?>
" <?php if ($_smarty_tpl->tpl_vars['maxLength']->value === $_smarty_tpl->tpl_vars['len']->value) {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['len']->value;?>
</option>
                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                    </select>
                    <label class="cch-safe-search">
                        <input type="checkbox" class="no-icheck" name="filter" <?php if ($_smarty_tpl->tpl_vars['safeSearchSelected']->value) {?>checked<?php }?>>
                        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"domainSearch.safeSearch"),$_smarty_tpl ) );?>

                    </label>
                </div>
            <?php }?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/captcha.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
            <div class="cch-tld-row">
                <?php if ($_smarty_tpl->tpl_vars['featuredTlds']->value) {?>
                    <ul class="tld-logos">
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['featuredTlds']->value, 'tldinfo', false, 'num');
$_smarty_tpl->tpl_vars['tldinfo']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['num']->value => $_smarty_tpl->tpl_vars['tldinfo']->value) {
$_smarty_tpl->tpl_vars['tldinfo']->do_else = false;
?>
                            <?php if ($_smarty_tpl->tpl_vars['num']->value < 3) {?>
                                <li>
                                    <img src="<?php echo $_smarty_tpl->tpl_vars['BASE_PATH_IMG']->value;?>
/tld_logos/<?php echo $_smarty_tpl->tpl_vars['tldinfo']->value['tldNoDots'];?>
.png" alt="<?php echo $_smarty_tpl->tpl_vars['tldinfo']->value['tld'];?>
">
                                    <?php if (is_object($_smarty_tpl->tpl_vars['tldinfo']->value['register'])) {?>
                                        <?php echo $_smarty_tpl->tpl_vars['tldinfo']->value['register']->toFull();?>

                                    <?php } else { ?>
                                        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"domainregnotavailable"),$_smarty_tpl ) );?>

                                    <?php }?>
                                </li>
                            <?php }?>
                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                    </ul>
                <?php }?>
                <a href="<?php echo routePath('domain-pricing');?>
" class="cch-view-pricing"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'viewAllPricing'),$_smarty_tpl ) );?>
 <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</form>

<?php if ($_smarty_tpl->tpl_vars['showAdvancedSearchOptions']->value) {
echo '<script'; ?>
>
    $(document).ready(function() {
        jQuery('#frmDomainHomepage .multiselect').each(function () {
            const enableFiltering = $(this).hasClass('multiselect-filter');
            const minSelection = jQuery(this).data('min-selection');
            $(this).multiselect({
                onChange: function (element) {
                    const closestSelect = element.closest('select');
                    const selectedOptions = closestSelect.find('option:selected');
                    if (minSelection === undefined) {
                        return;
                    }
                    const atMinOptions = selectedOptions.length <= minSelection;
                    const targetOptions = atMinOptions ? selectedOptions : closestSelect.find('option');
                    targetOptions.each(function () {
                        const inputElement = jQuery('input[value="' + jQuery(this).val() + '"]');
                        inputElement.prop('disabled', atMinOptions ? 'disabled' : false);
                    });
                },
                buttonText: function(options, select) {
                    return select.data('placeholder');
                },
                maxHeight: 200,
                includeFilterClearBtn: false,
                enableCaseInsensitiveFiltering: enableFiltering,
            });
        })
    });
<?php echo '</script'; ?>
>
<?php }
}
}
