<aside class="col-lg-4 pt-4 pt-lg-0">
    <div class="cz-sidebar-static rounded-lg box-shadow-lg ml-lg-auto">
        <div class="widget mb-3">
            <h2 class="widget-title text-center">Order summary</h2>
            @foreach(Cart::getContent() as $product)
                <div class="media align-items-center pb-2 border-bottom">
                    <a class="d-block mr-2" href="#">
                        <img class="summery-img" width="64" src="{{ asset($product->attributes->image) }}" alt="{{ $product->name }}"/>
                    </a>
                    <div class="media-body">
                        <h6 class="widget-product-title"><a href="#">{{ $product->name }}</a></h6>
                        <div class="widget-product-meta"><span class="text-accent mr-2">Tk {{ $product->price }}</span><span class="text-muted">x {{ $product->quantity }}</span></div>
                    </div>
                </div>
            @endforeach
        </div>
        <ul class="list-unstyled font-size-sm pb-2 border-bottom">
            <li class="d-flex justify-content-between align-items-center"><span class="mr-2">Subtotal:</span><span class="text-right">Tk {{ Cart::getSubTotal() }}</span></li>
            <li class="d-flex justify-content-between align-items-center"><span class="mr-2">Shipping:</span><span class="text-right">00</span></li>
            {{--                        <li class="d-flex justify-content-between align-items-center"><span class="mr-2">Taxes:</span><span class="text-right">$9.<small>50</small></span></li>--}}
            {{--                        <li class="d-flex justify-content-between align-items-center"><span class="mr-2">Discount:</span><span class="text-right">—</span></li>--}}
        </ul>
        <h3 class="font-weight-normal text-center my-4">Tk {{ Cart::getTotal() }}</h3>
        {{--                    <form class="needs-validation" method="post" novalidate>--}}
        {{--                        <div class="form-group">--}}
        {{--                            <input class="form-control" type="text" placeholder="Promo code" required>--}}
        {{--                            <div class="invalid-feedback">Please provide promo code.</div>--}}
        {{--                        </div>--}}
        {{--                        <button class="btn btn-outline-primary btn-block" type="submit">Apply promo code</button>--}}
        {{--                    </form>--}}
    </div>
</aside>
