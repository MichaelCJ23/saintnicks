<?php
/*
 Template Name: Unsubscribe
*/
?>

<?php get_header(); ?>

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
    .trend-report-page .page-gutter, .trend-report-page .form-container, .trend-report-page .col-md-9 { position: relative; z-index: 1; }
    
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
    <div class="page-gutter container-fluid">
        <div class="row">
            <div class="col-md-9">
                <h2 class="text-orange text -text-medium fw-400 lh-1 m-0 pb-15px px-0">Stay in control of your inbox</h2>
                <h1 class="title heading fw-600 m-0 pb-30px px-0">SORRY TO SEE YOU&nbsp;GO</h1>
            </div>

            <div class="form-container">
                <div class="form -dark">
                    <?php echo do_shortcode('[contact-form-7 id="d34a38a" title="Unsubscribe"]'); ?>
                </div>
            </div>
        </div>
    </div>
</section>


<?php get_footer(); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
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
        console.log('CF7 form submitted successfully:', event.detail);
        console.log('Form ID:', event.detail.contactFormId);
        
        // Check if this is the correct form (Trend Report form)
        if (event.detail.contactFormId === 4173 || event.detail.contactFormId === 4196) {
            console.log('Correct form submitted, processing...');
            
            // Hide the form container
            hideForm();
            
            showSuccessMessage('If this was a mistake, you can join our mailing list again below.');
        } else {
            console.log('Form ID mismatch. Expected 4173, got:', event.detail.contactFormId);
        }
    });
    
    function hideForm() {
        const formContainer = document.querySelector('.form');
        if (formContainer) {
            formContainer.style.display = 'none';
            console.log('Form hidden');
        } else {
            console.log('Form container not found');
        }
    }
    
    function showSuccessMessage(customMessage = null) {
        const message = customMessage || 'Your trend report has opened in a new tab.';
        
        // Create success message
        const successMessage = document.createElement('div');
        successMessage.className = 'success-message';
        successMessage.innerHTML = `
            <h2>You're unsubscribed!</h2>
            <p>${message}</p>
        `;
        
        // Replace the form container
        const formContainer = document.querySelector('.form');
        if (formContainer) {
            formContainer.parentNode.replaceChild(successMessage, formContainer);
            console.log('Success message displayed');
        } else {
            console.log('Form container not found for replacement');
        }
    }
});
</script>