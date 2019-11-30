@extends('front.layouts.master')
@section('title','Products Details')
@section('content')
    <!-- Page Content-->
    <div class="container">
        <!-- Gallery + details-->
        <div class="bg-light box-shadow-lg rounded-lg px-4 py-3 mb-5">
            <div class="px-lg-3">
                <div class="row">
                    <!-- Product gallery-->
                    <div class="col-lg-8 pr-lg-0 pt-lg-4">
                        <div class="cz-product-gallery">

                            <?php $is = 1; ?>
                            <div class="cz-thumblist order-sm-1">
                                @foreach($products->productImage as $image)
                                    <a class="cz-thumblist-item {{ $is == 1 ?  'active' : ''  }}" href="#serial{{ $image->id }}"><img src="{{ asset($image->image) }}" alt="{{ $products->name}}"></a>
                                    <?php $is++; ?>
                                @endforeach
                            </div>

                            <?php $i = 1; ?>
                            <div class="cz-preview order-sm-2">
                                @foreach($products->productImage as $image)
                                <div class="cz-preview-item {{ $i == 1 ?  'active' : ''  }} " id="serial{{ $image->id }}">
                                    <img class="cz-image-zoom" src="{{ asset($image->image) }}" data-zoom="{{ asset($image->image) }}" alt="{{ $products->name}}">
                                    <div class="cz-image-zoom-pane"></div>
                                </div>
                                    <?php $i++; ?>
                                @endforeach
                            </div>

                        </div>
                    </div>
                    <!-- Product details-->
                    <div class="col-lg-4 pt-4 pt-lg-0 cz-image-zoom-pane">
                        <div class="product-details ml-auto pb-3">
                            <div class="mb-3 pt-4">
                                <h3 class="product-title">  {{ $products->name }} </h3>
                                {{--                                <del class="text-muted font-size-lg mr-3">$25.<small>00</small></del><span class="badge badge-danger badge-shadow align-middle mt-n2">Sale</span>--}}
                            </div>
                            <div class="mb-3">
                                <span class="h3 font-weight-normal text-accent mr-1">BDT  {{ $products->price }}</span>
                            </div>
                            <div class="font-size-sm mb-4"><span class="text-heading font-weight-medium mr-1">Color:</span><span class="text-muted">Red/Dark blue/White</span></div>
                            <div class="form-group d-flex align-items-center">
                                <a href="{{ url('add-to-cart/'.$products->id) }}" class="btn btn-primary btn-shadow btn-block"> <i class="fas fa-shopping-cart"></i>Add to Cart</a>
                            </div>
{{--                            </form>--}}
                            <!-- Product panels-->
                            <div class="accordion mb-4" id="productPanels">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="accordion-heading"><a href="#productInfo" role="button" data-toggle="collapse" aria-expanded="true" aria-controls="productInfo"><i class="czi-announcement text-muted font-size-lg align-middle mt-n1 mr-2"></i>Product info<span class="accordion-indicator"><i data-feather="chevron-up"></i></span></a></h3>
                                    </div>
                                    <div class="collapse show" id="productInfo" data-parent="#productPanels">
                                        <div class="card-body">
                                            <p>
                                                {!! $products->description !!}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Sharing-->

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Product description section 1-->
        <div class="row align-items-center py-md-3">
{{--            <div class="col-lg-5 col-md-6 offset-lg-1 order-md-2"><img class="d-block rounded-lg" src="{{ asset('/') }}cartzilla/img/shop/single/prod-img.jpg" alt="Image"></div>--}}
            <div class="col-lg-4 col-md-6 offset-lg-1 py-4 order-md-1">
                <h2 class="h3 mb-4 pb-2">Products Details</h2>
{{--                <h6 class="font-size-base mb-3">Soft cotton blend</h6>--}}
                <p class="font-size-sm text-muted pb-2">
                    {!! $products->description !!}</p>

            </div>
        </div>


        </div>
{{--    </div>--}}


    <!-- Reviews-->
    <div class="border-top border-bottom my-lg-3 py-5" style="min-width: 100%;">
        <div class="container" id="reviews">
            <div class="row"">

                <!-- Leave review form-->
                <div class="col-md-7 mt-2 pt-4 mt-md-0 pt-md-0">
                    <div class="bg-secondary py-grid-gutter px-grid-gutter rounded-lg">
                        <h3 class="h4 pb-2">Write a review</h3>
                        <form action="{{ route('customer-review') }}" class="needs-validation" method="post" novalidate>
                            @csrf
                            <div class="form-group">
                                <label for="review-rating">Rating<span class="text-danger">*</span></label>
                                <select class="custom-select" name="review_rating" required id="review-rating">
                                    <option value="">Choose rating</option>
                                    <option value="5">5 stars</option>
                                    <option value="4">4 stars</option>
                                    <option value="3">3 stars</option>
                                    <option value="2">2 stars</option>
                                    <option value="1">1 star</option>
                                </select>
                                <div class="invalid-feedback">Please choose rating!</div>
                            </div>
                            <input type="hidden" name="product_id" value="{{ $products->id }}">

                            <div class="form-group">
                                <label for="review-text">Review<span class="text-danger">*</span></label>
                                <textarea class="form-control" name="comments" rows="4" required id="review-text"></textarea>
                                <div class="invalid-feedback">Please write a review!</div><small class="form-text text-muted">Your review must be at least 50 characters.</small>
                            </div>
                            <button style="float: right; clear: both" class="btn btn-primary btn-shadow pull-right" type="submit">Submit a Review</button>
                            <div style="clear: both"></div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row py-3 mt-3">
                <!-- Reviews list-->
                <div class="col-md-7">


                    @foreach($reviews as $review)

                        <div class="product-review pb-4 mb-4 border-bottom">
                            <div class="d-flex mb-3">
                                <div class="media align-items-center mr-4 pr-2"><img class="rounded-circle" width="50" src="{{ asset('/') }}uploads/images/avater.png" alt="{{ $review->user->full_name  }}"/>
                                    <div class="media-body pl-3">
                                        <h6 class="font-size-sm mb-0">{{ $review->user->full_name  }}</h6><span class="font-size-ms text-muted">{{ $review->created_at->toFormattedDateString()  }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="font-size-ms text-muted">Product Rating : {{ $review->review_rating  }}</div>
                                </div>
                            </div>
                            <p class="font-size-md mb-2">{{ $review->comments  }}</p>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
    <!-- Product carousel (Style with)-->
    <div class="container pt-5">
        <h2 class="h3 text-center pb-4">Related Products</h2>
        <div class="cz-carousel cz-controls-static cz-controls-outside">
            <div class="cz-carousel-inner" data-carousel-options="{&quot;items&quot;: 2, &quot;controls&quot;: true, &quot;nav&quot;: false, &quot;autoHeight&quot;: true, &quot;responsive&quot;: {&quot;0&quot;:{&quot;items&quot;:1},&quot;500&quot;:{&quot;items&quot;:2, &quot;gutter&quot;: 18},&quot;768&quot;:{&quot;items&quot;:3, &quot;gutter&quot;: 20}, &quot;1100&quot;:{&quot;items&quot;:4, &quot;gutter&quot;: 30}}}">
                <!-- Product-->

                @foreach($mightLikeHave as $product)
                    <div class="col-md-4 col-sm-6 px-2">
                        <div class="card product-card mb-5 mt-2">
                            {{--                    <button class="btn-wishlist btn-sm" type="button" data-toggle="tooltip" data-placement="left" title="Add to wishlist"><i class="czi-heart"></i></button>--}}
                            @foreach($product->productImage as $image)
                                <a class="card-img-top d-block overflow-hidden" href="{{ route('details',['id'=>$product->id, 'slug'=>$product->slug]) }}">
                                    <img class="product-img" src="{{ asset($image->image) }}" alt="{{ $product->name }}">
                                </a>
                            @endforeach
                            <div class="card-body py-2"><a class="product-meta d-block font-size-xs pb-1" href="{{ route('products.cat',['id'=>$product->category->id,'slug'=>$product->category->slug ]) }}">{{ $product->category->name }}</a>
                                <h3 class="product-title font-size-sm"><a href="{{ route('details',['id'=>$product->id, 'slug'=>$product->slug]) }}">{{ $product->name }}</a></h3>


                                <div class="d-flex justify-content-between">
                                    <div class="product-price text-accent">BDT {{ $product->price }}</div>
                                    @if($product->reward_points == null)
                                    @else
                                        <p>Reward : {{ $product->reward_points }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="card-body card-body-hidden">
                                <p class="btn-holder"><a href="{{ url('add-to-cart/'.$product->id) }}" class="btn btn-primary btn-sm btn-block mb-2" role="button">Add to cart</a></p>

                            </div>
                        </div>
                        <hr class="d-sm-none">
                    </div>
                @endforeach
                <!-- Product-->
            </div>
        </div>
    </div>
@endsection
