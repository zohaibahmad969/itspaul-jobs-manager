<?php

/****************************************************************
 * Quote PDF Ajax Function -> starts
****************************************************************/


function generate_quote_pdf($post_id) {
    if ( ! $post_id ) {
        return false;
    }

    // Ensure TCPDF is available
    if ( ! class_exists( 'TCPDF' ) || ! class_exists( 'MYPDF' ) ) {
        error_log('generate_post_pdf(): TCPDF or MYPDF class not found.');
        return false;
    }

    try {
        // Job data
		$job_title         = get_the_title($post_id);
		$sales_agent_id    = get_field('sales_agent', $post_id);
		$customer_id       = get_field('customer', $post_id);
		$customer          = get_userdata($customer_id);
		$customer_name     = get_field( 'full_name' , 'user_'.$customer_id);
		$customer_company  = get_field('company', 'user_'.$customer->ID);
		$company_id        = get_field('company', $post_id);
		$company_location  = get_field('location', $post_id);
		if ($company_id) {
			$company_logo = wp_get_attachment_image_url(get_post_thumbnail_id($company_id), 'full');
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

		
		
		$location     = get_field('job_location', $post_id);
		$work_desc    = get_field('work_description', $post_id); // repeater
		
		
		// Getting Job Site Information -> City, Province
		$city_id = get_field('job_site_information_city', $post_id);
		$job_site_information_city = '';
		if ($city_id) {
			$term = get_term($city_id);
			if (!is_wp_error($term) && $term) {
				$job_site_information_city = $term->name;
			}
		}
		
		$city_id = get_field('job_site_information_province', $post_id);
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
		$pdf->SetTitle("Quote - {$post_id}");
		$pdf->SetMargins(10, 5, 10);
		$pdf->SetAutoPageBreak(true, 25);
		$pdf->AddPage();

		// Header section
		$html = '
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td></td>
				<td style="vertical-align: middle;text-align:center;"><img src="' . $company_logo . '" height="75"></td>
				<td style="font-size:10px;text-align:right;"><br><br><br><b>Quote#: &nbsp;&nbsp;&nbsp;&nbsp; '.date('y') . '-' .$post_id.'</b></td>
			</tr>
		</table>
		<br><br>
		<table width="100%" cellspacing="0" cellpadding="5" border="0">
			<tr>
				<td>
					<table cellspacing="0" cellpadding="3" style="width:100%;border:1px solid black;">
						<tr>
							<td style="background-color: black;color: white;text-align:center;padding:3px;font-size:10.5px;"><b>CUSTOMER INFORMATION</b></td>
						</tr>
						<tr>
							<td style="padding:5px 15px;font-size:10.5px;">
								<table cellspacing="0" cellpadding="7" width="100%">
									<tr>
										<td style="padding:5px 15px;font-size:10.5px;">
											'.get_the_title( $company_id ).'<br>
											'.$company_location_data['address'].'<br>
											'.$company_location_data['city'].'
											'.$company_location_data['state'].'
											'.$company_location_data['postal_code'].'<br><br>
											'.$company_location_data['phone'].'<br>
											<b>Ordered By:</b><br>
											<b>Salesman:</b>&nbsp;&nbsp;&nbsp;&nbsp; '.get_field('full_name', 'user_'.$sales_agent_id).'
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
				<td style="text-align:right;">
					<table cellspacing="0" cellpadding="3" align="right" style="width:95%;border:1px solid black;margin-left:auto;">
						<tr>
							<td style="background-color: black;color: white;text-align:center;padding:3px;font-size:10.5px;"><b>JOB SITE INFORMATION</b></td>
						</tr>
						<tr>
							<td style="padding:5px 15px;font-size:10.5px;">
								<table cellspacing="0" cellpadding="7" width="100%">
									<tr>
										<td style="padding:5px 15px;font-size:10.5px;text-align:left;">
											'.get_field( 'job_site_information_location', $post_id ).'<br>
											'.$job_site_information_city.', 
											'.$job_site_information_province.'
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		<br>
		<table cellspacing="0" cellpadding="5">
			<tr>
				<td>
					<table cellspacing="0" cellpadding="3" style="width:100%;border:1px solid black;">
						<tr>
							<td style="background-color: black;color: white;padding:3px;font-size:8px;width:10%;"><b>Quantity</b></td>
							<td style="background-color: black;color: white;padding:3px;font-size:8px;width:66%;"><b>Description</b></td>
							<td style="background-color: black;color: white;text-align:right;padding:3px;font-size:8px;width:12%;"><b>Unit</b></td>
							<td style="background-color: black;color: white;text-align:right;padding:3px;font-size:8px;width:12%;"><b>Price</b></td>
						</tr>';
					$scope_of_work = 'scope_of_work'; // ACF repeater field name
					$total_price = 0;

					if (have_rows($scope_of_work, $post_id)) {
						while (have_rows($scope_of_work, $post_id)) {
							the_row();

							$qty = floatval(get_sub_field('qty'));
							$description = get_sub_field('description');
							$unit = floatval(get_sub_field('unit')) ?? 0;

							$price = $unit ? $qty * $unit : 0;
							$total_price += $price;

							$html .= '<tr>
										<td style="font-size:10px;">' . esc_html(number_format($qty, 2)) . '</td>
										<td style="font-size:10px;">' . nl2br(esc_html($description)) . '</td>
										<td style="font-size:10px;text-align:right;">' . ($unit ? esc_html(number_format($unit, 2)) : '') . '</td>
										<td style="font-size:10px;text-align:right;">' . ($price ? esc_html(number_format($price, 2)) : '') . '</td>
									  </tr>';
						}
					}

		
					if(get_field('total_price', $post_id)){
						$total_price = get_field('total_price', $post_id);
					}


					$html .= '<tr>
								<td></td>	
								<td></td>	
								<td style="font-size:10.5px;text-align:right;"><br><br><br><b>TOTAL:</b></td>
								<td style="font-size:10.5px;text-align:right;"><br><br><br>$'.esc_html(number_format($total_price, 2)).'</td>
							 </tr>
							 <tr>
							 	<td colspan="4" style="font-size:9.5px;"><br>'.nl2br(esc_html(get_field('exclusion', $post_id))).'</td>
							 </tr>
					</table>
				</td>
			</tr>
		</table>
		<table width="100%" cellspacing="15" cellpadding="3">
			<tr>
				<td style="font-size:10.5px;"><strong>Accepted By:</strong></td>
				<td style="font-size:10.5px;"><strong>Date:</strong></td>
			</tr>
			<tr>
				<td><img src="'.get_field('customer_acknowledgement_signature_image', $post_id).'" width="100px" /></td>
				<td></td>
			</tr>
			<tr>
				<td style="border-top: 1px solid black;font-size:10.5px;">'.$customer_name.'</td>
				<td style="border-top: 1px solid black;font-size:10.5px;"></td>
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

        $filename = 'quote_' . $post_id . '__' . wp_generate_password(5, false, false) . '.pdf';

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
 * Quote PDF -> ends
****************************************************************/