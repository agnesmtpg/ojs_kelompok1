<?php
/* Smarty version 4.5.5, created on 2026-05-11 05:46:35
  from 'app:invitationuserInvitation.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a016d3b37f335_38350069',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ebbd86ec08b0ce5ec1e2de505821a1fa8d233e37' => 
    array (
      0 => 'app:invitationuserInvitation.tpl',
      1 => 1775864017,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a016d3b37f335_38350069 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
echo '<?php'; ?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6637316566a016d3b37e608_76015892', "page");
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/backend.tpl");
}
/* {block "page"} */
class Block_6637316566a016d3b37e608_76015892 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page' => 
  array (
    0 => 'Block_6637316566a016d3b37e608_76015892',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <user-invitation-page
        :primary-locale="primaryLocale"
        :email-templates-api-url="emailTemplatesApiUrl"
        :page-title="pageTitle"
        :page-title-description="pageTitleDescription"
        :invitation-payload="invitationPayload"
        :invitation-type="invitationType"
        :invitation-mode="invitationMode"
        :steps="steps"
        :invitation-user-data="invitationUserData"
    />
<?php
}
}
/* {/block "page"} */
}
