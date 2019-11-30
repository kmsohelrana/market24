@extends('front.layouts.app(old)')
@section('title')
    {{ $page->page_title }}
    @endsection
@section('content')
{{--    @include('front.partials.product_banner')--}}
    <section class="inner-page-padding">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-10">
                    <div class="single-blog-box-layout1">
                        <div class="main-img">
                            <img src="{{ asset($page->image_url) }}" alt="{{ $page->page_title }}">
                        </div>
                        <div class="content-center-box">
                            <div class="item-details">
                                <h2 class="item-title text-center">{{ $page->title }}</h2>
                                <p class="text-justify">{!! $page->short_description !!}  </p>
                                <p class="text-justify">{!! $page->long_description !!}  </p>
                                <p class="text-justify">{!!  $page->conclusion !!} </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection



