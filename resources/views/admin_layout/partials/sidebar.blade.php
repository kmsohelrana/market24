<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.home') }}" class="brand-link">
        <span class="brand-text font-weight-light">Market24Ltd</span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('admin.home') }}" class="nav-link @if((Request::is('admin/home')))  active @endif">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-item has-treeview @if((Request::is('super-admin/admins')) OR Request::is('super-admin/admins/*') OR (Request::is('super-admin/roles')) OR Request::is('super-admin/roles/*'))   menu-open @endif">
                    <a href="#" class="nav-link @if((Request::is('super-admin/admins')) OR Request::is('super-admin/admins/*') OR (Request::is('super-admin/roles')) OR Request::is('super-admin/roles/*'))  active @endif">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            Admins
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admins.index') }}" class="nav-link @if((Request::is('super-admin/admins')) OR Request::is('super-admin/admins/*'))  active @endif">
                                <i class="nav-icon fab fa-dashcube"></i>
                                <p>Admins</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('roles.index') }}" class="nav-link @if((Request::is('super-admin/roles')) OR Request::is('super-admin/roles/*'))  active @endif">
                                <i class="nav-icon fab fa-dashcube"></i>
                                <p>Roles</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview @if((Request::is('super-admin/category')) OR Request::is('super-admin/category/*') OR (Request::is('super-admin/sub-category')) OR Request::is('super-admin/sub-category/*') OR (Request::is('super-admin/brand')) OR Request::is('super-admin/brand/*') OR (Request::is('super-admin/product')) OR Request::is('super-admin/product/*') )   menu-open @endif">
                    <a href="#" class="nav-link @if((Request::is('super-admin/category')) OR Request::is('super-admin/category/*') OR (Request::is('super-admin/sub-category')) OR Request::is('super-admin/sub-category/*') OR (Request::is('super-admin/brand')) OR Request::is('super-admin/brand/*') OR (Request::is('super-admin/product')) OR Request::is('super-admin/product/*'))  active @endif">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            Products
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('product-list')
                        <li class="nav-item">
                            <a href="{{ route('product.index') }}" class="nav-link @if((Request::is('super-admin/product')) OR Request::is('super-admin/product/*'))  active @endif">
                                <i class="nav-icon fab fa-dashcube"></i>
                                <p>
                                    Products
                                </p>
                            </a>
                        </li>
                        @endcan
                            @can('category-list')
                        <li class="nav-item">
                            <a href="{{ route('category.index') }}" class="nav-link @if((Request::is('super-admin/category')) OR Request::is('super-admin/category/*'))  active @endif">
                                <i class="nav-icon fab fa-dashcube"></i>
                                <p>Category</p>
                            </a>
                        </li>
                            @endcan
                            @can('subcategory-list')
                        <li class="nav-item">
                            <a href="{{ route('sub-category.index') }}" class="nav-link @if((Request::is('super-admin/sub-category')) OR Request::is('super-admin/sub-category/*'))  active @endif">
                                <i class="nav-icon fab fa-delicious"></i>
                                <p>Sub Category</p>
                            </a>
                        </li>
                            @endcan
                                @can('brand-list')
                        <li class="nav-item">
                            <a href="{{ route('brand.index') }}" class="nav-link @if((Request::is('super-admin/brand')) OR Request::is('super-admin/brand/*'))  active @endif">
                                <i class="nav-icon fab fa-delicious"></i>
                                <p>Brand</p>
                            </a>
                        </li>
                            @endcan
                    </ul>
                </li>

                @can('order-list')
                <li class="nav-item has-treeview @if((Request::is('super-admin/orders')) OR Request::is('super-admin/orders/*') )  menu-open @endif">
                    <a href="#" class="nav-link @if((Request::is('super-admin/orders')) OR Request::is('super-admin/orders/*') )  active @endif">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            Orders
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('orders.index') }}" class="nav-link @if((Request::is('super-admin/orders')) OR Request::is('super-admin/orders/*'))  active @endif">
                                <i class="fab fa-servicestack"></i>
                                <p>Orders</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                <li class="nav-item has-treeview @if((Request::is('super-admin/servicecategory')) OR Request::is('super-admin/servicecategory/*') OR (Request::is('super-admin/service')) OR Request::is('super-admin/service/*'))  menu-open @endif">
                    <a href="#" class="nav-link @if((Request::is('super-admin/servicecategory')) OR Request::is('super-admin/servicecategory/*') OR (Request::is('super-admin/service')) OR Request::is('super-admin/service/*'))  active @endif">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            Service
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('servicecategory-list')
                        <li class="nav-item">
                            <a href="{{ route('servicecategory.index') }}" class="nav-link @if((Request::is('super-admin/servicecategory')) OR Request::is('super-admin/servicecategory/*'))  active @endif">
                                <i class="fab fa-servicestack"></i>
                                <p>
                                    Service Category
                                </p>
                            </a>
                        </li>
                        @endcan
                            @can('service-list')
                        <li class="nav-item">
                            <a href="{{ route('service.index') }}" class="nav-link @if((Request::is('super-admin/service')) OR Request::is('super-admin/service/*'))  active @endif">
                                <i class="fab fa-servicestack"></i>
                                <p>
                                    Service
                                </p>
                            </a>
                        </li>
                            @endcan
                    </ul>
                </li>
                @can('productrequest-list')
                <li class="nav-item has-treeview @if((Request::is('super-admin/product-request')) OR Request::is('super-admin/product-request/*'))  menu-open @endif">
                    <a href="#" class="nav-link @if((Request::is('super-admin/product-request')) OR Request::is('super-admin/product-request/*'))  active @endif">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>Product Request<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('product-request.index') }}" class="nav-link @if((Request::is('super-admin/product-request')) OR Request::is('super-admin/product-request/*'))  active @endif">
                                <i class="fab fa-servicestack"></i>
                                <p>Product Request</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('serviceassistantrequest-list')
                <li class="nav-item has-treeview @if((Request::is('super-admin/servicerequest')) OR Request::is('super-admin/servicerequest/*'))  menu-open @endif">
                    <a href="#" class="nav-link @if((Request::is('super-admin/servicerequest')) OR Request::is('super-admin/servicerequest/*'))  active @endif">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            Service Assistant Request
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('servicerequest.index') }}" class="nav-link @if((Request::is('super-admin/servicerequest')) OR Request::is('super-admin/servicerequest/*'))  active @endif">
                                <i class="fab fa-servicestack"></i>
                                <p>
                                    Service Request
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('courierrequest-list')
                    <li class="nav-item has-treeview @if((Request::is('super-admin/courier-list')) OR Request::is('super-admin/courier-list/*'))  menu-open @endif">
                    <a href="#" class="nav-link @if((Request::is('super-admin/courier-list')) OR Request::is('super-admin/courier-list/*'))  active @endif">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            Courier Request
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('courier-list') }}" class="nav-link @if((Request::is('super-admin/courier-list')) OR Request::is('super-admin/courier-list/*'))  active @endif">
                                <i class="fab fa-servicestack"></i>
                                <p>
                                    Courier Request List
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('negotiationrequest-list')
                    <li class="nav-item has-treeview @if((Request::is('super-admin/negotiation-list')) OR Request::is('super-admin/negotiation-list/*'))  menu-open @endif">
                    <a href="#" class="nav-link @if((Request::is('super-admin/negotiation-list')) OR Request::is('super-admin/negotiation-list/*'))  active @endif">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            Negotiation Request
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('negotiation-list') }}" class="nav-link @if((Request::is('super-admin/negotiation-list')) OR Request::is('super-admin/negotiation-list/*'))  active @endif">
                                <i class="fab fa-servicestack"></i>
                                <p>Negotiation Request List</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('testimonial-list')
                    <li class="nav-item">
                    <a href="{{ route('testimonial.index') }}" class="nav-link @if((Request::is('super-admin/testimonial')) OR Request::is('super-admin/testimonial/*'))  active @endif">
                        <i class="nav-icon fas fa-certificate"></i>
                        <p>Testimonial</p>
                    </a>
                </li>
                @endcan

                @can('partner-list')
                    <li class="nav-item">
                    <a href="{{ route('partner.index') }}" class="nav-link @if((Request::is('super-admin/partner')) OR Request::is('super-admin/partner/*'))  active @endif">
                        <i class="nav-icon far fa-handshake"></i>
                        <p>Partner</p>
                    </a>
                </li>
                @endcan
                @can('team-list')

                <li class="nav-item">
                    <a href="{{ route('team.index') }}" class="nav-link @if((Request::is('super-admin/team')) OR Request::is('super-admin/team/*'))  active @endif">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>
                            Team
                        </p>
                    </a>
                </li>
                @endcan
                @can('aboutus-list')

                <li class="nav-item">
                    <a href="{{ route('about-us.index') }}" class="nav-link @if((Request::is('super-admin/about-us')) OR Request::is('super-admin/about-us/*'))  active @endif">
                        <i class="nav-icon fas fa-arrows-alt"></i>
                        <p>
                            About Us
                        </p>
                    </a>
                </li>
                @endcan
                @can('page-list')
                    <li class="nav-item">
                    <a href="{{ route('pages.index') }}" class="nav-link @if((Request::is('super-admin/pages')) OR Request::is('super-admin/pages/*'))  active @endif">
                        <i class="nav-icon fas fa-arrows-alt"></i>
                        <p>
                            Pages
                        </p>
                    </a>
                </li>
                @endcan
                @can('address-list')
                    <li class="nav-item">
                    <a href="{{ route('address.index') }}" class="nav-link @if((Request::is('super-admin/address')) OR Request::is('super-admin/address/*'))  active @endif">
                        <i class="nav-icon fas fa-map-signs"></i>
                        <p>Address</p>
                    </a>
                </li>
                @endcan

                @can('contact-list')

                <li class="nav-item">
                    <a href="{{ route('contact-form.index') }}" class="nav-link @if((Request::is('contact-form')) OR Request::is('contact-form/*'))  active @endif">
                        <i class="nav-icon fas fa-envelope-open-text"></i>
                        <p>
                            Contact
                        </p>
                    </a>
                </li>

                @endcan

                @can('blog-list')

                <li class="nav-item">
                    <a href="{{ route('blog.index') }}" class="nav-link @if((Request::is('super-admin/blog')) OR Request::is('super-admin/blog/*'))  active @endif">
                        <i class="nav-icon fas fa-stop-circle"></i>
                        <p>
                            Blog
                        </p>
                    </a>
                </li>

                @endcan

                <li class="nav-item has-treeview @if((Request::is('super-admin/order-approved-record')) OR Request::is('super-admin/order-approved-record/*') )  menu-open @endif">
                    <a href="#" class="nav-link @if((Request::is('super-admin/order-approved-record')) OR Request::is('super-admin/order-approved-record/*') )  active @endif">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            User Record
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('order.approved.record') }}" class="nav-link @if((Request::is('super-admin/order-approved-record')) OR Request::is('super-admin/order-approved-record/*') OR (Request::is('super-admin/order-sell-record')) OR Request::is('super-admin/order-sell-record/*'))  active @endif">
                                <i class="fab fa-servicestack"></i>
                                <p>
                                    Order Approved List
                                </p>
                            </a>
                        </li>
                    </ul>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('order.sell.record') }}" class="nav-link @if((Request::is('super-admin/order-sell-record')) OR Request::is('super-admin/order-sell-record/*'))  active @endif">
                                <i class="fab fa-servicestack"></i>
                                <p>
                                    Order Sell List
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
