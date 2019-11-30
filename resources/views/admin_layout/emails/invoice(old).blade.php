<!DOCTYPE html>
<html lang="en">
<head>
    <title></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

    <style>
        /* Remove the navbar's default rounded borders and increase the bottom margin */
        .navbar {
            margin-bottom: 50px;
            border-radius: 0;
        }

        /* Remove the jumbotron's default bottom margin */
        .jumbotron {
            margin-bottom: 0;
        }

        /* Add a gray background color and some padding to the footer */
        footer {
            background-color: #f2f2f2;
            padding: 25px;
        }
        .thead{
            background: #6dab71;
        }
        .top{
            /*background: url("bg.png") no-repeat;*/
            background-size: contain;
            padding: 100px 0 80px;
        }
        .logo{
            height: 65px;
        }
        .total{
            background: #6dab71;
            padding:0px 8px 3px;
            width: 200px;
            float: right;
            color: #222;
        }
    </style>
</head>
<body>
<section class="top">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <img class="logo" src="logo.png" alt="Market24" />
                <h1>INVOICE</h1>
            </div>
            <div class="col-md-6 text-right">
                <p class="text-right">
                    House # 26, Road # 7, Block # C, Niketon<br>
                    Gulshan 1, Dhaka-1212, Bangladesh<br>
                    info@market24.com<br>
                    www.market24.com<br>
                    +880 1772 888 999
                </p>
            </div>
        </div>
    </div>
</section>
<section class="section-3 mb-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <p class="text-left">
                    <b>Client Name</b><br>
                    {{ $user->full_name }}
                </p>
                <p class="text-left">
                    <b>Client Address</b><br>
{{--                    House # 107, Road # 5, Block # D, Banani<br>--}}
{{--                    Gulshan 1, Dhaka-1212, Bangladesh.--}}
                    {{ $user->address }}

                </p>
            </div>

            <div class="col-md-4">
                <h4 class="">
                    <b>Invoice Number</b>
                </h4>
                <p class="">
                    4683{{ $order->id }}
                </p>
                <h4 class="">
                    <b>Date of Issue</b>
                </h4>
                <p>
                    {{ $order->created_at->toFormattedDateString() }}
                </p>
            </div>

            <div class="col-md-4 text-right">
                <h4 class="text-right">
                    <b>Invoice Total</b>
                </h4>
                <h2 class="total"><span>BDT</span> {{ $order->grandTotal }}</h2>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="row">
        <div class="container">

            <table class="table table-striped table-fluid">
                <thead class="thead">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Product Name</th>
                    <th scope="col" class="text-right">Unit Cost</th>
                    <th scope="col" class="text-right">Qty / Hr Rate</th>
                    <th scope="col" class="text-right">Amount</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cart as $carts)
                <tr>
                    <td scope="row">{{ $loop->iteration  }}</td>
                    <td>
                        <h5 class="product-name">
                            {{ $carts->name  }}
                        </h5>
{{--                        <p>Your Product Description Here</p>--}}
                    </td>
                    <td class="text-right">BDT {{ $carts->price  }}</td>
                    <td class="text-right">{{ $carts->quantity  }}</td>
                    <td class="text-right">BDT {{ $carts->price  }}*{{ $carts->quantity  }}</td>
                </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
<section>
    <div class="row">
        <div class="container text-right">

            <table class="table table-responsive text-right table-borderless table-right pull-right" style="float: right !important; width: auto">
                <tr>
                    <th scope="col" class="">Subtotal</th>
                    <td class="text-right">BDT {{ $order->subTotal }}</td>
                </tr>
                <tr>
                    <th scope="col" class="">Tax</th>
                    <td class="text-right">BDT 00.00</td>
                </tr>
                <tr>
                    <th scope="col" class="">Total</th>
                    <td class="text-right">BDT {{ $order->grandTotal }}</td>
                </tr>
            </table>
        </div>
    </div>
</section>
<section>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-7">
                <!--                <p>Invoice Terms</p>-->
                <h4>Please Pay your Invoice by...</h4>
            </div>
            <div class="col-md-3">
                <h4>Amount Due (BDT)</h4>
            </div>
            <div class="col-md-2 text-right">
                <p>BDT {{ $order->grandTotal }}</p>
            </div>
        </div>
    </div>
</section>
</body>
</html>
