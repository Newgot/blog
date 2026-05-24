<?php
/* Smarty version 4.5.6, created on 2026-05-24 05:00:52
  from '/var/www/html/templates/layouts/header.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_6a128604ba0fe4_20669424',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'df1774e5762002f3c8ea2440ec80a98cbdbdb334' => 
    array (
      0 => '/var/www/html/templates/layouts/header.tpl',
      1 => 1779597040,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a128604ba0fe4_20669424 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo (($tmp = $_smarty_tpl->tpl_vars['title']->value ?? null)===null||$tmp==='' ? "Блог" ?? null : $tmp);?>
</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Твои стили -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-light">

<header class="container py-3">
    <h1><a href="/" class="text-decoration-none text-dark">Простой блог</a></h1>
    <hr>
</header>

<main class="container my-4">
<?php }
}
