@extends('admin_layout.master')
@section('title','Suppliers')

@section('style')
    <style>
        .bb{
            border-bottom: 1px solid #ddd;
            border-radius: 0!important;
        }
        .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
            color: #fff!important;
            background-color: #0E2640;
        }
        .tab-content>.tab-pane {
            padding: 10px 20px;
        }
        .serve-title{
            border-bottom: 1px dotted;
        }
    </style>
@endsection
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Suppliers</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
        <!-- Main content -->
        <section class="content">
            <div class="container">
                <h1>Supplier Survey Form</h1>
                <hr>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <ul class="nav nav-pills flex-column bg-white" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link bb active" id="general-tab" data-toggle="tab" href="#general" role="tab" aria-controls="general" aria-selected="true">General Information</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link bb" id="geographic-tab" data-toggle="tab" href="#geographic" role="tab" aria-controls="geographic" aria-selected="false">Geographic Information</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link bb" id="financial-tab" data-toggle="tab" href="#financial" role="tab" aria-controls="financial" aria-selected="false">Financial Information</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link bb" id="quality-tab" data-toggle="tab" href="#quality" role="tab" aria-controls="quality" aria-selected="false">Quality, Safety and Health information</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link bb" id="quality-certificate-tab" data-toggle="tab" href="#quality_certificate" role="tab" aria-controls="quality_certificate" aria-selected="false">Quality Certifications</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link bb" id="osha-tab" data-toggle="tab" href="#osha" role="tab" aria-controls="osha" aria-selected="false">Occupational safety and health administration (OSHA)</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link bb" id="emr-tab" data-toggle="tab" href="#emr" role="tab" aria-controls="emr" aria-selected="false">Experience Modification Rate (EMR)</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link bb" id="insurance-information-tab" data-toggle="tab" href="#insurance_information" role="tab" aria-controls="insurance_information" aria-selected="false">Insurance Information</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link bb" id="subcontractors-tab" data-toggle="tab" href="#subcontractors" role="tab" aria-controls="subcontractors" aria-selected="false">Subcontractors</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link bb" id="completed-tab" data-toggle="tab" href="#completed" role="tab" aria-controls="completed" aria-selected="false">Completed By</a>
                            </li>

                        </ul>
                    </div>
                    <!-- /.col-md-4 -->

                    <div class="col-md-9">
                        <div class="tab-content bg-white" id="myTabContent">

                            <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                                <h4 class="serve-title">General Information</h4>
                                <p>

                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Company Name</strong> :{{ $survey->company_name }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Web Url</strong> :<a href="{{ $survey->web_url }}" target="_blank"> {{ $survey->web_url }}</a>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Email</strong> :{{ $survey->email }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Country</strong> :{{ $survey->country }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>City</strong> :{{ $survey->city }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>State</strong> :{{ $survey->state }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Office Structure</strong> :{{ $survey->office_structure }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Zip</strong> :{{ $survey->zip }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Ownership</strong> :{{ $survey->ownership }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Primary Nais Code</strong> :{{ $survey->primary_nais_code }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Contact Service</strong> :{{ $survey->contact_service }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Business Year</strong> :{{ $survey->business_year }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Employee No</strong> :{{ $survey->employee_no }}{{ $survey->company_name }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Total Employee Hour</strong> :{{ $survey->total_employee_hour }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Parent Company</strong> :{{ $survey->parent_company }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Subsidiaries</strong> :{{ $survey->subsidiaries }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Current Management</strong> :{{ $survey->current_management }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Project Size</strong> :{{ $survey->project_size }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Business Certificate</strong> : <a class="btn btn-success btn-sm" href="{{ url('uploads/business_certificate',$survey->business_certificate ) }}" target="_blank" style="color: #fff!important;"><i class="fa fa-eye"></i> View</a>

                                        </div>
                                    </div>
                                </p>
                            </div>

                            <div class="tab-pane fade" id="geographic" role="tabpanel" aria-labelledby="geographic-tab">

                                <h4 class="serve-title">Geographic Information</h4>
                                <p>

                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Geographical Work Area</strong> :{{ $survey->geographical_work_area }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Geographical Prefer Work Area</strong> :{{ $survey->geographical_prefer_work_area }}
                                        </div>
                                    </div>

                                </p>

                            </div>

                            <div class="tab-pane fade" id="financial" role="tabpanel" aria-labelledby="financial-tab">

                                <h4 class="serve-title">Financial Information</h4>
                                <p>

                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Annual Sales</strong> :{{ $survey->annual_sales }}
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Net Income</strong> :{{ $survey->net_income }}
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Net Worth</strong> :{{ $survey->net_worth }}
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Account Receivable</strong> :{{ $survey->account_receivable }}
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Account Payable</strong> :{{ $survey->account_payable }}
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Dun Brad Street Number</strong> :{{ $survey->dun_brad_street_number }}
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Street Number</strong> :{{ $survey->street_number }}
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Has Your Company Had Any Provindicial</strong> :{{ $survey->has_your_company_had_any_provindicial }}
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Judgments Claims Or Suits Pending Or Outstanding</strong> :{{ $survey->judgments_claims_or_suits_pending_or_outstanding }}
                                    </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <td colspan="3"><strong>Involved In Any Bankruptcy Reorganization</strong> :{{ $survey->involved_in_any_bankruptcy_reorganization }}
                                    </div>
                                </div>

                                </p>

                            </div>

                            <div class="tab-pane fade" id="quality" role="tabpanel" aria-labelledby="quality-tab">

                                <h4 class="serve-title">Quality, Safety and Health Information</h4>
                                <p>

                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Does your company perform substance abuse testing?</strong> : {{ $survey->company_perform_substance_abuse_testing }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Does your company perform backgroung screening?</strong> : {{ $survey->company_perform_backgroung_screening }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>QMS</strong> : <a class="btn btn-success btn-sm" href="{{ url('uploads/business_certificate',$survey->qms_file ) }}" target="_blank" style="color: #fff!important;"><i class="fa fa-eye"></i> View</a>
                                        </div>



                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Do you have a corporate quality manager?</strong> :{{ $survey->corporate_quality_manager }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>List Name</strong> :{{ $survey->list_name }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Do you have a corporate safety Manager?</strong> :{{ $survey->corporate_safety_manager }}
                                        </div>

                                    </div>

                                </p>

                            </div>

                            <div class="tab-pane fade" id="quality_certificate" role="tabpanel" aria-labelledby="quality-certificate-tab">

                                <h4 class="serve-title">Quality Certifications</h4>
                                <p>

                                    <div class="row">

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Quality Certificate</strong> : <a class="btn btn-success btn-sm" href="{{ url('uploads/business_certificate',$survey->quality_certificate ) }}" target="_blank" style="color: #fff!important;"><i class="fa fa-eye"></i> View</a>
                                    </div>

                                    </div>

                                </p>

                            </div>

                            <div class="tab-pane fade" id="osha" role="tabpanel" aria-labelledby="osha-tab">

                                <h4 class="serve-title">Occupational safety and health administration (OSHA)</h4>
                                <p>

                                    <div class="row">

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Years of OSHA you currently have?</strong> : {{ $survey->osha_year }}
                                        </div>

                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <strong>Company's OSHA log FOR THE Past 3 Years</strong> : <a class="btn btn-success btn-sm" href="{{ url('uploads/business_certificate',$survey->osha_3_files ) }}" target="_blank" style="color: #fff!important;"><i class="fa fa-eye"></i> View</a>
                                    </div>



                                    </div>

                                </p>

                            </div>

                            <div class="tab-pane fade" id="emr" role="tabpanel" aria-labelledby="emr-tab">

                                <h4 class="serve-title">Experience Modification Rate (EMR)</h4>
                                <p>

                                    <div class="row">

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Number of years since you have EMR data?</strong> : {{ $survey->number_of_emr_data }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Type of EMR your company has?</strong> : {{ $survey->type_of_emr_data }}
                                        </div>

                                    </div>

                                </p>

                            </div>

                            <div class="tab-pane fade" id="insurance_information" role="tabpanel" aria-labelledby="insurance-information-tab">

                                <h4 class="serve-title">Insurance Information</h4>
                                <p>

                                    <div class="row">

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Insurance Certificate</strong> : <a class="btn btn-success btn-sm" href="{{ url('uploads/business_certificate',$survey->insurance_certificate ) }}" target="_blank" style="color: #fff!important;"><i class="fa fa-eye"></i> View</a>
                                        </div>

                                    </div>

                                </p>

                            </div>

                            <div class="tab-pane fade" id="subcontractors" role="tabpanel" aria-labelledby="subcontractors-tab">

                                <h4 class="serve-title">Subcontractors</h4>
                                <p>

                                    <div class="row">

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Does your organization utilizes subcontractors?</strong> : {{ $survey->organization_utilizes_subcontractors }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Subcontractor should abide by the same rules as the original contractor?</strong> : {{ $survey->subcontractor_should_abide_by_the_same_rules }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Issue</strong> : {{ $survey->why_this_issue }}
                                        </div>

                                    </div>

                                </p>

                            </div>

                            <div class="tab-pane fade" id="completed" role="tabpanel" aria-labelledby="completed-tab">

                                <h4 class="serve-title">Completed By</h4>
                                <p>

                                    <div class="row">

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Title</strong> : {{ $survey->title }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <strong>Name</strong> : {{ $survey->first_name }} {{ $survey->last_name }}
                                        </div>

                                    </div>

                                </p>

                            </div>

                        </div>
                    </div>
                    <!-- /.col-md-8 -->
                </div>



            </div>
            <!-- /.container -->

        </section>

    </div>
    <!-- /.content-wrapper -->
@endsection