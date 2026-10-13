<?php
/* Smarty version 4.5.3, created on 2026-09-07 05:57:34
  from '/home/cloudcarehost/web/clients.cloudcarehost.com/public_html/modules/servers/cpanel/templates/loginbuttons.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6a9e524ea6bea3_01333457',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e5d775efb843ae47588b9fd9523e8b0223b63ca2' => 
    array (
      0 => '/home/cloudcarehost/web/clients.cloudcarehost.com/public_html/modules/servers/cpanel/templates/loginbuttons.tpl',
      1 => 1788293289,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a9e524ea6bea3_01333457 (Smarty_Internal_Template $_smarty_tpl) {
?><form action="clientarea.php" method="post" target="_blank">
    <input type="hidden" name="action" value="productdetails" />
    <input type="hidden" name="id" value="<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
" />
    <input type="hidden" name="dosinglesignon" value="1" />
    <input type="submit" value="<?php if ($_smarty_tpl->tpl_vars['producttype']->value == "hostingaccount") {
echo $_smarty_tpl->tpl_vars['LANG']->value['cpanellogin'];
} else {
echo $_smarty_tpl->tpl_vars['LANG']->value['cpanelwhmlogin'];
}?>" class="btn btn-primary modulebutton" />
    <input type="button" value="<?php echo $_smarty_tpl->tpl_vars['LANG']->value['cpanelwebmaillogin'];?>
" onClick="window.open('http<?php if ($_smarty_tpl->tpl_vars['serversecure']->value) {?>s<?php }?>://<?php if ($_smarty_tpl->tpl_vars['serverhostname']->value) {
echo $_smarty_tpl->tpl_vars['serverhostname']->value;
} else {
echo $_smarty_tpl->tpl_vars['serverip']->value;
}?>:<?php if ($_smarty_tpl->tpl_vars['serversecure']->value) {?>2096<?php } else { ?>2095<?php }?>/')" class="btn btn-default modulebutton" />
</form>
<?php }
}
