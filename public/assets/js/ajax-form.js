$(function () {
	var csrfToken = $('meta[name="csrf-token"]').attr('content');

	function extractErrorMessage(xhr, fallback) {
		if (xhr.status === 419) {
			return 'Your session expired. Please refresh the page and try again.';
		}
		if (xhr.status === 429) {
			return 'Too many requests. Please wait a minute and try again.';
		}
		var json = xhr.responseJSON;
		if (json) {
			if (json.errors) {
				var firstKey = Object.keys(json.errors)[0];
				if (firstKey && json.errors[firstKey].length > 0) {
					return json.errors[firstKey][0];
				}
			}
			if (json.message) {
				return json.message;
			}
		}
		return fallback;
	}

	// Contact Inquiry Form
	var contactForm = $('#contact-form');
	if (contactForm.length) {
		var contactMessages = contactForm.find('.ajax-response');

		contactForm.on('submit', function (e) {
			e.preventDefault();

			var submitBtn = contactForm.find('button[type="submit"]');
			var originalText = submitBtn.data('original-text') || submitBtn.text();
			submitBtn.data('original-text', originalText);
			submitBtn.prop('disabled', true).text(submitBtn.data('loading-text') || 'Sending...');

			contactForm.find('.field-error.js-error').remove();
			contactMessages.removeClass('success error').text('');

			$.ajax({
				type: 'POST',
				url: contactForm.attr('action'),
				data: contactForm.serialize(),
				headers: {
					'X-CSRF-TOKEN': csrfToken,
					'Accept': 'application/json'
				}
			})
				.done(function (response) {
					contactMessages.removeClass('error').addClass('success').text(response.message || 'Thank you! Your message has been sent.');
					contactForm[0].reset();
					if ($.fn.niceSelect) {
						contactForm.find('select').niceSelect('update');
					}
				})
				.fail(function (xhr) {
					var json = xhr.responseJSON;
					if (json && json.errors) {
						Object.keys(json.errors).forEach(function (field) {
							var input = contactForm.find('[name="' + field + '"]');
							if (input.length) {
								input.closest('.cn-contactform-input').append(
									$('<span class="field-error js-error"></span>').text(json.errors[field][0])
								);
							}
						});
					}
					contactMessages
						.removeClass('success')
						.addClass('error')
						.text(extractErrorMessage(xhr, 'Oops! Something went wrong. Please check your details and try again.'));
				})
				.always(function () {
					submitBtn.prop('disabled', false).text(originalText);
				});
		});
	}

	// Newsletter Subscription Forms (Home & Inner Footers)
	$('.js-newsletter-form').on('submit', function (e) {
		e.preventDefault();

		var form = $(this);
		var feedback = form.find('.newsletter-feedback');
		var submitBtn = form.find('button[type="submit"]');

		submitBtn.prop('disabled', true);
		feedback.removeClass('success error').text('Subscribing...');

		$.ajax({
			type: 'POST',
			url: form.attr('action'),
			data: form.serialize(),
			headers: {
				'X-CSRF-TOKEN': csrfToken,
				'Accept': 'application/json'
			}
		})
			.done(function (response) {
				feedback.removeClass('error').addClass('success').text(response.message || 'Subscribed! Thank you.');
				if (!response.already_subscribed) {
					form.find('input[name="email"]').val('');
				}
			})
			.fail(function (xhr) {
				feedback
					.removeClass('success')
					.addClass('error')
					.text(extractErrorMessage(xhr, 'Please enter a valid email address and try again.'));
			})
			.always(function () {
				submitBtn.prop('disabled', false);
			});
	});
});
