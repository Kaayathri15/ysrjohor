@extends('layouts.app')

@section('title', 'Partner With Us')
@section('description', 'Explore opportunities to collaborate with us and make a meaningful impact in the community.')

@push('styles')
    <style>
        .page-header {
            position: relative;
            padding: 170px 0 172px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
            z-index: 1;
        }

        .page-header__bg {
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            background-attachment: scroll;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            z-index: -1;
        }

        .page-header__inner {
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .page-header__inner h2 {
            color: #fff;
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .thm-breadcrumb {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .thm-breadcrumb li {
            color: #fff;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .thm-breadcrumb li a {
            color: #fff;
            text-decoration: none;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .sec-title.center {
            text-align: center;
        }

        .sec-title__tagline.center {
            justify-content: center;
        }

        .sec-title__tagline.center .left-line,
        .sec-title__tagline.center .right-line {
            flex: 1;
            height: 1px;
            background-color: #ddd;
        }

        .sec-title__tagline.center .text {
            padding: 0 20px;
        }

        .form-section-title {
            font-size: 18px;
            font-weight: 600;
            margin: 30px 0 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }

        .contact-one__form {
            max-width: 900px;
            margin: 0 auto;
        }

        .select-box .radio-inline {
            display: flex !important;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            line-height: 1.4;
        }

        .select-box .radio-inline input {
            margin: 0;
        }

        .input-error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 6px;
            display: block;
        }

        .input-box input,
        .input-box textarea,
        .input-box select {
            color: #222 !important;
            background-color: #ffffff00 !important;
        }

        .input-box input::placeholder,
        .input-box textarea::placeholder {
            color: #999 !important;
        }

        .nice-select {
            color: #999 !important;
        }

        .custom-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            animation: fadeIn 0.3s ease;
        }

        .custom-alert.success {
            background-color: #e6f4ea;
            color: #1e7e34;
            border-left: 5px solid #28a745;
        }

        .custom-alert .icon {
            font-weight: bold;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .file-box {
            width: 100%;
        }

        .custom-file input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
            pointer-events: none;
        }

        .custom-file input[type="file"] {
            display: none;
        }

        /* BUTTON */
        .file-btn {
            background: #e63946;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            white-space: nowrap;

            position: relative;
            z-index: 2;

        }

        /* FILE TEXT */
        .file-text {
            font-size: 13px;
            color: #555;
            max-width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* PREVIEW */
        .file-preview {
            margin-top: 8px;
            font-size: 12px;
            padding: 6px 10px;
            border-radius: 6px;
            display: none;
        }

        /* STATES */
        .file-preview.success {
            background: #e6f9f0;
            color: #0f5132;
        }

        .file-preview.error {
            background: #f8d7da;
            color: #842029;
        }
    </style>
@endpush

@section('content')
    <!--Start Page Header-->
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg)">
        </div>
        <div class="shape1 float-bob-x"><img src="assets/images/shapes/page-header-shape1.png" alt=""></div>
        <div class="shape2"><img src="assets/images/shapes/page-header-shape2.png" alt=""></div>
        <div class="container">
            <div class="page-header__inner">
                <h2 class="wow fadeInDown" data-wow-duration="1500ms">Partner With Us</h2>
                <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                    <li><a href="index.html">Home</a></li>
                    <li>/</li>
                    <li>Get Involved</li>
                    <li>/</li>
                    <li>Partner</li>
                </ul>
            </div>
        </div>
    </section>
    <!--End Page Header-->

    <!--End About Two-->
    <section class="about-two">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="about-two__img">
                        <div class="shape2 rotate-me"><img src="assets/images/shapes/about-v2-shape2.png" alt="">
                        </div>

                        <div class="about-two__img-list1" style="display: block; text-align: center;">
                            <img src="assets/images/new/partner.jpg" alt="Strategic Partnership"
                                style="border-radius: 20px; max-width: 100%;">
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="about-two__content">
                        <div class="sec-title sec-title-animation animation-style2">
                            <div class="sec-title__tagline">
                                <div class="left-line"></div>
                                <div class="text">
                                    <h4>Strategic Collaboration</h4>
                                </div>
                            </div>
                            <h2 class="sec-title__title title-animation">Corporate & NGO <br> Partnerships</h2>
                        </div>
                        <div class="about-two__content-text1">
                            <p>We actively collaborate with strategic partners to create <strong>"impactful programs
                                    for sustainable community enrichment."</strong></p>
                            <br>
                            <p>We are proud to work with government bodies like <strong>MITRA</strong> and community
                                NGOs. If your organization shares our vision of an empowered and united Johor, we
                                invite you to connect with us.</p>
                        </div>

                        <div class="about-two__content-text2">
                            <ul class="row">
                                <li class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="about-two__content-text2-single">
                                        <div class="icon-box"><span class="icon-team"></span></div>
                                        <div class="content-box">
                                            <h3>Collaborate</h3>
                                            <p>Pool resources for greater impact.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="about-two__content-text2-single">
                                        <div class="icon-box"><span class="icon-global"></span></div>
                                        <div class="content-box">
                                            <h3>Expand Reach</h3>
                                            <p>Serve more communities together.</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-one">
        <div class="contact-one__bg" style="background-image: url(assets/images/backgrounds/contact-v1-bg.png);">
        </div>
        <div class="shape1"><img src="assets/images/shapes/contact-v1-shape1.png" alt=""></div>
        <div class="container">
            <div class="contact-one__inner clearfix">
                <div class="contact-one__form wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Connect With Us</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">Explore Opportunities
                        </h2>
                    </div>


                    <div id="form-success" class="custom-alert success d-none">
                        <span class="icon">✔</span>
                        <span class="message"></span>
                    </div>

                    <form method="POST" enctype="multipart/form-data" id="partnerForm"
                        class="contact-form-validated contact-one__form-box">
                        @csrf

                        <div class="row">

                            <!-- ================= AGENCY ================= -->
                            <div class="col-xl-12">
                                <h4 class="form-section-title">Agency Information</h4>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <input type="text" name="agency_name" placeholder="Agency Name *">
                                    <span class="input-error"></span>
                                </div>

                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <input type="text" name="ssm_number" placeholder="SSM Number *">
                                    <span class="input-error"></span>

                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <select name="organization_type">
                                        <option value="">Organization Type *</option>
                                        <option>Private Limited/Sdn Bhd</option>
                                        <option>Enterprise</option>
                                        <option>NGO/Persatuan</option>
                                        <option>Social Enterprise</option>
                                    </select>
                                </div>
                                <span class="input-error"></span>

                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <input type="text" name="years_in_operation" placeholder="Years in Operation *">
                                    <span class="input-error"></span>

                                </div>
                            </div>

                            <div class="col-xl-12">
                                <div class="input-box">
                                    <textarea name="office_address" placeholder="Office Address *"></textarea>
                                    <span class="input-error"></span>

                                </div>

                            </div>

                            <div class="col-xl-12">
                                <div class="input-box">
                                    <input type="text" name="website_url" placeholder="Website (Optional)">
                                    <span class="input-error"></span>

                                </div>
                            </div>

                            <!-- ================= CONTACT ================= -->
                            <div class="col-xl-12">
                                <h4 class="form-section-title">Contact Person</h4>
                            </div>

                            <div class="col-xl-4">
                                <div class="input-box">
                                    <input type="text" name="contact_person" placeholder="Name *">
                                    <span class="input-error"></span>

                                </div>
                            </div>

                            <div class="col-xl-4">
                                <div class="input-box">
                                    <input type="text" name="contact_phone" placeholder="Phone (Numbers Only) *">
                                    <span class="input-error"></span>

                                </div>

                            </div>

                            <div class="col-xl-4">
                                <div class="input-box">
                                    <input type="email" name="contact_email" placeholder="Email *">
                                    <span class="input-error"></span>

                                </div>
                            </div>

                            <!-- ================= SERVICES ================= -->
                            <div class="col-xl-12">
                                <h4 class="form-section-title">Services & Capacity</h4>
                            </div>

                            <div class="col-xl-12">
                                <div class="input-box">
                                    <label class="form-label">Core Services *</label>
                                    <div class="checkbox-group">
                                        <label><input type="checkbox" name="core_services[]" value="IT"> IT</label>
                                        <label><input type="checkbox" name="core_services[]" value="Marketing">
                                            Marketing</label>
                                        <label><input type="checkbox" name="core_services[]" value="Training">
                                            Training</label>
                                        <label><input type="checkbox" name="core_services[]" value="Events">
                                            Events</label>
                                        <label><input type="checkbox" name="core_services[]" value="Legal/Financial">
                                            Legal/Financial</label>
                                    </div>
                                    <span class="input-error"></span>

                                </div>
                            </div>

                            <div class="col-xl-12">
                                <div class="input-box">
                                    <textarea name="target_experience" placeholder="Target Beneficiary Experience *"></textarea>
                                </div>
                                <span class="input-error"></span>

                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <input type="text" name="staff_count" placeholder="Staff Count *">
                                    <span class="input-error"></span>

                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <select name="partnership_category">
                                        <option value="">Partnership Category *</option>
                                        <option>Service Provider</option>
                                        <option>Implementation Partner</option>
                                        <option>Funding/Sponsorship</option>
                                        <option>Strategic Partner</option>
                                    </select>
                                    <span class="input-error"></span>

                                </div>

                            </div>

                            <div class="col-xl-12">
                                <div class="input-box">
                                    <textarea name="proposed_contribution" placeholder="Proposed Contribution *"></textarea>
                                    <span class="input-error"></span>

                                </div>
                            </div>

                            <!-- ================= GEO ================= -->
                            <div class="col-xl-12">
                                <h4 class="form-section-title">Geographic Coverage</h4>
                            </div>

                            <div class="col-xl-12">
                                <div class="input-box">
                                    <div class="checkbox-group">
                                        <label><input type="checkbox" name="geographic_coverage[]" value="Johor Bahru">
                                            Johor Bahru</label>
                                        <label><input type="checkbox" name="geographic_coverage[]" value="Skudai">
                                            Skudai</label>
                                    </div>
                                    <span class="input-error"></span>

                                </div>

                            </div>

                            <!-- ================= COMPLIANCE ================= -->
                            <div class="col-xl-12">
                                <h4 class="form-section-title">Compliance & Declaration</h4>
                            </div>

                            <div class="col-xl-12">
                                <div class="input-box">
                                    <textarea name="csr_track_record" placeholder="CSR Track Record *"></textarea>
                                    <span class="input-error"></span>

                                </div>
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="input-box">
                                <textarea name="conflict_of_interest" placeholder="Conflict of Interest *"></textarea>
                                <span class="input-error"></span>

                            </div>
                        </div>

                        <!-- ================= FILES ================= -->
                        <div class="col-xl-12">
                            <h4 class="form-section-title">Documents</h4>
                        </div>

                        <!-- PROFILE -->
                        <div class="col-xl-4">
                            <div class="input-box file-box">
                                <label>Company Profile (PDF) *</label>

                                <div class="custom-file">
                                    <input type="file" name="profile_document_path" accept=".pdf">
                                    <button type="button" class="file-btn">Choose File</button>
                                </div>

                                <div class="file-preview"></div>
                            </div>
                        </div>

                        <!-- SSM -->
                        <div class="col-xl-4">
                            <div class="input-box file-box">
                                <label>SSM Document (PDF) *</label>

                                <div class="custom-file">
                                    <input type="file" name="ssm_document_path" accept=".pdf">
                                    <button type="button" class="file-btn">Choose File</button>
                                </div>

                                <div class="file-preview"></div>
                            </div>
                        </div>

                        <!-- AUDIT -->
                        <div class="col-xl-4">
                            <div class="input-box file-box">
                                <label>Audit Report (Optional)</label>

                                <div class="custom-file">
                                    <input type="file" name="audit_document_path" accept=".pdf">
                                    <button type="button" class="file-btn">Choose File</button>

                                </div>

                                <div class="file-preview"></div>
                            </div>
                        </div>

                        <!-- ================= AGREEMENT ================= -->
                        <div class="col-xl-12">
                            <div class="checkbox-group">
                                <label><input type="checkbox" name="authorized_signatory" value="1">
                                    Authorized Signatory</label>
                                <label><input type="checkbox" name="pdpa_consent" value="1"> PDPA
                                    Consent</label>
                            </div>
                        </div>

                        <!-- SUBMIT -->
                        <div class="col-xl-12">
                            <div class="contact-page__form-btn">
                                <button type="submit" class="thm-btn">
                                    Submit Application <span class="icon-diagonal-arrow1"></span>
                                </button>
                            </div>
                        </div>

                </div>
                </form>
                <div class="result"></div>
            </div>
        </div>
        </div>
    </section>

@endsection
@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" async defer>
    </script>

    <script>
        $(document).ready(function() {

            // ================= CLEAR ERRORS =================
            function clearErrors() {
                $('.input-error').text('').hide();
                $('input, textarea, select').removeClass('is-invalid');
            }

            // ================= SHOW ERROR =================
            function showError(input, message) {

                let container = input.closest('.input-box');

                if (!container.length) {
                    container = input.closest('div');
                }

                let errorSpan = container.find('.input-error');

                if (errorSpan.length) {
                    errorSpan.text(message).css('display', 'block');
                }

                input.addClass('is-invalid');
            }

            // ================= VALIDATE FORM =================
            function validateForm() {

                let isValid = true;

                clearErrors();

                // ================= TEXT INPUTS =================
                function validateField(name, message = 'This field is required') {
                    let input = $('[name="' + name + '"]');

                    if (!input.val() || input.val().trim() === '') {
                        showError(input, message);
                        isValid = false;
                    }
                }

                validateField('agency_name');
                validateField('ssm_number');
                validateField('organization_type');
                validateField('years_in_operation');
                validateField('office_address');
                validateField('contact_person');
                validateField('contact_phone');
                validateField('contact_email');
                validateField('target_experience');
                validateField('staff_count');
                validateField('partnership_category');
                validateField('proposed_contribution');
                validateField('csr_track_record');
                validateField('conflict_of_interest');

                // ================= PHONE VALIDATION =================
                let phone = $('[name="contact_phone"]');
                if (phone.val() && !/^[0-9]+$/.test(phone.val())) {
                    showError(phone, 'Phone must contain numbers only');
                    isValid = false;
                }

                // ================= EMAIL VALIDATION =================
                let email = $('[name="contact_email"]');
                if (email.val() && !/^\S+@\S+\.\S+$/.test(email.val())) {
                    showError(email, 'Invalid email format');
                    isValid = false;
                }

                // ================= NUMBER VALIDATION =================
                let years = $('[name="years_in_operation"]');
                if (years.val() && parseInt(years.val()) < 0) {
                    showError(years, 'Must be 0 or more');
                    isValid = false;
                }

                // ================= CHECKBOX GROUPS =================
                if ($('[name="core_services[]"]:checked').length === 0) {
                    let group = $('[name="core_services[]"]').closest('.input-box');
                    group.find('.input-error').text('Select at least one service').show();
                    isValid = false;
                }

                if ($('[name="geographic_coverage[]"]:checked').length === 0) {
                    let group = $('[name="geographic_coverage[]"]').closest('.input-box');
                    group.find('.input-error').text('Select at least one area').show();
                    isValid = false;
                }

                // ================= FILE VALIDATION =================
                function validateFile(name, required = true) {

                    let input = $('[name="' + name + '"]')[0];
                    let file = input.files[0];

                    let container = $(input).closest('.input-box');
                    let errorSpan = container.find('.input-error');

                    if (!file) {
                        if (required) {
                            errorSpan.text('File is required').show();
                            isValid = false;
                        }
                        return;
                    }

                    // TYPE
                    if (file.type !== 'application/pdf') {
                        errorSpan.text('Only PDF allowed').show();
                        isValid = false;
                    }

                    // SIZE (5MB)
                    if (file.size > 5 * 1024 * 1024) {
                        errorSpan.text('Max file size is 5MB').show();
                        isValid = false;
                    }
                }

                validateFile('profile_document_path', true);
                validateFile('ssm_document_path', true);
                validateFile('audit_document_path', false);

                // ================= AGREEMENTS =================
                if (!$('[name="authorized_signatory"]').is(':checked')) {
                    let group = $('[name="authorized_signatory"]').closest('.input-box');
                    group.find('.input-error').text('Required').show();
                    isValid = false;
                }

                if (!$('[name="pdpa_consent"]').is(':checked')) {
                    let group = $('[name="pdpa_consent"]').closest('.input-box');
                    group.find('.input-error').text('Required').show();
                    isValid = false;
                }

                return isValid;
            }

            // ================= FILE BUTTON CLICK =================
            $(document).on('click', '.file-btn', function(e) {
                e.preventDefault();

                let input = $(this).closest('.custom-file').find('input[type="file"]')[0];

                if (input) {
                    input.click();
                }
            });

            // ================= FILE PREVIEW =================
            $(document).on('change', 'input[type="file"]', function() {

                let input = this;
                let file = input.files[0];
                let preview = $(this).closest('.file-box').find('.file-preview');

                preview.removeClass('success error').hide().html('');

                if (!file) return;

                let fileName = file.name;
                let fileSize = (file.size / 1024 / 1024).toFixed(2);

                // TYPE CHECK
                if (file.type !== 'application/pdf') {
                    preview.addClass('error').text('❌ Only PDF allowed').fadeIn();
                    input.value = '';
                    return;
                }

                // SIZE CHECK
                if (file.size > 5 * 1024 * 1024) {
                    preview.addClass('error').text('❌ Max 5MB').fadeIn();
                    input.value = '';
                    return;
                }

                preview
                    .addClass('success')
                    .html(`✔ ${fileName} (${fileSize} MB)`)
                    .fadeIn();
            });

            // ================= FORM SUBMIT =================
            $('#partnerForm').on('submit', function(e) {
                e.preventDefault();

                // VALIDATE FIRST
                if (!validateForm()) {
                    return;
                }

                let form = $(this)[0];
                let formData = new FormData(form);

                $.ajax({
                    url: "{{ route('partner.store') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,

                    beforeSend: function() {
                        $('button[type="submit"]').text('Submitting...').prop('disabled', true);
                    },

                    success: function(res) {

                        $('#form-success .message').text(res.message);
                        $('#form-success').removeClass('d-none');

                        $('#partnerForm')[0].reset();
                        $('.file-preview').hide().html('');

                        $('html, body').animate({
                            scrollTop: $('#form-success').offset().top - 100
                        }, 500);
                    },

                    error: function(xhr) {

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function(key, value) {

                                let input = $('[name="' + key + '"], [name="' + key +
                                    '[]"]');

                                showError(input, value[0]);
                            });

                        } else {
                            alert('Something went wrong');
                        }
                    },

                    complete: function() {
                        $('button[type="submit"]').text('Submit Application').prop('disabled',
                            false);
                    }
                });
            });

        });
    </script>
@endpush
