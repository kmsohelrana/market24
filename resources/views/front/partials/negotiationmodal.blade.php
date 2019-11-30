<div class="modal fade" id="negotiationmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">negotiation Service Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('negotiation.store') }}" method="post" enctype="multipart/form-data">

            <div class="modal-body">
                    @csrf
                    <div class="form-group">
                        <label for="negotiate_topices">What Topics You Want To Negotiate ??</label>
                        <input type="text" class="form-control" name="negotiate_topices" id="negotiate_topices" placeholder="What Topics You Want To Negotiate ??">
                    </div>

                    <div class="form-group">
                        <label for="negotiate_details">Negotiation Cause Write here</label>
                        <input type="text" class="form-control" name="negotiate_details" id="negotiate_details" placeholder="Negotiation Cause Write here">
                    </div>
                    <div class="form-group">
                        <label for="negotiate_date">Which Date Time You Are Free For Negotiation ??</label>
                        <input type="date" class="form-control" name="negotiate_date" id="negotiate_date" >
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>

        </div>
    </div>
</div>

