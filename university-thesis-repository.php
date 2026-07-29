<?php
/**
 * Plugin Name: University Thesis Repository
 * Plugin URI: https://example.com
 * Description: University Thesis Repository Management System
 * Version: 1.0.0
 * Author: Library of NPIC
 * Text Domain: university-thesis-repository
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Plugin Constants
 */

define(
	'UTR_VERSION',
	'1.0.0'
);

define(
	'UTR_FILE',
	__FILE__
);

define(
	'UTR_PATH',
	plugin_dir_path( __FILE__ )
);

define(
	'UTR_URL',
	plugin_dir_url( __FILE__ )
);

define(
	'UTR_NAMESPACE',
	'UTR\\'
);


/**
 * Plugin Initialization
 */

function utr_init(): void {

	$app = new \UTR\Core\Application();

	$app->boot();

}

require_once UTR_PATH . 'vendor/autoload.php';
add_action(
	'plugins_loaded',
	'utr_init'
);