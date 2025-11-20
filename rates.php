<?php
/* 
Plugin Name: Rates
Description: APR and payment factors for direct and indirect rates 
Version: 1.0 
Author: Sanj
*/
if ( !defined( 'ABSPATH' ) ) exit;
require_once plugin_dir_path(__FILE__) . 'includes/functions.php';
require_once plugin_dir_path(__FILE__) . 'includes/table.php';
require_once plugin_dir_path(__FILE__) . 'includes/table-db.php';
register_activation_hook( __FILE__, "activate_myplugin" );

 function activate_myplugin() {
  session_start();
   global $wpdb;
  
  // wp_insert_post(array(
  //       'post_title'=>'result', 
  //       'post_type'=>'page', 
  //       'post_content'=>'[validation-form]',
  //       'post_status' => 'publish',
  //       'post_slug'=>'result'
  //     ));
  //    wp_insert_post(array(
  //       'post_title'=>'Payment Card', 
  //       'post_type'=>'page', 
  //      'post_content'=>'[payment-card-form]',
  //       'post_status' => 'publish',
  //       'post_slug'=>'payment-card'
  //     ));
  //    wp_insert_post(array(
  //       'post_title'=>'Payment Card Process', 
  //       'post_type'=>'page', 
  //       'post_content'=>'[payment-card]',
  //       'post_status' => 'publish',
  //       'post_slug'=>'payment-card-process'
  //     ));
    
      require_once( ABSPATH .'wp-admin/includes/upgrade.php' );
     $table_name = $wpdb->prefix . "direct_rates"; 
      $charset_collate = $wpdb->get_charset_collate();
     $sql = "CREATE TABLE IF NOT EXISTS $table_name (
      id mediumint(9) NOT NULL AUTO_INCREMENT,
      loan_term varchar(255) NOT NULL,
      rate varchar(255) NOT NULL,
      purchase_price varchar(255) NOT NULL,
      payment_factor varchar(255) NOT NULL,
      PRIMARY KEY  (id)
    ) $charset_collate";

    dbDelta( $sql );
    $loan_term = array('180', '180', '144','120','96','84');
    $rate = array('8.25', '8.25', '8.25','8.25','8.50','9.75');
    $purchase_price = array('300000', '200000-29999999', '100000-19999999','50000-9999999','25000-4999999','10000-2499999');
    $payment_factor = array("0.00970", "0.00970", "0.01096","0.01226","0.01439","0.01647");
      for($i=0;$i<count($loan_term);$i++) {
        $sql = $wpdb->prepare("INSERT INTO $table_name (`loan_term`, `rate`, `purchase_price`, `payment_factor`) VALUES ('$loan_term[$i]','$rate[$i]','$purchase_price[$i]','$payment_factor[$i]')");
        $wpdb->query($sql); }
     // Indirect
    $indirect_rates = $wpdb->prefix . "indirect_rates"; 
    $charset_collate = $wpdb->get_charset_collate();
    $sql_indir = "CREATE TABLE IF NOT EXISTS $indirect_rates (
      id mediumint(9) NOT NULL AUTO_INCREMENT,
      loan_term varchar(255) NOT NULL,
      rate varchar(255) NOT NULL,
      purchase_price varchar(255) NOT NULL,
      payment_factor varchar(255) NOT NULL,
      PRIMARY KEY  (id)
    ) $charset_collate";
    dbDelta( $sql_indir );
    $loan_term_indir = array('180', '180', '144','120','96','84');
    $rate_indir = array('7.99', '8.25', '8.25','7.99','8.25','9.50');
    $purchase_price_indir = array('300000', '200000-29999999', '100000-19999999','50000-9999999','25000-4999999','10000-2499999');
    $payment_factor_indir = array('0.00955', '0.00970', '0.01096','0.01213','0.01426','0.01634');
    for($j=0;$j<count($loan_term_indir);$j++)
    {
      $sql_indirect = $wpdb->prepare("INSERT INTO $indirect_rates (`loan_term`, `rate`, `purchase_price`, `payment_factor`) VALUES ('$loan_term_indir[$j]','$rate_indir[$j]','$purchase_price_indir[$j]','$payment_factor_indir[$j]')");
      $wpdb->query($sql_indirect);

     }
 }
 register_deactivation_hook( __FILE__, "deactivate_myplugin" );

function deactivate_myplugin() {
  global $wpdb;
     $table_name = $wpdb->prefix . 'direct_rates';
     $sql = "DROP TABLE IF EXISTS $table_name";
     $wpdb->query($sql);
      // $wpdb->query("DELETE FROM ".$wpdb->prefix."posts WHERE post_title='result' or post_title ='Payment Card' or post_title='Payment Card Process'");
     $indirect_rates = $wpdb->prefix . 'indirect_rates';
     $indir_del = "DROP TABLE IF EXISTS $indirect_rates";
     $wpdb->query($indir_del);
      delete_option("my_plugin_db_version");
}

//add_action( 'init', 'run_code_one_time' );
function validation_form(){
    include_once plugin_dir_path(__FILE__) .'includes/validation.php';
 }
add_shortcode('validation-form','validation_form');

function payment_calculator(){
    include_once plugin_dir_path(__FILE__) .'includes/payment_calculator.php';
 }
add_shortcode('payment-calculator','payment_calculator');

function forntend_form(){
    require_once plugin_dir_path(__FILE__) . 'includes/frontend.php';
 }
add_shortcode('payment-form','forntend_form');

add_action('init', 'register_style');
function register_style() {

    wp_register_style( 'style', plugins_url('assets/css/style.css?vnbjv', __FILE__));
   //wp_register_script( 'jquey-scripts', 'https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js');
    wp_register_script( 'scripts', plugins_url('assets/js/script.js', __FILE__),time());
  // wp_localize_script( 'ajax-script', 'ajax_object',array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
}

// use the registered scripts and style above
add_action('wp_enqueue_scripts', 'enqueue_style');
function enqueue_style(){
   wp_enqueue_style( 'style' );
   wp_enqueue_script('scripts');
}

function my_enqueue_custom($hook) {
    wp_enqueue_style('my_custom_style', plugin_dir_url(__FILE__) . '/assets/css/style.css');
    wp_enqueue_script('my_custom_script', plugin_dir_url(__FILE__) . '/assets/js/script.js?"'.time().'"');
    wp_localize_script( 'my_custom_script', 'ajax_object',array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
}
add_action('admin_enqueue_scripts', 'my_enqueue_custom');


add_action( 'wp_ajax_update_direct_rates', 'update_direct_rates' );
add_action( 'wp_ajax_nopriv_update_direct_rates', 'update_direct_rates' );
function update_direct_rates() {
  global $wpdb; 
  $id= $_POST['id'];
  $table= $_POST['table'];
  $rates= $_POST['rate'];
  $payment= $_POST['payment'];
  $purchase_price= $_POST['purchase_price'];
  $result= $wpdb->query($wpdb->prepare("UPDATE $table SET `rate`='$rates',`payment_factor`='$payment' WHERE `id`=$id" ));

  // Send updated rates to API app
  $cf_account_id = "33b0dfc3bd629e269e985adbf707d9ff";
  $cf_namespace_id = "e9690d06321f4fce9726bd42d223d387";
  $cf_token = "IIDPN4DwX9SJxLMnW9UEUky-4QVJCWjzcVkxwOcP";

  $rate_type = str_replace( array($wpdb->prefix, "_rates"), "", $table);
  $purchase_price = explode("-", $purchase_price)[0];
  $cf_key = $rate_type . '_' . $purchase_price;

  $res = wp_remote_request( "https://api.cloudflare.com/client/v4/accounts/$cf_account_id/storage/kv/namespaces/$cf_namespace_id/values/$cf_key", array(
    'method' => 'PUT',
    'body' => $rates,
    'headers' => array(
      'Authorization' => "Bearer $cf_token"
    )
  ));

  echo "Rates updated" . json_encode($res);

  if($result){
    return true;
  }
  wp_die();

}

add_action( 'wp_ajax_update_footer_rates', 'update_footer_rates' );
add_action( 'wp_ajax_nopriv_update_footer_rates', 'update_footer_rates' );
function update_footer_rates(){
   global $wpdb; 

  $table=$wpdb->prefix."footer";
 
  $tructae= $wpdb->query('TRUNCATE TABLE `wp_footer` ');
  $text= $_POST['text'];
  $id= 1;
  $date=date("y-m-d h:i:sa");
	  $result= $wpdb->insert($table, array(
	    'text' => $text,
	    'date' => $date,
	  ));
	  if($result){
	    return true;
	  }
    wp_die();

}
function payment_card(){
    include_once plugin_dir_path(__FILE__) .'includes/payment_card.php';
}
add_shortcode('payment-card','payment_card'); 


function payment_form(){
    require_once plugin_dir_path(__FILE__) . 'includes/payment_card_form.php';
 }
add_shortcode('payment-card-form','payment_form');

?>
