<?php

/*************************************************************************
 * Update Formans based on chosen customer on Job Posts -> starts
*************************************************************************/

function get_customer_specfic_data() {
    $customer_id  = intval($_POST['customer_id']);
    $post_id      = intval($_POST['post_id']); // current post ID from JS
    $formans   = [];

    if ($customer_id) {
        // Get formans repeater from Company
        if (have_rows('formans', 'user_'.$customer_id)) {
            while (have_rows('formans', 'user_'.$customer_id)) {
                the_row();

                $name  = get_sub_field('name');
                $phone = get_sub_field('phone');

                // Build formatted string safely
                $formans[] = trim($name . ($phone ? " ({$phone})" : ''));
            }
        }
    }

    // Get saved values for current post
    $saved_formans = $post_id ? get_field('job_site_information_forman', $post_id) : '';

    // Send back structured JSON data
    wp_send_json_success([
        'formans' => [
            'options' => $formans,
            'saved'   => $saved_formans,
        ],
    ]);
}
add_action('wp_ajax_get_customer_specfic_data', 'get_customer_specfic_data');




/****************************************************************
 * Update Formans based on chosen customer on Job Posts -> ends
****************************************************************/