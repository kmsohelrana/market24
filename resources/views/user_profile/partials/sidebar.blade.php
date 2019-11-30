<aside class="col-lg-4 pt-4 pt-lg-0">
    <div class="cz-sidebar-static rounded-lg box-shadow-lg px-0 pb-0 mb-5 mb-lg-0">
        <div class="px-4 mb-4">
            <div class="media align-items-center">
                <div class="img-thumbnail rounded-circle position-relative" style="width: 6.375rem;"><span class="badge badge-warning" data-toggle="tooltip" title="Reward points">384</span><img class="rounded-circle" src="{{ asset('/') }}uploads/images/avater.png" alt="{{ Auth::user()->full_name }}"></div>
                <div class="media-body pl-3">
                    <h3 class="font-size-base mb-0">{{ Auth::user()->full_name }}</h3><span class="text-accent font-size-sm">{{ Auth::user()->email }}</span>
                </div>
            </div>
        </div>
        <div class="bg-secondary px-4 py-3">
            <h3 class="font-size-sm mb-0 text-muted">Dashboard</h3>
        </div>
        <ul class="list-unstyled mb-0">
            <li class="border-bottom mb-0"><a class="nav-link-style d-block px-4 py-3 active" href="{{ route('user-profile') }}"><i class="czi-user align-middle mt-n1 mr-2"></i>Profile info</a></li>
            <li class="border-bottom mb-0"><a class="nav-link-style d-flex justify-content-between align-items-center px-4 py-3" href="{{ url('/account-orders') }}"><span><i class="czi-bag align-middle mt-n1 mr-2"></i>Orders</span></a></li>
            <li class="border-bottom mb-0"><a class="nav-link-style d-block px-4 py-3" href="{{ route('reward-counts') }}"><i class="czi-location align-middle mt-n1 mr-2"></i>Total Rewards</a></li>
{{--            <li class="border-bottom mb-0"><a class="nav-link-style d-block px-4 py-3" href="{{ route('order-tracking') }}"><i class="czi-location align-middle mt-n1 mr-2"></i>Order Tracking</a></li>--}}
{{--            <li class="border-bottom mb-0"><a class="nav-link-style d-flex justify-content-between align-items-center px-4 py-3 nav-link-style d-flex justify-content-between align-items-center px-4 py-3" href="#"><span><i class="czi-heart align-middle mt-n1 mr-2"></i>Wishlist</span><span class="font-size-sm text-muted">3</span></a></li>--}}
{{--            <li class="mb-0"><a class="nav-link-style d-flex justify-content-between align-items-center px-4 py-3 nav-link-style d-flex justify-content-between align-items-center px-4 py-3" href="#"><span><i class="czi-help align-middle mt-n1 mr-2"></i>Support tickets</span><span class="font-size-sm text-muted">1</span></a></li>--}}
        </ul>
{{--        <div class="bg-secondary px-4 py-3">--}}
{{--            <h3 class="font-size-sm mb-0 text-muted">Account settings</h3>--}}
{{--        </div>--}}
{{--        <ul class="list-unstyled mb-0">--}}
{{--            <li class="mb-0"><a class="nav-link-style d-block px-4 py-3" href="#"><i class="czi-card align-middle mt-n1 mr-2"></i>Payment methods</a></li>--}}
{{--        </ul>--}}
    </div>
</aside>
