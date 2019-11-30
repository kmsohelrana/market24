<aside class="col-lg-3 pt-3 pt-lg-0">
    <!-- Sidebar--><a class="cz-sidebar-toggler" href="#shop-sidebar" data-toggle="sidebar"><i class="czi-menu"></i>
        <div class="font-size-xs mt-n1">Sidebar</div></a>
    <div class="cz-sidebar rounded-lg box-shadow-lg" id="shop-sidebar">
        <div class="cz-sidebar-header box-shadow-sm">
            <button class="close ml-auto" type="button" data-dismiss="sidebar" aria-label="Close"><span class="d-inline-block font-size-xs font-weight-normal align-middle">Close sidebar</span><span class="d-inline-block align-middle ml-2" aria-hidden="true">&times;</span></button>
        </div>
        <div class="cz-sidebar-body" data-simplebar data-simplebar-auto-hide="true">
            <!-- Categories-->
            <div class="widget widget-categories mb-4 pb-4 border-bottom">
                <h3 class="widget-title">Categories</h3>
                <div class="accordion mt-n1" id="shop-categories">
                    @foreach($categories as $category)

                    <div class="card">
                        <div class="card-header">
                            <h3 class="accordion-heading"><a class="collapsed" href="#{{ $category->slug  }}" role="button" data-toggle="collapse" aria-expanded="false" aria-controls="{{ $category->slug  }}">{{ $category->name  }}<span class="accordion-indicator"></span></a></h3>
                        </div>
                        <div class="collapse" id="{{ $category->slug  }}" data-parent="#shop-categories">
                            <div class="card-body">
                                <div class="widget widget-links cz-filter">
{{--                                    <div class="input-group-overlay input-group-sm mb-2">--}}
{{--                                        <input class="cz-filter-search form-control form-control-sm appended-form-control" type="text" placeholder="Search">--}}
{{--                                        <div class="input-group-append-overlay"><span class="input-group-text"><i class="czi-search"></i></span></div>--}}
{{--                                    </div>--}}
                                    <ul class="widget-list cz-filter-list pt-1" style="height: 12rem;" data-simplebar data-simplebar-auto-hide="false">
{{--                                        <li class="widget-list-item cz-filter-item"><a class="widget-list-link d-flex justify-content-between align-items-center" href="#"><span class="cz-filter-item-text">View all</span><span class="font-size-xs text-muted ml-3">1,953</span></a></li>--}}
                                        @foreach($category->subCategory as $subcategory)
                                            <li class="widget-list-item cz-filter-item">
                                                <a class="widget-list-link d-flex justify-content-between align-items-center" href="{{ route('subcat.show',['id'=>$subcategory->id,'slug'=>$subcategory->slug,]) }}">
                                                    <span class="cz-filter-item-text">{{ $subcategory->name }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                    <!-- Clothing-->
                </div>
            </div>

            <!-- Filter by Brand-->
            <div class="widget cz-filter mb-4 pb-4 border-bottom">
                <h3 class="widget-title">Brand</h3>
                <ul class="widget-list cz-filter-list list-unstyled pt-1" style="height: 12rem;" data-simplebar data-simplebar-auto-hide="false">
                    @foreach($brands as $brand)
                    <li class="cz-filter-item d-flex justify-content-between align-items-center mb-1">
                        <a href="{{ route('brand.show',['id'=>$brand->id,'slug'=>$brand->slug,]) }}" class="">{{ $brand->name }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</aside>
