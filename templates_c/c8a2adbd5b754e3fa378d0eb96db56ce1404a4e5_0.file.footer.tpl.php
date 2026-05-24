<?php
/* Smarty version 4.5.6, created on 2026-05-24 05:00:52
  from '/var/www/html/templates/layouts/footer.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_6a128604ba4656_15968682',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c8a2adbd5b754e3fa378d0eb96db56ce1404a4e5' => 
    array (
      0 => '/var/www/html/templates/layouts/footer.tpl',
      1 => 1779597267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a128604ba4656_15968682 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>
</main>

<footer class="container py-3">
    <hr>
    <p>&copy; <?php echo smarty_modifier_date_format(time(),"%Y");?>
 Блог</p>

</footer>

<!-- Bootstrap JS -->
<?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"><?php echo '</script'; ?>
>

</body>
</html>
<?php }
}
