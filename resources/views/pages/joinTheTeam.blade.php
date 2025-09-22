@extends('layouts.frontend', ['title' => 'Join The Team'])

@push('styles')
    <link rel='stylesheet' id='elementor-post-17-css' href="{{ url('assets/css/post-17.css')}}" media='all' />
@endpush

@section('page-content')
<div data-elementor-type="wp-page" data-elementor-id="17" class="elementor elementor-17" data-elementor-post-type="page">
    <div class="elementor-element elementor-element-bc83b32 e-con-full e-flex e-con e-parent e-lazyloaded" data-id="bc83b32" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="elementor-element elementor-element-293acb6 e-flex e-con-boxed e-con e-child" data-id="293acb6" data-element_type="container">
            <div class="e-con-inner">
                <div class="elementor-element elementor-element-9d4f561 e-con-full e-flex e-con e-child" data-id="9d4f561" data-element_type="container">
                    <div class="elementor-element elementor-element-2581c12 elementor-widget__width-inherit elementor-widget elementor-widget-heading" data-id="2581c12" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                            <h1 class="elementor-heading-title elementor-size-default">Join The Team</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="elementor-element elementor-element-b413d1b e-flex e-con-boxed e-con e-parent e-lazyloaded" data-id="b413d1b" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
            <div class="elementor-element elementor-element-56d1bba elementor-widget elementor-widget-heading" data-id="56d1bba" data-element_type="widget" data-widget_type="heading.default">
                <div class="elementor-widget-container">
                    <h2 class="elementor-heading-title elementor-size-default">Join Our Team at <br> {{config('app.name')}}</h2>
                </div>
            </div>
            <div class="elementor-element elementor-element-eae6e5e elementor-widget elementor-widget-text-editor" data-id="eae6e5e" data-element_type="widget" data-widget_type="text-editor.default">
                <div class="elementor-widget-container">
                    <p>At {{config('app.name')}}, we believe in building stronger communities through collaboration and dedication. If you’re motivated to make a difference and share our values of integrity and service, we invite you to explore a career with us.</p>
                </div>
            </div>
            <div class="elementor-element elementor-element-8183ede e-con-full e-flex e-con e-child" data-id="8183ede" data-element_type="container">
                <div class="elementor-element elementor-element-c13f2d5 elementor-widget elementor-widget-heading" data-id="c13f2d5" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                        <h4 class="elementor-heading-title elementor-size-default">Ready to make a difference?</h4>
                    </div>
                </div>
                <div class="elementor-element elementor-element-421f36f elementor-align-center elementor-widget elementor-widget-button" data-id="421f36f" data-element_type="widget" data-widget_type="button.default">
                    <div class="elementor-widget-container">
                        <div class="elementor-button-wrapper">
                            <a class="elementor-button elementor-button-link elementor-size-sm" href="{{route('contact')}}" role="button">
                                <span class="elementor-button-content-wrapper">
                                    <span class="elementor-button-text">Contact us now</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection