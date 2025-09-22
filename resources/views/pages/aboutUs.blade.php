@extends('layouts.frontend', ['title' => 'About Us'])

@push('styles')
<link rel='stylesheet' id='elementor-swiper-min-css' href="{{ url('assets/css/swiper.min.css')}}" media='all' />
<link rel='stylesheet' id='elementor-e-swiper-min-css' href="{{ url('assets/css/e-swiper.min.css')}}" media='all' />
<link rel='stylesheet' id='elementor-swiper-min-css' href="{{ url('assets/css/widget-image-carousel.min.css')}}" media='all' />
<link rel='stylesheet' id='elementor-post-11-css' href="{{ url('assets/css/post-11.css')}}" media='all' />
@endpush

@section('page-content')
<div data-elementor-type="wp-page" data-elementor-id="11" class="elementor elementor-11" data-elementor-post-type="page">
    <div class="elementor-element elementor-element-4ecfd54 e-con-full e-flex e-con e-parent e-lazyloaded" data-id="4ecfd54" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="elementor-element elementor-element-e2e19b4 e-flex e-con-boxed e-con e-child" data-id="e2e19b4" data-element_type="container">
            <div class="e-con-inner">
                <div class="elementor-element elementor-element-6a77c7b e-con-full e-flex e-con e-child" data-id="6a77c7b" data-element_type="container">
                    <div class="elementor-element elementor-element-22e62dd elementor-widget__width-inherit elementor-widget elementor-widget-heading" data-id="22e62dd" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                            <h1 class="elementor-heading-title elementor-size-default">ABOUT US</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="elementor-element e-flex e-con-boxed e-con e-parent" style="background: linear-gradient(135deg, #f0f8ff, #ffffff); padding: 60px 0px; border-radius: 12px;">
        <div class="e-con-inner" style="display: flex; flex-wrap: wrap; align-items: center; gap: 40px;">

            <!-- Text Section -->
            <div style="flex: 1; min-width: 320px; max-width: 600px;">
                <h2 style="font-size: 36px; font-weight: 700; color: #1e3a8a; margin-bottom: 20px; text-transform: uppercase;">
                    CREATING HOMES, NOT HOUSES
                </h2>
                <p style="font-size: 18px; line-height: 1.8; color: #374151; margin-bottom: 20px;">
                    {{ config('app.name') }} is committed to offering more than accommodation.
                    We create <strong style="color:#2563eb;">safe and affordable homes</strong> where
                    vulnerable adults can thrive, with the support they need to build independence
                    and lead fulfilling lives.
                </p>
                <a href="{{ route('contact') }}" style="display: inline-block; padding: 12px 28px; background: #2563eb; color: #fff; font-weight: 600; border-radius: 8px; text-decoration: none; transition: background 0.3s;">
                    Learn More
                </a>
            </div>

            <!-- Images Section -->
            <div style="flex: 1; min-width: 320px; display: flex; flex-direction: column; gap: 20px;">
                <div style="display: flex; gap: 20px;">
                    <img src="{{url('assets/images/happy-african-american-young-family.jpg')}}"
                        alt="community home"
                        style="width: 48%; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    <img src="{{url('assets/images/people-standing.jpg')}}"
                        alt="supportive housing"
                        style="width: 48%; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                </div>

                <!-- Carousel -->
                <div style="margin-top: 10px;">
                    <div class="elementor-widget-image-carousel"
                        style="border-radius: 12px; overflow: hidden; box-shadow: 0 6px 15px rgba(0,0,0,0.1);">
                        <!-- Keep Elementor's swiper here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="elementor-element elementor-element-9ffa324 e-flex e-con-boxed e-con e-parent"
        data-id="9ffa324" data-element_type="container" data-settings='{"background_background":"classic"}'>
        <div class="e-con-inner" style="display: flex; flex-wrap: wrap; align-items: center; gap: 30px;">

            <!-- Left Column: Text -->
            <div class="elementor-element elementor-element-961e500 e-con-half e-flex e-con e-child"
                data-id="961e500" data-element_type="container"
                style="flex: 1; min-width: 300px;">
                <div class="elementor-element elementor-element-22b6ae4 elementor-widget elementor-widget-text-editor"
                    data-id="22b6ae4" data-element_type="widget" data-widget_type="text-editor.default">
                    <div class="elementor-widget-container">
                        <h2 style="font-size: 28px; font-weight: 700; color: #2c3e50; margin-bottom: 15px;">
                            Supporting Our Residents with Care
                        </h2>
                        <p style="font-size: 17px; line-height: 1.7; color: #555;">
                            At <strong>{{ config('app.name') }}</strong>, our dedicated team combines expertise with compassion
                            to provide more than housing—we create supportive environments where vulnerable adults can thrive.
                            We are committed to delivering personalised services that promote security, independence, and dignity
                            for every resident.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Images -->
            <div class="elementor-element elementor-element-d11303b e-con-half e-flex e-con e-child"
                data-id="d11303b" data-element_type="container"
                style="flex: 1; min-width: 300px; display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">

                <div class="elementor-element elementor-element-a98f2cb e-con-half e-flex e-con e-child"
                    data-id="a98f2cb" data-element_type="container" style="flex: 1;">
                    <div class="elementor-element elementor-element-f06e1d1 elementor-widget elementor-widget-image"
                        data-id="f06e1d1" data-element_type="widget" data-widget_type="image.default">
                        <div class="elementor-widget-container">
                            <img loading="lazy" decoding="async" width="379" height="343"
                                src="{{url('assets/images/9647954.jpg')}}"
                                alt="Support worker assisting a resident with care"
                                style="border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); max-width: 100%;">
                        </div>
                    </div>
                </div>

                <div class="elementor-element elementor-element-77e7325 e-con-half e-flex e-con e-child"
                    data-id="77e7325" data-element_type="container" style="flex: 1;">
                    <div class="elementor-element elementor-element-ddcbceb elementor-widget elementor-widget-image"
                        data-id="ddcbceb" data-element_type="widget" data-widget_type="image.default">
                        <div class="elementor-widget-container">
                            <img loading="lazy" decoding="async" width="378" height="384"
                                src="{{url('assets/images/5124327.jpg')}}"
                                alt="Resident enjoying community housing support"
                                style="border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); max-width: 100%;">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="elementor-element elementor-element-b577405 about_purpose_sect e-flex e-con-boxed e-con e-parent e-lazyloaded" data-id="b577405" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
            <div class="elementor-element elementor-element-333a9d3 e-con-full e-flex e-con e-child" data-id="333a9d3" data-element_type="container">
                <div class="elementor-element elementor-element-2d4ef34 elementor-widget elementor-widget-heading" data-id="2d4ef34" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default">OUR PURPOSE</h2>
                    </div>
                </div>
                <div class="elementor-element elementor-element-d802b74 elementor-widget__width-initial elementor-widget elementor-widget-text-editor" data-id="d802b74" data-element_type="widget" data-widget_type="text-editor.default">
                    <div class="elementor-widget-container">
                        <p>
                            At {{config('app.name')}}, our mission is simple: to provide <strong>safe, affordable, and supportive homes</strong> that help vulnerable adults live with dignity and independence.
                            We believe a home is more than four walls—it’s the foundation of hope, security, and community. 
                        </p>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-bbb6e0a e-con-full e-flex e-con e-child" data-id="bbb6e0a" data-element_type="container">
                <div class="elementor-element elementor-element-314dad3 e-con-full e-flex e-con e-child" data-id="314dad3" data-element_type="container">
                    <div class="elementor-element elementor-element-a91852d elementor-position-top elementor-widget elementor-widget-image-box" data-id="a91852d" data-element_type="widget" data-widget_type="image-box.default">
                        <div class="elementor-widget-container">
                            <div class="elementor-image-box-wrapper">
                                <figure class="elementor-image-box-img"><img loading="lazy" decoding="async" width="100" height="100" src="{{url('assets/images/community-impact.png')}}" class="attachment-full size-full wp-image-370" alt=""></figure>
                                <div class="elementor-image-box-content">
                                    <h3 class="elementor-image-box-title">Community Impact</h3>
                                    <p class="elementor-image-box-description">Building strong, supportive communities where everyone feels they belong.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-4eacb1c e-con-full e-flex e-con e-child" data-id="4eacb1c" data-element_type="container">
                    <div class="elementor-element elementor-element-8a0f36a elementor-position-top elementor-widget elementor-widget-image-box" data-id="8a0f36a" data-element_type="widget" data-widget_type="image-box.default">
                        <div class="elementor-widget-container">
                            <div class="elementor-image-box-wrapper">
                                <figure class="elementor-image-box-img"><img loading="lazy" decoding="async" width="100" height="100" src="{{url('assets/images/integrity.png')}}" class="attachment-full size-full wp-image-373" alt=""></figure>
                                <div class="elementor-image-box-content">
                                    <h3 class="elementor-image-box-title">Integrity</h3>
                                    <p class="elementor-image-box-description">We operate with honesty, transparency, and accountability.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-537061c e-con-full e-flex e-con e-child" data-id="537061c" data-element_type="container">
                    <div class="elementor-element elementor-element-ddb1556 elementor-position-top elementor-widget elementor-widget-image-box" data-id="ddb1556" data-element_type="widget" data-widget_type="image-box.default">
                        <div class="elementor-widget-container">
                            <div class="elementor-image-box-wrapper">
                                <figure class="elementor-image-box-img"><img loading="lazy" decoding="async" width="100" height="100" src="{{url('assets/images/integrity.png')}}" class="attachment-full size-full wp-image-373" alt=""></figure>
                                <div class="elementor-image-box-content">
                                    <h3 class="elementor-image-box-title">Accessibility</h3>
                                    <p class="elementor-image-box-description">Making housing accessible to those who need it most.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-6a04437 e-con-full e-flex e-con e-child" data-id="6a04437" data-element_type="container">
                    <div class="elementor-element elementor-element-3fe55c2 elementor-position-top elementor-widget elementor-widget-image-box" data-id="3fe55c2" data-element_type="widget" data-widget_type="image-box.default">
                        <div class="elementor-widget-container">
                            <div class="elementor-image-box-wrapper">
                                <figure class="elementor-image-box-img"><img loading="lazy" decoding="async" width="100" height="100" src="{{url('assets/images/support.png')}}" class="attachment-full size-full wp-image-371" alt=""></figure>
                                <div class="elementor-image-box-content">
                                    <h3 class="elementor-image-box-title">Support</h3>
                                    <p class="elementor-image-box-description">Providing guidance, care, and resources for long-term success.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection