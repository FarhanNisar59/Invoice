@extends('admin.layout.master')
@section('title')
    Invoice
@endsection
@section('content')
<style>
    .error-message {
        color: red;
        font-size: 12px;
    }
</style>
<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title text-start" style="font-size: 20px;">Edit Invoice</h5>
            <form class="row g-3" method="POST" enctype="multipart/form-data" action="{{ route('updateinvoice', $invoice->id) }}">
                @csrf
                @method('PUT')
                <div class="col-lg-8">
                    <h6>Add Description</h6>
                    <textarea type="text" name="description" id="description" placeholder="Add description">{{ $invoice->Description }}</textarea>
                </div>
                <div class="col-lg-4 text-center ">
                    <label for="image" style="cursor: pointer; display: inline-block; position: relative;">
                        <div style="width: 130px; height: 130px; border: 1px solid #ccc; border-radius: 50%; overflow: hidden; position: relative;">
                            <input type="file" id="image" name="image" accept="image/*" style="display: none;" onchange="previewImage(event)">
                            <i id="uploadIcon" class="fas fa-upload" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 24px;"></i>
                            <img id="imagePreview" src="#" alt="Image Preview" style="width: 100%; height: 100%; display: none;">
                        </div>
                    </label>
                </div>
                
                <script>
                    function previewImage(event) {
                        var input = event.target;
                        var reader = new FileReader();
                
                        reader.onload = function () {
                            var imagePreview = document.getElementById('imagePreview');
                            imagePreview.src = reader.result;
                
                            imagePreview.style.display = 'block';
                            
                            var uploadIcon = document.getElementById('uploadIcon');
                            uploadIcon.style.display = 'none';
                        };
                
                        reader.readAsDataURL(input.files[0]);
                    }
                
                    var lastImageURL = '<?php echo (!empty($invoice->image)) ? asset("uploads/" . $invoice->image) : ""; ?>'; // Replace this with your PHP logic to fetch the last image URL
                    if (lastImageURL) {
                        var imagePreview = document.getElementById('imagePreview');
                        imagePreview.src = lastImageURL;
                        imagePreview.style.display = 'block';
                
                        var uploadIcon = document.getElementById('uploadIcon');
                        uploadIcon.style.display = 'none';
                    }
                </script>
                 <div class="col-lg-4 text-left"> 
                    <select class="currency" id="currencySelect">
                        <option value="usd" selected>United States Dollar - USD</option>
                        <option value="eur">Euro - EUR</option>
                        <option value="gbp">British Pound - GBP</option>
                        <option value="aud">Australian Dollar - AUD</option>
                        <option value="cad">Canadian Dollar - CAD</option>
                        <option value="chf">Swiss Franc - CHF</option>
                        <option value="czk">Czech Koruna - CZK</option>
                        <option value="dkk">Danish Krone - DKK</option>
                        <option value="hkd">Hong Kong Dollar - HKD</option>
                        <option value="huf">Hungarian Forint - HUF</option>
                        <option value="ils">Israeli New Sheqel - ILS</option>
                        <option value="jpy">Japanese Yen - JPY</option>
                        <option value="mxn">Mexican Peso - MXN</option>
                        <option value="nok">Norwegian Krone - NOK</option>
                        <option value="nzd">New Zealand Dollar - NZD</option>
                        <option value="pln">Polish Złoty - PLN</option>
                        <option value="sek">Swedish Krona - SEK</option>
                        <option value="sgd">Singapore Dollar - SGD</option>
                        <option value="null">----------------</option>
                    </select>
                </div>
                
                <hr>
                <div>
                    @if(Auth::check())
                        <h6>{{Auth::user()->name }}</h6>
                        <h6>{{Auth::user()->address }}</h6>
                    @endif
                </div>
                <div class="row">
                    <div class="col-lg-6">
                    {{-- <h6 style="display: inline;">To <div style="display: inline-block; margin-left:240px;"data-client-id="{{ $invoice->id }}" data-toggle="modal" data-target="#editClientModal">Edit</div></h6> --}}
                    <h6 style="display: inline;">To:</h6>
                    {{-- <input type="text" name="clientName" id="clientName" placeholder="Enter Client Name"value="{{ $invoice->C_name }}" oninput="capitalizeFirstLetters(this)">--}}
                            {{-- <input type="hidden" name="clientData" id="clientData"> --}}
                    
                    <div id="clientBox" class="client-box">
                       
                        @php
                        $clientData = json_decode($invoice->C_name, true);
                        @endphp

                       
                        @if (!empty($clientData))
                        <span id="clientData">
                        {{ $clientData[0]['clientName'] }}<br>
                        {{ $clientData[0]['phone'] }}<br>
                        {{ $clientData[0]['address'] }}<br>
                        {{ $clientData[0]['country'] }}<br>
                        {{ $clientData[0]['postalCode'] }}<br>
                        {{ $clientData[0]['city'] }}
                        </span>
                        @else
                        <span id="clientData">No client data available</span>
                        @endif

                    </div>
                    
                    <style>
                    .client-box {
                    border: 1px solid #ccc; 
                    padding: 10px; 
                    width: 330px; 
                    margin-bottom: 20px; 
                    border-radius: 5px;
                    background-color: #f9f9f9; 
                    }

                    .client-box input[type="text"] {
                    width: 100%;
                    padding: 5px;
                    border: 1px solid #ccc;
                    border-radius: 3px;
                    box-sizing: border-box;
                    }
                    </style>
               
                </div>
                    
                    <div class="col-lg-4">
                        <h6>Date:</h6>
                        <input type="date" name="date" id="name" style="resize: none;" value="{{ $invoice->date }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <h6>Invoice no.</h6>
                        <input type="text" name="invoice" id="invoice" placeholder="No:" value="{{ $invoice->no }}">
                    </div>
                    <div class="col-lg-4">
                        <h6>Purchase Order Number:</h6>
                        <input type="text" name="order_no" id="order_no" value="{{ $invoice->purchase_order }}">
                    </div>
                </div>
                <hr>
                <input type="hidden" name="json_data" id="json_data" value="{{ json_encode($invoice->items) }}">
                <div class="item_rows">
                    @foreach($invoice->items as $index => $item)
                    <div class="one_item_line no_border item_row">
                        <div class="item_column name_description col-lg-5 text-start">
                            <h2 class="item_column_heading">Description</h2>
                            <textarea name="item" id="item" class="item" placeholder="Enter Item">{{ $item['item'] }}</textarea>
                        </div>
                        <div class="item_column quantity col-lg-2 text-start">
                            <h2 class="item_column_heading">Quantity</h2>
                            <div class="quantity-control">
                                <input type="text" name="quality" class="quality" value="{{ $item['quantity'] }}" placeholder="Quantity">
                            </div>
                        </div>
                        <div class="item_column unit col-lg-2 text-start">
                            <h2 class="item_column_heading">Rate</h2>
                            <input type="text" name="rate" class="rate" value="{{ $item['rate'] }}">
                            <select name="rate_unit[]" class="rate-unit">
                                <option value="unit" {{ $item['rate_unit'] == 'unit' ? 'selected' : '' }}>Unit</option>
                                <option value="ft" {{ $item['rate_unit'] == 'ft' ? 'selected' : '' }}>Ft</option>
                                <option value="hrs" {{ $item['rate_unit'] == 'hrs' ? 'selected' : '' }}>Hrs</option>
                                <option value="year" {{ $item['rate_unit'] == 'year' ? 'selected' : '' }}>Yr</option>
                                <option value="day" {{ $item['rate_unit'] == 'day' ? 'selected' : '' }}>Day</option>
                                <option value="pc" {{ $item['rate_unit'] == 'pc' ? 'selected' : '' }}>pc</option>
                                <option value="Ib" {{ $item['rate_unit'] == 'Ib' ? 'selected' : '' }}>Ib</option>
                                <option value="month" {{ $item['rate_unit'] == 'month' ? 'selected' : '' }}>month</option>
                            </select>    
                        </div>
                        <div class="item_column col-lg-2 text-start">
                            <h2 class="item_column_heading">Amount</h2>
                           
                            <input type="text" name="amount" class="amount" readonly value="{{$item['amount'] }}">
                        </div>
                        <div class="button-container col-lg-1 text-center" style="margin-top: 45px;">
                            <button class="btn btn-sm btn-primary remove-item text-center" type="button" style="background-color: #6776f4; border:none;"><strong>-</strong></button>
                            <button type="button" class="btn btn-sm btn-primary add-item text-center" style="background-color: #6776f4; border:none;"><strong>+</strong></button>
                        </div>
                        <div class="item_column action">
                            <h2 class="item_column_heading">&nbsp;</h2>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="row">
                    <div class="col-lg-4">
                    </div>
                    <div class="col-lg-8 mt-5">
                        <h2 class="item_column_heading">Sub Total:</h2>
                        <input type="text" name="grandtotal" id="grandtotal" class="text-end" readonly>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" id="submitBtn" class="btn btn-primary" style="background-color: #6776f4; border:none;">Update</button>
                </div>
            </form>
            <hr>
            @if(Auth::user()->Role==2)
                <h6><b>Email:</b> {{ Auth::user()->email }}</h6>
            @endif
        </div>
    </div>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <div class="modal fade" id="editClientModal" tabindex="-1" role="dialog" aria-labelledby="editClientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editClientModalLabel">Edit Client Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editClientForm" action="" method="POST">
                        <input type="hidden" id="editClientId" name="clientId">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="editClientName">Name:</label>
                                    <input type="text" id="editClientName" name="clientName" class="form-control form-control-lg">
                                </div>
                                <div class="form-group">
                                    <label for="editPhone">Phone:</label>
                                    <input type="text" id="editPhone" name="phone" class="form-control form-control-lg">
                                </div>
                                <div class="form-group">
                                    <label for="editAddress">Address:</label>
                                    <input type="text" id="editAddress" name="address" class="form-control form-control-lg">
                                </div>
                                <div class="form-group">
                                    <label for="editCountry">Country:</label>
                                    <input type="text" id="editCountry" name="country" class="form-control form-control-lg">
                                </div>
                                <div class="form-group">
                                    <label for="editPostalCode">Postal Code:</label>
                                    <input type="text" id="editPostalCode" name="postalCode" class="form-control form-control-lg">
                                </div>
                                <div class="form-group">
                                    <label for="editCity">City:</label>
                                    <input type="text" id="editCity" name="city" class="form-control form-control-lg">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveEditClientBtn">Save changes</button>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
<!-- Include jQuery before your custom JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>



{{-- <script>
    $(document).ready(function() {
        // Function to toggle visibility of New Client and Edit Client links
        function toggleClientLinks() {
            $('#newClientLink').toggle();
            $('#editClientLink').toggle();
        }

        // Array to store temporary client data
        var temporaryClientData = [];

        // Function to display client data
        function displayClientData(clientData) {
            var val = "";
            clientData.forEach(function(clientInfo, index) {
                val += `
                    <div class="client-box">
                        <div class="client-info">
                            <span class="edit-client" data-index="${index}"><i class="fas fa-edit"></i></span>
                            <span class="remove-client" data-index="${index}">&times;</span>
                            <div>${clientInfo.clientName}</div>
                            <div>${clientInfo.address}</div>
                            <div>${clientInfo.phone}</div>
                            <div>${clientInfo.city}</div>
                            <div>${clientInfo.country}</div>
                            <div>${clientInfo.postalCode}</div>
                            
                        </div>
                    </div>
                `;
            });

            $('#client-data').html(val);
        }

        // Remove client on click of remove-client icon
        $(document).on('click', '.remove-client', function() {
            var index = $(this).data('index');
            temporaryClientData.splice(index, 1);
            displayClientData(temporaryClientData);
            if (temporaryClientData.length === 0) {
                toggleClientLinks(); 
                // If no temporary data, show New Client link again
            }
        });

        // Open edit popup and populate with client data on click of edit-client link
        $(document).on('click', '.edit-client, #editClientLink', function() {
            var index = $(this).data('index');
            var clientInfo = temporaryClientData[index];
            $("#editClientModal #editClientId").val(index); // Set the index in a hidden field
            $("#editClientModal #editClientName").val(clientInfo.clientName);
            $("#editClientModal #editPhone").val(clientInfo.phone);
            $("#editClientModal #editAddress").val(clientInfo.address);
            $("#editClientModal #editCountry").val(clientInfo.country);
            $("#editClientModal #editPostalCode").val(clientInfo.postalCode);
            $("#editClientModal #editCity").val(clientInfo.city);
            $('#editClientModal').modal('show');
        });

        // Save edited client data
        $("#saveEditClientBtn").on('click', function(e) {
            e.preventDefault();
            var index = $("#editClientModal #editClientId").val();
            // Update client information in temporary data
            temporaryClientData[index] = {
                clientName: $("#editClientModal #editClientName").val(),
                phone: $("#editClientModal #editPhone").val(),
                address: $("#editClientModal #editAddress").val(),
                country: $("#editClientModal #editCountry").val(),
                postalCode: $("#editClientModal #editPostalCode").val(),
                city: $("#editClientModal #editCity").val()
            };
            // Display updated client data
            displayClientData(temporaryClientData);
            // Close edit client modal
            $("#clientData").val(JSON.stringify(temporaryClientData));
            $('#editClientModal').modal('hide');
        });

        // Add client on form submission
        $("#submitButton").on('click', function(e) {
            e.preventDefault();
            // Get client information
            var clientInfo = {
                clientName: $("#clientName").val(),
                phone: $("#phone").val(),
                address: $("#address").val(),
                country: $("#country").val(),
                postalCode: $("#postalCode").val(),
                city: $("#city").val()
            };
            // Add to temporary client data
            temporaryClientData.push(clientInfo);
            console.log("Temporary client data:", temporaryClientData); // Log temporaryClientData for debugging
            $("#clientData").val(JSON.stringify(temporaryClientData));
            // Display temporary client data
            displayClientData(temporaryClientData);
            // Show Edit Client link and hide New Client link
            toggleClientLinks();
            // Clear form fields
            $("#client")[0].reset();
        });
    });
</script>

 --}}


<script>
    $(document).ready(function(){
       
        $('#submitBtn').click(function(){
            
            $('.error-message').remove();

            var isValid = true;

           
            // var client = $('#client').val();
            // if(client == ''){
            //     $('#client').after('<div class="error-message">Please enter client name.</div>');
            //     isValid = false;
            // }

           
            var date = $('#name').val();
            if(date == ''){
                $('#name').after('<div class="error-message">Please select date.</div>');
                isValid = false;
            }

          
            var invoice = $('#invoice').val();
            if(invoice == ''){
                $('#invoice').after('<div class="error-message">Please enter invoice number.</div>');
                isValid = false;
            }
            var description = $('#description').val();
            if(description == ''){
                $('#description').after('<div class="error-message">Please enter description number.</div>');
                isValid = false;
            }
        
            var order_no = $('#order_no').val();
            if(order_no == ''){
                $('#order_no').after('<div class="error-message">Please enter purchase order number.</div>');
                isValid = false;
            }

            return isValid;
        });
    });
</script>
<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>



<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function () {
        var grandTotal = 0;
        var currencyShortForm = {
            usd: "USD",
            eur: "EUR",
            gbp: "GBP",
            aud: "AUD",
            cad: "CAD",
            chf: "CHF",
            czk: "CZK",
            dkk: "DKK",
            hkd: "HKD",
            huf: "HUF",
            ils: "ILS",
            jpy: "JPY",
            mxn: "MXN",
            nok: "NOK",
            nzd: "NZD",
            pln: "PLN",
            sek: "SEK",
            sgd: "SGD",
        };
    
      
        function calculateTotalAmount() {
            grandTotal = 0;
            var currencySymbol = currencyShortForm[$("#currencySelect").val()].toUpperCase(); 
            $(".item_row").each(function () {
                var row = $(this);
                var quantity = parseFloat(row.find(".quality").val()) || 0;
                var rate = parseFloat(row.find(".rate").val()) || 0;
                var totalAmount = quantity * rate;
                row.find(".amount").val(currencySymbol + " " + totalAmount.toFixed(2));
                grandTotal += totalAmount;
            });
            $("#grandtotal").val(currencySymbol + " " + grandTotal.toFixed(2)); 
        }
    
       
        $(document).on("input", ".quality, .rate, #currencySelect", calculateTotalAmount);
    
        
        calculateTotalAmount();
    
        
        function updateJsonData() {
            var jsonData = [];
            $(".item_row").each(function () {
                var row = $(this);
                var item = row.find(".item").val();
                var quantity = parseFloat(row.find(".quality").val()) || 0;
                var rate = parseFloat(row.find(".rate").val()) || 0;
                var rateUnit = row.find(".rate-unit").val(); 
                var amount = parseFloat(row.find(".amount").val().split(" ")[1]) || 0;
                jsonData.push({
                    item: item,
                    quantity: quantity,
                    rate: rate,
                    rate_unit: rateUnit, 
                    amount: amount
                });
            });
            $("#json_data").val(JSON.stringify(jsonData)); 
        }
    
        
        $(document).on("input", ".item, .quality, .rate, .rate-unit, .amount", updateJsonData);
    
        
        $(document).off('click', '.add-item').on('click', '.add-item', function () {
            var clone = $('.item_row:first').clone(true);
            clone.find('input, textarea').val('');
            clone.find('.quantity').val('1');
            $('.item_rows').append(clone);
            calculateTotalAmount(); 
        });
    
        
        $(document).off('click', '.remove-item').on('click', '.remove-item', function () {
            if ($('.item_row').length > 1) {
                $(this).closest('.item_row').remove();
                calculateTotalAmount(); 
                updateJsonData();
                
            }
        });
    });
    </script>

<script>
    function capitalizeFirstLetters(input) {
        // Split the input value into an array of words
        let words = input.value.split(' ');
        // Capitalize the first letter of each word
        for (let i = 0; i < words.length; i++) {
            words[i] = words[i].charAt(0).toUpperCase() + words[i].slice(1);
        }
        // Join the words back together and set the input value
        input.value = words.join(' ');
    }
</script>



<style>

#main {
    margin: 20px;
}

.card {
    width: 100%;
    max-width: 800px;
    margin: auto;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.card-body {
    font-family: 'Arial', sans-serif;
}
.rate-unit {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px; 
    font-size: 16px;
    margin-top: 5px;
    color: #868484;
    background-color: #fff; 
    margin-left: 16px; 
    box-sizing: border-box; 
}
.currency {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px; 
    font-size: 16px;
    margin-top: 15px;
    width: 100%;
    color: #868484;
    background-color: #fff; 
    margin-left: 16px; 
    box-sizing: border-box; 
}

h5.card-title {
    text-align: center;
    color: #333;
}

textarea, input[type="text"], input[type="date"] {
    width: 100%;
    padding: 8px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
    margin-top: 8px;
    margin-bottom: 16px;
    resize: vertical;
}

.row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 16px;
}

.col-lg-6 {
    width: 48%;
}

.text-end {
    text-align: right;
}

.btn-primary {
    background-color: #007bff;
    color: #fff;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.btn-primary:hover {
    background-color: #0056b3;
}


.item_rows {
    margin: 10px 0;
}

.one_item_line {
    border: 1px solid #ccc;
    /* padding: 10px; */
}

.item_row {
    display: flex;
    justify-content: space-between;
}

.item_column {
    flex: 1;
    /* padding: 0 10px; */
    padding: 3px;
    text-align: center;
}

.item_column_heading {
    font-size: 16px;
    color: #333;
}

.no_border {
    border: none;
}


.name_description {
    flex: 6;
    text-align: start;
}

.quantity,
.unit,
.amount {
    flex: 2;
    text-align: start;
}


</style>





{{-- <script>
    $(document).ready(function () {
        $(document).on('click', '.add-item', function () {
            var clone = $('.item_row:first').clone(true);
            clone.find('input, textarea').val('');
            clone.find('.quantity').val('1'); 
            $('.item_rows').append(clone);
        });

        $(document).on('click', '.remove-item', function () {
            if ($('.item_row').length > 1) {
                $(this).closest('.item_row').remove();
            }
        });
    });
</script> --}}
  {{-- <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">ADD CLIENT INFORMATION</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                
                                    <div class="container mt-4">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="clientName">Name:</label>
                                                    <input type="text" id="clientName" name="clientName" class="form-control form-control-lg" required><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="phone">Phone:</label>
                                                    <input type="text" id="phone" name="phone" class="form-control form-control-lg" required><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="address">Address:</label>
                                                    <input type="text" id="address" name="address" class="form-control form-control-lg" required><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="country">Country:</label>
                                                    <input type="text" id="country" name="country" class="form-control form-control-lg" required><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="postalCode">Postal Code:</label>
                                                    <input type="text" id="postalCode" name="postalCode" class="form-control form-control-lg" required><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="city">City:</label>
                                                    <input type="text" id="city" name="city" class="form-control form-control-lg" required><br>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" id="submitBtnnn" data-dismiss="modal">Submit</button>
                            </div>
                        </div>
                    </div>   
                </div>
                <!-- Edit Client Modal -->
                <div class="modal fade" id="editClientModal" tabindex="-1" role="dialog" aria-labelledby="editClientModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editClientModalLabel">EDIT CLIENT INFORMATION</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                    <input type="hidden" id="editClientId">
                                    <div class="container mt-4">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="editClientName">Name:</label>
                                                    <input type="text" id="editClientName" name="editclientName" class="form-control form-control-lg" ><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="editPhone">Phone:</label>
                                                    <input type="text" id="editPhone" name="editphone" class="form-control form-control-lg" ><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="editAddress">Address:</label>
                                                    <input type="text" id="editAddress" name="editaddress" class="form-control form-control-lg" ><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="editCountry">Country:</label>
                                                    <input type="text" id="editCountry" name="editcountry" class="form-control form-control-lg" ><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="editPostalCode">Postal Code:</label>
                                                    <input type="text" id="editPostalCode" name="editpostalCode" class="form-control form-control-lg" ><br>
                                                </div>
                                                <div class="form-group">
                                                    <label for="editCity">City:</label>
                                                    <input type="text" id="editCity" name="editcity" class="form-control form-control-lg" ><br>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" id="saveEditClientBtn">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
<script>
    $(document).ready(function() {
        // Function to toggle visibility of New Client and Edit Client links
        function toggleClientLinks() {
            if (temporaryClientData.length > 0) {
                $('#newClientLink').hide();
                $('#editClientLink').show();
            } else {
                $('#newClientLink').show();
                $('#editClientLink').hide();
            }
        }

        // Array to store temporary client data
        var temporaryClientData = [];

        // Function to display client data
        function displayClientData(clientData) {
            var val = "";
            clientData.forEach(function(clientInfo, index) {
                val += `
                    <div class="client-box">
                        <div class="client-info">
                            <span class="edit-client" data-index="${index}"><i class="fas fa-edit"></i></span>
                            <span class="remove-client" data-index="${index}">&times;</span>
                            <div>${clientInfo.clientName}</div>
                            <div>${clientInfo.address}</div>
                            <div>${clientInfo.phone}</div>
                            <div>${clientInfo.city}</div>
                            <div>${clientInfo.country}</div>
                            <div>${clientInfo.postalCode}</div>
                        </div>
                    </div>
                `;
            });

            $('#client-data').html(val);
        }

        // Remove client on click of remove-client icon
        $(document).on('click', '.remove-client', function() {
            var index = $(this).data('index');
            temporaryClientData.splice(index, 1);
            displayClientData(temporaryClientData);
            if (temporaryClientData.length === 0) {
                toggleClientLinks(); 
                // If no temporary data, show New Client link again
            }
        });

        // Open edit popup and populate with client data on click of edit-client link
        $(document).on('click', '.edit-client', function() {
            var index = $(this).data('index');
            var clientInfo = temporaryClientData[index];
            $("#editClientModal #editClientId").val(index); // Set the index in a hidden field
            $("#editClientModal #editClientName").val(clientInfo.clientName);
            $("#editClientModal #editPhone").val(clientInfo.phone);
            $("#editClientModal #editAddress").val(clientInfo.address);
            $("#editClientModal #editCountry").val(clientInfo.country);
            $("#editClientModal #editPostalCode").val(clientInfo.postalCode);
            $("#editClientModal #editCity").val(clientInfo.city);
            $('#editClientModal').modal('show');
        });

        // Save edited client data
        $("#saveEditClientBtn").on('click', function(e) {
            e.preventDefault();
            var index = $("#editClientModal #editClientId").val();
            // Update client information in temporary data
            temporaryClientData[index] = {
                clientName: $("#editClientModal #editClientName").val(),
                phone: $("#editClientModal #editPhone").val(),
                address: $("#editClientModal #editAddress").val(),
                country: $("#editClientModal #editCountry").val(),
                postalCode: $("#editClientModal #editPostalCode").val(),
                city: $("#editClientModal #editCity").val()
            };
            // Display updated client data
            displayClientData(temporaryClientData);
            // Close edit client modal
            console.log("Temporary client data:", temporaryClientData); // Log temporaryClientData for debugging
            // alert(JSON.stringify(temporaryClientData));

            $('#editClientModal').modal('hide');
        });

        // Add client on form submission
        $("#submitBtnnn").on('click', function(e) {
            e.preventDefault();
            // Get client information
            var clientInfo = {
                clientName: $("#clientName").val(),
                phone: $("#phone").val(),
                address: $("#address").val(),
                country: $("#country").val(),
                postalCode: $("#postalCode").val(),
                city: $("#city").val()
            };
            // Add to temporary client data
            temporaryClientData.push(clientInfo);
            console.log("Temporary client data:", temporaryClientData);
            // alert(JSON.stringify(temporaryClientData));
            // Display temporary client data
            displayClientData(temporaryClientData);
            // Show Edit Client link and hide New Client link
            toggleClientLinks();
            // Clear form fields
            $("#client")[0].reset();
        });

        // Handle main form submission
        $("#mainForm").on('submit', function(e) {
            // Before submitting the form, include the temporary client data
            $("#clientData").val(JSON.stringify(temporaryClientData));
        });

        // Initialize client links visibility based on initial data
        toggleClientLinks();
    });
</script> --}}
