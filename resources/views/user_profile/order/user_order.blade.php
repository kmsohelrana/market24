@extends('front.layouts.master')
@section('title','User Profile')
@section('content')
    <div class="container pb-5 mb-2 mb-md-3">
        <div class="row">
            <!-- Sidebar-->
        @include('user_profile.partials.sidebar')
        <!-- Content  -->
            <section class="col-lg-8">
                <!-- Toolbar-->
                <div class="d-flex justify-content-between align-items-center pt-lg-2 pb-4 pb-lg-5 mb-lg-3">
                    <div class="form-inline">
{{--                        <label class="text-light opacity-75 text-nowrap mr-2 d-none d-lg-block" for="order-sort">Sort orders:</label>--}}
{{--                        <select class="form-control custom-select" id="order-sort">--}}
{{--                            <option>All</option>--}}
{{--                            <option>Delivered</option>--}}
{{--                            <option>In Progress</option>--}}
{{--                            <option>Delayed</option>--}}
{{--                            <option>Canceled</option>--}}
{{--                        </select>--}}
                    </div>
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.logout') }}"
                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">Sign out

                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
                <!-- Orders list-->
                <div class="table-responsive font-size-md">
                    <table class="table table-hover mb-0">
                        <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date Purchased</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Order Track</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($order as $orders)
                        <tr>
                            <td class="py-3"><a class="nav-link-style font-weight-medium font-size-sm" href="#" data-toggle="modal">{{ $orders->id }}</a></td>
                            <td class="py-3">{{ $orders->created_at->format('d/m/Y') }}</td>
                            <td class="py-3"><span class="badge badge-info m-0">{{ $orders->delivery_status }}</span></td>
                            <td class="py-3">tk {{ $orders->grandTotal }}</td>
                            <td class="py-3"><a class="btn btn-info" href="{{ route('order-tracking',$orders->id) }}">Order Tracking</a></td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                    {{ $order->links() }}
                </div>
                <hr class="pb-4">
                <!-- Pagination-->
{{--                <nav class="d-flex justify-content-between pt-2" aria-label="Page navigation">--}}
{{--                    <ul class="pagination">--}}
{{--                        <li class="page-item"><a class="page-link" href="#"><i class="czi-arrow-left mr-2"></i>Prev</a></li>--}}
{{--                    </ul>--}}
{{--                    <ul class="pagination">--}}
{{--                        <li class="page-item d-sm-none"><span class="page-link page-link-static">2 / 5</span></li>--}}
{{--                        <li class="page-item d-none d-sm-block"><a class="page-link" href="#">1</a></li>--}}
{{--                        <li class="page-item active d-none d-sm-block" aria-current="page"><span class="page-link">2<span class="sr-only">(current)</span></span></li>--}}
{{--                        <li class="page-item d-none d-sm-block"><a class="page-link" href="#">3</a></li>--}}
{{--                        <li class="page-item d-none d-sm-block"><a class="page-link" href="#">4</a></li>--}}
{{--                        <li class="page-item d-none d-sm-block"><a class="page-link" href="#">5</a></li>--}}
{{--                    </ul>--}}
{{--                    <ul class="pagination">--}}
{{--                        <li class="page-item"><a class="page-link" href="#" aria-label="Next">Next<i class="czi-arrow-right ml-2"></i></a></li>--}}
{{--                    </ul>--}}
{{--                </nav>--}}
            </section>
        </div>
    </div>
@endsection
