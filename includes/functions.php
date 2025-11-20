<?php
function my_admin_menu() {

add_menu_page('Rates', 'Rates', 'manage_options', 'rates','rates_settings');
add_submenu_page( 'rates', 'Direct Rates', 'Direct Rates', 'manage_options', 'rates');
add_submenu_page( 'rates', 'Indirect Rates', 'Indirect Rates','manage_options', 'my-secondary-slug','setup_settings');
add_submenu_page( 'rates', 'Fotter Rates1', 'Footer Rates','manage_options', 'my-footer','footer_setup_setting1');

}
add_action( 'admin_menu', 'my_admin_menu' );

function rates_settings() {

    require_once('direct_rates.php');

}
function setup_settings() {
     require_once('indirect_rates.php');
}
function footer_setup_setting1(){

	require_once('footer_rates.php');
}
?>
