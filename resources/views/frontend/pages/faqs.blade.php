@extends('layouts.frontend')

@section('title', 'FAQs | Satvik Catering')

@section('content')
<div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Frequently asked questions</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">FAQ's</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>

<div class="page-faqs">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- Page Category List Start -->
                        <div class="page-category-list wow fadeInUp">
                            <ul>
                                <li><a href="#faq_1">General Questions</a></li>
                                <li><a href="#faq_2">Customization Questions</a></li>
                                <li><a href="#faq_3">Safety &amp; Security Questions</a></li>
                                <li><a href="#faq_4">Support &amp; Service</a></li>
                                <li><a href="#faq_5">Technical &amp; Maintenance</a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->
                        
                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s" style="animation-delay: 0.25s;">
                            <!-- Sidebar CTA Box Header Start -->
                            <div class="sidebar-cta-box-header">
                                <div class="sidebar-cta-logo">
                                    <img src="{{ asset('images/logo.svg') }}" alt="">
                                </div>
                                <div class="sidebar-cta-title">
                                    <h2>Let's Create Memorable Dining Experiences Together</h2>
                                </div>
                            </div>
                            <!-- Sidebar CTA Box Header End -->
                                
                            <!-- Sidebar CTA Item Start -->
                            <div class="sidebar-cta-item">
                                <div class="icon-box">
                                    <img src="{{ asset('images/icon-phone-white.svg') }}" alt="">
                                </div>
                                <div class="sidebar-cta-item-content">
                                    <p>Need help? Talk to an expert</p>
                                    <h3><a href="tel:123456789">+91 9958585172</a></h3>
                                </div>
                            </div>
                            <!-- Sidebar CTA Item End -->
                        </div>
                        <!-- Sidebar CTA Box End -->
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>

                <div class="col-lg-8">
                    <!-- Page FAQs Catagery Start -->
                    <div class="page-faqs-category">
                        <!-- FAQs section start -->
                        <div class="page-single-faqs" id="faq_1">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">General Questions</h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                            Do you offer customized catering menus?
                                        </button>
                                    </h2>
                                    <div id="collapse1" class="accordion-collapse collapse show" role="region" aria-labelledby="heading1" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                    <h2 class="accordion-header" id="heading2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                            How early should I book your catering services?
                                        </button>
                                    </h2>
                                    <div id="collapse2" class="accordion-collapse collapse" role="region" aria-labelledby="heading2" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                    <h2 class="accordion-header" id="heading3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="true" aria-controls="collapse3">
                                            Do you provide staff for serving and setup?
                                        </button>
                                    </h2>
                                    <div id="collapse3" class="accordion-collapse collapse" role="region" aria-labelledby="heading3" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                                    <h2 class="accordion-header" id="heading4">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                            What types of events do you cater?
                                        </button>
                                    </h2>
                                    <div id="collapse4" class="accordion-collapse collapse" role="region" aria-labelledby="heading4" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s" style="animation-delay: 0.8s;">
                                    <h2 class="accordion-header" id="heading5">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                            Do you offer vegetarian and vegan options?
                                        </button>
                                    </h2>
                                    <div id="collapse5" class="accordion-collapse collapse" role="region" aria-labelledby="heading5" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- FAQs section End -->

                        <!-- FAQs section start -->
                        <div class="page-single-faqs" id="faq_2">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Customization Questions</h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion1">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading6">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="true" aria-controls="collapse6">
                                            Can I fully customize the menu for my event?
                                        </button>
                                    </h2>
                                    <div id="collapse6" class="accordion-collapse collapse show" role="region" aria-labelledby="heading6" data-bs-parent="#accordion1">
                                        <div class="accordion-body">
                                            <p>Our team works closely with you to understand your vision, including cuisine choices, dietary needs, and style of service. Whether it's a formal event, casual gathering, or themed celebration, we design a customized menu that aligns perfectly with your expectations.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                    <h2 class="accordion-header" id="heading7">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                                            Can I request special dishes not listed on your menu?
                                        </button>
                                    </h2>
                                    <div id="collapse7" class="accordion-collapse collapse" role="region" aria-labelledby="heading7" data-bs-parent="#accordion1">
                                        <div class="accordion-body">
                                            <p>Our team works closely with you to understand your vision, including cuisine choices, dietary needs, and style of service. Whether it's a formal event, casual gathering, or themed celebration, we design a customized menu that aligns perfectly with your expectations.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                    <h2 class="accordion-header" id="heading8">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                                            Do you offer options for dietary restrictions?
                                        </button>
                                    </h2>
                                    <div id="collapse8" class="accordion-collapse collapse" role="region" aria-labelledby="heading8" data-bs-parent="#accordion1">
                                        <div class="accordion-body">
                                            <p>Our team works closely with you to understand your vision, including cuisine choices, dietary needs, and style of service. Whether it's a formal event, casual gathering, or themed celebration, we design a customized menu that aligns perfectly with your expectations.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                                    <h2 class="accordion-header" id="heading9">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                                            Do you offer cuisine-specific menus?
                                        </button>
                                    </h2>
                                    <div id="collapse9" class="accordion-collapse collapse" role="region" aria-labelledby="heading9" data-bs-parent="#accordion1">
                                        <div class="accordion-body">
                                            <p>Our team works closely with you to understand your vision, including cuisine choices, dietary needs, and style of service. Whether it's a formal event, casual gathering, or themed celebration, we design a customized menu that aligns perfectly with your expectations.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- FAQs section End -->

                        <!-- FAQs section start -->
                        <div class="page-single-faqs" id="faq_3">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Safety &amp; Security Questions</h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion2">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading10">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="true" aria-controls="collapse10">
                                            Do you follow proper food hygiene standards?
                                        </button>
                                    </h2>
                                    <div id="collapse10" class="accordion-collapse collapse show" role="region" aria-labelledby="heading10" data-bs-parent="#accordion2">
                                        <div class="accordion-body">
                                            <p>Our team ensures that all ingredients are handled, stored, and prepared under clean and controlled conditions. We maintain proper kitchen sanitation, use fresh and high-quality ingredients, and follow safe cooking practices.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                    <h2 class="accordion-header" id="heading11">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse11">
                                            How do you ensure food safety at events?
                                        </button>
                                    </h2>
                                    <div id="collapse11" class="accordion-collapse collapse" role="region" aria-labelledby="heading11" data-bs-parent="#accordion2">
                                        <div class="accordion-body">
                                            <p>Our team ensures that all ingredients are handled, stored, and prepared under clean and controlled conditions. We maintain proper kitchen sanitation, use fresh and high-quality ingredients, and follow safe cooking practices.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                    <h2 class="accordion-header" id="heading12">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                                            Are your staff trained in safety procedures?
                                        </button>
                                    </h2>
                                    <div id="collapse12" class="accordion-collapse collapse" role="region" aria-labelledby="heading12" data-bs-parent="#accordion2">
                                        <div class="accordion-body">
                                            <p>Our team ensures that all ingredients are handled, stored, and prepared under clean and controlled conditions. We maintain proper kitchen sanitation, use fresh and high-quality ingredients, and follow safe cooking practices.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                                    <h2 class="accordion-header" id="heading13">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse13" aria-expanded="false" aria-controls="collapse13">
                                            How do you manage cleanliness during service?
                                        </button>
                                    </h2>
                                    <div id="collapse13" class="accordion-collapse collapse" role="region" aria-labelledby="heading13" data-bs-parent="#accordion2">
                                        <div class="accordion-body">
                                            <p>Our team ensures that all ingredients are handled, stored, and prepared under clean and controlled conditions. We maintain proper kitchen sanitation, use fresh and high-quality ingredients, and follow safe cooking practices.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- FAQs section End -->

                        <!-- FAQs section start -->
                        <div class="page-single-faqs" id="faq_4">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Support &amp; Service</h2>
                            </div>
                            <!-- Section Title End -->
                            
                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion3">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading14">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse14" aria-expanded="false" aria-controls="collapse14">
                                            Do you provide full-service catering?
                                        </button>
                                    </h2>
                                    <div id="collapse14" class="accordion-collapse collapse show" role="region" aria-labelledby="heading14" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p>Our team takes care of the entire catering process, starting from arranging the setup and organizing serving stations to ensuring smooth and professional service throughout the event. After the event, we also manage complete cleanup, so you don't have to worry about anything.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                    <h2 class="accordion-header" id="heading15">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse15" aria-expanded="false" aria-controls="collapse15">
                                            Will staff be available throughout the event?
                                        </button>
                                    </h2>
                                    <div id="collapse15" class="accordion-collapse collapse" role="region" aria-labelledby="heading15" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p>Our team takes care of the entire catering process, starting from arranging the setup and organizing serving stations to ensuring smooth and professional service throughout the event. After the event, we also manage complete cleanup, so you don't have to worry about anything.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                    <h2 class="accordion-header" id="heading16">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse16" aria-expanded="false" aria-controls="collapse16">
                                            Can I contact your team during the event?
                                        </button>
                                    </h2>
                                    <div id="collapse16" class="accordion-collapse collapse" role="region" aria-labelledby="heading16" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p>Our team takes care of the entire catering process, starting from arranging the setup and organizing serving stations to ensuring smooth and professional service throughout the event. After the event, we also manage complete cleanup, so you don't have to worry about anything.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                                    <h2 class="accordion-header" id="heading17">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse17" aria-expanded="false" aria-controls="collapse17">
                                            How do you handle last-minute changes?
                                        </button>
                                    </h2>
                                    <div id="collapse17" class="accordion-collapse collapse" role="region" aria-labelledby="heading17" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p>Our team takes care of the entire catering process, starting from arranging the setup and organizing serving stations to ensuring smooth and professional service throughout the event. After the event, we also manage complete cleanup, so you don't have to worry about anything.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s" style="animation-delay: 0.8s;">
                                    <h2 class="accordion-header" id="heading18">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse18" aria-expanded="false" aria-controls="collapse18">
                                            Is customer support available after booking?
                                        </button>
                                    </h2>
                                    <div id="collapse18" class="accordion-collapse collapse" role="region" aria-labelledby="heading18" data-bs-parent="#accordion3">
                                        <div class="accordion-body">
                                            <p>Our team takes care of the entire catering process, starting from arranging the setup and organizing serving stations to ensuring smooth and professional service throughout the event. After the event, we also manage complete cleanup, so you don't have to worry about anything.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- FAQs section End -->

                        <!-- FAQs section start -->
                        <div class="page-single-faqs" id="faq_5">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Technical &amp; Maintenance</h2>
                            </div>
                            <!-- Section Title End -->
                            
                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion our-faq-accordion" id="accordion4">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading19">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse19" aria-expanded="false" aria-controls="collapse19">
                                            Do you provide catering equipment and setup?
                                        </button>
                                    </h2>
                                    <div id="collapse19" class="accordion-collapse collapse show" role="region" aria-labelledby="heading19" data-bs-parent="#accordion4">
                                        <div class="accordion-body">
                                            <p>Our catering service includes complete setup support with high-quality equipment such as serving stations, buffet counters, chafing dishes, utensils, and display setups. We ensure everything is arranged professionally to match your event style and requirements.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                    <h2 class="accordion-header" id="heading20">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse20" aria-expanded="false" aria-controls="collapse20">
                                            Who handles setup and dismantling?
                                        </button>
                                    </h2>
                                    <div id="collapse20" class="accordion-collapse collapse" role="region" aria-labelledby="heading20" data-bs-parent="#accordion4">
                                        <div class="accordion-body">
                                            <p>Our catering service includes complete setup support with high-quality equipment such as serving stations, buffet counters, chafing dishes, utensils, and display setups. We ensure everything is arranged professionally to match your event style and requirements.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                    <h2 class="accordion-header" id="heading21">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse21" aria-expanded="false" aria-controls="collapse21">
                                            Do you offer live cooking stations setup?
                                        </button>
                                    </h2>
                                    <div id="collapse21" class="accordion-collapse collapse" role="region" aria-labelledby="heading21" data-bs-parent="#accordion4">
                                        <div class="accordion-body">
                                            <p>Our catering service includes complete setup support with high-quality equipment such as serving stations, buffet counters, chafing dishes, utensils, and display setups. We ensure everything is arranged professionally to match your event style and requirements.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->

                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                                    <h2 class="accordion-header" id="heading22">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse22" aria-expanded="false" aria-controls="collapse22">
                                            What happens in case of equipment issues?
                                        </button>
                                    </h2>
                                    <div id="collapse22" class="accordion-collapse collapse" role="region" aria-labelledby="heading22" data-bs-parent="#accordion4">
                                        <div class="accordion-body">
                                            <p>Our catering service includes complete setup support with high-quality equipment such as serving stations, buffet counters, chafing dishes, utensils, and display setups. We ensure everything is arranged professionally to match your event style and requirements.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- FAQ Item End -->
                            </div>
                            <!-- FAQ Accordion End -->
                        </div>
                        <!-- FAQs section End -->
                    </div> 
                    <!-- Page FAQs Catagery End -->
                </div>
            </div>
        </div>
    </div>

@endsection
