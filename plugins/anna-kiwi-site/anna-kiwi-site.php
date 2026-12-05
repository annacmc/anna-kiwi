<?php
/**
 * Plugin Name: Anna Kiwi Site
 * Plugin URI:  https://github.com/annacmc/anna-kiwi
 * Description: Site-only functionality for anna.kiwi.
 * Version:     0.1.0
 * Author:      Anna McPhee
 * Author URI:  https://anna.kiwi
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: anna-kiwi-site
 *
 * @package anna-kiwi-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/inc/book-cta.php';
require_once __DIR__ . '/inc/collection-short-line.php';
require_once __DIR__ . '/inc/person-schema.php';
require_once __DIR__ . '/inc/profile-page.php';
