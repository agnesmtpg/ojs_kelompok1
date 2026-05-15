<?php
/* Smarty version 4.5.5, created on 2026-05-15 14:12:35
  from 'app:frontendpageseditorialHistory.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a0729d3809926_95101214',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'de0befa039bf5d72bc17a3836b3e5e82235a9958' => 
    array (
      0 => 'app:frontendpageseditorialHistory.tpl',
      1 => 1775864017,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:frontend/components/header.tpl' => 1,
    'app:frontend/components/breadcrumbs.tpl' => 1,
    'app:frontend/components/editLink.tpl' => 1,
    'app:frontend/components/footer.tpl' => 1,
  ),
),false)) {
function content_6a0729d3809926_95101214 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("app:frontend/components/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('pageTitle'=>"common.editorialHistory"), 0, false);
?>

<div class="page page_masthead">
	<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/breadcrumbs.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('currentTitleKey'=>"common.editorialHistory"), 0, false);
?>

	<h1><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"common.editorialHistory.page"),$_smarty_tpl ) );?>
</h1>
	<p><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"common.editorialHistory.page.description"),$_smarty_tpl ) );?>
</p>
	<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['mastheadRoles']->value, 'mastheadRole');
$_smarty_tpl->tpl_vars['mastheadRole']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['mastheadRole']->value) {
$_smarty_tpl->tpl_vars['mastheadRole']->do_else = false;
?>
		<?php if (array_key_exists($_smarty_tpl->tpl_vars['mastheadRole']->value->id,$_smarty_tpl->tpl_vars['mastheadUsers']->value)) {?>
			<h2><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['mastheadRole']->value->getLocalizedData('name') ));?>
</h2>
			<ul class="user_listing" role="list">
				<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['mastheadUsers']->value[$_smarty_tpl->tpl_vars['mastheadRole']->value->id], 'mastheadUser');
$_smarty_tpl->tpl_vars['mastheadUser']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['mastheadUser']->value) {
$_smarty_tpl->tpl_vars['mastheadUser']->do_else = false;
?>
					<li>
						<span class="date_start"><?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['mastheadUser']->value['services'], 'service', false, NULL, 'services', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$_smarty_tpl->tpl_vars['service']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['service']->value) {
$_smarty_tpl->tpl_vars['service']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_services']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_services']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_services']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_services']->value['total'];
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"common.fromUntil",'from'=>$_smarty_tpl->tpl_vars['service']->value['dateStart'],'until'=>$_smarty_tpl->tpl_vars['service']->value['dateEnd']),$_smarty_tpl ) );
if (!(isset($_smarty_tpl->tpl_vars['__smarty_foreach_services']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_services']->value['last'] : null)) {
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"common.commaListSeparator"),$_smarty_tpl ) );
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?></span><span class="name"><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['mastheadUser']->value['user']->getFullName() ));
if ($_smarty_tpl->tpl_vars['mastheadUser']->value['user']->getData('orcid') && $_smarty_tpl->tpl_vars['mastheadUser']->value['user']->hasVerifiedOrcid()) {?><span class="orcid"><a href="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['mastheadUser']->value['user']->getData('orcid') ));?>
" target="_blank" aria-label="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"common.editorialHistory.page.orcidLink",'name'=>call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['mastheadUser']->value['user']->getFullName() ))),$_smarty_tpl ) );?>
"><?php echo $_smarty_tpl->tpl_vars['orcidIcon']->value;?>
</a></span><?php }?></span><?php if (!empty($_smarty_tpl->tpl_vars['mastheadUser']->value['user']->getLocalizedData('affiliation'))) {?><span class="affiliation"><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['mastheadUser']->value['user']->getLocalizedData('affiliation') ));?>
</span><?php }?>
					</li>
				<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
			</ul>
		<?php }?>
	<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

	<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/editLink.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('page'=>"management",'op'=>"settings",'path'=>"context",'anchor'=>"masthead",'sectionTitleKey'=>"common.editorialHistory"), 0, false);
?>
	<?php echo $_smarty_tpl->tpl_vars['currentContext']->value->getLocalizedData('editorialHistory');?>


</div><!-- .page -->

<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
