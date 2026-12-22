<?php
/**
 * Совместимый маршрут /help/.
 *
 * Некоторые локальные серверы (например, nginx без try_files на index.php)
 * не передают «красивые» адреса в WordPress, если постоянные ссылки отключены.
 * Этот файл загружает WordPress, после чего тема сама отдаёт шаблон
 * page-help.php через резервный обработчик.
 *
 * @package edu-html-css
 */

define( 'WP_USE_THEMES', true );

// Сообщаем теме, что запрошен маршрут справки, даже если постоянные ссылки
// отключены и WordPress не разобрал путь /help/ как страницу.
$_GET['edu_help']     = '1';
$_REQUEST['edu_help'] = '1';

require dirname( __DIR__ ) . '/wp-blog-header.php';
