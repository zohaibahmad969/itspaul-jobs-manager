<?php


/****************************************************************
 * Job Order PDF -> starts
****************************************************************/

function generate_job_pdf($job_id) {
    if ( ! $job_id ) {
        return false;
    }

    // Ensure TCPDF is available
    if ( ! class_exists( 'TCPDF' ) || ! class_exists( 'MYPDF' ) ) {
        error_log('generate_job_pdf(): TCPDF or MYPDF class not found.');
        return false;
    }

    try {
        // Job data
		$job_title         = get_the_title($job_id);
		$job_date          = DateTime::createFromFormat('d/m/Y', get_field('job_date', $job_id))?->format('m/d/Y') ?? '';
		$customer_id       = get_field('customer', $job_id);
		$customer          = get_userdata($customer_id);
		$customer_name     = get_field( 'full_name' , 'user_'.$customer_id);
		$customer_company  = get_field('company', 'user_'.$customer->ID);
		$company_id        = get_field('company', $job_id);
		$company_location  = get_field('location', $job_id);
		if ($company_id) {
			$company_logo = wp_get_attachment_image_url(get_post_thumbnail_id($company_id), 'full');
		}
		
		$operator_ids = get_field('operator', $job_id);
		$operator_ids = is_array($operator_ids) ? $operator_ids : array_filter([$operator_ids]);

		$operator_names = [];
		foreach ($operator_ids as $wid) {
			$operator = get_user_by('id', $wid);
			if ($operator) {
				$operator_names[] = get_field('full_name', 'user_'.$wid);
			}
		}
		
		$helper_ids = get_field('helper', $job_id);
		$helper_ids = is_array($helper_ids) ? $helper_ids : array_filter([$helper_ids]);

		$helper_names = [];
		foreach ($helper_ids as $hid) {
			$helper = get_user_by('id', $hid);
			if ($helper) {
				$helper_names[] = get_field('full_name', 'user_'.$hid);
			}
		}
		
		// Getting chose company location data
		$company_location_data = [];
		if (have_rows('locations', $company_id)) {
			while (have_rows('locations', $company_id)) {
				the_row();
				$location_name = get_sub_field('location_name');

				if ($location_name === $company_location) {
					$company_location_data = [
						'name'        => $location_name,
						'address'     => get_sub_field('address'),
						'city'        => get_sub_field('city'),
						'state'       => get_sub_field('state'),
						'postal_code' => get_sub_field('postal_code'),
						'email'       => get_sub_field('email'),
						'phone'       => get_sub_field('phone'),
					];
					break;
				}
			}
		}

		
		
		$location     = get_field('job_location', $job_id);
		$technicians  = get_field('technicians', $job_id); // repeater or array of names
		$work_desc    = get_field('work_description', $job_id); // repeater
		
		
		// Getting Job Site Information -> City, Province
		$city_id = get_field('job_site_information_city', $job_id);
		$job_site_information_city = '';
		if ($city_id) {
			$term = get_term($city_id);
			if (!is_wp_error($term) && $term) {
				$job_site_information_city = $term->name;
			}
		}
		
		$city_id = get_field('job_site_information_province', $job_id);
		$job_site_information_province = '';
		if ($city_id) {
			$term = get_term($city_id);
			if (!is_wp_error($term) && $term) {
				$job_site_information_province = $term->name;
			}
		}
		
		$pdf = new MYPDF();
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor(get_bloginfo('name'));
		$pdf->SetTitle("Job Order - {$job_id}");
		$pdf->SetMargins(15, 15, 15);
		$pdf->SetAutoPageBreak(true, 25);
		$pdf->AddPage();

		// Header section
		$html = '
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="padding-bottom:5px;">
					<strong>'.get_the_title( $company_id ).'</strong><br>
					'.$company_location_data['address'].'<br>
					'.$company_location_data['city'].'
					'.$company_location_data['state'].'
					'.$company_location_data['postal_code'].'
					'.$company_location_data['phone'].'
				</td>
				<td style="text-align:center;padding-bottom:5px;">
					<span style="font-size: 20px;"><strong>JOB TICKET</strong></span><br>
					<span style="font-size: 20px;">'.$job_id.'</span>
				</td>
				<td width="30%" align="right" style="padding-bottom:5px;">
					<img src="' . $company_logo . '" height="60">
				</td>
			</tr>
		</table>
		<hr>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="padding-top:5px;">
					<table width="100%" cellspacing="0" cellpadding="0" border="0">
						<tr>
							<td><strong>Date Of Work:</strong> '.$job_date.'</td>
							<td><strong>PO:</strong> '.get_field( 'po_number', $job_id ).'</td>
						</tr>
						<tr>
							<td><strong>Customer:</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.get_field( 'full_name', 'user_'.$customer_id ).'</td>
							<td><strong>Job Number:</strong> '.get_field( 'job_number', $job_id ).'</td>
						</tr>
						<tr>
							<td>
								<strong>Job Location:</strong> '.get_field( 'job_site_information_location', $job_id ).'<br>
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
								'.$job_site_information_city.', 
								'.$job_site_information_province.'
							</td>
							<td>
							<strong>Technician:</strong> ' . implode(', ', $operator_names) . '
							<br>
							<strong>Helper:</strong> ' . implode(', ', $helper_names) . '
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td><strong>Work Description</strong></td>
			</tr>
		</table>
		<hr>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td>'.get_field( 'work_type', $job_id ).'<br>'.get_field( 'work_description_by_worker', $job_id ).'<br></td>
			</tr>
		</table>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="font-size:10px;"><strong>Operator</strong></td>
				<td style="font-size:10px;"><strong>Started</strong></td>
				<td style="font-size:10px;"><strong>Arrived</strong></td>
				<td style="font-size:10px;"><strong>Departed</strong></td>
				<td style="font-size:10px;"><strong>Finished</strong></td>
				<td style="font-size:10px;border-top:1px solid black;border-left:1px solid black;"><strong>Travel</strong></td>
				<td style="font-size:10px;border-top:1px solid black;border-left:1px solid black;border-right:1px solid black;"><strong>On Site</strong></td>
			</tr>
		</table>
		<hr>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td style="font-size:10px;">' . implode(', ', $operator_names) . '</td>
				<td style="font-size:10px;">'.get_field( 'shop_time', $job_id ).'</td>
				<td style="font-size:10px;">'.get_field( 'arrive_time', $job_id ).'</td>
				<td style="font-size:10px;">'.get_field( 'depart_time', $job_id ).'</td>
				<td style="font-size:10px;">'.get_field( 'finish_time', $job_id ).'</td>
				<td style="font-size:10px;border-bottom:1px solid black;border-left:1px solid black;"></td>
				<td style="font-size:10px;border-bottom:1px solid black;border-left:1px solid black;border-right:1px solid black;"></td>
			</tr>
		</table>
		<br>
		<hr>
		<table>
			<tr>
				<td>
					<br><br>
					<strong>Acknowledgement</strong>
					<br>
					<span style="font-size: 11px;">I agree that the work has been done satisfactory and is complete.
					<br><br>
					By signing this document the individual agrees that he/she represents the owner and/or contractor. <br>
					Payment Terms: Payment is due 30 days from the date of the invoice. All prices are subject to HST.<br><br>
					Note: We reserve the right to charge 2% monthly on all overdue invoices.</span>
				</td>
			</tr>
		</table>
		<br><br>
		<table width="100%">
			<tr>
				<td><strong>Accepted By:</strong></td>
				<td style="border-bottom: 1px solid black;"><strong>Electronic Copy Emailed.</strong></td>
			</tr>
			<tr>
				<td></td>
				<td style="border-top: 1px solid black;"></td>
			</tr>
			<tr>
				<td><img src="'.get_field('customer_acknowledgement_signature_image', $job_id).'" width="100px" /></td>
				<td></td>
			</tr>
			<tr>
				<td style="border-top: 1px solid black;">'.get_field('customer_acknowledgement_signed_by', $job_id).'</td>
				<td></td>
			</tr>
		</table>
		';

		$pdf->writeHTML($html, true, false, true, false, '');

        // Save in uploads
        $upload_dir = wp_upload_dir();
        if ( empty($upload_dir['path']) || ! is_writable($upload_dir['path']) ) {
            error_log('generate_job_pdf(): Upload directory not writable.');
            return false;
        }

        $filename = 'job_order_' . $job_id . '__' . wp_generate_password(5, false, false) . '.pdf';

        $file_path = $upload_dir['path'] . '/' . $filename;

        $pdf->Output($file_path, 'F');

        // Add to Media Library
        $attachment = array(
            'post_mime_type' => 'application/pdf',
            'post_title'     => sanitize_file_name($filename),
            'post_content'   => '',
            'post_status'    => 'inherit'
        );
        $attach_id  = wp_insert_attachment($attachment, $file_path);

        require_once ABSPATH . 'wp-admin/includes/image.php';
        $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
        wp_update_attachment_metadata($attach_id, $attach_data);

        return array(
            'id'   => $attach_id,
            'url'  => wp_get_attachment_url($attach_id), // Public link
            'path' => get_attached_file($attach_id),     // Absolute path for wp_mail
        );

    } catch ( Exception $e ) {
        error_log('generate_job_pdf() error: ' . $e->getMessage());
        return false;
    }
}




/****************************************************************
 * Job Order PDF -> ends
****************************************************************/