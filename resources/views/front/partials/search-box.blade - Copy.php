<ul class="nav nav-tabs flex-column flex-sm-row" id="myTab" role="tablist">
                            <li class="nav-item mr-md-1">
                                <a class="nav-link active" id="ps-tab" data-toggle="tab" href="#ps" role="tab" aria-controls="ps" aria-selected="true"><i class="fa fa-shopping-bag pr-1"></i> Personal Shopper</a>
                            </li>
                            <li class="nav-item mr-md-1">
                                <a class="nav-link" id="pa-tab" data-toggle="tab" href="#pa" role="tab" aria-controls="pa" aria-selected="false"><i class="fa fa-user pr-1"></i> Personal Assistance</a>
                            </li>
                            <li class="nav-item mr-md-1">
                                <a class="nav-link" id="pc-tab" data-toggle="tab" href="#pc" role="tab" aria-controls="pc" aria-selected="false"><i class="fa fa-truck pr-1"></i> Personal Courier</a>
                            </li>
                            <li class="nav-item mr-md-1">
                                <a class="nav-link" id="pn-tab" data-toggle="tab" href="#pn" role="tab" aria-controls="pn" aria-selected="false"><i class="fa fa-thumbs-up pr-1"></i> Personal Negotiator</a>
                            </li>
                        </ul>
                        <div class="tab-content search py-5" id="myTabContent">
                            <div class="tab-pane fade show active row" id="ps" role="tabpanel" aria-labelledby="ps-tab">
                                <div class="col-md-3 text-left">
                                        <input type="file" id="image" name="image" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <input type="file" id="video" name="video" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <input type="file" id="audio" name="audio" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('image').click(); return false"><i class="fa fa-image fa-2x"></i></a>
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('video').click(); return false"><i class="fa fa-file-video-o fa-2x"></i></a>
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('audio').click(); return false"><i class="fa fa-volume-up fa-2x"></i></a>
                                </div>
                                <div class="col-md-9">
                                    <form action="{{ url('/searchItem') }}" method="get">
                                        <div class="row">
                                            <div class="col-xl-10 col-lg-10 col-md-8 col-sm-12 col-xs-12">
                                                <div class="form-group">
                                                    <input type="text" name="searchItem" class="form-control search-input bg-transparent border-top-0 border-left-0 border-right-0 rounded-0 pl-4" placeholder="What are you looking for?" />
                                                    <div class="lis-search">
                                                        <i class="fa fa-search lis-primary"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-2 col-lg-2 col-md-4 col-sm-12 col-xs-12">
                                                <button type="submit" class="btn btn-success btn-block btn-lg"><i class="fa fa-search pr-1"></i>Search</button>
                                                {{--                                        <a href="#" class="btn btn-success btn-block btn-md"><i class="fa fa-search pr-1"></i> Search</a>--}}
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div style="clear: both;"></div>
                            </div>

                            <div class="tab-pane fade" id="pa" role="tabpanel" aria-labelledby="pa-tab">
                                <div class="row">
                                    <div class="col-md-3 text-left">
                                        <input type="file" id="image" name="image" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <input type="file" id="video" name="video" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <input type="file" id="audio" name="audio" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('image').click(); return false"><i class="fa fa-image fa-2x"></i></a>
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('video').click(); return false"><i class="fa fa-file-video-o fa-2x"></i></a>
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('audio').click(); return false"><i class="fa fa-volume-up fa-2x"></i></a>
                                </div>
                                <div class="col-md-9">
                                    <form action="{{ url('/searchItem') }}" method="get">
                                        <div class="row">
                                            <div class="col-xl-10 col-lg-10 col-md-8 col-sm-12 col-xs-12">
                                                <div class="form-group">
                                                    <input type="text" name="searchItem" class="form-control search-input bg-transparent border-top-0 border-left-0 border-right-0 rounded-0 pl-4" placeholder="What are you looking for?" />
                                                    <div class="lis-search">
                                                        <i class="fa fa-search lis-primary"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-2 col-lg-2 col-md-4 col-sm-12 col-xs-12">
                                                <button type="submit" class="btn btn-success btn-block btn-lg"><i class="fa fa-search pr-1"></i>Search</button>
                                                {{--                                        <a href="#" class="btn btn-success btn-block btn-md"><i class="fa fa-search pr-1"></i> Search</a>--}}
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div style="clear: both;"></div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pc" role="tabpanel" aria-labelledby="pc-tab">
                                <div class="row">
                                    <div class="col-md-3 text-left">
                                        <input type="file" id="image" name="image" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <input type="file" id="video" name="video" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <input type="file" id="audio" name="audio" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('image').click(); return false"><i class="fa fa-image fa-2x"></i></a>
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('video').click(); return false"><i class="fa fa-file-video-o fa-2x"></i></a>
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('audio').click(); return false"><i class="fa fa-volume-up fa-2x"></i></a>
                                </div>
                                <div class="col-md-9">
                                    <form action="{{ url('/searchItem') }}" method="get">
                                        <div class="row">
                                            <div class="col-xl-10 col-lg-10 col-md-8 col-sm-12 col-xs-12">
                                                <div class="form-group">
                                                    <input type="text" name="searchItem" class="form-control search-input bg-transparent border-top-0 border-left-0 border-right-0 rounded-0 pl-4" placeholder="What are you looking for?" />
                                                    <div class="lis-search">
                                                        <i class="fa fa-search lis-primary"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xl-2 col-lg-2 col-md-4 col-sm-12 col-xs-12">
                                                <button type="submit" class="btn btn-success btn-block btn-lg"><i class="fa fa-search pr-1"></i>Search</button>
                                                {{--                                        <a href="#" class="btn btn-success btn-block btn-md"><i class="fa fa-search pr-1"></i> Search</a>--}}
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div style="clear: both;"></div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="pn" role="tabpanel" aria-labelledby="pn-tab">
                               <div class="row">
                                    <div class="col-md-3 text-left">
                                        <input type="file" id="image" name="image" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <input type="file" id="video" name="video" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <input type="file" id="audio" name="audio" style="visibility: hidden; width: 1px; height: 1px" multiple />
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('image').click(); return false"><i class="fa fa-image fa-2x"></i></a>
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('video').click(); return false"><i class="fa fa-file-video-o fa-2x"></i></a>
                                        <a href="#" class="btn btn-link" style="width: auto;" onclick="document.getElementById('audio').click(); return false"><i class="fa fa-volume-up fa-2x"></i></a>
                                    </div>
                                    <div class="col-md-9">
                                        <form action="{{ url('/searchItem') }}" method="get">
                                            <div class="row">
                                                <div class="col-xl-10 col-lg-10 col-md-8 col-sm-12 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="text" name="searchItem" class="form-control search-input bg-transparent border-top-0 border-left-0 border-right-0 rounded-0 pl-4" placeholder="What are you looking for?" />
                                                        <div class="lis-search">
                                                            <i class="fa fa-search lis-primary"></i>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-xl-2 col-lg-2 col-md-4 col-sm-12 col-xs-12">
                                                    <button type="submit" class="btn btn-success btn-block btn-lg"><i class="fa fa-search pr-1"></i>Search</button>
                                                    {{--                                        <a href="#" class="btn btn-success btn-block btn-md"><i class="fa fa-search pr-1"></i> Search</a>--}}
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div style="clear: both;"></div>
                                </div>                                
                            </div>


                        </div>

