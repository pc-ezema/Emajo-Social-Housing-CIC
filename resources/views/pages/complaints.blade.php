@extends('layouts.frontend', ['title' => 'Complaints'])

@push('styles')
    <link rel='stylesheet' id='elementor-post-15-css' href="{{ url('assets/css/post-15.css')}}" media='all' />
@endpush

@section('page-content')
<div data-elementor-type="wp-page" data-elementor-id="15" class="elementor elementor-15" data-elementor-post-type="page">
    <div class="elementor-element elementor-element-ab5730a e-con-full e-flex e-con e-parent e-lazyloaded" data-id="ab5730a" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="elementor-element elementor-element-b1e4124 e-flex e-con-boxed e-con e-child" data-id="b1e4124" data-element_type="container">
            <div class="e-con-inner">
                <div class="elementor-element elementor-element-94c9b91 e-con-full e-flex e-con e-child" data-id="94c9b91" data-element_type="container">
                    <div class="elementor-element elementor-element-e511498 elementor-widget__width-inherit elementor-widget elementor-widget-heading" data-id="e511498" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                            <h1 class="elementor-heading-title elementor-size-default">COMPLAINTS</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="elementor-element elementor-element-c262053 e-con-full e-flex e-con e-parent e-lazyloaded" data-id="c262053" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="elementor-element elementor-element-dcdefb2 e-con-full e-flex e-con e-child" data-id="dcdefb2" data-element_type="container">
            <div class="elementor-element elementor-element-53efe69 e-flex e-con-boxed e-con e-child" data-id="53efe69" data-element_type="container" style="margin-bottom: 3rem;">
                <div class="e-con-inner">
                    <div class="elementor-element elementor-element-2d0f434 elementor-widget elementor-widget-heading" data-id="2d0f434" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                            <h2 class="elementor-heading-title elementor-size-default">We’re Listening</h2>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-e87e952 elementor-widget elementor-widget-text-editor" data-id="e87e952" data-element_type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                            <p>Your feedback helps us grow. At {{ config('app.name') }}, we take every concern seriously and are committed to finding fair and timely solutions. If you’ve had a problem with any part of your housing experience, we want to hear about it.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-6a3d073 e-con-full e-flex e-con e-child" data-id="6a3d073" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                <div class="elementor-element elementor-element-a855e89 e-flex e-con-boxed e-con e-child" data-id="a855e89" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                        <div class="elementor-element elementor-element-13e3f3a e-con-full e-flex e-con e-child" data-id="13e3f3a" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                            <div class="elementor-element elementor-element-4d2e67e elementor-widget elementor-widget-heading" data-id="4d2e67e" data-element_type="widget" data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h2 class="elementor-heading-title elementor-size-default">Complaint Form</h2>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-98dab95 elementor-widget elementor-widget-text-editor" data-id="98dab95" data-element_type="widget" data-widget_type="text-editor.default">
                                <div class="elementor-widget-container">
                                    <p>Fill in the form below or reach out to us directly. Please include as much information as possible—such as dates, locations, and details of the issue—so we can fully understand and resolve your concern.</p>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-c068a53 elementor-widget elementor-widget-text-editor" data-id="c068a53" data-element_type="widget" data-widget_type="text-editor.default">
                                <div class="elementor-widget-container">
                                    <form id="complaint-form" class="complaint-form" enctype="multipart/form-data">
                                        <!-- Personal Details -->
                                        <h2>Personal Details</h2>
                                        <div class="row">
                                            <div class="col-6">
                                                <input type="text" name="full_name" placeholder="Full Name" required>
                                            </div>
                                            <div class="col-6">
                                                <input type="email" name="email" placeholder="Email Address" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <input type="text" name="phone" placeholder="Phone Number" required>
                                            </div>
                                        </div>

                                        <!-- Complaint Details -->
                                        <h2>Complaint Details</h2>
                                        <div class="row">
                                            <div class="col-6">
                                                <label>Nature of Complaint <span class="required">*</span></label><br>
                                                <label><input type="radio" name="complaint_type" value="Housing Condition"> Housing Condition</label><br>
                                                <label><input type="radio" name="complaint_type" value="Rent/Payment Issue"> Rent/Payment Issue</label><br>
                                                <label><input type="radio" name="complaint_type" value="Noise/Neighbour Issues"> Noise/Neighbour Issues</label><br>
                                                <label><input type="radio" name="complaint_type" value="Customer Service"> Customer Service</label><br>
                                                <label><input type="radio" name="complaint_type" value="Maintenance"> Maintenance</label><br>
                                                <label><input type="radio" name="complaint_type" value="Other"> Other</label>
                                            </div>
                                            <div class="col-6">
                                                <input type="text" name="other_issue" placeholder="Write Issue (if Other)">
                                            </div>
                                        </div>

                                        <!-- Date -->
                                        <div class="row">
                                            <div class="col-12">
                                                <label>Date of Incident/Issue <span class="required">*</span></label>
                                                <input type="date" name="incident_date" required>
                                            </div>
                                        </div>

                                        <!-- Description -->
                                        <div class="row">
                                            <div class="col-12">
                                                <label>Detailed Description of Complaint <span class="required">*</span></label>
                                                <textarea name="complaint_details" placeholder="Your Complaint" rows="5" required></textarea>
                                            </div>
                                        </div>

                                        <!-- Previous Report -->
                                        <div class="row">
                                            <div class="col-12">
                                                <label>Have you previously reported this issue? <span class="required">*</span></label><br>
                                                <label><input type="radio" name="reported_before" value="Yes"> Yes</label>
                                                <label><input type="radio" name="reported_before" value="No"> No</label>
                                            </div>
                                            <div class="col-12">
                                                <input type="text" name="reference_number" placeholder="Reference number (if Yes)">
                                            </div>
                                        </div>

                                        <!-- Desired Outcome -->
                                        <div class="row">
                                            <div class="col-12">
                                                <label>Desired Outcome</label>
                                                <textarea name="desired_outcome" placeholder="How would you like this resolved?" rows="4"></textarea>
                                            </div>
                                        </div>

                                        <!-- Supporting Documents -->
                                        <h3>Supporting Documents</h3>
                                        <div class="row">
                                            <div class="col-6">
                                                <label>Upload a File</label>
                                                <input type="file" name="supporting_file" accept=".pdf,.doc,.docx,.odt">
                                            </div>
                                            <div class="col-6">
                                                <label>Upload Image</label>
                                                <input type="file" name="supporting_image" accept=".jpg,.jpeg,.png,.gif,.webp">
                                            </div>
                                        </div>

                                        <!-- Consent -->
                                        <div class="row">
                                            <div class="col-12">
                                                <label>
                                                    <input type="checkbox" name="consent" value="1" required>
                                                    I confirm that the information provided is accurate and I agree to have my complaint reviewed.
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Submit -->
                                        <div class="row">
                                            <div class="col-12">
                                                <button type="submit">Send Message</button>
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
</div>
@endsection

<style>
    /* Form wrapper */
    .complaint-form {
    max-width: 800px;
    margin: 30px auto;
    padding: 25px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    /* Section headers */
    .complaint-form h2,
    .complaint-form h3 {
    margin-top: 20px;
    margin-bottom: 10px;
    font-size: 20px;
    color: #333;
    border-bottom: 2px solid #007bff;
    padding-bottom: 5px;
    }

    /* Grid rows */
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

    /* Inputs */
    .complaint-form input,
    .complaint-form select,
    .complaint-form textarea,
    .complaint-form button {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    }

    /* Focus */
    .complaint-form input:focus,
    .complaint-form select:focus,
    .complaint-form textarea:focus {
    border-color: #007bff;
    outline: none;
    }

    /* Labels */
    .complaint-form label {
    font-size: 14px;
    color: #444;
    }

    /* Radio & checkbox inline */
    .complaint-form input[type="radio"],
    .complaint-form input[type="checkbox"] {
    width: auto;
    margin-right: 8px;
    }

    /* Button */
    .complaint-form button {
    background: #007bff;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
    border: none;
    }
    .complaint-form button:hover {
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
        $(".complaint-form").on("submit", function(e){
            e.preventDefault();

            var form = $(this);
            var submitBtn = form.find("button[type=submit]");
            var originalText = submitBtn.text();

            submitBtn.prop("disabled", true).text("Submitting...");

            var formData = new FormData(this); // For file uploads

            $.ajax({
                url: "/complaints",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response){
                    $(".complaint-form").prepend('<div class="success-message" style="color:green;margin-bottom:15px;">'+response.message+'</div>');
                    form[0].reset();
                },
                error: function(xhr){
                    if(xhr.status === 422){
                        let errors = xhr.responseJSON.errors;
                        let errorHtml = '<div class="error-message" style="color:red;margin-bottom:15px;"><ul>';
                        $.each(errors, function(key,value){
                            errorHtml += '<li>'+value[0]+'</li>';
                        });
                        errorHtml += '</ul></div>';
                        form.prepend(errorHtml);
                    } else {
                        form.prepend('<div class="error-message" style="color:red;margin-bottom:15px;">Something went wrong. Please try again.</div>');
                    }
                },
                complete: function(){
                    submitBtn.prop("disabled", false).text(originalText);
                }
            });
        });
    });
</script>
@endpush