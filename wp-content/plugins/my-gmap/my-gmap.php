<?php
/*
Plugin Name: My Gmap
Plugin URI: https://www.eni-ecole.fr/my-gmap
Description: Plugin pour ajouter des cartes avec Google Maps
Author: ENI Ecole
Version: 0.1
Author URI: https://www.eni-ecole.fr/
Text Domain: my-gmap
Domain Path: /languages
Network: true
Requires at least: 4.7
Requires PHP: 7.0
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

@copyright Copyright (C) 2012-2023 Defiant Inc.
@license http://www.gnu.org/licenses/gpl-3.0.html GNU General Public License, version 3 or higher

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program. If not, see <https://www.gnu.org/licenses/>.

*/

if (!class_exists("My_Gmap")) {
	class My_Gmap {
		/**
		 * Fonction qui permet de créer la table mygmap dans la bd.
		 */
		function gmap_install() {
			global $wpdb;
			$table_site = $wpdb->prefix.'mygmap';
			/* Vérifie si la table n'existe pas déjà dans la BD */
			if($wpdb->get_var("SHOW TABLES LIKE '$table_site'")!=$table_site) {
				$sql = "CREATE TABLE `$table_site` (
					`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
					`titre` TEXT NOT NULL,
					`longitude` TEXT NOT NULL,
					`latitude` TEXT NOT NULL
					)
					ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
				";
				require_once(ABSPATH.'wp-admin/includes/upgrade.php');
				dbDelta($sql);
			}
		}

		function gmap_uninstall() {
			global $wpdb;
			$table_site = $wpdb->prefix.'mygmap';
			if($wpdb->get_var("SHOW TABLES LIKE '$table_site'")==$table_site) {
				$sql = "DROP TABLE `$table_site`";
				$wpdb->query($sql);
			}
		}

		function init() {
			if (function_exists('add_options_page')) {
				add_options_page( "My Gmap", 'My Gmap', 'administrator', __FILE__, array($this,'gmap_admin_page') );

			}
		}

		function gmap_admin_page() {
			require_once('template.php');
		}

		function gmap_admin_header() {
			wp_register_style( 'my_gmap_css', plugins_url( 'css/admin-gmap.css', __FILE__ ) );
			wp_enqueue_style( 'my_gmap_css' );
			wp_enqueue_script( 'my_gmap_js', plugins_url( 'js/admin-gmap.js', __FILE__ ), array('jquery') );
		}

		function gmap_front_header() {

		}

		function gmap_shortcode() {

		}
	}
}

// Instanciation
if (class_exists("My_Gmap")) {
	$gMap = new My_Gmap();
}

// Si l'instance est créée
if (isset($gMap)) {
	// Sur l'activation du plugin action : 'Activer le plugin
	// exécuter la fonction gmap_install
	register_activation_hook( __FILE__, array($gMap,'gmap_install') );

	// sur l'action 'Désinstaller le plugin'
	// exécution de la fonction gmap_uninstall
	register_deactivation_hook( __FILE__, array($gMap,'gmap_uninstall') );

}

// hooks d'action
add_action( 'admin_menu', array($gMap,'init') );