@extends('front.app_front')

@section('content')

<div class="page-banner" style="background-image: url('{{ asset('uploads/page_banners/'.$listing_page_data->banner) }}')">
    <div class="page-banner-bg"></div>
    <h1>{{ $listing_page_data->name }}</h1>
    <nav>
        <ol class="breadcrumb justify-content-center">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
            <li class="breadcrumb-item active">{{ $listing_page_data->name }}</li>
        </ol>
    </nav>
</div>

<div class="page-content">
    <div class="container">
        <div class="row listing pt_0 pb_0">
            <div class="col-lg-4 col-md-6 col-sm-12">
                @php
                    $isSearchPage = request()->is('search-listing-result');
                    $formAction = $isSearchPage ? route('search-front_listing_result') : route('front_listing_result');
                @endphp
                <form id="searchFormId" method="GET" action="{{ $formAction }}">
                    @csrf
                    <div class="listing-filter">
                        <div class="lf-heading">
                            {{ FILTERS }}
                        </div>
                        <div class="lf-widget">
                            <input type="text" id="text" name="text" class="form-control" placeholder="{{ FIND_ANYTHING }}" value="{{ request()->has('text') ? request()->get('text') : '' }}">
                        </div>
                        <div class="lf-widget">
                            <h2>{{ TYPE }}</h2>
                            <div class="styled-select {{ request('listing_type') ? 'has-value' : '' }}">
                                <select name="listing_type" class="form-control" onchange="this.closest('.styled-select').classList.toggle('has-value', this.value !== ''); submitSearchForm()">
                                    <option value="">{{ SELECT_TYPE }}</option>
                                    <option value="normal" {{ request('listing_type') == 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="événement" {{ request('listing_type') == 'événement' ? 'selected' : '' }}>Événement</option>
                                </select>
                                <div class="mt-2" style="width: 100%;">
                                    <button type="button" onclick="clearListingTypeFilter()" class="btn btn-sm btn-outline-secondary" style="width: 100%; padding: 8px 0; border-radius: 8px;">
                                        Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                        @php
                            $sort_cat = [];
                            if(request()->has('brand')){
                                foreach(request()->get('brand') as $cat){
                                    array_push($sort_cat,(int)$cat);
                                }
                            }
                        @endphp
                        <div class="lf-widget">
                            <h2>{{ BRANDS }}</h2>
                            <div class="styled-select {{ request('brand') ? 'has-value' : '' }}">
                                <select name="brand[]" class="form-control" onchange="this.closest('.styled-select').classList.toggle('has-value', this.value !== ''); submitSearchForm()">
                                    <option value="">{{ SELECT_BRAND }}</option>
                                    @foreach($listing_brands as $row)
                                        <option value="{{ $row->id }}" {{ in_array($row->id, $sort_cat) ? 'selected' : '' }}>{{ $row->listing_brand_name }}</option>
                                    @endforeach
                                </select>
                                <div class="mt-2" style="width: 100%;">
                                    <button type="button" onclick="clearFilter('brand')" class="btn btn-sm btn-outline-secondary" style="width: 100%; padding: 8px 0; border-radius: 8px;">
                                        Reset
                                    </button>
                                </div>
                            </div>
                        </div>

                        @php
                            $sort_loc = [];
                            if(request()->has('location')){
                                foreach(request()->get('location') as $cat){
                                    array_push($sort_loc,(int)$cat);
                                }
                            }
                        @endphp
                        <div class="lf-widget">
                            <h2>{{ LOCATIONS }}</h2>
                            <div class="styled-select {{ request('location') ? 'has-value' : '' }}">
                                <select name="location[]" class="form-control" onchange="this.closest('.styled-select').classList.toggle('has-value', this.value !== ''); submitSearchForm()">
                                    <option value="">{{ SELECT_LOCATION }}</option>
                                    @foreach($listing_locations as $row)
                                        <option value="{{ $row->id }}" {{ in_array($row->id, $sort_loc) ? 'selected' : '' }}>{{ $row->listing_location_name }}</option>
                                    @endforeach
                                </select>
                                <div class="mt-2" style="width: 100%;">
                                    <button type="button" onclick="clearFilter('location')" class="btn btn-sm btn-outline-secondary" style="width: 100%; padding: 8px 0; border-radius: 8px;">
                                        Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="button" onclick="resetAllFilters()" class="form-control filter-button" style="background-color: #f8f9fa; color: #333; border: 1px solid #ddd;">
                                Reset All
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-8 col-md-6 col-sm-12">
                <div class="right-area">
                    <div class="row d-none" id="loader-area">
                        <div class="col-12 text-center mt-5">
                            <div>
                                <img src="{{ asset('loader.gif') }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="row" id="content-area">
                        <div class="col-12 text-center mt-5">
                            <div>
                                <img src="{{ asset('loader.gif') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let loaderHtml = $("#loader-area").html();
    (function($) {
        "use strict";
        $(document).ready(function () {
            loadListingUsingAjax();
            
            // Handle form submission
            $("#searchFormId").on('submit', function(e){
                e.preventDefault();
                submitSearchForm();
            });
            
            // Handle select changes
            $("select[name='listing_type'], select[name='brand[]'], select[name='location[]']").on('change', function(){
                submitSearchForm();
            });
            
            // Handle text input
            $("#text").on('keyup', function(e){
                if(e.keyCode === 13){
                    submitSearchForm();
                }
            });
        });
    })(jQuery);

    function loadListingUsingAjax(){
        submitSearchForm()
    }

    function submitSearchForm(){
        $('#content-area').html(loaderHtml);

        $.ajax({
            type: 'get',
            data: $('#searchFormId').serialize(),
            url: "{{ route('search-front_listing_result') }}",
            success: function (response) {
                $('#content-area').html(response);
            },
            error: function(err) {}
        });
    }

    function loadAjaxListing(url){
        $('#content-area').html(loaderHtml);
        $.ajax({
            type: 'get',
            url: url,
            success: function (response) {
                $('#content-area').html(response);
            },
            error: function(err) {}
        });
    }
    
    function clearFilter(filterName) {
        // Check if the filter is an array type (has [] in the name)
        const isArrayType = $('select[name^="' + filterName + '[]"]').length > 0;
        const selector = isArrayType ? `select[name="${filterName}[]"]` : `select[name="${filterName}"]`;
        
        const select = $(selector);
        select.val('');
        select.closest('.styled-select').removeClass('has-value');
        
        // Add a small delay for better UX
        setTimeout(() => {
            submitSearchForm();
        }, 100);
    }
    
    function clearListingTypeFilter() {
        const select = $('select[name="listing_type"]');
        select.val('');
        select.closest('.styled-select').removeClass('has-value');
        
        // Add a small delay for better UX
        setTimeout(() => {
            submitSearchForm();
        }, 100);
    }
    
    function resetAllFilters() {
        // Clear text input
        $('input[name="text"]').val('');
        
        // Clear type filter
        const typeSelect = $('select[name="listing_type"]');
        typeSelect.val('');
        typeSelect.closest('.styled-select').removeClass('has-value');
        
        // Clear brand filter
        const brandSelect = $('select[name="brand[]"]');
        brandSelect.val('');
        brandSelect.closest('.styled-select').removeClass('has-value');
        
        // Clear location filter
        const locationSelect = $('select[name="location[]"]');
        locationSelect.val('');
        locationSelect.closest('.styled-select').removeClass('has-value');
        
        // Submit the form to refresh results
        setTimeout(() => {
            submitSearchForm();
        }, 100);
    }
    
    // Initialize the has-value class on page load
    $(document).ready(function() {
        $('select[name="listing_type"]').each(function() {
            if ($(this).val()) {
                $(this).closest('.styled-select').addClass('has-value');
            }
        });
    });
</script>
@endsection