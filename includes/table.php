<?php
// Create a custom admin menu
function custom_admin_menu() {
    add_menu_page(
        'Form Entries',       // Page title
        'Form Entries',       // Menu title
        'manage_options',     // Capability required to access the page
        'form-entries-list',  // Menu slug
        'display_form_entries' // Callback function to display the list
    );
}

add_action('admin_menu', 'custom_admin_menu');

// Callback function to display the list
function display_form_entries() {
    global $wpdb;

    // Define your table name
    $table_name = $wpdb->prefix . 'form_entries';

    // Number of entries to display per page
    $entries_per_page = 50;

    // Get the current page number from the query parameter
    $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;

    // Calculate the offset for the SQL query
    $offset = ($current_page - 1) * $entries_per_page;

    // Determine the sorting order
    $orderby = isset($_GET['orderby']) ? $_GET['orderby'] : 'submission_date';
    $order = isset($_GET['order']) ? $_GET['order'] : 'desc';

    // Output the date filter form
    echo '<div class="date-filter">
        <form method="GET">
            <label for="start_date">Start Date:</label>
            <input type="date" name="start_date" id="start_date" value="' . esc_attr($_GET['start_date']) . '">
            <label for="end_date">End Date:</label>
            <input type="date" name="end_date" id="end_date" value="' . esc_attr($_GET['end_date']) . '">
            <input type="hidden" name="page" value="form-entries-list">
            <input type="submit" value="Filter">
        </form>
    </div>';

    // Get the start and end date from the query parameters
    $start_date = isset($_GET['start_date']) ? sanitize_text_field($_GET['start_date']) : '';
    $end_date = isset($_GET['end_date']) ? sanitize_text_field($_GET['end_date']) : '';

    // Add the date filter to the SQL query
    $date_filter = '';
    if (!empty($start_date)) {
        $date_filter .= $wpdb->prepare(" AND submission_date >= %s", $start_date);
    }
    if (!empty($end_date)) {
        $date_filter .= $wpdb->prepare(" AND submission_date <= %s", $end_date);
    }

    // Fetch entries from the database with pagination, sorting, and date filter
    $entries = $wpdb->get_results(
        $wpdb->prepare("SELECT * FROM $table_name WHERE 1=1 $date_filter ORDER BY $orderby $order LIMIT %d OFFSET %d", $entries_per_page, $offset)
    );

    // Total number of entries (you may need to adjust this)
    $total_entries = $wpdb->get_var("SELECT COUNT(id) FROM $table_name");

    // Include CSS and JavaScript for the popup
    echo '<style>
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            z-index: 9999;
        }
        .popup-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 20px;
            border: 1px solid #333;
            max-width: 80%;
            max-height: 80%;
            overflow-y: auto;
        }
    </style>
    <script>
        function openPopup(id) {
            var popup = document.getElementById("popup-" + id);
            popup.style.display = "block";
        }
        function closePopup(id) {
            var popup = document.getElementById("popup-" + id);
            popup.style.display = "none";
        }
    </script>';

    // Display entries in a table with popup links and sorting options
    echo '<div class="wrap">';
    echo '<h2>Form Entries</h2>';

    echo '<table class="wp-list-table widefat fixed striped">';
    echo '<thead>';
    echo '<tr>';
    echo '<th><a href="?orderby=submission_date&order=' . ($orderby === 'submission_date' && $order === 'asc' ? 'desc' : 'asc') . '">Date</a></th>';
    echo '<th>ID(Click for Details)</th>';
    echo '<th>Full Name</th>';
    echo '<th>Email</th>';
    // Add more columns for your data
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    foreach ($entries as $entry) {
        echo '<tr>';
        echo '<td>' . esc_html($entry->submission_date) . '</td>';
        echo '<td><a href="javascript:void(0);" onclick="openPopup(' . $entry->id . ')">' . esc_html($entry->id) . '</a></td>';
        echo '<td>' . esc_html($entry->first_name . ' ' . $entry->last_name) . '</td>';
        echo '<td>' . esc_html($entry->your_email) . '</td>';
        // Add more columns for your data
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';

    // Pagination
    $total_pages = ceil($total_entries / $entries_per_page);

    if ($total_pages > 1) {
        echo '<div class="tablenav bottom">';
        echo '<div class="tablenav-pages">';
        paginate_links(array(
            'base'    => add_query_arg('paged', '%#%'),
            'format'  => '',
            'prev_text' => '&laquo;',
            'next_text' => '&raquo;',
            'total'   => $total_pages,
            'current' => $current_page,
        ));
        echo '</div>';
        echo '</div>';
    }

    echo '</div>';

    // Create the popup divs outside the table
    foreach ($entries as $entry) {
        echo '<div id="popup-' . $entry->id . '" class="popup">
            <div class="popup-content">
                <h2>Entry Details</h2>';
        echo '<table class="form-table">';
        foreach ($entry as $key => $value) {
            echo '<tr>';
            echo '<th>' . esc_html($key) . '</th>';
            echo '<td>' . esc_html($value) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        echo '<button onclick="closePopup(' . $entry->id . ')">Close</button>';
        echo '</div>
        </div>';
    }
}
?>
