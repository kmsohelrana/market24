@extends('admin_layout.master')
@section('title','Suppliers')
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
            <!-- Default box -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Suppliers Details</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                            <i class="fas fa-minus"></i></button>
                        <button type="button" class="btn btn-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
                            <i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">

                    {{--general information--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>General Information</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <td><strong>Company Name</strong> :{{ $survey->company_name }} </td>
                                        <td><strong>Web Url</strong> :{{ $survey->web_url }}  </td>
                                        <td><strong>Email</strong> :{{ $survey->email }} </td>
                                    </tr>

                                    <tr>
                                        <td><strong>Country</strong> :{{ $survey->country }} </td>
                                        <td><strong>City</strong> :{{ $survey->city }} </td>
                                        <td><strong>State</strong> :{{ $survey->state }} </td>
                                    </tr>

                                    <tr>
                                        <td><strong>Office Structure</strong> :{{ $survey->office_structure }} </td>
                                        <td><strong>Zip</strong> :{{ $survey->zip }} </td>
                                        <td><strong>Ownership</strong> :{{ $survey->ownership }} </td>
                                    </tr>

                                    <tr>
                                        <td><strong>Primary Nais Code</strong> :{{ $survey->primary_nais_code }} </td>
                                        <td><strong>Contact Service</strong> :{{ $survey->contact_service }} </td>
                                        <td><strong>Business Year</strong> :{{ $survey->business_year }} </td>
                                    </tr>

                                    <tr>
                                        <td><strong>Employee No</strong> :{{ $survey->employee_no }}{{ $survey->company_name }} </td>
                                        <td><strong>Total Employee Hour</strong> :{{ $survey->total_employee_hour }} </td>
                                        <td><strong>Parent Company</strong> :{{ $survey->parent_company }} </td>
                                    </tr>

                                    <tr>
                                        <td><strong>Subsidiaries</strong> :{{ $survey->subsidiaries }} </td>
                                        <td><strong>Current Management</strong> :{{ $survey->current_management }} </td>
{{--                                        <td><strong>Business Certificate</strong> :{{ $survey->company_name }} </td>--}}
                                    </tr>

                                    <tr>
                                        <td colspan="3"><strong>Project Size</strong> :{{ $survey->project_size }} </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--Geographic Information--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>Geographic Information</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <td><strong>Geographical Work Area</strong> :{{ $survey->geographical_work_area }} </td>
                                        <td><strong>Geographical Prefer Work Area</strong> :{{ $survey->geographical_prefer_work_area }} </td>
                                    </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--Financial Information--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>Financial Information</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <td><strong>Annual Sales</strong> :{{ $survey->annual_sales }} </td>
                                        <td><strong>Net Income</strong> :{{ $survey->net_income }} </td>
                                        <td><strong>Net Worth</strong> :{{ $survey->net_worth }} </td>
                                    </tr>

                                    <tr>
                                        <td><strong>Account Receivable</strong> :{{ $survey->account_receivable }} </td>
                                        <td><strong>Account Payable</strong> :{{ $survey->account_payable }} </td>
                                        <td><strong>Dun Brad Street Number</strong> :{{ $survey->dun_brad_street_number }} </td>
                                    </tr>

                                    <tr>
                                        <td><strong>Street Number</strong> :{{ $survey->street_number }} </td>
                                        <td><strong>Has Your Company Had Any Provindicial</strong> :{{ $survey->has_your_company_had_any_provindicial }} </td>
                                        <td><strong>Judgments Claims Or Suits Pending Or Outstanding</strong> :{{ $survey->judgments_claims_or_suits_pending_or_outstanding }} </td>
                                    </tr>

                                    <tr>
                                        <td colspan="3"><strong>Involved In Any Bankruptcy Reorganization</strong> :{{ $survey->involved_in_any_bankruptcy_reorganization }} </td>
                                    </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--Quality, Safety and Health information--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>Quality, Safety and Health Information</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <td><strong>Company Perform Substance Abuse Testing</strong> :{{ $survey->company_perform_substance_abuse_testing }} </td>
                                        <td><strong>Company Perform Background Screening</strong> :{{ $survey->company_perform_backgroung_screening }} </td>
                                        <td><strong>Qms File</strong> :{{ $survey->qms_file }} </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Corporate Quality Manager</strong> :{{ $survey->corporate_quality_manager }} </td>
                                        <td><strong>List Name</strong> :{{ $survey->list_name }} </td>
                                        <td><strong>Corporate Safety Manager</strong> :{{ $survey->corporate_safety_manager }} </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--Quality Certifications--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>Quality Certifications</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <td><strong>Quality Certifications</strong> :{{ $survey->quality_certificate }} </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--Occupational safety and health administration--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>Occupational safety and health administration (OSHA)</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <td><strong>Osha Year</strong> :{{ $survey->osha_year }} </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Osha Files</strong> :{{ $survey->osha_3_files }} </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--Experience Modification Rate (EMR)--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>Experience Modification Rate (EMR)</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <td><strong>Number Of Emr Data</strong> :{{ $survey->number_of_emr_data }} </td>
                                        <td><strong>Type Of Emr Data</strong> :{{ $survey->type_of_emr_data }} </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--Insurance Information--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>Insurance Information</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                    <tr>
                                        <td><strong>Insurance Certificate</strong> :{{ $survey->insurance_certificate }} </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--Subcontractors--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>Subcontractors</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>

                                    <tr>
                                        <td><strong>Organization Utilizes Subcontractors</strong> :{{ $survey->organization_utilizes_subcontractors }} </td>
                                        <td><strong>Subcontractor Should Abide By The Same Rules</strong> :{{ $survey->subcontractor_should_abide_by_the_same_rules }} </td>
                                    </tr>

                                    <tr>
                                        <td><strong>Issue</strong> :{{ $survey->why_this_issue }} </td>
                                    </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--Completed By--}}
                    <div class="card">
                        <div class="card-header bg-light"><strong>Completed By</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                        <p><strong>Title</strong> :{{ $survey->title }} </p>
                                        <p><strong>Name</strong> :{{ $survey->first_name }} {{ $survey->last_name }} </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </section>

    </div>
    <!-- /.content-wrapper -->
@endsection