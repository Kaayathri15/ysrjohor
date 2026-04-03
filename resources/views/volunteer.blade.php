@extends('layouts.app')

@section('title', 'Become a Volunteer')
@section('description', 'Join our team of dedicated volunteers making a difference in the community.')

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


        .has-placeholder {
            color: #6c757d;
        }

        .has-placeholder.active {
            color: #222;
        }

        /* For nice-select plugin */
        .nice-select.has-placeholder .current {
            color: #999;
        }

        .nice-select.has-placeholder.active .current {
            color: #222;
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
    </style>
@endpush


@section('content')

    <!--Start Page Header-->
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg)">
        </div>
        <div class="shape1 float-bb-x"><img src="assets/images/shapes/page-header-shape1.png" alt=""></div>
        <div class="shape2"><img src="assets/images/shapes/page-header-shape2.png" alt=""></div>
        <div class="container">
            <div class="page-header__inner">
                <h2 class="wow fadeInDown" data-wow-duration="1500ms">Become a Volunteer</h2>
                <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                    <li><a href="index.html">Home</a></li>
                    <li>/</li>
                    <li>Get Involved</li>
                    <li>/</li>
                    <li>Volunteer</li>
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
                            <img src="assets/images/new/volunteer.jpg" alt="Volunteers in Action"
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
                                    <h4>Join Our Mission</h4>
                                </div>
                            </div>
                            <h2 class="sec-title__title title-animation">Give the Gift of Your <br> Time & Talent
                            </h2>
                        </div>
                        <div class="about-two__content-text1">
                            <p>We welcome the support of <strong>Bangsa Johor</strong>. Our mission is fueled not
                                just by funds, but by the hands and hearts of our community.</p>
                            <br>
                            <p>If you are passionate about uplifting the Indian community and wish to volunteer your
                                time or professional skills for our events and programs, we want to hear from you.
                                Your time is valuable, and your skills can change lives.</p>
                        </div>

                        <div class="about-two__content-text2">
                            <ul class="row">
                                <li class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="about-two__content-text2-single">
                                        <div class="icon-box"><span class="icon-solidarity"></span></div>
                                        <div class="content-box">
                                            <h3>Community</h3>
                                            <p>Connect with like-minded change-makers.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="about-two__content-text2-single">
                                        <div class="icon-box"><span class="icon-checked"></span></div>
                                        <div class="content-box">
                                            <h3>Impact</h3>
                                            <p>See the direct result of your service.</p>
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
                                <h4>Register with US</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">Explore Opportunities
                        </h2>
                    </div>
                    <div id="form-success" class="custom-alert success d-none">
                        <span class="icon">✔</span>
                        <span class="message"></span>
                    </div>
                    <form class="contact-form-validated contact-one__form-box" method="POST"
                        action="{{ route('volunteer.store') }}" novalidate>
                        @csrf

                        <div class="row">

                            {{-- ================= PERSONAL ================= --}}
                            <div class="col-12">
                                <h4 class="form-section-title">Personal Information</h4>
                            </div>

                            @foreach ([['name' => 'name', 'placeholder' => 'Full Name*'], ['name' => 'email', 'placeholder' => 'Email Address*'], ['name' => 'phone_no', 'placeholder' => 'Phone Number*']] as $field)
                                <div class="col-xl-4 col-md-6">
                                    <div class="input-box">
                                        <input type="text" name="{{ $field['name'] }}"
                                            placeholder="{{ $field['placeholder'] }}">
                                        <span class="input-error"></span>
                                    </div>
                                </div>
                            @endforeach

                            <div class="col-12">
                                <div class="input-box">
                                    <label>Gender*</label>
                                    <div class="radio-group">
                                        <label><input type="radio" name="gender" value="Male"> Male</label>
                                        <label><input type="radio" name="gender" value="Female"> Female</label>
                                    </div>
                                    <span class="input-error"></span>
                                </div>
                            </div>

                            {{-- ================= AVAILABILITY ================= --}}
                            <div class="col-12">
                                <h4 class="form-section-title">Availability & Background</h4>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <label>Availability*</label>
                                    <div class="radio-group">
                                        <label><input type="radio" name="availability" value="Weekend"> Weekend</label>
                                        <label><input type="radio" name="availability" value="Weekdays">
                                            Weekdays</label>
                                    </div>
                                    <span class="input-error"></span>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <label>Physical Disability*</label>
                                    <div class="radio-group">
                                        <label><input type="radio" name="has_physical_disability" value="1">
                                            Yes</label>
                                        <label><input type="radio" name="has_physical_disability" value="0">
                                            No</label>
                                    </div>
                                    <span class="input-error"></span>
                                </div>
                            </div>

                            <div class="col-12 d-none" id="disability_details_box">
                                <div class="input-box">
                                    <textarea name="disability_details" placeholder="Please describe..."></textarea>
                                    <span class="input-error"></span>
                                </div>
                            </div>

                            {{-- ================= EMPLOYMENT ================= --}}
                            <div class="col-xl-6">
                                <div class="input-box">
                                    <label>Employment Status*</label>
                                    <select name="employment_status">
                                        <option value="" selected disabled>Select employment</option>
                                        <option value="Employee">Employee</option>
                                        <option value="Student">Student</option>
                                        <option value="Others">Others</option>
                                    </select>
                                    <span class="input-error"></span>
                                </div>
                            </div>
                            <div class="col-xl-6">

                            </div>
                            <div class="col-xl-6 d-none" id="other_employment_box">
                                <div class="input-box">
                                    <input type="text" name="other_employment_status" placeholder="Specify Other">
                                    <span class="input-error"></span>
                                </div>
                            </div>
                            <div class="col-12">

                            </div>
                            <div class="col-xl-6 ">
                                <div class="input-box">
                                    <input type="text" name="job_title" placeholder="Job Title">
                                    <span class="input-error"></span>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <input type="text" name="company" placeholder="Company Name">
                                    <span class="input-error"></span>
                                </div>
                            </div>
                            {{-- ================= ADDRESS ================= --}}
                            <div class="col-12">
                                <h4 class="form-section-title">Address</h4>
                            </div>

                            <div class="col-12">
                                <div class="input-box">
                                    <textarea name="address_1" placeholder="Full Address*"></textarea>
                                    <span class="input-error"></span>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <input type="text" name="postcode" placeholder="Postcode*">
                                    <span class="input-error"></span>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <input type="text" name="district" placeholder="District*">
                                    <span class="input-error"></span>
                                </div>
                            </div>

                            {{-- ================= INTEREST ================= --}}
                            <div class="col-12">
                                <h4 class="form-section-title">Interests</h4>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <label>Area of Interest*</label>
                                    <div class="checkbox-group">
                                        <label><input type="checkbox" name="areas_of_interest[]" value="Event">
                                            Event</label>
                                        <label><input type="checkbox" name="areas_of_interest[]" value="Education">
                                            Education</label>
                                        <label><input type="checkbox" name="areas_of_interest[]" value="Others">
                                            Others</label>
                                    </div>
                                    <span class="input-error"></span>
                                </div>

                                <div class="d-none mt-2" id="other_interest_box">
                                    <div class="input-box">
                                        <input type="text" name="other_interests" placeholder="Specify Other">
                                        <span class="input-error"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6">
                                <div class="input-box">
                                    <label>Skills*</label>
                                    <div class="checkbox-group">
                                        <label><input type="checkbox" name="skills[]" value="IT"> IT</label>
                                        <label><input type="checkbox" name="skills[]" value="Design"> Design</label>
                                        <label><input type="checkbox" name="skills[]" value="Others"> Others</label>
                                    </div>
                                    <span class="input-error"></span>
                                </div>

                                <div class="d-none mt-2" id="other_skills_box">
                                    <div class="input-box">
                                        <input type="text" name="other_skills" placeholder="Specify Other">
                                        <span class="input-error"></span>
                                    </div>
                                </div>
                            </div>

                            {{-- ================= EMERGENCY ================= --}}
                            <div class="col-12">
                                <h4 class="form-section-title">Emergency Contact</h4>
                            </div>

                            @foreach ([['name' => 'emergency_name', 'placeholder' => 'Name*'], ['name' => 'emergency_phone', 'placeholder' => 'Phone*'], ['name' => 'emergency_relationship', 'placeholder' => 'Relationship*']] as $field)
                                <div class="col-xl-4 col-md-6">
                                    <div class="input-box">
                                        <input type="text" name="{{ $field['name'] }}"
                                            placeholder="{{ $field['placeholder'] }}">
                                        <span class="input-error"></span>
                                    </div>
                                </div>
                            @endforeach

                            {{-- ================= SUBMIT ================= --}}
                            <input type="hidden" name="recaptcha_token">

                            <div class="col-12">
                                <button type="submit" class="thm-btn">
                                    Submit Registration
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" async defer>
    </script>

    <script>
        $(function() {

            // ================= HELPERS =================

            function clearErrors($form) {
                $form.find('.input-error').text('');
                $form.find('.error').removeClass('error');
            }

            function setError($form, name, message) {

                console.log('❌ ERROR FIELD:', name, '| MESSAGE:', message);

                let $input = $form.find('[name="' + name + '"]');

                if (!$input.length) {
                    $input = $form.find('[name="' + name + '[]"]');
                }

                const $box = $input.closest('.input-box');

                $box.find('.input-error').text(message);
                $input.addClass('error');
            }

            function toggleAndClear($el, show) {
                $el.toggleClass('d-none', !show);

                if (!show) {
                    $el.find('input, textarea').val('');
                }
            }

            // ================= DYNAMIC FIELDS =================

            function bindDynamicFields() {

                // EMPLOYMENT
                $(document).on('change', '[name="employment_status"]', function() {
                    const value = $(this).val();
                    toggleAndClear($('#other_employment_box'), value === 'Others');
                });

                // INTEREST
                $(document).on('change', '[name="areas_of_interest[]"]', function() {
                    const checked = $('[name="areas_of_interest[]"][value="Others"]:checked').length > 0;
                    toggleAndClear($('#other_interest_box'), checked);
                });

                // SKILLS
                $(document).on('change', '[name="skills[]"]', function() {
                    const checked = $('[name="skills[]"][value="Others"]:checked').length > 0;
                    toggleAndClear($('#other_skills_box'), checked);
                });

                // DISABILITY
                $(document).on('change', '[name="has_physical_disability"]', function() {
                    const value = $(this).val();
                    toggleAndClear($('#disability_details_box'), value === '1');
                });
            }

            // ================= VALIDATION =================

            function validateForm($form) {

                let isValid = true;
                clearErrors($form);

                const getVal = (name) => $form.find('[name="' + name + '"]').val()?.trim();

                // ================= BASIC =================

                const name = getVal('name');
                if (!name) {
                    setError($form, 'name', 'Full name is required');
                    isValid = false;
                } else if (!/^[A-Za-z\s]+$/.test(name)) {
                    setError($form, 'name', 'Name must contain letters only');
                    isValid = false;
                }

                const email = getVal('email');
                if (!email) {
                    setError($form, 'email', 'Email is required');
                    isValid = false;
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
                    setError($form, 'email', 'Invalid email format');
                    isValid = false;
                }

                const phone = getVal('phone_no');
                if (!phone) {
                    setError($form, 'phone_no', 'Phone number is required');
                    isValid = false;
                } else if (!/^[0-9]+$/.test(phone)) {
                    setError($form, 'phone_no', 'Phone must contain numbers only');
                    isValid = false;
                } else if (phone.length < 10 || phone.length > 12) {
                    setError($form, 'phone_no', 'Phone must be 10–12 digits');
                    isValid = false;
                }

                // ================= RADIO =================

                if (!$form.find('[name="gender"]:checked').length) {
                    setError($form, 'gender', 'Please select gender');
                    isValid = false;
                }

                if (!$form.find('[name="availability"]:checked').length) {
                    setError($form, 'availability', 'Please select availability');
                    isValid = false;
                }

                if (!$form.find('[name="has_physical_disability"]:checked').length) {
                    setError($form, 'has_physical_disability', 'Please select an option');
                    isValid = false;
                }

                // ================= CONDITIONAL =================

                if ($form.find('[name="has_physical_disability"]:checked').val() === '1') {
                    const disability = getVal('disability_details');

                    if (!disability) {
                        setError($form, 'disability_details', 'Please describe your condition');
                        isValid = false;
                    } else if (disability.length < 5) {
                        setError($form, 'disability_details', 'Minimum 5 characters required');
                        isValid = false;
                    }
                }

                // ================= SELECT =================

                const employment = getVal('employment_status');
                if (!employment) {
                    setError($form, 'employment_status', 'Employment status is required');
                    isValid = false;
                }

                if (employment === 'Others') {
                    const otherEmployment = getVal('other_employment_status');

                    if (!otherEmployment || otherEmployment.length < 3) {
                        setError($form, 'other_employment_status', 'Please specify (min 3 characters)');
                        isValid = false;
                    }
                }

                // ================= ADDRESS =================

                const address = getVal('address_1');
                if (!address) {
                    setError($form, 'address_1', 'Address is required');
                    isValid = false;
                } else if (address.length < 10) {
                    setError($form, 'address_1', 'Address must be at least 10 characters');
                    isValid = false;
                }

                const postcode = getVal('postcode');
                if (!postcode) {
                    setError($form, 'postcode', 'Postcode is required');
                    isValid = false;
                } else if (!/^[0-9]{5}$/.test(postcode)) {
                    setError($form, 'postcode', 'Postcode must be 5 digits');
                    isValid = false;
                }

                const district = getVal('district');
                if (!district) {
                    setError($form, 'district', 'District is required');
                    isValid = false;
                } else if (!/^[A-Za-z\s]+$/.test(district)) {
                    setError($form, 'district', 'District must contain letters only');
                    isValid = false;
                }

                // ================= CHECKBOX =================

                if (!$form.find('[name="areas_of_interest[]"]:checked').length) {
                    setError($form, 'areas_of_interest', 'Select at least one interest');
                    isValid = false;
                }

                if ($form.find('[name="areas_of_interest[]"][value="Others"]:checked').length) {
                    const otherInterest = getVal('other_interests');

                    if (!otherInterest || otherInterest.length < 3) {
                        setError($form, 'other_interests', 'Please specify (min 3 characters)');
                        isValid = false;
                    }
                }

                if (!$form.find('[name="skills[]"]:checked').length) {
                    setError($form, 'skills', 'Select at least one skill');
                    isValid = false;
                }

                if ($form.find('[name="skills[]"][value="Others"]:checked').length) {
                    const otherSkill = getVal('other_skills');

                    if (!otherSkill || otherSkill.length < 3) {
                        setError($form, 'other_skills', 'Please specify (min 3 characters)');
                        isValid = false;
                    }
                }
                // ================= EMPLOYMENT EXTRA =================

                const jobTitle = getVal('job_title');
                if (jobTitle && jobTitle.length < 2) {
                    setError($form, 'job_title', 'Job title must be at least 2 characters');
                    isValid = false;
                }

                const company = getVal('company');
                if (company && company.length < 2) {
                    setError($form, 'company', 'Company name must be at least 2 characters');
                    isValid = false;
                }
                // ================= EMERGENCY =================

                const emergencyName = getVal('emergency_name');
                if (!emergencyName) {
                    setError($form, 'emergency_name', 'Emergency name is required');
                    isValid = false;
                } else if (!/^[A-Za-z\s]+$/.test(emergencyName)) {
                    setError($form, 'emergency_name', 'Name must contain letters only');
                    isValid = false;
                }

                const emergencyPhone = getVal('emergency_phone');
                if (!emergencyPhone) {
                    setError($form, 'emergency_phone', 'Emergency phone is required');
                    isValid = false;
                } else if (!/^[0-9]+$/.test(emergencyPhone)) {
                    setError($form, 'emergency_phone', 'Must contain numbers only');
                    isValid = false;
                }

                const relationship = getVal('emergency_relationship');
                if (!relationship) {
                    setError($form, 'emergency_relationship', 'Relationship is required');
                    isValid = false;
                }

                // ================= SCROLL =================

                if (!isValid) {
                    $('html, body').animate({
                        scrollTop: $form.find('.error').first().offset().top - 120
                    }, 400);
                }

                return isValid;
            }

            // ================= SUBMIT =================

            function bindSubmit() {

                $('form.contact-form-validated').on('submit', function(e) {
                    e.preventDefault();

                    const $form = $(this); // ✅ FIXED

                    console.log('FORM DATA:', Object.fromEntries(new FormData($form[0])));

                    if (!validateForm($form)) {
                        console.log('❌ FRONTEND VALIDATION FAILED');
                        return;
                    }

                    const $btn = $form.find('button[type="submit"]');
                    $btn.prop('disabled', true).text('Submitting...');

                    grecaptcha.ready(function() {

                        grecaptcha.execute("{{ config('services.recaptcha.site_key') }}", {
                            action: 'volunteer_form'
                        }).then(function(token) {

                            console.log('TOKEN:', token);

                            $form.find('[name="recaptcha_token"]').val(token);

                            $.ajax({
                                url: $form.attr('action'),
                                method: 'POST',
                                data: $form.serialize(),

                          
                                    success: function(response) {

                                        clearErrors($form);

                                        const $alert = $('#form-success');

                                        $alert.removeClass('d-none')
                                            .find('.message')
                                            .text(response.message);

                                        // Auto hide after 4 seconds
                                        setTimeout(() => {
                                            $alert.addClass(
                                                'd-none');
                                        }, 6000);

                                        $form[0].reset();
                                    },
                                

                                error: function(xhr) {
                                    if (xhr.status === 422) {
                                        const errors = xhr.responseJSON.errors;

                                        Object.keys(errors).forEach(function(
                                            field) {
                                            setError($form, field,
                                                errors[field][0]);
                                        });
                                    } else {
                                        alert('Something went wrong');
                                    }
                                },

                                complete: function() {
                                    $btn.prop('disabled', false).text(
                                        'Submit Registration');
                                }
                            });

                        });

                    });

                });
            }

            // ================= INIT =================

            bindDynamicFields();
            bindSubmit();

        });
    </script>
@endpush
