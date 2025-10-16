jQuery(document).ready(function ($) {
	
	// Get query param from current URL
	function getQueryParam(param) {
		let urlParams = new URLSearchParams(window.location.search);
		return urlParams.get(param);
	}
	
	
	 
	/******************************************************** 
	 * Job Post Type 
	********************************************************/
	
	$(document).on("change", '.acf-field[data-name="job_status"] input[type="radio"]', function () {
       // manually click the Update button
       $("#publish").trigger("click");
		console.log("Post auto-saved using fallback method.");
    });
	
	
	

	
	
	
	
	
	
	
	 // Handle Download Job Order button click
    $(document).on('click', '.job-pdf-download', function(e) {
        e.preventDefault();

        var jobId = getQueryParam("post");

        $.ajax({
            url: ajaxurl,
            type: "POST",
            data: {
                action: "generate_job_pdf",
                job_id: jobId
            },
            beforeSend: function() {
                $('.job-pdf-download').text('Generating...');
            },
            success: function(response) {
                $('.job-pdf-download').text('Download Job Order');

                if(response.success){
                    // Force file download
                    window.open(response.data.url, '_blank');
                } else {
                    alert("Error: " + response.data);
                }
            },
            error: function() {
                $('.job-pdf-download').text('Download Job Order');
                alert("AJAX request failed.");
            }
        });
    });
	
	
	
	
	
	
	
	
	
	
	
	// On change of company post object -> update company specific data
    function loadCompanySpecificFieldsData(company_id) {
		let $location = $('.acf-field-select[data-name="location"] select');
		let $workType = $('.acf-field-select[data-name="work_type"] select');
		let $operator = $('.acf-field-select[data-name="operator"] select'); // 👈 operator field
		let $customer = $('.acf-field-select[data-name="customer"] select');
		let $helper = $('.acf-field-select[data-name="helper"] select');

		$location.empty().append('<option value="">Loading...</option>');
		$workType.empty().append('<option value="">Loading...</option>');
		$operator.empty().append('<option value="">Loading...</option>');
		$customer.empty().append('<option value="">Loading...</option>');
		$helper.empty().append('<option value="">Loading...</option>');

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
			},
			success: function (response) {
				$location.empty();
				$workType.empty();
				$operator.empty();
				$customer.empty();
				$helper.empty();

				if (response.success) {
					// Locations
					if (response.data.locations?.options?.length > 0) {
						$location.append('<option value="">Select location</option>');
						$.each(response.data.locations.options, function (i, item) {
							let selected = (item == response.data.locations.saved) ? ' selected="selected"' : '';
							$location.append('<option value="' + item + '"' + selected + '>' + item + '</option>');
						});
					} else {
						$location.append('<option value="">No locations found</option>');
					}

					// Services
					if (response.data.services?.options?.length > 0) {
						$workType.append('<option value="">Select Worktype</option>');
						$.each(response.data.services.options, function (i, item) {
							let selected = (item == response.data.services.saved) ? ' selected="selected"' : '';
							$workType.append('<option value="' + item + '"' + selected + '>' + item + '</option>');
						});
					} else {
						$workType.append('<option value="">No services found</option>');
					}

					// 👇 operators
					if (response.data.operators?.options.length > 0) {
						$operator.append('<option value="">Select operator</option>');
						const savedoperators = response.data.operators.saved || [];
						$.each(response.data.operators.options, function (i, operator) {
							let selected = savedoperators.includes(String(operator.id)) ? ' selected="selected"' : '';
							$operator.append(
							  '<option value="' + operator.id + '"' + selected + '>' +
								operator.text +
								((operator.truck_number && operator.truck_number.trim() !== '') ? ' — Truck Number: ' + operator.truck_number : '') +
							  '</option>'
							);
		
						});
					} else {
						$operator.append('<option value="">No operators found</option>');
					}

					$(".add-work-type-btn").attr("page",'/wp-admin/post.php?post='+company_id+'&action=edit');
					$(".add-worktype-btn-note").remove();


					// Customers
					if (response.data.customers?.options.length > 0) {
						$customer.append('<option value="">Select customer</option>');
						$.each(response.data.customers.options, function (i, customer) {
							let selected = (customer.id == parseInt(response.data.customers.saved)) ? ' selected="selected"' : '';
							$customer.append('<option value="' + customer.id + '"' + selected + '>' + customer.text + '</option>');
						});
						loadCustomerSpecificFieldsData(response.data.customers.saved);
					} else {
						$customer.append('<option value="">No customers found</option>');
					}

					// Helpers
					if (response.data.helpers?.options.length > 0) {
						$helper.append('<option value="">Select helper</option>');
						$.each(response.data.helpers.options, function (i, helper) {
							let selected = (helper.id == parseInt(response.data.helpers.saved)) ? ' selected="selected"' : '';
							$helper.append('<option value="' + helper.id + '"' + selected + '>' + helper.text + '</option>');
						});
					} else {
						$helper.append('<option value="">No helpers found</option>');
					}




					







					$(document).off('change.companyWorkType').on('change.companyWorkType', '.acf-field[data-name="work_type"] select', function () {
                    const selectedValue = $(this).val();
                    if (selectedValue) {
                        const customerId = $('.acf-field[data-name="customer"] select').val();
                        let postTitle = selectedValue;

                        if (customerId) {
                            const customerData = response.data.customers.options.find(c => String(c.id) === String(customerId));
                            if (customerData?.company) {
                                postTitle = customerData.company +' - '+ selectedValue;
                            }
                        }

                        $('#title').val(postTitle).trigger('input');
                    }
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
    $(document).on('change', '.post-type-job .acf-field-post-object[data-name="company"] select', function () {
        let company_id = $(this).val();
        loadCompanySpecificFieldsData(company_id);
    });

    // On page load
    let initialCompany = $('.post-type-job .acf-field-post-object[data-name="company"] select').val();
    if (initialCompany) {
        loadCompanySpecificFieldsData(initialCompany);
    }
	
	










	
	

	// On change of customer -> update formans
    function loadCustomerSpecificFieldsData(customer_id) {
		let $formans = $('.acf-field-select[data-name="forman"] select');

		$formans.empty().append('<option value="">Loading...</option>');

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
				$formans.empty();

				if (response.success) {
					// Formans
					if (response.data.formans?.options?.length > 0) {
						const savedformans = response.data.formans.saved || [];
						$.each(response.data.formans.options, function (i, item) {
							let selected = savedformans.includes(String(item)) ? ' selected="selected"' : '';
							$formans.append('<option value="' + item + '"' + selected + '>' + item + '</option>');
						});
					} else {
						$formans.append('<option value="">No formans found</option>');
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
        loadCustomerSpecificFieldsData(customer_id);
    });

	
	
	











	// Customer Signature
	
	// Target your ACF text field by its wrapper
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
			const $canvas = $('<canvas>', { id: 'sig-canvas', width: 250, height: 120 }).css({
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






		
		
		$(document).on("click", ".add-new-item", function (e) {
        e.preventDefault();

        const pageUrl = $(this).attr("page");
        if (!pageUrl) return;

        const iframeUrl = pageUrl.includes("?")
            ? pageUrl + "&iframe=1"
            : pageUrl + "?iframe=1";

        const $iframe = $("#admin-popup-iframe");
        $iframe.css("visibility", "hidden"); // hide until clean
        $iframe.attr("src", iframeUrl);

        $("#admin-popup").fadeIn();
    });

    // Close popup
    $(document).on("click", ".close-popup, .popup-overlay", function () {
        $("#admin-popup").fadeOut();
        $("#admin-popup-iframe").attr("src", "");
		location.reload();
    });

    // When iframe loads, inject CSS immediately and then show
    $("#admin-popup-iframe").on("load", function () {
        const iframe = this;
        try {
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
            if (iframeDoc && iframeDoc.body) {
                const style = iframeDoc.createElement("style");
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

                // Wait a moment to ensure CSS is applied before showing
                setTimeout(() => {
                    $(iframe).css("visibility", "visible");
                }, 100);
            }
        } catch (err) {
            console.warn("Cannot inject CSS into iframe (cross-origin).", err);
            $(iframe).css("visibility", "visible");
        }
    });
	
	
	
	
	
	
	
	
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
        $('tr[data-name="truck_number"]').hide()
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
		}
	}
  }
});
