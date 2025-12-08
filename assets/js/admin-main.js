jQuery(document).ready(function ($) {
	
	// Get query param from current URL
	function getQueryParam(param) {
		let urlParams = new URLSearchParams(window.location.search);
		return urlParams.get(param);
	}
	
	
	
	$('#toplevel_page_user-new-role-customer > a').attr('title', 'Add a new customer');
  	$('#toplevel_page_user-new > a').attr('title', 'Add a new employee');
  	$('#toplevel_page_post-new-post_type-job > a').attr('title', 'Add a new job');
	$('#toplevel_page_off-work > a').attr('title', 'Off Work');
	$('#toplevel_page_work-hours > a').attr('title', 'Work Hours');
	
	$(".wp-list-table.posts tr").addClass('is-expanded');
	
	
	
	
	
	
	
	 
	/******************************************************** 
	 * Job Post Type 
	********************************************************/
	
	
	// Handle all readonly wrappers
    $('.acf-force-readonly').css({
            'pointer-events':'none',
            'background':'#f9f9f9'
        });
	
	
	
	// Scrollable table for Job Listing
	if ($('body').hasClass('post-type-job') && $('body').hasClass('edit-php')) {
		if (!$('.wp-list-table-container').length) {
			$('.wp-list-table').wrap('<div class="wp-list-table-container"></div>');
		}
	}
	
	$(document).on("change", 'body.post-type-job.post-php .acf-field[data-name="job_status"] input[type="radio"]', function () {
       // manually click the Update button
       if($(this).val() !== 'Complete'){
		   $("#publish").trigger("click");
	   }else{
		   $('.acf-field[data-name="signed_by"] input').attr("required","required");
	   }
		console.log("Post auto-saved using fallback method.");
    });
	
	
	
	$("#post-query-submit").val("Apply");
	
	
	if (typeof acf !== 'undefined') {

            acf.add_filter('time_picker_args', function(args, field) {
                args.timeFormat = 'h:mm tt';
                args.altTimeFormat = 'HH:mm';
                args.stepMinute = 15;
                return args;
            });

        }
	
	
	// Update Finish time as Depart time
	$(document).on("change", ".acf-field[data-name='depart_time'] input", function () {
		const depart = $(this).val();
		const finishInput = $(".acf-field[data-name='finish_time'] input");

// 		if (finishInput.val().trim() === "") {
			finishInput.val(depart);
// 		}
	});

	
	
	/**********************************************************************************
	 * Job Status Handling on Job Listing Page -> starts
	**********************************************************************************/
	// When clicking on badge → show dropdown
    $(document).on('click', '.job-status-badge', function () {
        const wrapper = $(this).closest('.job-status-wrapper');
        wrapper.find('.job-status-badge').hide();
        wrapper.find('.job-status-select').show().focus();
    });

    // When user selects new status → send AJAX request
    $(document).on('change', '.job-status-select', function () {
        const wrapper = $(this).closest('.job-status-wrapper');
        const postId = wrapper.data('post-id');
        const newStatus = $(this).val();
        const badge = wrapper.find('.job-status-badge');
        const select = $(this);

        if (!newStatus) return;

        // Show loading spinner
        select.prop('disabled', true);
        const spinner = $('<span class="job-status-loading dashicons dashicons-update spin" style="margin-left:6px;vertical-align:middle;"></span>');
        wrapper.append(spinner);

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: {
                action: 'update_post_status',
                post_id: postId,
                status: newStatus,
            },
            success: function (response) {
                spinner.remove();
                select.prop('disabled', false).hide();

                if (response.success) {
                    // Update badge color + initials
                    badge.text(response.data.initials)
                         .css({'background-color': response.data.color.bgcolor, 'color': response.data.color.textcolor})
                         .fadeIn(200);
                } else {
                    alert('⚠️ Failed to update status');
                    badge.show();
                }
            },
            error: function () {
                spinner.remove();
                select.prop('disabled', false).hide();
                badge.show();
                alert('❌ Error updating status');
            }
        });
    });

    // Hide dropdown if clicked outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.job-status-wrapper').length) {
            $('.job-status-select').hide();
            $('.job-status-badge').show();
        }
    }); 
	
	/**********************************************************************************
	 * Job Status Handling on Job Listing Page -> ends
	**********************************************************************************/
	
	
	
	
	
	
	
	/**********************************************************************************
	 * Handle Download Job Order button click -> starts
	**********************************************************************************/
	 
    $(document).on('click', '.post-pdf-download', function(e) {
        e.preventDefault();
		
		let crnt = $(this);
		let buttonText = crnt.text();

        var postId = getQueryParam("post");
		
		if(!postId){
			postId = crnt.attr('post-id');
		}

        $.ajax({
            url: ajaxurl,
            type: "POST",
            data: {
                action: "generate_post_pdf",
                post_id: postId
            },
            beforeSend: function() {
                $('.post-pdf-download').text('Generating...');
            },
            success: function(response) {
                $('.post-pdf-download').text(buttonText);

                if(response.success){
                    // Force file download
                    window.open(response.data.url, '_blank');
                } else {
                    console.log("Error: " + response);
                }
            },
            error: function() {
                $('.post-pdf-download').text(buttonText);
                alert("AJAX request failed.");
            }
        });
    });
	
	/**********************************************************************************
	 * Handle Download Job Order button click -> ends
	**********************************************************************************/
	
	
	
	
	
	
	
	/**********************************************************************************
	 * On change of company post object -> update company specific data -> starts
	**********************************************************************************/
	
    function loadCompanySpecificFieldsData(company_id, job_date, refresh_all_fields = true, refresh_field) {
		let $location = $('.acf-field-select[data-name="location"] select');
		let $workType = $('.acf-field-select[data-name="work_type"] select');
		let $operator = $('.acf-field-select[data-name="operator"] select'); // 👈 operator field
		let $customer = $('.acf-field-select[data-name="customer"] select');
		let $helper = $('.acf-field-select[data-name="helper"] select');

		
		// Appending Loading option to fields
		const loadingOption = '<option value="">Loading...</option>';
		const fields = {
			location: $location,
			work_type: $workType,
			operator: $operator,
			customer: $customer,
			helper: $helper
		};
		if (refresh_all_fields === true) {
			// Clear and show loading in all dropdowns
			Object.values(fields).forEach(($field) => {
				$field.empty().append(loadingOption);
			});
		} else if (fields[refresh_field]) {
			// Only update the specific field if it exists
			fields[refresh_field].empty().append(loadingOption);
		}


		if (!company_id) {
			$location.empty().append('<option value="">No options</option>');
			$workType.empty().append('<option value="">No options</option>');
			$operator.empty().append('<option value="">No options</option>');
			$customer.empty().append('<option value="">No options</option>');
			$helper.empty().append('<option value="">No options</option>');
			return;
		}

		$.ajax({
			url: ajaxurl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'get_company_specfic_fields_data',
				company_id: company_id,
				post_id: acf.get('post_id'),
				job_date: job_date,
			},
			beforeSend: function() {
                const $loader = $('<div class="loader-wrapper full-screen-loader" style="min-height: 300px;"><span class="loader job-status-loading dashicons dashicons-update spin"></span></div>');
   	 			$('body.post-type-job.post-php').append($loader);
            },
			success: function (response) {
				
				$(".full-screen-loader").remove();
				
				if (refresh_all_fields === true) {
					// Clear and show loading in all dropdowns
					Object.values(fields).forEach(($field) => {
						$field.empty();
					});
				} else if (fields[refresh_field]) {
					// Only update the specific field if it exists
					fields[refresh_field].empty();
				}

				if (response.success) {
					
					// Locations
					if(refresh_all_fields === true || refresh_field === "location"){
						if (response.data.locations?.options?.length > 0) {
							$location.append('<option value="">Select location</option>');
							$.each(response.data.locations.options, function (i, item) {
								let selected = (item == response.data.locations.saved) ? ' selected="selected"' : '';
								$location.append('<option value="' + item + '"' + selected + '>' + item + '</option>');
							});
						} else {
							$location.append('<option value="">No locations found</option>');
						}
				   }

					// Services
					if(refresh_all_fields === true || refresh_field === "work_type"){
						if (response.data.services?.options?.length > 0) {
							$workType.append('<option value="">Select Worktype</option>');
							$.each(response.data.services.options, function (i, item) {
								let selected = (item == response.data.services.saved) ? ' selected="selected"' : '';
								$workType.append('<option value="' + item + '"' + selected + '>' + item + '</option>');
							});
						} else {
							$workType.append('<option value="">No services found</option>');
						}
					}

					// 👇 operators
					if(refresh_all_fields === true || refresh_field === "operator"){
						if (response.data.operators?.options?.length > 0) {
							$operator.append('<option value="">Select operator</option>');
							const savedoperators = response.data.operators.saved || [];
							$.each(response.data.operators.options, function (i, operator) {
								let selected = savedoperators.includes(String(operator.id)) ? ' selected="selected"' : '';
								let isOffWork = operator.status === "Off Work" ? ' disabled' : '';
								$operator.append(
								  '<option value="' + operator.id + '"' + selected + ' ' + isOffWork +'>' +
									operator.text +
									((operator.truck_number && operator.truck_number.trim() !== '') ? ' — Truck Number: ' + operator.truck_number : '') +
								  '</option>'
								);

							});
						} else {
							$operator.append('<option value="">No operators found</option>');
						}
					}

					$(".add-work-type-btn").attr("page",'/wp-admin/post.php?post='+company_id+'&action=edit');
					$(".add-location-btn").attr("page",'/wp-admin/post.php?post='+company_id+'&action=edit');
					$(".add-worktype-btn-note").remove();


					// Customers
					if(refresh_all_fields === true || refresh_field === "customer"){
						if (response.data.customers?.options?.length > 0) {
							$customer.append('<option value="">Select customer</option>');
							$.each(response.data.customers.options, function (i, customer) {
								let selected = (customer.id == parseInt(response.data.customers.saved)) ? ' selected="selected"' : '';
								$customer.append('<option value="' + customer.id + '"' + selected + '>' + customer.text + '</option>');
							});
							loadCustomerSpecificFieldsData(response.data.customers.saved);
						} else {
							$customer.append('<option value="">No customers found</option>');
						}
					}

					// Helpers
					if(refresh_all_fields === true || refresh_field === "helper"){
						if (response.data.helpers?.options.length > 0) {
							$helper.append('<option value="">Select helper</option>');
							const savedhelpers = response.data.helpers.saved || [];
							$.each(response.data.helpers.options, function (i, helper) {
								let selected = savedhelpers.includes(String(helper.id)) ? ' selected="selected"' : '';
								let isOffWork = helper.status === "Off Work" ? ' disabled' : '';
								$helper.append(
							      '<option value="' + helper.id + '"' + selected + ' ' + isOffWork + '>' + helper.text + '</option>'
								);

							});
						} else {
							$helper.append('<option value="">No helpers found</option>');
						}
					}
					
					
					// Temporary enable disabled options
					window.setInterval(function(){
							$('.select2-results__option[aria-disabled="true"]').attr("style","color:red!important").removeAttr("aria-disabled").attr("aria-selected", "false");
					}, 1000);
					window.setTimeout(function(){
						$('.acf-field-select[data-name="operator"] option, .acf-field-select[data-name="helper"] option').removeAttr("disabled");
					}, 3000);
					


					// Work Type Selection to update Post title
					$(document).off('change.companyWorkType').on('change.companyWorkType', '.acf-field[data-name="work_type"] select', function () {
						const selectedValue = $(this).val();
						if (selectedValue) {
							const companyName = $('.acf-field[data-name="company"] select option:selected').text();;
							let postTitle = selectedValue;

							// if (companyName) {
							//	postTitle = companyName +' - '+ selectedValue;
							//}

							$('#title').val(postTitle).trigger('input');
						}
					});


					// Customer Selection to update Post title for Quote Posts
					$(document).on('change', 'body.post-type-quote .acf-field[data-name="customer"] select', function () {
							let postTitle = '';
							const customerName = $('.acf-field[data-name="customer"] select option:selected').text();
							if (customerName && $("body").hasClass('post-type-quote')) {
								postTitle = customerName;
							}
							
							const siteAddress = $('.acf-field[data-name="location"] input').val();
							if(siteAddress && $("body").hasClass('post-type-quote')){
								postTitle += ' - ' + siteAddress;
							}
							$('#title').val(postTitle).trigger('input');
					});

				} else {
					$location.append('<option value="">Error loading locations</option>');
					$workType.append('<option value="">Error loading services</option>');
					$operator.append('<option value="">Error loading operators</option>');
					$customer.append('<option value="">Error loading customers</option>');
				}
			},
		});
	}



    // On company change
    $(document).on('change', '.acf-field-post-object[data-name="company"] select, .acf-field[data-name="job_date"] input,  .acf-field[data-name="quote_date"] input', function () {
        let company_id = $('.acf-field-post-object[data-name="company"] select').val();
		let job_date = $('.acf-field[data-name="job_date"] input').val();
		if(job_date !== ""){
        	loadCompanySpecificFieldsData(company_id, job_date);
		}else{
			loadCompanySpecificFieldsData(company_id);
		}
    });

    // On page load
    let initialCompany = $('.acf-field-post-object[data-name="company"] select').val();
    if (initialCompany) {
        loadCompanySpecificFieldsData(initialCompany);
    }
		


	/**********************************************************************************
	 * On change of company post object -> update company specific data -> ends
	**********************************************************************************/







	
	

	/**********************************************************************************
	 * On change of customer -> update formans -> starts
	**********************************************************************************/

    function loadCustomerSpecificFieldsData(customer_id, refresh_all_fields = true, refresh_field) {
		let $formans = $('.acf-field-select[data-name="forman"] select');

		// Appending Loading option to fields
		const loadingOption = '<option value="">Loading...</option>';
		const fields = {
			forman: $formans,
		};
		if (refresh_all_fields === true) {
			// Clear and show loading in all dropdowns
			Object.values(fields).forEach(($field) => {
				$field.empty().append(loadingOption);
			});
		} else if (fields[refresh_field]) {
			// Only update the specific field if it exists
			fields[refresh_field].empty().append(loadingOption);
		}

		if (!customer_id) {
			$formans.empty().append('<option value="">No options</option>');
			return;
		}

		$.ajax({
			url: ajaxurl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'get_customer_specfic_data',
				customer_id: customer_id,
				post_id: acf.get('post_id'),
			},
			success: function (response) {
				if (refresh_all_fields === true) {
					// Clear and show loading in all dropdowns
					Object.values(fields).forEach(($field) => {
						$field.empty();
					});
				} else if (fields[refresh_field]) {
					// Only update the specific field if it exists
					fields[refresh_field].empty();
				}

				if (response.success) {
					// Formans
					if(refresh_all_fields === true || refresh_field === "forman"){
						if (response.data.formans?.options?.length > 0) {
							const savedformans = response.data.formans.saved || [];
							$.each(response.data.formans.options, function (i, item) {
								let selected = savedformans.includes(String(item)) ? ' selected="selected"' : '';
								$formans.append('<option value="' + item + '"' + selected + '>' + item + '</option>');
							});
					
							$(document).on("click", ".select2-selection__choice .acf-selection", function(e){
								e.preventDefault();
								e.stopPropagation();

								let text = $(this).text();   // example: Chris (343-961-6015)

								// extract phone number inside parentheses
								let number = text.match(/\(([^)]+)\)/)[1];  
								// result → 343-961-6015

								window.location.href = "tel:" + number;
							});

						} else {
							$formans.append('<option value="">No formans found</option>');
						}
					}

				} else {
					$formans.append('<option value="">Error loading locations</option>');
				}
			},
		});
	}



    // On customer change
    $(document).on('change', '.post-type-job .acf-field[data-name="customer"] select', function () {
        let customer_id = $(this).val();
		$(".add-forman-btn").attr("page",'/wp-admin/user-edit.php?user_id='+customer_id);
        loadCustomerSpecificFieldsData(customer_id);
    });


					
	// On page load
	window.setTimeout(function(){
		let initialCustomerId = $('.post-type-job .acf-field-select[data-name="customer"] select').val();
		if (initialCustomerId) {
			$(".add-forman-btn").attr("page",'/wp-admin/user-edit.php?user_id='+initialCustomerId);
		}
	}, 1000)
	
	
	/**********************************************************************************
	 * On change of customer -> update formans -> ends
	**********************************************************************************/










	/**********************************************************************************
	 * Customer Signature  -> starts
	**********************************************************************************/
	
   jQuery(document).ready(function ($) {
		const $fieldWrapper = $('.acf-field[data-name="signature"]');
		const $hiddenFieldWrapper = $('.acf-field[data-name="signature_image"]');
		$hiddenFieldWrapper.hide();

		if ($fieldWrapper.length) {
			// Hide text field (we’ll draw instead)
			const $textField = $fieldWrapper.find('input[type="text"]');
			$textField.hide();

			const $hiddenInput = $hiddenFieldWrapper.find('input[type="text"]');
			$hiddenInput.attr("type", "hidden");

			// Create canvas, buttons, and preview
			const $canvas = $('<canvas>', { id: 'sig-canvas', width: 350, height: 130 }).css({
				border: '2px solid #aaa',
				borderRadius: '8px',
				display: 'block',
				marginTop: '10px',
				cursor: 'crosshair',
			});

			const $clearBtn = $('<button>', { text: 'Clear Signature', type: 'button', class: 'button' }).css({
				marginTop: '8px',
				background: '#f5f5f5',
				cursor: 'pointer',
			});

			const $previewImage = $('<img>', {
				id: 'preview_signature_img',
				style: 'margin-top:10px;max-width:250px;display:none;',
			});

			// Append to field
			$fieldWrapper.append($canvas, $clearBtn, $previewImage);

			const canvas = $canvas[0];
			const ctx = canvas.getContext('2d');
			let drawing = false;

			function startDrawing(e) {
				drawing = true;
				ctx.beginPath();
				ctx.moveTo(getX(e), getY(e));
				e.preventDefault();
			}

			function draw(e) {
				if (!drawing) return;
				ctx.lineWidth = 2;
				ctx.lineCap = 'round';
				ctx.strokeStyle = '#000';
				ctx.lineTo(getX(e), getY(e));
				ctx.stroke();
				e.preventDefault();
			}

			function stopDrawing() {
				if (!drawing) return;
				drawing = false;
				ctx.closePath();

				// Save signature to hidden field
				const dataURL = canvas.toDataURL('image/png');
				$hiddenInput.val(dataURL);
				$previewImage.attr('src', dataURL).show();
			}

			function getX(e) {
				return e.offsetX || e.touches[0].clientX - e.target.getBoundingClientRect().left;
			}

			function getY(e) {
				return e.offsetY || e.touches[0].clientY - e.target.getBoundingClientRect().top;
			}

			// Mouse events
			$canvas.on('mousedown', startDrawing);
			$canvas.on('mousemove', draw);
			$canvas.on('mouseup mouseleave', stopDrawing);

			// Touch events
			$canvas.on('touchstart', startDrawing);
			$canvas.on('touchmove', draw);
			$canvas.on('touchend touchcancel', stopDrawing);

			// Clear button
			$clearBtn.on('click', function () {
				ctx.clearRect(0, 0, canvas.width, canvas.height);
				$hiddenInput.val('');
				$previewImage.hide();
			});

			// If hidden field already has saved signature, show preview
			const savedSig = $hiddenInput.val();
			if (savedSig) {
				const img = new Image();
				img.onload = function () {
					ctx.drawImage(img, 0, 0);
					$previewImage.attr('src', savedSig).show();
				};
				img.src = savedSig;
			}
		}
	});

	/**********************************************************************************
	 * Customer Signature  -> ends
	**********************************************************************************/




		

	/**********************************************************************************
	 * Add New Item Popup  -> starts
	**********************************************************************************/
		
	$(document).on("click", ".add-new-item", function (e) {
        e.preventDefault();
		
		$(".close-popup").attr("data-refresh-field", $(this).attr("data-refresh-field"));
		
		$("#admin-popup .loader-wrapper").css("display","flex");

        const pageUrl = $(this).attr("page");
        if (!pageUrl || pageUrl === '#') {
			message = $(this).attr("empty-message") || "Please choose first";
			alert(message);
			return;
		};

        const iframeUrl = pageUrl.includes("?")
            ? pageUrl + "&iframe=1"
            : pageUrl + "?iframe=1";
		
        const $iframe = $("#admin-popup-iframe");
        $iframe.css("visibility", "hidden"); // hide until clean
		
		
		// If assign worker popup then first update isPopupEditing field to 1 so email can be send
		// then show page
		if(pageUrl.includes("isAssignWorkerPopup") || pageUrl.includes("isSendQuotePopup")){
			
			let post_id = $(this).attr('data-post-id');
			if(!post_id){
				alert('Missing post id');
				return;
			}
			(async () => {
				await updateIsPostEditing(post_id, 1); // wait for async function to complete
				window.setTimeout(function(){
					$iframe.attr("src", iframeUrl);
				}, 500); // show iframe after success
			})();
		}else{
			// Else directly show page
			$iframe.attr("src", iframeUrl);
		}
		
		

        $("#admin-popup").fadeIn();
    });

    // Close popup
    $(document).on("click", ".close-popup, .popup-overlay", function () {
		
		let refresh_field = $(".close-popup").attr("data-refresh-field");
		
        $("#admin-popup").fadeOut();
        $("#admin-popup-iframe").attr("src", "");
		
		// Reload page if popup is on All Job Listing Page
		if (($('body').hasClass('post-type-job') || $('body').hasClass('post-type-quote')) && $('body').hasClass('edit-php')) {
			
			// If Job Listing Page first update isPopupEditing Field to 0
			// then reload page
			let post_id = $(".send-notification-btn").attr("data-post-id");
			(async () => {
				await updateIsPostEditing(post_id, 0); // wait for async function to complete
				location.reload(); // reload after success
			})();
		}
		
		let company_id = $('.post-type-job .acf-field-post-object[data-name="company"] select').val();
		
		if(company_id){
			loadCompanySpecificFieldsData(company_id, "", false, refresh_field);
		}
		let customerId = $('.post-type-job .acf-field-select[data-name="customer"] select').val();
		if (customerId) {
			$(".add-forman-btn").attr("page",'/wp-admin/user-edit.php?user_id='+customerId);
			loadCustomerSpecificFieldsData(customerId);
		}
    });

    // When iframe loads, inject CSS immediately and then show
    $("#admin-popup-iframe").on("load", function () {
        const iframe = this;
        try {
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
            if (iframeDoc && iframeDoc.body) {
                let style = iframeDoc.createElement("style");
                style.innerHTML = `
                    #adminmenumain,
                    #wpadminbar,
                    #screen-meta,
                    #screen-meta-links,
                    #wpfooter {
                        display: none !important;
                    }
                    #wpcontent,
                    #wpbody-content {
                        margin-left: 0 !important;
                    }
                    body {
                        background: #fff !important;
                        overflow: auto !important;
                    }
                `;
                iframeDoc.head.appendChild(style);
				
				// Assign Worker Popup
				if (iframe.src && iframe.src.includes("isAssignWorkerPopup")) {
					let assignStyle  = iframeDoc.createElement("style");
					assignStyle.innerHTML = `
 						.wp-heading-inline, .page-title-action, #titlediv, #notice, #postbox-container-1, .acf-field,
						body.post-type-job .wrap .page-title-action:nth-child(2){
 							display: none!important;
 						}
						.acf-field[data-name="operator"],  .acf-field[data-name="order_sequence"], .acf-field[data-name="helper"], .acf-field[data-name="at_shop"]{
							display: block!important;
							width: 100%!important;
							border-left: 0!important;
							min-height: 10px!important;
						}
					`;
					iframeDoc.head.appendChild(assignStyle );
					
					// Update publish button once
					var interval = setInterval(function() {
						var publishButton = iframeDoc.getElementById("publish");
						if (publishButton) {
							publishButton.value = "Save/Send";
							clearInterval(interval);
						}
					}, 500);
				}
				
				// Send Quote Popup
				if (iframe.src && iframe.src.includes("isSendQuotePopup")) {
					let assignStyle  = iframeDoc.createElement("style");
					assignStyle.innerHTML = `
 						.wp-heading-inline, .page-title-action, #titlediv, #notice, #postbox-container-1, .acf-field,
						body.post-type-job .wrap .page-title-action:nth-child(2){
 							display: none!important;
 						}
						.acf-field[data-name="job_site_information"], .acf-field[data-name="estimator"], .acf-field[data-name="email"]{
							display: block!important;
							width: 100%!important;
						}
						.acf-fields > .acf-field[data-name="estimator"]{
							border-top: 0!important;
						}
						.acf-fields > .acf-field[data-name="email"]{
							border-left: 0!important;
						}
					`;
					iframeDoc.head.appendChild(assignStyle );
					
					// Update publish button once
					var interval = setInterval(function() {
						var publishButton = iframeDoc.getElementById("publish");
						if (publishButton) {
							publishButton.value = "Save/Send";
							clearInterval(interval);
						}
					}, 500);
				}

                // Wait a moment to ensure CSS is applied before showing
                setTimeout(() => {
					// Hide loader when iframe is loaded
					$("#admin-popup .loader-wrapper").hide();
                    $(iframe).css("visibility", "visible");
                }, 100);
            }
        } catch (err) {
            console.warn("Cannot inject CSS into iframe (cross-origin).", err);
			// Hide loader when iframe is loaded
			$("#admin-popup .loader-wrapper").hide();
            $(iframe).css("visibility", "visible");
        }
    });
	
	
	/**********************************************************************************
	 * Add New Item Popup  -> ends
	**********************************************************************************/





	/**********************************************************************************
	 * Update is_popup_editing to 0 if job editing page but not in popup  -> starts
	**********************************************************************************/

	if (($("body").hasClass("post-type-job") || $("body").hasClass("post-type-quote")) && $("body").hasClass("post-php")) {
		let pageUrl = window.location.href;
		if(!pageUrl.includes("isAssignWorkerPopup") && !pageUrl.includes("isSendQuotePopup")){
			
			const params = new URLSearchParams(window.location.search);
    		const post_id = params.get('post');
			updateIsPostEditing(post_id, 0);
		}
	}

	/**********************************************************************************
	 * Update is_popup_editing to 0 if job editing page but not in popup  -> ends
	**********************************************************************************/
	











	
	// Listing Page to select on post at a time
    // Handle row click
    $(document).on('click', 'body.post-type-job.edit-php .wp-list-table tbody tr, body.post-type-quote.edit-php .wp-list-table tbody tr', function (e) {
		let crnt = $(this);
		
        // Ignore clicks on inputs or links (to avoid conflicts)
        if ($(e.target).is('a, button, input[type="checkbox"], label')) return;

        // Find the checkbox in this row
        const checkbox = $(this).find('th.check-column input[type="checkbox"]');

        // Uncheck all others
        $('.wp-list-table tbody input[type="checkbox"], .wp-list-table-container tr input[type="checkbox"]').prop('checked', false);
        $('.wp-list-table tbody tr, .wp-list-table-container tr').removeClass('row-selected'); 
		

        // Check this one and highlight
        checkbox.prop('checked', true);
        crnt.addClass('row-selected');
		let post_id = crnt.attr("id").replace("post-", "");
		let post_link = crnt.find("td.column-title a.row-title").attr("href");
		let popupAttr = $(".send-notification-btn").attr('data-popup-attr');
		$(".send-notification-btn").attr("page", post_link + popupAttr);
		$(".send-notification-btn").attr("data-post-id", post_id);
		
		$(".post-pdf-download").attr('post-id',post_id);
		$(".post-pdf-download").show();
    });

    // Also handle direct checkbox click (to keep one selection only)
    $('body.post-type-job .wp-list-table tbody .wp-list-table-container').on('change', 'input[type="checkbox"]', function () {
        if ($(this).is(':checked')) {
            $('.wp-list-table tbody input[type="checkbox"]').not(this).prop('checked', false);
            $('.wp-list-table tbody tr').removeClass('row-selected');
            $(this).closest('tr').addClass('row-selected');
        } else {
            $(this).closest('tr').removeClass('row-selected');
        }
    });

	$(document).on('click', function (e) {
		if($("body").hasClass('edit-php')){
			if (!$(e.target).closest('body.post-type-job .wp-list-table tbody tr, body.post-type-quote .wp-list-table tbody tr, .post-pdf-download').length) {
				$('.wp-list-table tbody tr').removeClass('row-selected');
				$(".post-pdf-download").hide();
			}
		}
    });

















	/****************************************************************
	 * Jobs Posts as Accordian based on Operator Name -> starts
	****************************************************************/

	if($("body").hasClass("post-type-job") && $("body").hasClass("edit-php")){
		
		const $loader = $('<div class="loader-wrapper" style="min-height: 300px;"><span class="loader job-status-loading dashicons dashicons-update spin"></span></div>');
   	 	$('.wp-list-table').parent().append($loader);
		
		
		// Hide loader after everything is rendered
		window.setTimeout(function(){
        	$loader.remove();
			$('.operator-accordion').show(); // default hidden
		}, 100);
		
		const $table = $('.wp-list-table');
		const $thead = $table.find('thead').clone();
		const $rows = $table.find('tbody tr');
		const operators = {};

		// Group rows by operator
		$rows.each(function() {
			const operator = $(this).find('td.column-operator').text().trim() || 'No Jobs Found!';
			if (!operators[operator]) operators[operator] = [];
			operators[operator].push($(this));
		});

		// Clear original table body
		$table.find('tbody').empty();
		$table.show().css({"position":"sticky", "top": "0"});

		// Build accordion for each operator
		Object.keys(operators)
		.sort((a, b) => a.toLowerCase().localeCompare(b.toLowerCase()))
		.forEach(function(operator, index) {
			const rows = operators[operator];

			const $accordion = $('<div class="operator-accordion"></div>');
			const $header = $('<div class="operator-header"></div>')
				.text(operator)
// 				.append('<span class="operator-toggle">+</span>');

			// Accordion body
			const $body = $('<div class="operator-body"></div>');
			const $innerTable = $('<table class="wp-list-table widefat fixed striped"></table>');

			// Create tbody for rows
			const $tbody = $('<tbody></tbody>');
			rows.forEach(row => $tbody.append(row));
			$innerTable.append($tbody);

			// Append table to body
			$body.append($innerTable);

			// Append header and body to accordion
			$accordion.append($header).append($body);
			$table.parent().append($accordion);

			// Optionally open the first accordion by default
			//if(index === 0){
				$body.show();
				$header.find('.operator-toggle').text('−');
			//}

			// Toggle accordion — only one open at a time
			$header.on('click', function() {
				const isVisible = $body.is(':visible');

				// Toggle current accordion only
				if (isVisible) {
					$body.slideUp(200);
					$header.find('.operator-toggle').text('+');
				} else {
					$body.slideDown(200);
					$header.find('.operator-toggle').text('−');
				}
			});

		});
	}


	// Calculate Working hours of the day
// 	$(".operator-body").each(function() {
// 		let crnt = $(this);

// 		let shop_time = crnt.find("tr:first-child .operator-times-data").attr('data-shop-time');
// 		let finish_time = crnt.find("tr:last-child .operator-times-data").attr('data-finish-time');

// 		if (shop_time && finish_time) {
// 			// Convert to timestamps
// 			let start = new Date("1970-01-01 " + shop_time);
// 			let end = new Date("1970-01-01 " + finish_time);

// 			let diffMs = end - start;
// 			let diffHrs = diffMs / (1000 * 60 * 60);

// 			// Handle overnight times (e.g., 11:00 pm to 2:00 am)
// 			if (diffHrs < 0) diffHrs += 24;

// 			diffHrs = diffHrs.toFixed(2); // Round to 2 decimals

// 			crnt.parents(".operator-accordion")
// 				.find(".operator-header")
// 				.append(" (" + diffHrs + " hrs)");
// 		}
// 	});


	$(document).on("click", ".show-all-accordians", function(){
		$(".operator-body").show();
	})

	$(document).on("click", ".hide-all-accordians", function(){
		$(".operator-body").hide();
	})



	/****************************************************************
	 * Jobs Posts as Accordian based on Operator Name -> ends
	****************************************************************/























	/****************************************************************
	 * Quotes Posts as Accordian based on SalesPerson Name -> starts
	****************************************************************/
	

	if($("body").hasClass("post-type-quote") && $("body").hasClass("edit-php")){
		
		if (!$('.wp-list-table-container').length) {
			$('.wp-list-table').wrap('<div class="wp-list-table-container"></div>');
		}
		
		const $loader = $('<div class="loader-wrapper" style="min-height: 300px;"><span class="loader job-status-loading dashicons dashicons-update spin"></span></div>');
   	 	$('.wp-list-table').parent().append($loader);
		
		
		// Hide loader after everything is rendered
		window.setTimeout(function(){
        	$loader.remove();
			$('.operator-accordion').show(); // default hidden
		}, 100);
		
		const $table = $('.wp-list-table');
		const $thead = $table.find('thead').clone();
		const $rows = $table.find('tbody tr');
		const salespersons = {};

		// Group rows by salesperson
		$rows.each(function() {
			const salesperson = $(this).find('td.column-salesperson').text().trim() || 'No Quotes Found!';
			if (!salespersons[salesperson]) salespersons[salesperson] = [];
			salespersons[salesperson].push($(this));
		});

		// Clear original table body
		$table.find('tbody').empty();
		$table.show().css({"position":"sticky", "top": "0"});

		// Build accordion for each operator
		Object.keys(salespersons)
		.sort((a, b) => a.toLowerCase().localeCompare(b.toLowerCase()))
		.forEach(function(salesperson, index) {
			const rows = salespersons[salesperson];

			const $accordion = $('<div class="operator-accordion"></div>');
			const $header = $('<div class="operator-header"></div>')
				.text(salesperson)
// 				.append('<span class="operator-toggle">+</span>');

			// Accordion body
			const $body = $('<div class="operator-body"></div>');
			const $innerTable = $('<table class="wp-list-table widefat fixed striped"></table>');

			// Create tbody for rows
			const $tbody = $('<tbody></tbody>');
			rows.forEach(row => $tbody.append(row));
			$innerTable.append($tbody);

			// Append table to body
			$body.append($innerTable);

			// Append header and body to accordion
			$accordion.append($header).append($body);
			$table.parent().append($accordion);

			// Optionally open the first accordion by default
			//if(index === 0){
				$body.show();
				$header.find('.operator-toggle').text('−');
			//}

			// Toggle accordion — only one open at a time
			$header.on('click', function() {
				const isVisible = $body.is(':visible');

				// Toggle current accordion only
				if (isVisible) {
					$body.slideUp(200);
					$header.find('.operator-toggle').text('+');
				} else {
					$body.slideDown(200);
					$header.find('.operator-toggle').text('−');
				}
			});

		});
	}



	$(document).on('click', '.za-table-wrapper tr', function (e) {
		let crnt = $(this);
		
        // Ignore clicks on inputs or links (to avoid conflicts)
        if ($(e.target).is('a, button, input, label')) return;

        // Uncheck all others
        $('.za-table-wrapper tr').removeClass('row-selected'); 
	
        // Check this one and highlight
        crnt.addClass('row-selected');
    });

	$(document).on('click', function (e) {
		if($("body").hasClass('toplevel_page_work-hours')){
			if (!$(e.target).closest('.za-table-wrapper tr').length) {
				$('.za-table-wrapper tr').removeClass('row-selected');
			}
		}
    });

	/****************************************************************
	 * Quotes Posts as Accordian based on SalesPerson Name -> ends
	****************************************************************/






	







	/****************************************************************
	 * Operator Work Hours page -> starts
	****************************************************************/

	$(document).on('click', '.show-add-hours-forms', function(){
		let crnt = $(this);
		crnt.hide();
		crnt.parents("td").find('.add-hours-forms').show();
	});

	/****************************************************************
	 * Operator Work Hours page -> ends
	****************************************************************/







	
	/********************************************************
	 * Users
	********************************************************/
	
	// Uncheck send user email notification
	$('#send_user_notification').prop('checked', false);

	// hide website field
	$("body.user-new-php input#url, body.user-edit-php input#url").parents("tr").hide();


	// Generate email based on username
	let generatedEmailSuffix = null;
	$(document).on("input", "input#user_login", function() {
		const username = $(this).val().trim();

		// Generate random suffix only once
		if (!generatedEmailSuffix) {
			generatedEmailSuffix = Math.floor(10000 + Math.random() * 90000);
		}

		// Build the email address
		if (username) {
			const email = `${username}${generatedEmailSuffix}@gmail.com`;
			$("input#email").val(email);
		} else {
			$("input#email").val(""); // clear if username is empty
			generatedEmailSuffix = null; // reset
		}
	});

	
	
	$('body.user-new-php .acf-field-post-object[data-name="assigned_company"] .acf-label').append('<a target="_blank" href="/wp-admin/post-new.php?post_type=company">Add Company</a>');
	
  // Fields we want to toggle
  const $fields = $(
    'tr[data-name="default_company"], ' +
    'tr[data-name="assigned_company"], ' +
    'tr[data-name="sales_agent"], ' +
	'tr[data-name="truck_number"], ' +
    'tr[data-name="customer_type"], ' +
    'tr[data-name="address"], ' +
    'tr[data-name="city"], ' +
    'tr[data-name="state"], ' +
    'tr[data-name="zip_code"], ' +
    'tr[data-name="phone"]' + 
	'tr[data-name="formans"]'
  );

  function show_hide_user_fields_based_on_role(role) {
    // First show all
    $fields.show();

    switch (role) {
      case "operator":
        $('tr[data-name="default_company"], ' +
          'tr[data-name="sales_agent"], ' +
		  'tr[data-name="formans"],' +
          'tr[data-name="customer_type"]').hide();
        break;

      case "sales_agent":
        $('tr[data-name="default_company"], ' +
          'tr[data-name="assigned_company"], ' +
          'tr[data-name="sales_agent"], ' +
		  'tr[data-name="formans"],' +
          'tr[data-name="customer_type"]').hide();
        break;

      case "customer":
        $('tr[data-name="company"], tr[data-name="truck_number"], tr[data-name="customer_type"]').hide();
		$("input#first_name").parents("tr").hide();
		$("input#last_name").parents("tr").hide();
		$("select#ure_select_other_roles").parents("tr").hide();
        break;

      default:
        // For roles not handled, show everything
        $fields.show();
    }
  }

  // Detect role dropdown
  const $roleDropdown = $("#role");
  if ($roleDropdown.length) {
    // Run on load
    show_hide_user_fields_based_on_role($roleDropdown.val());

    // Run on change
    $roleDropdown.on("change", function () {
      show_hide_user_fields_based_on_role($(this).val());
    });
	  
	  
	// Set user role from Query parameter
	if ($("body").hasClass("user-new-php")) {
		const params = new URLSearchParams(window.location.search);
		const role = params.get("role");

		if (role) {
		  	$roleDropdown.val(role);
			show_hide_user_fields_based_on_role(role);
		}
	}
  }
});













/***************************************************************************
 *  Utility Functions
***************************************************************************/


async function updateIsPostEditing(postId, isPopupEditing = 0) {
    if (!postId) {
        console.error("❌ postId is required");
        return;
    }

    try {
        const formData = new FormData();
        formData.append('action', 'update_is_post_editing_field');
        formData.append('post_id', postId);
        formData.append('is_popup_editing', isPopupEditing);

        const response = await fetch(ajaxurl, {
            method: 'POST',
            body: formData,
        });

        const data = await response.json();

        if (data && data.success) {
//             console.log("IsPopupEditing Field value updated to "+isPopupEditing+"  successfully");
        } else {
            console.warn('⚠️ Some error occurred:', data);
        }

    } catch (error) {
        console.error('❌ AJAX call failed:', error);
    }
}
