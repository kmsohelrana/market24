<div class="modal fade" id="couriermodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Courier Service Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('courier.store') }}" method="post" enctype="multipart/form-data">

            <div class="modal-body">
                    @csrf
                    <div class="form-check">
                        <input type="radio" name="service_type" value="buy_pick_delivery" class="form-check-input" id="buyPickDelivery">
                        <label class="form-check-label" for="buyPickDelivery">Buy PicK Delivery</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="service_type"  value="pick_delivery"  class="form-check-input" id="pickDelivery">
                        <label class="form-check-label" for="pickDelivery">PicK Delivery</label>
                    </div>
                    <div class="form-group">
                        <label for="product_name">What Product You Want To Pickup ??</label>
                        <input type="text" class="form-control" name="product_name" id="product_name" placeholder="Product Name">
                    </div>

                    <div class="form-group">
                        <label for="product_details">Product Details here</label>
                        <input type="text" class="form-control" name="product_details" id="product_details" placeholder="Product Details here">
                    </div>

                    <div class="form-group">
                        <label for="product_image">Add product Image if You Have ??</label>
                        <input type="file" class="form-control" name="product_image" id="product_image" >
                    </div>

                    <div class="form-group">
                        <label for="product_audio"> if You Want to Add Any Audio ..Please Add Here ??</label>
                        <input type="file" class="form-control" name="product_audio" id="product_audio" >
                    </div>

                    <div class="form-group">
                        <label for="product_video"> if You Want to Add Any Video ..Please Add Here ??</label>
                        <input type="file" class="form-control" name="product_video" id="product_video" >
                    </div>

                    <div class="form-group">
                        <label for="product_url">Add product Url Link if You Have ??</label>
                        <input type="url" class="form-control" name="product_url" id="product_url" placeholder="Add product Url Link if You Have" >
                    </div>

                    <div class="form-group">
                        <label for="pick_country">Which Country You Want To PickUp ??</label>
                        <input type="text" class="form-control" name="pick_country" id="pick_country" placeholder="Which Country You Want To PickUp ?" >
                    </div>

                    <div class="form-group">
                        <label for="pick_address" class="col-form-label">Pickup Address</label>
                        <textarea type="text" name="pick_address" placeholder="Pickup Address" class="form-control" id="pick_address"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="pick_contact">PickUp Contact</label>
                        <input type="text" class="form-control" name="pick_contact" id="pick_contact" placeholder="Pick Up Contact">
                    </div>
                    <div class="form-group">
                        <label for="PickUpEmail">Pick Up Email</label>
                        <input type="email" class="form-control" name="pick_email" id="PickUpEmail" placeholder="Pick Up Email">
                    </div>
                    <div class="form-group">
                        <label for="pick_date">PickUp Approximate Date</label>
                        <input type="date" class="form-control" name="pick_date" id="pick_date" placeholder="PickUp Date">
                    </div>

                    <div class="form-group">
                        <label for="drop_address" class="col-form-label">Drop Address</label>
                        <textarea type="text" name="drop_address" placeholder="Drop Address" class="form-control" id="drop_address"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="drop_name">Receive Person Name </label>
                        <input type="text" class="form-control" name="drop_name" id="drop_name" placeholder="Receive Person Name">
                    </div>

                    <div class="form-group">
                        <label for="drop_contact">Receive Person Mobile No</label>
                        <input type="text" class="form-control" name="drop_contact" id="drop_contact" placeholder="Receive Person Mobile No">
                    </div>
                    <div class="form-group">
                        <label for="drop_email">Receive Person Email If Available</label>
                        <input type="text" class="form-control" name="drop_email" id="drop_email" placeholder="Receive Person Email If Available">
                    </div>

                    <div class="form-group">
                        <label for="drop_country">Receive Person Country</label>
                        <input type="text" class="form-control" name="drop_country" id="drop_country" placeholder="Receive Person Country">
                    </div>

                    <div class="form-group">
                        <label for="drop_date">Receivable Approximate Date</label>
                        <input type="date" class="form-control" name="drop_date" id="drop_date" placeholder="Receivable Approximate Date">
                    </div>

                    <div class="form-group">
                        <label for="additional_details" class="col-form-label">Additional Details</label>
                        <textarea type="text" name="additional_details" placeholder="Pickup Address" class="form-control" id="additional_details"></textarea>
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
