<?php 
// Template name: Contact Page
get_header();

?>

 <style>
        /* Custom Colors */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #1B2436;
            background-color: #FFFFFF;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .animate-in {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .animate-left {
            animation: slideInLeft 0.6s ease-out forwards;
        }

        .animate-right {
            animation: slideInRight 0.6s ease-out forwards;
        }

        /* Header & Breadcrumb */
        .header-section {
            background-color: #FFFFFF;
            padding: 20px 0;
            border-bottom: 1px solid #E5E7EB;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04);
        }

        .breadcrumb {
            margin-bottom: 0;
        }

        .breadcrumb-item {
            font-size: 14px;
            color: #6B7280;
        }

        .breadcrumb-item.active {
            color: #1B2436;
            font-weight: 600;
        }

        .breadcrumb-item a {
            color: #214081;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .breadcrumb-item a:hover {
            color: #E91D26;
        }

        /* Hero Section */
        .hero-section {
            padding: 50px 0 50px;
            background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 300px;
            background: rgba(233, 29, 38, 0.05);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            animation: float 6s ease-in-out infinite;
        }

        .hero-title {
            font-family: 'Outfit', serif;
            font-size: 56px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 20px;
            line-height: 1.2;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-title .highlight {
            color: #214081;
            position: relative;
            display: inline-block;
        }

        .hero-title .highlight::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 4px;
            background: #E91D26;
            border-radius: 2px;
            animation: slideInLeft 1s ease-out 0.3s forwards;
            opacity: 0;
        }

        .hero-description {
            font-size: 16px;
            color: #6B7280;
            max-width: 600px;
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
            opacity: 0;
        }

        /* Contact Methods Cards */
        .contact-methods {
            padding: 30px 0;
            background-color: #FFFFFF;
        }

        .contact-methods .section-title {
            text-align: center;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease-out;
        }

        .contact-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .contact-card:nth-child(1) { animation-delay: 0s; }
        .contact-card:nth-child(2) { animation-delay: 0.1s; }
        .contact-card:nth-child(3) { animation-delay: 0.2s; }
        .contact-card:nth-child(4) { animation-delay: 0.3s; }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .contact-card:hover::before {
            left: 100%;
        }

        .contact-card:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.10), 0 4px 16px rgba(0,0,0,0.06);
            border-color: #214081;
            transform: translateY(-12px);
        }

        .contact-card-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
        }

        .contact-card:hover .contact-card-icon {
            transform: scale(1.2) rotate(10deg);
        }

        .contact-card:nth-child(1) .contact-card-icon {
            background-color: #EEF3FB;
            color: #214081;
        }

        .contact-card:nth-child(2) .contact-card-icon {
            background-color: #E0F7F4;
            color: #00BFA5;
        }

        .contact-card:nth-child(3) .contact-card-icon {
            background-color: #F3E5FF;
            color: #9C27B0;
        }

        .contact-card:nth-child(4) .contact-card-icon {
            background-color: #FFF3E0;
            color: #FF9800;
        }

        .contact-card-title {
            font-size: 18px;
            font-weight: 600;
            color: #C01820;
            margin-bottom: 12px;
            font-family: 'Outfit', serif;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .contact-card:hover .contact-card-title {
            color: #214081;
        }

        .contact-card-description {
            font-size: 14px;
            color: #6B7280;
            margin-bottom: 16px;
        }

        .contact-card-link {
            font-size: 16px;
            font-weight: 600;
            color: #214081;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            display: inline-block;
        }

        .contact-card-link::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 2px;
            background: #E91D26;
            transition: width 0.3s ease;
        }

        .contact-card-link:hover::after {
            width: 100%;
        }

        .contact-card-link:hover {
            color: #E91D26;
        }

        .contact-card-status {
            font-size: 12px;
            color: #4CAF50;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            animation: pulse 2s ease-in-out infinite;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            background: #4CAF50;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 2s ease-in-out infinite;
        }

        /* Form Section */
        .form-section {
            padding: 40px 0;
            background: linear-gradient(180deg, #FFFFFF 0%, #F9FAFB 100%);
        }

        .form-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: start;
        }

        .form-wrapper {
            background: #FFFFFF;
            padding: 50px;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08), 0 2px 8px rgba(0,0,0,0.04);
            animation: slideInLeft 0.8s ease-out;
        }

        .contact-info-section {
            animation: slideInRight 0.8s ease-out;
        }

        .form-badge {
            display: inline-block;
            background-color: #EEF3FB;
            color: #214081;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-badge:hover {
            background-color: #214081;
            color: #FFFFFF;
        }

        .form-title {
            font-family: 'Outfit', serif;
            font-size: 32px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 16px;
        }

        .form-subtitle {
            font-size: 15px;
            color: #6B7280;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            color: #1B2436;
            margin-bottom: 8px;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-label .required {
            color: #E91D26;
        }

        .char-count {
            font-size: 12px;
            color: #6B7280;
            font-weight: 400;
        }

        .form-control {
            border: 2px solid #E5E7EB;
            border-radius: 10px;
            padding: 12px 16px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #FFFFFF;
            position: relative;
        }

        .form-control:focus {
            border-color: #214081;
            box-shadow: 0 0 0 4px rgba(33, 64, 129, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: #D1D5DB;
        }

        .form-control.is-invalid {
            border-color: #E91D26;
            background-color: #FEF2F2;
        }

        .form-control.is-valid {
            border-color: #4CAF50;
            background-color: #f1f5f0;
        }

        .error-message {
            font-size: 12px;
            color: #E91D26;
            margin-top: 6px;
            display: none;
            animation: slideInLeft 0.3s ease-out;
        }

        .error-message.show {
            display: block;
        }

        .success-message {
            font-size: 12px;
            color: #4CAF50;
            margin-top: 6px;
            display: none;
        }

        .success-message.show {
            display: block;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 140px;
            font-family: 'Poppins', sans-serif;
        }

        .form-select {
            border: 2px solid #E5E7EB;
            border-radius: 10px;
            padding: 12px 16px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #FFFFFF;
            color: #D1D5DB;
            cursor: pointer;
        }

        .form-select:focus {
            border-color: #214081;
            box-shadow: 0 0 0 4px rgba(33, 64, 129, 0.1);
            outline: none;
        }

        .form-select option {
            color: #1B2436;
        }

        .form-check {
            margin-top: 24px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .form-check-input {
            border: 2px solid #E5E7EB;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 20px;
            height: 20px;
            margin-top: 2px;
            position: relative;
        }

        .form-check-input:checked {
            background-color: #214081;
            border-color: #214081;
            animation: fadeInUp 0.3s ease-out;
        }

        .form-check-input:hover:not(:checked) {
            border-color: #214081;
        }

        .form-check-label {
            font-size: 14px;
            color: #6B7280;
            cursor: pointer;
            flex: 1;
        }

        .form-check-label a {
            color: #214081;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .form-check-label a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #E91D26;
            transition: width 0.3s ease;
        }

        .form-check-label a:hover::after {
            width: 100%;
        }

        .form-check-label a:hover {
            color: #E91D26;
        }

        .btn-submit {
            background-color: #214081;
            color: #FFFFFF;
            border: none;
            padding: 16px 48px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 32px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Poppins', sans-serif;
            position: relative;
            overflow: hidden;
            width: 100%;
            justify-content: center;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.2);
            transition: left 0.5s ease;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            background-color: #162C60;
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.10), 0 4px 16px rgba(0,0,0,0.06);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-submit.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-submit.loading i {
            animation: rotate 1s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .btn-submit i {
            font-size: 18px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-submit:hover i {
            transform: translateX(2px);
        }

        /* Contact Info Sidebar */
        .contact-info-section {
            background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%);
            padding: 40px;
            border-radius: 16px;
            position: relative;
            overflow: hidden;
        }

        .contact-info-section::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(233, 29, 38, 0.05);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            animation: float 8s ease-in-out infinite;
        }

        .info-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
            position: relative;
            z-index: 1;
        }

        .info-icon {
            width: 60px;
            height: 60px;
            background: #214081;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 28px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .info-header:hover .info-icon {
            transform: rotate(360deg) scale(1.1);
            background: #E91D26;
        }

        .info-title {
            font-family: 'Outfit', serif;
            font-size: 24px;
            font-weight: 700;
            color: #1B2436;
        }

        .info-item {
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 1;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .info-item:hover {
            transform: translateX(5px);
        }

        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .info-item-label {
            font-size: 13px;
            font-weight: 600;
            color: #6B7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .info-item-content {
            font-size: 15px;
            color: #1B2436;
            font-weight: 500;
            line-height: 1.6;
        }

        .info-item-link {
            color: #214081;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            position: relative;
            display: inline-block;
        }

        .info-item-link::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 2px;
            background: #E91D26;
            transition: width 0.3s ease;
        }

        .info-item-link:hover::after {
            width: 100%;
        }

        .info-item-link:hover {
            color: #E91D26;
        }

        .info-item-badge {
            display: inline-block;
            background-color: #4CAF50;
            color: #FFFFFF;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            margin-left: 8px;
            font-weight: 600;
            animation: pulse 2s ease-in-out infinite;
        }

        /* Success Message */
        .success-alert {
            background-color: #f1f5f0;
            border: 2px solid #4CAF50;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 24px;
            display: none;
            animation: slideInLeft 0.5s ease-out;
            color: #2d5f2e;
            font-weight: 500;
        }

        .success-alert.show {
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .hero-title {
                font-size: 36px;
            }

            .form-wrapper {
                padding: 30px;
            }

            .contact-info-section {
                padding: 30px;
            }

            .contact-card {
                padding: 30px 20px;
            }
        }

        /* Utility Classes */
        .text-slate { color: #1B2436; }
        .text-blue { color: #214081; }
        .text-red { color: #E91D26; }
        .text-grey { color: #6B7280; }
        .bg-blue-light { background-color: #EEF3FB; }
    </style>





 <!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">

                <h1 class="hero-title">
                    <?php echo esc_html(get_theme_mod('contact_hero_title', 'Get in')); ?>
                    <span class="highlight">
                        <?php echo esc_html(get_theme_mod('contact_hero_highlight', 'Touch')); ?>
                    </span>
                </h1>

                <p class="hero-description">
                    <?php echo esc_html(get_theme_mod(
                        'contact_hero_description',
                        "We're here 24/7. Whether you have a medical question, need a consultation, or just want to learn more — reach out in whichever way suits you best."
                    )); ?>
                </p>

            </div>
        </div>
    </div>
</section>

    <!-- Contact Methods -->
<section class="contact-methods">
    <div class="container">
        <div class="row g-4">

            <?php for($i=1;$i<=4;$i++) : ?>

            <div class="col-md-6 col-lg-3">

                <div class="contact-card" data-aos="fade-up">

                    <div class="contact-card-icon">

                        <i class="<?php echo esc_attr(
                            get_theme_mod(
                                "contact_card_{$i}_icon",
                                'fas fa-phone'
                            )
                        ); ?>"></i>

                    </div>

                    <h3 class="contact-card-title">

                        <?php echo esc_html(
                            get_theme_mod(
                                "contact_card_{$i}_title"
                            )
                        ); ?>

                    </h3>

                    <p class="contact-card-description">

                        <?php echo esc_html(
                            get_theme_mod(
                                "contact_card_{$i}_desc"
                            )
                        ); ?>

                    </p>

                    <a href="<?php echo esc_url(
                        get_theme_mod(
                            "contact_card_{$i}_url"
                        )
                    ); ?>"
                    class="contact-card-link">

                        <?php echo esc_html(
                            get_theme_mod(
                                "contact_card_{$i}_text"
                            )
                        ); ?>

                    </a>

                    <?php if($i == 4) : ?>

                    <div class="contact-card-status">

                        <span class="status-dot"></span>

                        <?php echo esc_html(
                            get_theme_mod(
                                'contact_chat_status',
                                'Available Now'
                            )
                        ); ?>

                    </div>

                    <?php endif; ?>

                </div>

            </div>

            <?php endfor; ?>

        </div>
    </div>
</section>

    <!-- Contact Form Section -->
    <section class="form-section" id="contact-form">
        <div class="container">
            <div class="form-container">
                <!-- Contact Form -->
                <div class="form-wrapper">
                    <div class="success-alert" id="successAlert">
                        <i class="fas fa-check-circle"></i> Thank you! We've received your message and will respond within 6 hours.
                    </div>

                    <div class="form-badge">
                        <i class="fas fa-paper-plane"></i> Send a Message
                    </div>
                    <h2 class="form-title">We'd Love to Hear from <span class="text-blue">You</span></h2>
                    <p class="form-subtitle">Fill in the form below and a member of our team will respond within 6 hours during business hours, or by the next business morning.</p>

                   <?php if(isset($_GET['contact']) && $_GET['contact'] == 'success') : ?>

<div class="alert alert-success mb-4">

    <i class="fas fa-check-circle me-2"></i>

    Thank you! Your enquiry has been submitted successfully.
    Our medical consultant will contact you shortly.

</div>

<?php endif; ?>



    <form method="POST" action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>"  id="contactForm" class="contactForm">

    <?php wp_nonce_field(
        'sim_contact_action',
        'sim_contact_nonce'
    ); ?>

    <input
        type="hidden"
        name="sim_contact_submit"
        value="1">

    <!-- Full Name + Email -->

    <div class="row">

        <div class="col-md-6">

            <div class="form-group">

                <label class="form-label">
                    Full Name <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    id="fullName"
                    placeholder="Your full name"
                    required>

                <div class="error-message" id="nameError"></div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="form-group">

                <label class="form-label">
                    Email Address <span class="required">*</span>
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    id="email"
                    placeholder="your@email.com"
                    required>

                <div class="error-message" id="emailError"></div>

            </div>

        </div>

    </div>


    <!-- Phone + Country -->

    <div class="row">

        <div class="col-md-6">

            <div class="form-group">

                <label class="form-label">
                    Phone / WhatsApp
                </label>

                <input
                    type="tel"
                    name="phone"
                    class="form-control"
                    id="phone"
                    placeholder="+8801XXXXXXXXX">

                <div class="error-message" id="phoneError"></div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="form-group">

                <label class="form-label">
                    Country
                </label>

                <select
                    class="form-select"
                    id="country"
                    name="country">

                    <option value="">
                        Select your country
                    </option>

                    <option value="Bangladesh">
                        Bangladesh
                    </option>

                    <option value="China">
                        China
                    </option>

                    <option value="India">
                        India
                    </option>

                    <option value="Thailand">
                        Thailand
                    </option>

                    <option value="United Kingdom">
                        United Kingdom
                    </option>

                    <option value="United States">
                        United States
                    </option>

                    <option value="Other">
                        Other
                    </option>

                </select>

            </div>

        </div>

    </div>


    <!-- Enquiry Type -->

    <div class="form-group">

        <label class="form-label">
            Enquiry Type <span class="required">*</span>
        </label>

        <select
            class="form-select"
            id="enquiryType"
            name="enquiryType"
            required>

            <option value="">
                Select enquiry type
            </option>

            <option value="Medical Consultation">
                Medical Consultation
            </option>

            <option value="General Inquiry">
                General Inquiry
            </option>

            <option value="Partnership Opportunity">
                Partnership Opportunity
            </option>

            <option value="Technical Support">
                Technical Support
            </option>

            <option value="Other">
                Other
            </option>

        </select>

        <div class="error-message" id="enquiryError"></div>

    </div>


    <!-- Medical Details -->

    <div class="form-group">

        <label class="form-label">

            Medical Details
            <span class="required">*</span>

            <span class="char-count">

                <span id="charCount">0</span>/500

            </span>

        </label>

        <textarea
            name="medical_details"
            class="form-control"
            id="message"
            rows="6"
            maxlength="500"
            placeholder="Describe your disease, diagnosis, treatment requirements, reports, symptoms, etc."
            required></textarea>

        <div class="error-message" id="messageError"></div>

    </div>


    <!-- Privacy Policy -->

    <div class="form-check mb-4">

        <input
            class="form-check-input"
            type="checkbox"
            name="privacy"
            id="privacyCheck"
            required>

        <label
            class="form-check-label"
            for="privacyCheck">

            I agree to SinoMedics'

            <a href="/privacy-policy" target="_blank">
                Privacy Policy
            </a>

            and consent to my data being used to respond to this enquiry.

        </label>

    </div>


    <!-- Submit -->

    <button
        type="submit"
        class="btn-submit"
        id="submitBtn">

        <i class="fas fa-paper-plane me-2"></i>

        Send Message

    </button>

</form>


<script>

document.addEventListener("DOMContentLoaded", function(){

    const message =
    document.getElementById("message");

    const count =
    document.getElementById("charCount");

    if(message){

        message.addEventListener("input", function(){

            count.innerText =
            this.value.length;

        });

    }

});

</script>
                    
                    
                </div>

                <!-- Contact Info Sidebar -->
                <div>
              
                </div>
            </div>
        </div>
    </section>

























<?php get_footer(); ?>


<?php wp_footer(); ?>