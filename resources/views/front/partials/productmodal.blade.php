<div class="modal fade" id="productmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Give Your Product details. what you want to buy</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('unknown-product.store') }}" method="post" enctype="multipart/form-data">

                <div class="modal-body">
                    @csrf
                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" class="form-control" name="product_name" id="product_name" placeholder="Product Name">
                    </div>

                    <div class="form-group">
                        <label for="product_image">Product Image</label>
                        <input type="file" name="product_image" id="product_image" >
                    </div>
                    <div class="form-group">
                        <label for="product_price">Product Price</label>
                        <input type="text" class="form-control" name="product_price" id="product_price" placeholder="If you know the price please add here" >
                    </div>

                    <div class="form-group">
                        <label for="product_quantity">Product Quantity</label>
                        <input type="text" class="form-control" name="product_quantity" id="product_quantity" placeholder="How many pieces you want to buy ?" >
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea type="text" class="form-control" name="description" id="description" placeholder="Please Add Your Product Description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="contact_number"> Mobile No</label>
                        <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="Please Add Your Mobile No" >
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder=" Email ">
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea type="text" class="form-control" name="address" id="address" placeholder="Please Add Your Address "></textarea>
                    </div>

                    <div class="form-group">
                        <label for="zip">Zip</label>
                        <input type="text" class="form-control" name="zip" id="zip" placeholder=" Zip ">
                    </div>

                    <div class="form-group">
                        <label for="district">District</label>
{{--                        <input type="text" class="form-control" name="division" id="division" placeholder=" Division ">--}}
                    <select class="form-control" name="district" id="district">
                        <option>Select-District</option>
                        @foreach($districts as $district)
                            <option>{{ $district->name }}</option>
                        @endforeach
                    </select>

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

