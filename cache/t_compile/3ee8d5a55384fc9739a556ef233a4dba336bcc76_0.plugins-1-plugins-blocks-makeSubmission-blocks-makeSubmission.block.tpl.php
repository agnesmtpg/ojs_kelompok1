<?php
/* Smarty version 4.5.5, created on 2026-05-10 10:16:07
  from 'plugins-1-plugins-blocks-makeSubmission-blocks-makeSubmission:block.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a005ae768a922_78891923',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3ee8d5a55384fc9739a556ef233a4dba336bcc76' => 
    array (
      0 => 'plugins-1-plugins-blocks-makeSubmission-blocks-makeSubmission:block.tpl',
      1 => 1778408163,
      2 => 'plugins-1-plugins-blocks-makeSubmission-blocks-makeSubmission',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a005ae768a922_78891923 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="pkp_block block_make_submission" style="background: transparent !important; border: none !important; margin-bottom: 25px; padding: 0 !important; box-shadow: none !important;">
    
    <h2 class="title" style="font-family: 'Inter', sans-serif; font-weight: 700; font-size: 20px; line-height: 24px; color: #000000; margin-bottom: 15px; border: none !important; padding: 0 !important; background: transparent !important;">
        Submission
    </h2>

    <div style="background-color: #818FB4; border-radius: 10px; padding: 25px 35px; display: flex; flex-direction: column; gap: 18px;">
        
        <a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('router'=>PKP\core\PKPApplication::ROUTE_PAGE,'page'=>"about",'op'=>"submissions"),$_smarty_tpl ) );?>
" style="display: flex; flex-direction: row; align-items: center; gap: 15px; background: transparent !important; padding: 0 !important; text-align: left; text-decoration: none; border: none !important; box-shadow: none !important; outline: none !important;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink: 0;">
                <path d="M14.06 9.02l.92.92L5.92 19H5v-.92l9.06-9.06M17.66 3c-.25 0-.51.1-.7.29l-1.83 1.83 3.75 3.75 1.83-1.83c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.2-.2-.45-.29-.71-.29zm-3.6 3.19L3 17.25V21h3.75L17.81 9.94l-3.75-3.75z" fill="white"/>
            </svg>
            <span style="font-family: 'Inter', sans-serif; font-weight: 700; font-size: 16px; color: #FFFFFF;">Make a submission</span>
        </a>

        <a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('router'=>PKP\core\PKPApplication::ROUTE_PAGE,'page'=>"announcement"),$_smarty_tpl ) );?>
" style="display: flex; flex-direction: row; align-items: center; gap: 15px; background: transparent !important; padding: 0 !important; text-align: left; text-decoration: none; border: none !important; box-shadow: none !important; outline: none !important;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink: 0;">
                <path d="M18 11v2h4v-2h-4zm-2 6.61c.96.71 2.21 1.65 3.2 2.39.4-.53.8-1.07 1.2-1.6-.99-.74-2.24-1.68-3.2-2.4-.4.54-.8 1.08-1.2 1.61zM20.4 5.6c-.4-.53-.8-1.07-1.2-1.6-.99.74-2.24 1.68-3.2 2.4.4.54.8 1.08 1.2 1.61.99-.74 2.24-1.68 3.2-2.41zM4 9c-1.1 0-2 .9-2 2v2c0 1.1.9 2 2 2h1v4h2v-4h1l5 3V6L8 9H4zm11.5 3c0-1.33-.58-2.53-1.5-3.35v6.69c.92-.81 1.5-2.01 1.5-3.34z" fill="white"/>
            </svg>
            <span style="font-family: 'Inter', sans-serif; font-weight: 700; font-size: 16px; color: #FFFFFF;">News & Announcement</span>
        </a>
        
    </div>
</div><?php }
}
