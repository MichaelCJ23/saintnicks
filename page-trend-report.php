<?php
/*
 Template Name: Trend Report
*/
?>

<?php get_header(); ?>

<?php 
$pdf = get_field( 'pdf' ); 
$pdf_url = '';

// Handle different ACF field types for the native PDF field
if ($pdf) {
    if (is_array($pdf) && isset($pdf['url'])) {
        $pdf_url = $pdf['url'];
    } elseif (is_string($pdf)) {
        $pdf_url = $pdf;
    } elseif (is_object($pdf) && isset($pdf->url)) {
        $pdf_url = $pdf->url;
    }
}


// New: optional external trend report link overrides the native PDF
$trend_report_link_field = get_field('trend_report_link');

$trend_report_link_url = '';
$trend_report_link_target = '_blank';

if ($trend_report_link_field) {
    if (is_array($trend_report_link_field) && isset($trend_report_link_field['url'])) {
        $trend_report_link_url = $trend_report_link_field['url'];
    } elseif (is_string($trend_report_link_field)) {
        $trend_report_link_url = $trend_report_link_field;
    } elseif (is_object($trend_report_link_field) && isset($trend_report_link_field->url)) {
        $trend_report_link_url = $trend_report_link_field->url;
    }

    if (is_array($trend_report_link_field) && isset($trend_report_link_field['target'])) {
        $trend_report_link_target = $trend_report_link_field['target'];
    } elseif (is_object($trend_report_link_field) && isset($trend_report_link_field->target)) {
        $trend_report_link_target = $trend_report_link_field->target;
    }

    // Default to _self when target is empty
    if (empty($trend_report_link_target)) {
        $trend_report_link_target = '_blank';
    }
}

$download_url = '';
if (!empty($trend_report_link_url)) {
    $download_url = $trend_report_link_url;
} elseif (!empty($pdf_url)) {
    $download_url = $pdf_url;
}
?>

<style>
    .trend-report-page { position: relative; overflow: hidden; }
    .trend-report-page .bg-video {
        position: absolute;
        top: 50%;
        left: 50%;
        min-width: 101%;
        min-height: 101%;
        width: auto;
        height: auto;
        z-index: 0;
        -webkit-transform: translateX(-50%) translateY(-50%);
        transform: translateX(-50%) translateY(-50%);
    }
    .trend-report-page .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #000000;
        z-index: 1;
        pointer-events: none;
    }
    .trend-report-page .page-gutter, .trend-report-page .form-container, .trend-report-page .col-md-9 { position: relative; z-index: 2; }
    
    .trend-report-page .title{
        font-size: 50px;
        line-height: .9;
    }
    
    @media (min-width: 576px) {
        .trend-report-page .title {
            font-size: 70px;
        }
    }
    
    @media (min-width: 992px) {
        .trend-report-page .title {
            font-size: 120px;
        }
    }
    
    @media (min-width: 1200px) {
        .trend-report-page .title {
            font-size: 120px;
        }
    }

    .trend-report-page .form.-dark .wpcf7-form input[type=email]{
        border: 1px solid #ff3503;
        color: #FFFFFF;
        padding: 14px 20px;
        width: 100%!important;
        min-width: auto!important;
        background-color: transparent;
        border-radius: 110px;
        margin: 0;
    }

    @media (min-width: 992px) {
        .trend-report-page .form.-dark .wpcf7-form input[type=email]{
            min-width: 540px!important;
        }
    }

    .trend-report-page .wpcf7-form .wpcf7-acceptance .wpcf7-list-item{
        display: inline!important;
    }

    .trend-report-page .wpcf7-form .wpcf7-acceptance label{
        display: inline!important;
    }

    .trend-report-page .terms{
        font-size: 13px;    
        line-height: 1.3;
        margin-bottom: 0;
    }
    

    .trend-report-page .form.-dark .wpcf7-form input[type=email]::placeholder {
        color: #FFFFFF !important;
        opacity: 1;
    }
    
    .trend-report-page .form.-dark .wpcf7-form input[type=email]::-webkit-input-placeholder {
        color: #FFFFFF !important;
        opacity: 1;
    }
    
    .trend-report-page .form.-dark .wpcf7-form input[type=email]::-moz-placeholder {
        color: #FFFFFF !important;
        opacity: 1;
    }
    
    .trend-report-page .form.-dark .wpcf7-form input[type=email]:-ms-input-placeholder {
        color: #FFFFFF !important;
        opacity: 1;
    }

    .trend-report-page .wpcf7-form .wpcf7-acceptance input[type="checkbox"]:not(:checked) + label {
        color: #ff3503 !important;
        font-weight: bold;
    }

    .trend-report-page .wpcf7-form .wpcf7-acceptance input[type="checkbox"]:checked + label {
        color: #FFFFFF !important;
    }

    /* Only show warning after form validation fails, not on page load */
    .trend-report-page .wpcf7-form.wpcf7-not-valid .wpcf7-acceptance:not(.wpcf7-acceptance-checked)::after {
        content: "Please accept the terms to continue";
        color: #ff3503;
        font-size: 12px;
        display: block;
        margin-top: 5px;
        font-weight: bold;
    }

    /* Hide warning by default */
    .trend-report-page .wpcf7-form .wpcf7-acceptance::after {
        display: none;
    }

    /* Explicit acceptance error element (shown via JS) */
    .trend-report-page .wpcf7-form .acceptance-error {
        color: #ff3503;
        font-size: 18px;
        display: block;
        margin-top: 5px;
        font-weight: bold;
    }

    /* Ensure the pseudo-element warning never shows (we use a real element) */
    .trend-report-page .wpcf7-form.wpcf7-not-valid .wpcf7-acceptance:not(.wpcf7-acceptance-checked)::after {
        display: none !important;
        content: none !important;
    }

    /* Hide CF7 field tips until submit is attempted */
    .trend-report-page .wpcf7-form .wpcf7-not-valid-tip { display: none; }
    .trend-report-page .wpcf7-form.validation-attempted .wpcf7-not-valid-tip { display: block; }

    .trend-report-page .wpcf7-form .wpcf7-submit:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        background-color: #ccc !important;
        border-color: #999 !important;
        color: #666 !important;
    }

    .trend-report-page .wpcf7-form .wpcf7-submit:disabled:hover {
        transform: none !important;
        background-color: #ccc !important;
        border-color: #999 !important;
        color: #666 !important;
    }
    
    /* Custom checkbox styling */
    .trend-report-page .wpcf7-form .wpcf7-acceptance input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        width: 16px;
        height: 16px;
        border: 1px solid #ff3503;
        background-color: transparent;
        cursor: pointer;
        position: relative;
        /* margin-right: 8px; */
    }

    .trend-report-page .wpcf7-form .wpcf7-acceptance .wpcf7-list-item-label{
        top: -2px;
        position: relative;
    }
    
    .trend-report-page .wpcf7-form .wpcf7-acceptance input[type="checkbox"]:checked {
        background-color: #ff3503;
    }
    
    .trend-report-page .wpcf7-form .wpcf7-acceptance input[type="checkbox"]:checked::after {
        content: '✓';
        position: absolute;
        top: -2px;
        left: 2px;
        color: white;
        font-size: 12px;
        font-weight: bold;
    }
    
    .trend-report-page .wpcf7-form .wpcf7-acceptance input[type="checkbox"]:focus {
        outline: 2px solid #ff3503;
        outline-offset: 2px;
    }
</style>

<section class="trend-report-page bg-black vh-100 d-flex justify-content-center align-items-center logo logo-light">
    <?php if ( have_rows( 'background_video' ) ) : ?>
        <?php while ( have_rows( 'background_video' ) ) : the_row(); ?>
            <?php $poster_image = get_sub_field( 'poster_image' ); ?>
            <?php $m4v = get_sub_field( 'm4v' ); ?>
            <?php $webm = get_sub_field( 'webm' ); ?>
            <video class="bg-video" autoplay muted loop playsinline preload="metadata" <?php if ( $poster_image ) : ?>poster="<?php echo esc_url( $poster_image['url'] ); ?>"<?php endif; ?> aria-hidden="true">
                <?php if ( $webm ) : ?>
                    <source src="<?php echo esc_url( $webm['url'] ); ?>" type="video/webm">
                <?php endif; ?>
                <?php if ( $m4v ) : ?>
                    <source src="<?php echo esc_url( $m4v['url'] ); ?>" type="video/mp4">
                <?php endif; ?>
            </video>
            <?php break; // use only the first row as background ?>
        <?php endwhile; ?>
    <?php endif; ?>
    <?php 
    // Get opacity from ACF field (0 to 1, increments of 0.1)
    $opacity = get_field('opacity');
    // Ensure opacity is between 0 and 1, default to 0 if not set
    $opacity = ($opacity !== null && $opacity !== '') ? floatval($opacity) : 0;
    $opacity = max(0, min(1, $opacity)); // Clamp between 0 and 1
    ?>
    <?php 
    // Only show overlay if opacity is greater than 0
    // If opacity is 0, the overlay element won't be rendered at all
    if ($opacity > 0) : ?>
        <div class="video-overlay" style="opacity: <?php echo esc_attr($opacity); ?>;"></div>
    <?php endif; ?>
    <div class="page-gutter container-fluid">
        <div class="row">
            <div class="col-md-9">
                <?php $subtitle = get_field( 'subtitle' ); ?>
                <?php if ($subtitle) : ?>
                    <h2 class="text-orange text -text-medium fw-400 lh-1 m-0 pb-15px px-0"><?php echo $subtitle; ?></h2>
                <?php endif; ?>
                <?php $title = get_field( 'title' ); ?>
                <?php if ($title) : ?>
                    <h1 class="title heading fw-600 m-0 pb-30px px-0"><?php echo $title; ?></h1>
                <?php endif; ?>
            </div>

            <div class="form-container">
                <div class="form -dark">
                    <?php 
                    $form_shortcode = get_field('form_shortcode');
                    if ($form_shortcode) {
                        echo do_shortcode($form_shortcode);
                    } else {
                        // Fallback message if ACF field is not set
                        echo '<p class="text-white">Form Shortcode needs adding...</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>


<?php get_footer(); ?>

<script>
// Wrap everything in try-catch to prevent errors in other scripts from blocking execution
(function() {
    'use strict';
    
    try {
        // Immediate check - runs as soon as script loads (before DOMContentLoaded)
        console.log('Trend Report script loading...');

        // Store PDF URL globally so it's always available
        <?php if ($download_url) : ?>
        const TREND_REPORT_PDF_URL = '<?php echo esc_url($download_url); ?>';
        const TREND_REPORT_TARGET = '<?php echo esc_js($trend_report_link_target); ?>';
        console.log('Trend Report PDF URL loaded:', TREND_REPORT_PDF_URL, '(Page ID: <?php echo get_the_ID(); ?>)');
        <?php else : ?>
        const TREND_REPORT_PDF_URL = null;
        const TREND_REPORT_TARGET = '_blank';
        console.error('Trend Report PDF URL not available - ACF field may not be set on this page (Page ID: <?php echo get_the_ID(); ?>)');
        <?php endif; ?>

        document.addEventListener('DOMContentLoaded', function() {
            try {
                console.log('Trend Report DOMContentLoaded fired');
    
    // Ensure submit is enabled and validate acceptance only on submit
    const cf7Form = document.querySelector('.trend-report-page .wpcf7 form, .trend-report-page .wpcf7-form');
    if (cf7Form) {
        // Disable native HTML5 realtime validation UI; we validate on submit instead
        cf7Form.setAttribute('novalidate', 'novalidate');
        const submitButton = cf7Form.querySelector('input[type="submit"], button[type="submit"]');
        const acceptanceWrapper = cf7Form.querySelector('.wpcf7-acceptance');
        const acceptanceCheckbox = acceptanceWrapper ? acceptanceWrapper.querySelector('input[type="checkbox"]') : null;
        let disableLockedByAcceptance = false;

        if (submitButton) {
            // Keep submit enabled on load
            submitButton.removeAttribute('disabled');
            submitButton.removeAttribute('aria-disabled');
            submitButton.classList.remove('disabled');
        }

        function showAcceptanceError(options) {
            const shouldLock = !options || options.lockSubmit !== false;
            if (!acceptanceWrapper) return;
            cf7Form.classList.add('validation-attempted');
            if (!acceptanceWrapper.parentNode) return;
            let errorEl = acceptanceWrapper.parentNode.querySelector('.acceptance-error');
            if (!errorEl) {
                errorEl = document.createElement('div');
                errorEl.className = 'acceptance-error';
                errorEl.textContent = 'Please accept the terms to continue';
                // Insert directly after the acceptance wrapper
                if (acceptanceWrapper.nextSibling) {
                    acceptanceWrapper.parentNode.insertBefore(errorEl, acceptanceWrapper.nextSibling);
                } else {
                    acceptanceWrapper.parentNode.appendChild(errorEl);
                }
            }
            cf7Form.classList.add('wpcf7-not-valid');
            if (acceptanceCheckbox) {
                acceptanceCheckbox.setAttribute('aria-invalid', 'true');
                acceptanceCheckbox.focus();
            }
            // Optionally lock and disable submit until acceptance is checked
            if (shouldLock) {
                disableLockedByAcceptance = true;
                if (submitButton) {
                    submitButton.setAttribute('disabled', 'disabled');
                    submitButton.setAttribute('aria-disabled', 'true');
                    submitButton.classList.add('disabled');
                }
            }
        }

        function clearAcceptanceError() {
            if (!acceptanceWrapper) return;
            if (!acceptanceWrapper.parentNode) return;
            const errorEl = acceptanceWrapper.parentNode.querySelector('.acceptance-error');
            if (errorEl) {
                errorEl.remove();
            }
            cf7Form.classList.remove('wpcf7-not-valid');
            cf7Form.classList.remove('validation-attempted');
            if (acceptanceCheckbox) {
                acceptanceCheckbox.removeAttribute('aria-invalid');
            }
            // Unlock and re-enable submit
            disableLockedByAcceptance = false;
            if (submitButton) {
                submitButton.removeAttribute('disabled');
                submitButton.removeAttribute('aria-disabled');
                submitButton.classList.remove('disabled');
            }
        }

        if (acceptanceCheckbox) {
            cf7Form.addEventListener('submit', function(e) {
                if (!acceptanceCheckbox.checked) {
                    e.preventDefault();
                    showAcceptanceError({ lockSubmit: true });
                } else {
                    clearAcceptanceError();
                }
            });

            acceptanceCheckbox.addEventListener('change', function() {
                if (acceptanceCheckbox.checked) {
                    clearAcceptanceError();
                }
            });
        }

        // Show acceptance hint when leaving the email field (blur), without locking submit
        const emailInput = cf7Form.querySelector('input[type="email"]');
        if (emailInput && acceptanceCheckbox) {
            emailInput.addEventListener('blur', function() {
                if (!acceptanceCheckbox.checked) {
                    showAcceptanceError({ lockSubmit: false });
                }
            });
        }

        // Removed disabled-button click capture to avoid interference; we validate on submit only
    }
    
    // Listen for Contact Form 7 submission success
    document.addEventListener('wpcf7mailsent', function(event) {
        // Check if this is the correct form (Trend Report form)
        //if (event.detail.contactFormId === 4173 || event.detail.contactFormId === 4174) {
            // Wait a moment for CF7 to finish its own success message
            setTimeout(function() {
                // Get the final download URL
                const pdfUrl = TREND_REPORT_PDF_URL;
                const target = TREND_REPORT_TARGET;
                
                if (pdfUrl) {
                    // Try to open PDF automatically
                    setTimeout(function() {
                        const opened = window.open(pdfUrl, target);
                        
                        // If pop-up was blocked, log it (link will still be shown as fallback)
                        if (!opened || opened.closed || typeof opened.closed === 'undefined') {
                            console.warn('Pop-up may have been blocked. PDF link will be shown in success message.');
                        }
                    }, 100);
                    
                    // Show success message with prominent link for user to click (as fallback)
                    showSuccessMessage('Your playbook has opened in a new tab.', pdfUrl, target);
                } else {
                    showSuccessMessage('Thank you! Your form has been submitted successfully.');
                }
            }, 300);
        //}
    });
    
    function showSuccessMessage(customMessage, pdfUrl, target) {
        try {
            const message = customMessage || 'Your playbook has opened in a new tab.';
            
            // Try multiple selectors to find the form container
            let formContainer = document.querySelector('.trend-report-page .form-container .form');
            if (!formContainer) {
                formContainer = document.querySelector('.trend-report-page .form');
            }
            if (!formContainer) {
                formContainer = document.querySelector('.form-container .form');
            }
            if (!formContainer) {
                formContainer = document.querySelector('.form');
            }
            
            if (!formContainer) {
                const formContainerParent = document.querySelector('.form-container');
                if (formContainerParent) {
                    // Create success message
                    const successMessage = document.createElement('div');
                    if (successMessage) {
                        successMessage.className = 'success-message';
                        successMessage.style.color = '#fff';
                        successMessage.style.padding = '20px';
                        
                        if (pdfUrl) {
                            const pdfLink = `<a class="button-with-arrow" href="${pdfUrl}" target="${target || '_blank'}" transition: all 0.3s ease;">VIEW PLAYBOOK</a>`;
                            successMessage.innerHTML = `
                                <h2 style="color: #fff; margin-bottom: 15px;">Thank you.</h2>
                                <p class="pb-30px px-0" style="color: #fff; margin-bottom: 20px; font-size: 16px;">${message}</p>
                                <p class="pb-20px" style="color: #fff; margin-bottom: 15px; font-size: 16px;">If it didn't, click below:</p>
                                <div style="text-align: left;">
                                    ${pdfLink}
                                </div>
                            `;
                        } else {
                            successMessage.innerHTML = `
                                <h2 style="color: #fff; margin-bottom: 15px;">Thank you.</h2>
                                <p style="color: #fff;">${message}</p>
                            `;
                        }
                        
                        formContainerParent.innerHTML = '';
                        formContainerParent.appendChild(successMessage);
                        return;
                    }
                }
                console.error('Could not find any form container!');
                return;
            }
            
            // Create success message
            const successMessage = document.createElement('div');
            if (!successMessage) {
                console.error('Failed to create success message element');
                return;
            }
            successMessage.className = 'success-message';
            successMessage.style.color = '#fff';
            successMessage.style.padding = '20px';
            
            if (pdfUrl) {
                const pdfLink = `<a class="button-with-arrow" href="${pdfUrl}" target="${target || '_blank'}">VIEW PLAYBOOK</a>`;
                successMessage.innerHTML = `
                    <h2 style="color: #fff; margin-bottom: 15px;">Thank you.</h2>
                    <p class="pb-30px" style="color: #fff; margin-bottom: 20px; font-size: 16px;">${message}</p>
                    <p class="pb-20px" style="color: #fff; margin-bottom: 15px; font-size: 16px;">If it didn't, click below:</p>
                    <div style="text-align: left;">
                        ${pdfLink}
                    </div>
                `;
            } else {
                successMessage.innerHTML = `
                    <h2 style="color: #fff; margin-bottom: 15px;">Thank you!</h2>
                    <p style="color: #fff;">${message}</p>
                `;
            }
        
            // Replace the form container content
            if (formContainer) {
                formContainer.innerHTML = '';
                formContainer.appendChild(successMessage);
            } else {
                console.error('Form container is null, cannot append success message');
            }
        } catch(error) {
            console.error('Trend Report: Error in showSuccessMessage:', error);
        }
    }
            } catch(error) {
                console.error('Trend Report: Error in DOMContentLoaded handler:', error);
            }
        });
    } catch(error) {
        console.error('Trend Report: Error initializing script:', error);
    }
})();
</script>