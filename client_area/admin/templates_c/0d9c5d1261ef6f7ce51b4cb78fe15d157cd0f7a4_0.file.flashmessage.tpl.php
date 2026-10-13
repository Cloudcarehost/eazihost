<?php
/* Smarty version 4.5.3, created on 2026-10-13 20:24:27
  from 'C:\Users\Public\CloudCare\staging\client_area\admin\templates\twenty-one\includes\flashmessage.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6ace775b500194_96379148',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0d9c5d1261ef6f7ce51b4cb78fe15d157cd0f7a4' => 
    array (
      0 => 'C:\\Users\\Public\\CloudCare\\staging\\client_area\\admin\\templates\\twenty-one\\includes\\flashmessage.tpl',
      1 => 1788293268,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6ace775b500194_96379148 (Smarty_Internal_Template $_smarty_tpl) {
$_prefixVariable1 = get_flash_message();
$_smarty_tpl->_assignInScope('message', $_prefixVariable1);
if ($_prefixVariable1) {?>
    <div class="alert alert-<?php if ($_smarty_tpl->tpl_vars['message']->value['type'] == "error") {?>danger<?php } elseif ($_smarty_tpl->tpl_vars['message']->value['type'] == 'success') {?>success<?php } elseif ($_smarty_tpl->tpl_vars['message']->value['type'] == 'warning') {?>warning<?php } else { ?>info<?php }
if ((isset($_smarty_tpl->tpl_vars['align']->value))) {?> text-<?php echo $_smarty_tpl->tpl_vars['align']->value;
}?>">
        <?php echo $_smarty_tpl->tpl_vars['message']->value['text'];?>

    </div>
<?php }
}
}
