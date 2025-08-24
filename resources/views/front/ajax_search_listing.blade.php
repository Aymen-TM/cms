@foreach ($listings as $listing)

            @if($listing->user_id !=0)
                @php
                    $t_data = \App\Models\PackagePurchase::where('user_id',$listing->user_id)->where('currently_active',1)->first();
                @endphp
                @if($t_data->package_end_date < date('Y-m-d'))
                    @continue
                @endif
            @endif

            <div class="col-lg-6 col-md-12">
                <div class="listing-item effect-item">
					<div class="photo image-effect">
                        <a href="{{ route('front_listing_detail',$listing->listing_slug) }}"><img src="{{ asset('uploads/listing_featured_photos/'.$listing->listing_featured_photo) }}" alt=""></a>
                        <div class="brand">
                            <a href="{{ route('front_listing_brand_detail',$listing->rListingBrand->listing_brand_slug) }}">{{ $listing->rListingBrand->listing_brand_name }}</a>
                        </div>
                        @if($listing->is_featured == 'Yes')
                            <div class="featured-text">{{ FEATURED }}</div>
                        @endif
                    </div>
                    <div class="text">

                        <div class="type-price">
                            <div class="type">
                                @if($listing->listing_type == 'normal')
                                <div class="inner-new">
                                    Normal
                                </div>
                                @elseif($listing->listing_type == 'événement')
                                <div class="inner-used">
                                    Événement
                                </div>
                                @endif
                            </div>
                            <div class="price">
                                 {{ number_format($listing->listing_price) }} DA/jour
                            </div>
                        </div>


                        <h3><a href="{{ route('front_listing_detail',$listing->listing_slug) }}">{{ $listing->listing_name }}</a></h3>
                        <div class="location">
                            <a href="{{ route('front_listing_location_detail',$listing->rListingLocation->listing_location_slug) }}"><i class="fas fa-map-marker-alt"></i> {{ $listing->rListingLocation->listing_location_name }}</a>
                        </div>

                       
                        </div>

                        

                    </div>
                </div>
            </div>
        @endforeach

{{ $listings->links('front.custom_paginator') }}