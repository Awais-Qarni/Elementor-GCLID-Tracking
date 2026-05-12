/**
 * Elementor GCLID & UTM Tracking
 * Vanilla JS implementation to capture, store, and populate tracking parameters.
 */
(function () {
	'use strict';

	var TrackingManager = {
		paramsToTrack: [
			'gclid',
			'fbclid',
			'msclkid',
			'utm_source',
			'utm_medium',
			'utm_campaign',
			'utm_content',
			'utm_term'
		],
		expiryDays: 90,

		init: function () {
			this.captureParams();
			this.populateFields();
			this.setupListeners();
		},

		getParam: function (p) {
			var match = RegExp('[?&]' + p + '=([^&]*)').exec(window.location.search);
			return match && decodeURIComponent(match[1].replace(/\+/g, ' '));
		},

		getExpiryRecord: function (value) {
			var expiryPeriod = this.expiryDays * 24 * 60 * 60 * 1000;
			var expiryDate = new Date().getTime() + expiryPeriod;

			return {
				value: value,
				expiryDate: expiryDate
			};
		},

		captureParams: function () {
			var self = this;
			var gclsrc = this.getParam('gclsrc');
			
			// Validate gclsrc if present (only applies to Google Ads)
			if (gclsrc && gclsrc.indexOf('aw') === -1) {
				// According to Google documentation, if gclsrc is present but doesn't contain 'aw', 
				// it might not be a valid AdWords click, but we'll still track it just in case,
				// or we can strictly return. We will strictly ignore it if it explicitly fails.
				var gclid = this.getParam('gclid');
				if (gclid) {
					// It's not 'aw', so we skip storing gclid.
					// However, we still want to store other params!
				}
			}

			this.paramsToTrack.forEach(function (param) {
				var val = self.getParam(param);
				
				// Apply gclsrc validation strictly to gclid
				if (param === 'gclid' && gclsrc && gclsrc.indexOf('aw') === -1) {
					return;
				}

				if (val) {
					var record = self.getExpiryRecord(val);
					try {
						localStorage.setItem('egt_' + param, JSON.stringify(record));
					} catch (e) {
						// LocalStorage not available or quota exceeded
						console.warn('EGT: LocalStorage not available for tracking parameters.');
					}
				}
			});
		},

		getStoredParam: function (param) {
			try {
				var recordStr = localStorage.getItem('egt_' + param);
				if (recordStr) {
					var record = JSON.parse(recordStr);
					if (new Date().getTime() < record.expiryDate) {
						return record.value;
					} else {
						// Expired
						localStorage.removeItem('egt_' + param);
					}
				}
			} catch (e) {
				// Parse error or access error
			}
			return null;
		},

		populateFields: function () {
			var fields = document.querySelectorAll('input.egt-tracking-field');
			var self = this;

			if (!fields.length) {
				return;
			}

			fields.forEach(function (field) {
				// Default to what the PHP backend detected
				var paramToUse = field.getAttribute('data-tracking-param') || 'gclid'; 
				
				// Double check from name or ID attributes just in case
				var nameAttr = field.getAttribute('name') || '';
				var idAttr = field.getAttribute('id') || '';
				var combined = (nameAttr + ' ' + idAttr).toLowerCase();

				self.paramsToTrack.forEach(function (param) {
					if (combined.indexOf(param) !== -1) {
						paramToUse = param;
					}
				});

				var val = self.getStoredParam(paramToUse);
				if (val) {
					field.value = val;
					field.setAttribute('value', val); // Helps with Elementor's AJAX serialization
				}
			});
		},

		setupListeners: function () {
			var self = this;
			
			// Use MutationObserver to handle Elementor popups, AJAX form re-renders,
			// or forms loaded dynamically after page load.
			var observer = new MutationObserver(function (mutations) {
				var shouldPopulate = false;
				mutations.forEach(function (mutation) {
					if (mutation.addedNodes && mutation.addedNodes.length > 0) {
						for (var i = 0; i < mutation.addedNodes.length; i++) {
							var node = mutation.addedNodes[i];
							if (node.nodeType === 1) { // Element node
								// Check if the node itself is our field, or if it contains our field
								if (node.classList && node.classList.contains('egt-tracking-field')) {
									shouldPopulate = true;
								} else if (node.querySelector && node.querySelector('.egt-tracking-field')) {
									shouldPopulate = true;
								}
							}
						}
					}
				});

				if (shouldPopulate) {
					self.populateFields();
				}
			});

			observer.observe(document.body, {
				childList: true,
				subtree: true
			});
			
			// Elementor native hook fallbacks for form submissions / rendering
			if (typeof jQuery !== 'undefined') {
				jQuery(document).on('elementor/popup/show', function () {
					self.populateFields();
				});
				jQuery(document).on('elementor_pro/forms/submit_success', function () {
					// Re-populate in case the form resets via AJAX success event
					setTimeout(function() {
						self.populateFields();
					}, 500);
				});
			}
		}
	};

	// Initialize when DOM is ready
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			TrackingManager.init();
		});
	} else {
		TrackingManager.init();
	}

})();
