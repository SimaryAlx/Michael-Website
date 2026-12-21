; (function ($) {
	'use strict';

	function theme_activation() {
		var waitLoad = false,
			ajaxUrl = limestoneAdminLocalize.ajax_url;

		$('.activate-license').on('click', function (e) {
			e.preventDefault();

			if (waitLoad) return;
			waitLoad = true;

			var activationNonce = $(this).closest('.limestone-activation').find('#activation_nonce').val(),
				purchaseCode = $(this).closest('.limestone-activation').find('input[name="purchase_code"]').val(),
				username = $(this).closest('.limestone-activation').find('input[name="username"]').val(),
				userEmail = $(this).closest('.limestone-activation').find('input[name="user_email"]').val(),
				button = $(this);

			$.ajax({
				type: "post",
				cache: false,
				url: ajaxUrl,
				dataType: "json",
				data: {
					action: "theme_activation",
					purchase_code: purchaseCode,
					username: username,
					email: userEmail,
					nonce: activationNonce,
				},
				beforeSend: function () {
					button.addClass('loading');
				},
				error: function (jqXHR, textStatus, errorThrown) { },
				success: function (response) {
					if (response.error == 1) {
						var html = '<div class="notice-validation notice notice-error error" style="display: none;">';
						html += response.message;
						html += '</div>';

						$(button).closest('.limestone-activation').append(html);
						$('.notice-validation').fadeIn();
					}

					if (response.success == 1) {
						var html = '<div class="notice-validation notice notice-success success" style="display: none;">';
						html += response.message;
						html += '</div>';

						$(button).closest('.limestone-activation').append(html);
						$('.notice-validation').fadeIn();

						setTimeout(function () {
							window.location.reload();
						}, 400);
					}

					button.removeClass('loading');
					waitLoad = false;
				},
			});
		});
	}

	function theme_deactivation() {
		var waitLoad = false,
			ajaxUrl = limestoneAdminLocalize.ajax_url;

		$('.deactivate-license').on('click', function (e) {
			e.preventDefault();

			if (waitLoad) return;
			waitLoad = true;

			var deactivationNonce = $(this).closest('.limestone-deactivation').find('#deactivation_nonce').val(),
				token = $(this).closest('.limestone-deactivation').find('input[name="token"]').val(),
				button = $(this);

			$.ajax({
				type: "post",
				cache: false,
				url: ajaxUrl,
				dataType: "json",
				data: {
					action: "theme_deactivation",
					token: token,
					nonce: deactivationNonce,
				},
				beforeSend: function () {
					button.addClass('loading');
				},
				error: function (jqXHR, textStatus, errorThrown) { },
				success: function (response) {
					if (response.error == 1) {
						var html = '<div class="notice-validation notice notice-error error" style="display: none;">';
						html += response.message;
						html += '</div>';

						$(button).closest('.limestone-deactivation').append(html);
						$('.notice-validation').fadeIn();
					}

					if (response.success == 1) {
						var html = '<div class="notice-validation notice notice-success success" style="display: none;">';
						html += response.message;
						html += '</div>';

						$(button).closest('.limestone-deactivation').append(html);
						$('.notice-validation').fadeIn();

						setTimeout(function () {
							window.location.reload();
						}, 400);
					}

					button.removeClass('loading');
					waitLoad = false;
				},
			});
		});
	}

	$(document).ready(function () {
		theme_activation();
		theme_deactivation()
	});

})(jQuery);