@extends('layouts.frontend', ['title' => 'Contact Us'])

@push('styles')
    <link rel='stylesheet' id='elementor-post-20-css' href="{{ url('assets/css/post-20.css')}}" media='all' />
@endpush

@section('page-content')
<div data-elementor-type="wp-page" data-elementor-id="20" class="elementor elementor-20" data-elementor-post-type="page">
    <div class="elementor-element elementor-element-8362fde e-con-full e-flex e-con e-parent e-lazyloaded" data-id="8362fde" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="elementor-element elementor-element-8053a77 e-flex e-con-boxed e-con e-child" data-id="8053a77" data-element_type="container">
            <div class="e-con-inner">
                <div class="elementor-element elementor-element-0777440 e-con-full e-flex e-con e-child" data-id="0777440" data-element_type="container">
                    <div class="elementor-element elementor-element-5e2e15b elementor-widget__width-inherit elementor-widget elementor-widget-heading" data-id="5e2e15b" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                            <h1 class="elementor-heading-title elementor-size-default">Contact us</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="elementor-element elementor-element-502158d e-flex e-con-boxed e-con e-parent e-lazyloaded" data-id="502158d" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
            <div class="elementor-element elementor-element-19db31c e-con-full e-flex e-con e-child" data-id="19db31c" data-element_type="container">
                <div class="elementor-element elementor-element-248a5d1 elementor-widget elementor-widget-heading" data-id="248a5d1" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default">Reach Out</h2>
                    </div>
                </div>
                <div class="elementor-element elementor-element-dbaf9c2 elementor-widget elementor-widget-text-editor" data-id="dbaf9c2" data-element_type="widget" data-widget_type="text-editor.default">
                    <div class="elementor-widget-container">
                        <p>Have questions, need help, or want to share feedback? We’re here for you.</p>
                    </div>
                </div>
                <div class="elementor-element elementor-element-be54aaa e-con-full e-flex e-con e-child" data-id="be54aaa" data-element_type="container">
                    <div class="elementor-element elementor-element-6361956 e-con-full e-flex e-con e-child" data-id="6361956" data-element_type="container">
                        <div class="elementor-element elementor-element-d2cec52 e-con-full e-flex e-con e-child" data-id="d2cec52" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                            <div class="elementor-element elementor-element-b17bd44 elementor-view-stacked elementor-position-left elementor-shape-circle elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="b17bd44" data-element_type="widget" data-widget_type="icon-box.default">
                                <div class="elementor-widget-container">
                                    <div class="elementor-icon-box-wrapper">

                                        <div class="elementor-icon-box-icon">
                                            <span class="elementor-icon">
                                                <svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path>
                                                </svg> </span>
                                        </div>

                                        <div class="elementor-icon-box-content">

                                            <h3 class="elementor-icon-box-title">
                                                <span>
                                                    You can call us on </span>
                                            </h3>

                                            <p class="elementor-icon-box-description">
                                                {{config('app.phone')}}</p>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-1ec118f e-con-full e-flex e-con e-child" data-id="1ec118f" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                            <div class="elementor-element elementor-element-6b67317 elementor-view-stacked elementor-position-left elementor-shape-circle elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="6b67317" data-element_type="widget" data-widget_type="icon-box.default">
                                <div class="elementor-widget-container">
                                    <div class="elementor-icon-box-wrapper">

                                        <div class="elementor-icon-box-icon">
                                            <span class="elementor-icon">
                                                <svg aria-hidden="true" class="e-font-icon-svg e-fas-envelope" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path>
                                                </svg> </span>
                                        </div>

                                        <div class="elementor-icon-box-content">

                                            <h3 class="elementor-icon-box-title">
                                                <span>
                                                    You can email us on </span>
                                            </h3>

                                            <p class="elementor-icon-box-description">
                                                {{config('app.email')}} </p>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-8d0b8b5 e-con-full e-flex e-con e-child" data-id="8d0b8b5" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                            <div class="elementor-element elementor-element-8979b62 elementor-view-stacked elementor-position-left elementor-shape-circle elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="8979b62" data-element_type="widget" data-widget_type="icon-box.default">
                                <div class="elementor-widget-container">
                                    <div class="elementor-icon-box-wrapper">

                                        <div class="elementor-icon-box-icon">
                                            <span class="elementor-icon">
                                                <svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewBox="0 0 384 512" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path>
                                                </svg> </span>
                                        </div>

                                        <div class="elementor-icon-box-content">

                                            <h3 class="elementor-icon-box-title">
                                                <span>
                                                    Where To Find Us </span>
                                            </h3>

                                            <p class="elementor-icon-box-description"> {{config('app.address')}} </p>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-f6b9b45 elementor-widget elementor-widget-google_maps" data-id="f6b9b45" data-element_type="widget" data-widget_type="google_maps.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-custom-embed">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2432.3907320436515!2d-1.4855056235465016!3d52.435836372039134!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48774bff49d92c5d%3A0x9bfc48d9387d975c!2sProffitt%20Ave%2C%20Coventry%2C%20UK!5e0!3m2!1sen!2sng!4v1758461322214!5m2!1sen!2sng" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-1f4fa08 e-con-full e-flex e-con e-child" data-id="1f4fa08" data-element_type="container">
                        <div class="elementor-element elementor-element-a545a39 elementor-view-default elementor-widget elementor-widget-icon" data-id="a545a39" data-element_type="widget" data-widget_type="icon.default">
                            <div class="elementor-widget-container">
                                <div class="elementor-icon-wrapper">
                                    <div class="elementor-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="10" viewBox="0 0 30 10" fill="none">
                                            <line x1="5.75195" y1="5.02101" x2="29.2491" y2="5.02101" stroke="#0655a9" stroke-width="2.76437"></line>
                                            <circle cx="4.36922" cy="5.02156" r="4.14656" fill="#0655a9"></circle>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-b089a4a elementor-widget elementor-widget-heading" data-id="b089a4a" data-element_type="widget" data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">Reach out to us today!</h2>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-f5a5dbe elementor-widget elementor-widget-text-editor" data-id="f5a5dbe" data-element_type="widget" data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                <form class="contact-form">
                                    <div class="row">
                                        <div class="col-6">
                                            <input type="text" name="name" placeholder="Your Name" required>
                                        </div>
                                        <div class="col-6">
                                            <input type="email" name="email" placeholder="Email Address" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6">
                                            <input type="tel" name="phone" placeholder="Phone" required>
                                        </div>
                                        <div class="col-6">
                                            <input type="text" name="subject" placeholder="Subject" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <textarea name="message" placeholder="Write a Message" rows="6" required></textarea>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <!-- message box -->
                                            <div class="form-message" style="margin:10px 0; display:none;"></div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <button type="submit">Send a Message</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<style>
    /* Contact form container */
    .contact-form {
        max-width: 750px;
        margin: 40px auto;
        padding: 25px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    /* Grid */
    .row {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 15px;
    }
    .col-6 {
        flex: 1 1 calc(50% - 15px);
    }
    .col-12 {
        flex: 1 1 100%;
    }

    /* Inputs & textarea */
    .contact-form input,
    .contact-form textarea,
    .contact-form button {
        width: 100%;
        padding: 12px 14px;
        font-size: 14px;
        border: 1px solid #ddd;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    /* Focus */
    .contact-form input:focus,
    .contact-form textarea:focus {
        border-color: #007bff;
        outline: none;
    }

    /* Button */
    .contact-form button {
        background: #007bff;
        color: #fff;
        font-weight: bold;
        border: none;
        cursor: pointer;
        transition: background 0.3s;
    }
    .contact-form button:hover {
        background: #0056b3;
    }

    /* Responsive */
    @media (max-width: 600px) {
        .col-6 {
            flex: 1 1 100%;
        }
    }
</style>
@push('scripts')
<script>
    $(document).ready(function() {
        $(".contact-form").on("submit", function(e) {
            e.preventDefault();

            let form = $(this);
            let submitBtn = form.find("button[type=submit]");
            let originalText = submitBtn.text();
            let messageBox = form.find(".form-message");

            // Reset message box
            messageBox.hide().removeClass("success error").text("");

            // Disable button + show loading
            submitBtn.prop("disabled", true).text("Sending...");

            $.ajax({
                url: "/contact", // 👈 adjust to your Laravel contact route
                method: "POST",
                data: form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    messageBox
                        .addClass("success")
                        .css({"color":"green"})
                        .text("✅ Message sent successfully!")
                        .fadeIn();
                    form[0].reset();
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let messages = Object.values(errors).flat().join("\n");
                        messageBox
                            .addClass("error")
                            .css({"color":"red"})
                            .html(messages.replace(/\n/g, "<br>"))
                            .fadeIn();
                    } else {
                        messageBox
                            .addClass("error")
                            .css({"color":"red"})
                            .text("❌ Something went wrong. Please try again.")
                            .fadeIn();
                    }
                },
                complete: function() {
                    submitBtn.prop("disabled", false).text(originalText);
                }
            });
        });
    });
</script>
@endpush