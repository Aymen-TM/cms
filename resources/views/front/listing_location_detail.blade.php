@extends('front.app_front')

@section('content')

    <div class="page-banner" style="background-image: url('{{ asset('uploads/page_banners/'.$listing_location_page_data->banner) }}')">
        <div class="page-banner-bg"></div>
        <h1>{{ LISTING_LOCATION_COLON }} {{ $listing_location_detail->listing_location_name }}</h1>
        <nav>
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('front_listing_location_all') }}">{{ $listing_location_page_data->name }}</a></li>
                <li class="breadcrumb-item active">{{ $listing_location_detail->listing_location_name }}</li>
            </ol>
        </nav>
    </div>

    <div class="page-content">
        <div class="container">
            <div class="row listing pt_0 pb_0">

                @if($listing_items->isEmpty())
                    <div class="text-danger">
                        {{ NO_RESULT_FOUND }}
                    </div>
                @else
                    @foreach($listing_items as $row)

                    @if($row->user_id !=0)
                        @php
                            $t_data = \App\Models\PackagePurchase::where('user_id',$row->user_id)->where('currently_active',1)->first();
                        @endphp
                        @if($t_data->package_end_date < date('Y-m-d'))
                            @continue
                        @endif
                    @endif

                        <div class="col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                            <div class="listing-item effect-item">
                                <div class="photo image-effect">
                                    <a href="{{ route('front_listing_detail',$row->listing_slug) }}"><img src="{{ asset('uploads/listing_featured_photos/'.$row->listing_featured_photo) }}" alt=""></a>
                                    <div class="brand">
                                        <a href="{{ route('front_listing_brand_detail',$row->rListingBrand->listing_brand_slug) }}">{{ $row->rListingBrand->listing_brand_name }}</a>
                                    </div>
                                    @if($row->is_featured == 'Yes')
                                        <div class="featured-text">{{ FEATURED }}</div>
                                    @endif
                                </div>
                                <div class="text">

                                    <div class="type-price">
                                        <div class="type">
                                            @if($row->listing_type == 'New Car' || $row->listing_type == 'normal')
                                            <div class="inner-new">
                                                normal
                                            </div>
                                            @elseif($row->listing_type == 'Used Car' || $row->listing_type == 'événement')
                                            <div class="inner-used">
                                                événement
                                            </div>
                                            @else
                                            <div class="inner-used">
                                                {{ $row->listing_type }}
                                            </div>
                                            @endif
                                        </div>
                                        <div class="price">
                                            {{ number_format($row->listing_price) }} DA/jour
                                        </div>
                                    </div>


                                    <h3><a href="{{ route('front_listing_detail',$row->listing_slug) }}">{{ $row->listing_name }}</a></h3>
                                    <div class="location">
                                        <a href="{{ route('front_listing_location_detail',$row->rListingLocation->listing_location_slug) }}"><i class="fas fa-map-marker-alt"></i> {{ $row->rListingLocation->listing_location_name }}</a>
                                    </div>

                    
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="col-md-12">
                        {{ $listing_items->links() }}
                    </div>

                @endif

            </div>
        </div>
    </div>

@endsection
