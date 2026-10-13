<?php
/* Smarty version 4.5.3, created on 2026-09-09 07:36:50
  from 'mailMessage:plaintext' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6aa10c9223ce59_25831326',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dac51ccee8dbecedf9afb805fb153d5c6bf41d7a' => 
    array (
      0 => 'mailMessage:plaintext',
      1 => 1788939410,
      2 => 'mailMessage',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6aa10c9223ce59_25831326 (Smarty_Internal_Template $_smarty_tpl) {
?>Dear <?php echo $_smarty_tpl->tpl_vars['client_name']->value;?>
, 

We have received your order and will be processing it shortly. The details of the order are below: 

Order Number: <?php if ((isset($_smarty_tpl->tpl_vars['order_number']->value))) {
echo $_smarty_tpl->tpl_vars['order_number']->value;
}?>



<?php if ((isset($_smarty_tpl->tpl_vars['order_details']->value))) {
echo $_smarty_tpl->tpl_vars['order_details']->value;
}?> 

You will receive an email from us shortly once your account has been setup. Please quote your order reference number if you wish to contact us about this order. 

<?php echo $_smarty_tpl->tpl_vars['signature']->value;
}
}
