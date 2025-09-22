@extends('layouts.frontend', ['title' => 'Welcome'])

@push('styles')
<link rel='stylesheet' id='elementor-post-8-css' href="{{ url('assets/css/post-8.css')}}" media='all' />
@endpush

@section('page-content')
<div data-elementor-type="wp-page" data-elementor-id="8" class="elementor elementor-8" data-elementor-post-type="page">
    <div class="elementor-element elementor-element-e60b055 e-flex e-con-boxed e-con e-parent"
        data-id="e60b055" data-element_type="container" style="background-image: url('{{url('assets/images/bg-image.avif')}}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
        <div class="e-con-inner">
            <div class="elementor-background-video-container" aria-hidden="true">
                <video class="elementor-background-video-hosted" autoplay muted playsinline loop></video>
            </div>
            <div class="elementor-element elementor-element-c6be93d elementor-widget elementor-widget-heading tagline-section" data-id="c6be93d" data-element_type="widget" data-widget_type="heading.default">
                <div class="elementor-widget-container">
                    <h1 class="elementor-heading-title elementor-size-default tagline-title">
                        Your Home <span>|</span> Our Care
                    </h1>
                    <p class="tagline-description">
                        Creating safe, supportive spaces where comfort and dignity come first.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="elementor-element elementor-element-dd2b804 e-flex e-con-boxed e-con e-parent" data-id="dd2b804" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
            <div class="elementor-element elementor-element-92d4197 e-con-full e-flex e-con e-child" data-id="92d4197" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                <div class="elementor-element elementor-element-e1ee29c elementor-widget elementor-widget-heading" data-id="e1ee29c" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                        <h3 class="elementor-heading-title elementor-size-default">Welcome To {{ config('app.name') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="elementor-element elementor-element-feedc42 e-flex e-con-boxed e-con e-parent" data-id="feedc42" data-element_type="container" style="margin-bottom: 40px;">
        <div class="e-con-inner">
            <div class="elementor-element elementor-element-950c5c8 elementor-widget elementor-widget-text-editor" data-id="950c5c8" data-element_type="widget" data-widget_type="text-editor.default">
                <div class="elementor-widget-container">
                    <p>
                        {{ config('app.name') }} is a not-for-profit organisation committed to offering safe, affordable homes and tailored support services for vulnerable adults. We work with individuals facing homelessness, mental health challenges, addiction, and other life difficulties, helping them rebuild stability and move towards independence.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <section class="who-we-are">
        <!-- Left Column: Image -->
        <div class="who-we-are-image">
            <img src="{{url('assets/images/who-we-are.avif')}}" alt="Who We Are">
        </div>

        <!-- Right Column: Text -->
        <div class="who-we-are-text">
            <h2>Who We Are</h2>
            <p>
                At <strong>{{config('app.name')}}</strong>, we are a not-for-profit organisation dedicated
                to creating safe, affordable, and supportive housing for vulnerable adults.
                Our mission goes beyond providing homes — we aim to restore stability, dignity,
                and independence for people facing homelessness, mental health challenges,
                addiction, or other life obstacles.
            </p>
            <p>
                Through compassion, integrity, and collaboration, we build thriving communities
                where everyone has the opportunity to belong and grow.
            </p>
            <a href="{{route('about')}}">Learn More</a>
        </div>
    </section>
    <div class="values-section">
        <div class="values-container">

            <!-- Left Column -->
            <div class="values-text">
                <h2>Our Values</h2>

                <div class="value-item">
                    <h3>Integrity</h3>
                    <p>We uphold the highest standards of moral and ethical behaviour in all dealings, with openness and transparency at the heart of every interaction.</p>
                </div>

                <div class="value-item">
                    <h3>Culture</h3>
                    <p>We create a family-like environment where staff, tenants, and community members are always treated with respect and kindness.</p>
                </div>

                <div class="value-item">
                    <h3>People</h3>
                    <p>We listen to our tenants and communities, ensuring their needs shape caring and responsive services.</p>
                </div>
            </div>

            <!-- Right Column -->
            <div class="values-image">
                <img src="{{url('assets/images/values-img.avif')}}" alt="Our Values">
            </div>

        </div>
    </div>
    <section class="testimonials">
        <div class="section-title">
            <h2>What Our Residents Say</h2>
            <p>Real stories from the people whose lives we’ve touched.</p>
        </div>

        <div class="testimonial-container">
            <!-- Testimonial 1 -->
            <div class="testimonial-card">
                <p>
                    “{{config('app.name')}} has given me more than a home — they’ve given me a second chance.
                    I feel safe, supported, and hopeful again.”
                </p>
                <div class="testimonial-author">
                    <div>
                        <h4>John M.</h4>
                        <span>Resident</span>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="testimonial-card">
                <p>
                    “The staff truly care about our well-being. Their kindness and support have
                    made a huge difference in my journey to independence.”
                </p>
                <div class="testimonial-author">
                    <div>
                        <h4>Sarah W.</h4>
                        <span>Resident</span>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="testimonial-card">
                <p>
                    “This is more than just housing — it’s a community where I feel respected
                    and valued. I’m grateful for the opportunity to rebuild my life.”
                </p>
                <div class="testimonial-author">
                    <div>
                        <h4>David L.</h4>
                        <span>Resident</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="gallery-section">
        <div class="container gallery-two-col">
            <!-- Left Column: Write-up -->
            <div class="gallery-text">
                <h2>Our Gallery</h2>
                <p>Explore some of the moments, projects, and events that define our work at {{config('app.name')}}. Each image tells a story of community, care, and progress.</p>
            </div>

            <!-- Right Column: Images -->
            <div class="gallery-images">
                <div class="gallery-item">
                    <img src="{{url('assets/images/walkers-street.jpeg')}}" alt="Gallery Image 1">
                    <div class="overlay-text">Walkers Street</div>
                </div>
                <div class="gallery-item">
                    <img src="{{url('assets/images/moss-close.jpeg')}}" alt="Gallery Image 2">
                    <div class="overlay-text">Moss Close</div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection