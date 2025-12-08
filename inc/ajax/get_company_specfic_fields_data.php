<?php
/*************************************************************************
 * Update Work Type, Locations for chosen company on Job Posts -> starts
*************************************************************************/

function get_company_specfic_fields_data() {
    $company_id  = intval($_POST['company_id']);
    $post_id     = intval($_POST['post_id']); // current post ID from JS
	$job_date    = $_POST['job_date'];
    $locations   = [];
    $services    = [];
    $operators     = [];
	$customers   = [];
	$helpers   = [];

    if ($company_id) {
        // Get services repeater from Company
        if (have_rows('services', $company_id)) {
            while (have_rows('services', $company_id)) {
                the_row();
                $services[] = get_sub_field('service'); // Adjust subfield name if needed
            }
        }

        // Get locations repeater from Company
        if (have_rows('locations', $company_id)) {
            while (have_rows('locations', $company_id)) {
                the_row();
                $locations[] = get_sub_field('location_name'); // Adjust subfield name if needed
            }
        }

		
		//
		//  Get users of the company
		//  
		$today = current_time('Y-m-d'); 
		// Use job Date as today if provided
		if (!empty($job_date)) {
			// Convert JS format (e.g. 20251029) to Y-m-d
			$job_date_formatted = DateTime::createFromFormat('Ymd', $job_date);
			if ($job_date_formatted) {
				$today = $job_date_formatted->format('Y-m-d');
			}
		}
		
        // Get operators of the selected company
        $users = get_users([
			'role' => 'operator',
            'meta_query' => [
                [
                    'key'     => 'select_what_company_this_customer_belongs_to',
                    'value'   => $company_id,
                    'compare' => 'LIKE',
                ],
            ],
        ]);
        foreach ($users as $user) {

			$user_id = $user->ID;

			// Name
			$full_name = function_exists('get_field') ? get_field('full_name', "user_{$user_id}") : '';
			$name      = $full_name ?: $user->display_name;

			// Get work hours (off work) entries
			$entries = get_user_meta($user_id, 'offWork_entries', true);
			$status  = 'Available';

			if (!empty($entries) && is_array($entries)) {

				foreach ($entries as $entry) {
					$start = $entry['start'] ?? '';
					$end   = $entry['end'] ?? '';

					if ($start && $end && $today >= $start && $today <= $end) {
						$status = 'Off Work';
						break; // no need to check more
					}
				}
			}

			// Build response array
			$operators[] = [
				'id'           => $user_id,
				'text'         => $name,
				'truck_number' => function_exists('get_field') ? get_field('truck_number', "user_{$user_id}") : '',
				'status'       => $status,
			];
		}
		
		
		// Get customers of the selected company
        $users = get_users([
			'role' => 'customer',
            'meta_query' => [
                [
                    'key'     => 'select_what_company_this_customer_belongs_to',
                    'value'   => $company_id,
                    'compare' => 'LIKE',
                ],
            ],
        ]);
        foreach ($users as $user) {
			$full_name = get_field('full_name', 'user_' . $user->ID);
			$name_to_show = !empty($full_name) ? $full_name : $user->display_name;
			
			$start = get_user_meta($user->ID, 'offWork_start_date', true);
            $end   = get_user_meta($user->ID, 'offWork_end_date', true);
			$status = ($start && $end && $today >= $start && $today <= $end) ? 'Off Work' : 'Available';
			
            $customers[] = [
                'id'   => $user->ID,
                'text' => $name_to_show,
				'company' => get_field( 'company' , 'user_'.$user->ID),
				'status'       => $status,
            ];
        }
		
		
		// Get helpers of the selected company
        $users = get_users([
			'role' => 'helper',
            'meta_query' => [
                [
                    'key'     => 'select_what_company_this_customer_belongs_to',
                    'value'   => $company_id,
                    'compare' => 'LIKE',
                ],
            ],
        ]);
        foreach ($users as $user) {
			$full_name = get_field('full_name', 'user_' . $user->ID);
			$name_to_show = !empty($full_name) ? $full_name : $user->display_name;
			
			$start = get_user_meta($user->ID, 'offWork_start_date', true);
            $end   = get_user_meta($user->ID, 'offWork_end_date', true);
			$status = ($start && $end && $today >= $start && $today <= $end) ? 'Off Work' : 'Available';
			
            $helpers[] = [
                'id'   => $user->ID,
                'text' => $name_to_show,
				'company' => get_field( 'company' , 'user_'.$user->ID),
				'status'       => $status,
            ];
        }
    }

    // Get saved values for current post
    $saved_location = $post_id ? get_field('location', $post_id) : '';
    $saved_work_type = $post_id ? get_field('work_type', $post_id) : '';
    $saved_operator = $post_id ? get_field('operator', $post_id) : '';
	$saved_trucknumber = $post_id ? get_field('trucknumber', $post_id) : '';
	$saved_customer = $post_id ? get_field('customer', $post_id) : '';
	$saved_helper = $post_id ? get_field('helper', $post_id) : '';

    // Send back structured JSON data
    wp_send_json_success([
        'locations' => [
            'options' => $locations,
            'saved'   => $saved_location,
        ],
        'services' => [
            'options' => $services,
            'saved'   => $saved_work_type,
        ],
        'operators' => [
            'options' => $operators,
            'saved'   => $saved_operator,
			'saved_trucknumber' => $saved_trucknumber
        ],
        'customers' => [
            'options' => $customers,
            'saved'   => $saved_customer,
        ],
        'helpers' => [
            'options' => $helpers,
            'saved'   => $saved_helper,
        ],
    ]);
}
add_action('wp_ajax_get_company_specfic_fields_data', 'get_company_specfic_fields_data');




/****************************************************************
 * Update Work Type for chosen company on Job Posts -> ends
****************************************************************/