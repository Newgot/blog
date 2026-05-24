<?php
/* Smarty version 4.5.6, created on 2026-05-24 05:00:52
  from '/var/www/html/templates/post.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_6a128604b9ccc9_12725688',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f68fcdff66ccaaf4e7be6dbbca6b37401fbadd28' => 
    array (
      0 => '/var/www/html/templates/post.tpl',
      1 => 1779597061,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:layouts/header.tpl' => 1,
    'file:layouts/footer.tpl' => 1,
  ),
),false)) {
function content_6a128604b9ccc9_12725688 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.count.php','function'=>'smarty_modifier_count',),));
$_smarty_tpl->_subTemplateRender("file:layouts/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('title'=>$_smarty_tpl->tpl_vars['post']->value['title']), 0, false);
?>

<article class="mb-5 p-4 bg-white border rounded shadow-sm">
    <h2><?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
</h2>
    <p class="text-muted">
        Опубликовано: <?php echo $_smarty_tpl->tpl_vars['post']->value['published_at'];?>
 | Просмотров: <?php echo $_smarty_tpl->tpl_vars['post']->value['views']+1;?>

    </p>

    <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['categories']->value)) {?>
        <p>
            Категории:
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['categories']->value, 'cat', false, NULL, 'catloop', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$_smarty_tpl->tpl_vars['cat']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['cat']->value) {
$_smarty_tpl->tpl_vars['cat']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_catloop']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_catloop']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_catloop']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_catloop']->value['total'];
?>
                <a href="/category/<?php echo $_smarty_tpl->tpl_vars['cat']->value['slug'];?>
"><?php echo $_smarty_tpl->tpl_vars['cat']->value['name'];?>
</a><?php if (!(isset($_smarty_tpl->tpl_vars['__smarty_foreach_catloop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_catloop']->value['last'] : null)) {?>, <?php }?>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </p>
    <?php }?>

    <?php if ($_smarty_tpl->tpl_vars['post']->value['image']) {?>
        <img src="<?php echo $_smarty_tpl->tpl_vars['post']->value['image'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['post']->value['title'];?>
" class="img-fluid mb-3">
    <?php }?>

    <div>
        <?php echo nl2br((string) $_smarty_tpl->tpl_vars['post']->value['content'], (bool) 1);?>

    </div>
</article>

<section class="mb-5">
    <h3>Похожие статьи</h3>
    <ul class="list-group">
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['similar']->value, 's');
$_smarty_tpl->tpl_vars['s']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['s']->value) {
$_smarty_tpl->tpl_vars['s']->do_else = false;
?>
            <li class="list-group-item">
                <a href="/post/<?php echo $_smarty_tpl->tpl_vars['s']->value['slug'];?>
" class="fw-bold"><?php echo $_smarty_tpl->tpl_vars['s']->value['title'];?>
</a>
                <small class="text-muted">(<?php echo $_smarty_tpl->tpl_vars['s']->value['published_at'];?>
)</small>
            </li>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

        <?php if (!smarty_modifier_count($_smarty_tpl->tpl_vars['similar']->value)) {?>
            <li class="list-group-item">Похожих статей нет.</li>
        <?php }?>
    </ul>
</section>

<?php $_smarty_tpl->_subTemplateRender("file:layouts/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
