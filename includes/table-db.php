<?php
function create_custom_table() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'form_entries';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        first_name varchar(255) NOT NULL,
        last_name varchar(255) NOT NULL,
        your_email varchar(255) NOT NULL,
        your_phone varchar(20) NOT NULL,
        auto_year varchar(10),
        auto_make varchar(255),
        auto_model varchar(255),
        purchase_price varchar(255),
        down_payment varchar(255),
        loan_amount varchar(255),
        your_comments text,
        referral text,
        submission_date datetime NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
add_action('after_setup_theme', 'create_custom_table');
?>