<?php
/**
 * Удаление данных плагина при его удалении из WordPress.
 *
 * @package edu-tutor-system
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

$wpdb->query( 'DROP TABLE IF EXISTS ' . $wpdb->prefix . 'edu_results' );
$wpdb->query( 'DROP TABLE IF EXISTS ' . $wpdb->prefix . 'edu_tasks' );

delete_option( 'edu_tutor_db_version' );
delete_option( 'edu_tutor_activated_at' );
