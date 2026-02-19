@extends('admin.layout.master')

@section('title')
    invoice-Detail
@endsection

@section('content')
    <main id="main" class="main">
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="text-capitalize">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session()->get('error') }}
            </div>
        @endif

        <div class="card">
            <div style="text-align: end; margin-right:20px; margin-top:10px;">
                <a href="/invoice" class="btn btn-info text-light" style="background-color: #6776f4; border:none;">+ New Invoice</a>
            </div>

            <div class="card-body">
                <h5 class="card-title">Invoice Detail</h5>

                <table class="table table-hover" style="font-size: 11px;">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Logo</th>
                            <th scope="col">Client Name</th>
                            <th scope="col">Invoice</th>
                            <th scope="col">Order No</th>
                            <th scope="col">Items</th>
                            <th scope="col">Qty</th>
                            <th scope="col">Rate</th>
                            <th scope="col">R_Unit</th>
                            <th scope="col">Amount</th>
                            <th scope="col">%</th>
                            <th scope="col">Total Amount</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Your PHP Blade loop -->
                        @foreach ($invoices as $invoice)
                        {{-- @php
                        dd($invoices);
                        @endphp --}}
                        <tr>
                            <td>{{ $invoice->id }}</td>
                            <td>
                                <img src="{{ asset('uploads/' . $invoice->image) }}" alt="Invoice Image" style="height: 60px; width:60px; border-radius:50px;">
                            </td>
                            <td>
                                {{$invoice->C_name}}
                            </td>
                            <td>{{ $invoice->no }}</td>
                            <td>{{ $invoice->purchase_order }}</td>

                            @php
                                // Decode the JSON data into an associative array
                                $data = json_decode($invoice->items, true);
                                $totalAmount = 0;
                                //    dd($data['items']);
                                   $item =$data['items'];
                                //    dd($item[0]['item_description']);
                            @endphp
                            <td>
                                @if(is_array($data))
                                    @foreach($data as $key => $value)
                                        @if(is_array($value))
                                    
                                           
                                                @foreach($value as $subKey => $subValue)
                                                @foreach ($subValue as $key => $item)
                                                
                                                @if($key == 'item_description' || $key == 'expense_description' || $key == 'mileage_description' || $key == 'miles_description')
                                                {{ $item}} <br>
                                                @endif
                                                @endforeach
                                                @endforeach
                                        @endif
                                        <br>
                                    @endforeach
                                @else
                                    No data available.
                                @endif

                            </td>

                            <td>
                                @if(is_array($data))
                                    @foreach($data as $key => $value)
                                        @if(is_array($value))
                                            @foreach($value as $subKey => $subValue)
                                                @foreach ($subValue as $key => $item)
                                                @if($key == 'item_quantity' || $key == 'expense_quantity' || $key == 'mileage_quantity' || $key == 'miles_quantity')
                                                {{ $item}} <br>
                                                @endif
                                                @endforeach  
                                            @endforeach
                                        @endif
                                        <br>
                                    @endforeach
                                @else
                                    No data available.
                                @endif
                            </td>
                            <td>
                                @if(is_array($data))
                                    @foreach($data as $key => $value)

                                        @if(is_array($value))
                                         
                                            @foreach($value as $subKey => $subValue)
                                            @foreach ($subValue as $key => $item)
                                                {{-- {{$key}} --}}
                                                @if($key == 'item_rate' || $key == 'expense_rate' || $key == 'mileage_rate' || $key == 'miles_rate')
                                               {{-- <br> --}}
                                                {{ $item}} <br>
                                                @endif
                                                @endforeach
                                        
                                            @endforeach
                                        @endif
                                        <br>
                                    @endforeach
                                @else
                                    No data available.
                                @endif                            </td>
                            <td>
                                @if(is_array($data))
                                    @foreach($data as $key => $value)

                                        @if(is_array($value))
                                            
                                            @foreach($value as $subKey => $subValue)
                                            @foreach ($subValue as $key => $item)
                                            {{-- {{$key}} --}}
                                            @if($key == 'rate_unit' || $key == 'mileage_unit' || $key == 'time_unit')
                                           {{-- <br> --}}
                                            {{ $item}} <br>
                                            @endif
                                            @endforeach
                                    
                                        @endforeach
                                            {{-- @endforeach --}}
                                        @endif
                                        <br>
                                    @endforeach
                                @else
                                    No data available.
                                @endif
                            </td>
                            <td style="font-size: 90%;">
                                @if(is_array($data))
                                    @foreach($data as $key => $value)

                                        @if(is_array($value))
                                          
                                            @foreach($value as $subKey => $subValue)
                                            @foreach ($subValue as $key => $item)
                                            {{-- {{$key}} --}}
                                            @if($key == 'item_amount' || $key == 'expence_amount' || $key == 'mileage_amount' || $key == 'miles_amount')
                                            
                                            {{ $item}} <br>
                                            @endif
                                            @endforeach
                                    
                                            @endforeach
                                        @endif
                                        <br>
                                    @endforeach
                                @else
                                    No data available.
                                @endif<br>
                            </td>
                            <td>
                                @if(is_array($data) && !empty($data))
                                @php
                                    
                                    $totalDiscount= 0;
                                    $nonNumericValue = ''; 
                                @endphp
                                @foreach($data as $key => $value)
                                    @if(is_array($value))
                                     
                                        @foreach($value as $subKey => $subValue)
                                        @foreach ($subValue as $key => $item)
                                        @if(in_array($key, ['currency','item_discount_rate', 'expense_discount_rate', 'mileage_discount_rate', 'time_discount_rate']))
                                        @if(is_array($item))
                                            @php
                                                $totalDiscount += collect($item)->sum(function ($item) use (&$nonNumericValue) {
                                                    if (empty($nonNumericValue)) {
                                                        $nonNumericValue = trim(preg_replace('/[\d\.]+/', '', $item));
                                                    }
                                                    return floatval(preg_replace('/[^\d\.]/', '', $item));
                                                });
                                            @endphp
                                        @else
                                            @php
                                                $totalDiscount += floatval(preg_replace('/[^\d\.]/', '', $item));
                                               
                                                if (empty($nonNumericValue)) {
                                                    $nonNumericValue = trim(preg_replace('/[\d\.]+/', '', $item));
                                                }
                                            @endphp
                                        @endif
                                        @endif

                                        @endforeach
                                        @endforeach
                                    @endif
                                @endforeach
                                {{-- {{ $nonNumericValue . ' ' . number_format($totalAmount, 2)-$totalDiscount }} --}}
                                {{$nonNumericValue . ' ' . number_format($totalDiscount, 2) }}
                            @else
                                No data available.
                            @endif

                            </td>
                            <td>
                                @if(is_array($data) && !empty($data))
                                    @php
                                        $totalAmount = 0;
                                        $totalDiscount= 0;
                                        $nonNumericValue = ''; 
                                    @endphp
                                    @foreach($data as $key => $value)
                                        @if(is_array($value))
                                         
                                            @foreach($value as $subKey => $subValue)
                                            @foreach ($subValue as $key => $item)
                                            @if(in_array($key, ['item_discount_rate', 'expense_discount_rate', 'mileage_discount_rate', 'time_discount_rate']))
                                            @if(is_array($item))
                                                @php
                                                    $totalDiscount += collect($item)->sum(function ($item) use (&$nonNumericValue) {
                                                        if (empty($nonNumericValue)) {
                                                            $nonNumericValue = trim(preg_replace('/[\d\.]+/', '', $item));
                                                        }
                                                        return floatval(preg_replace('/[^\d\.]/', '', $item));
                                                    });
                                                @endphp
                                            @else
                                                @php
                                                    $totalDiscount += floatval(preg_replace('/[^\d\.]/', '', $item));
                                                   
                                                    if (empty($nonNumericValue)) {
                                                        $nonNumericValue = trim(preg_replace('/[\d\.]+/', '', $item));
                                                    }
                                                @endphp
                                            @endif
                                            @endif


                                            @if(in_array($key, ['item_amount', 'expence_amount', 'mileage_amount', 'miles_amount']))
                                            @if(is_array($item))
                                                @php
                                                    $totalAmount += collect($item)->sum(function ($item) use (&$nonNumericValue) {
                                                        if (empty($nonNumericValue)) {
                                                            $nonNumericValue = trim(preg_replace('/[\d\.]+/', '', $item));
                                                        }
                                                        return floatval(preg_replace('/[^\d\.]/', '', $item));
                                                    });
                                                @endphp
                                            @else
                                                @php
                                                    $totalAmount += floatval(preg_replace('/[^\d\.]/', '', $item));
                                                   
                                                    if (empty($nonNumericValue)) {
                                                        $nonNumericValue = trim(preg_replace('/[\d\.]+/', '', $item));
                                                    }
                                                @endphp
                                            @endif
                                        @endif
                                            
                                
                                            @endforeach
                                    
                                               
                                            @endforeach
                                        @endif
                                    @endforeach
                                    {{-- {{ $nonNumericValue . ' ' . number_format($totalAmount, 2)-$totalDiscount }} --}}
                                    {{$nonNumericValue . ' ' . number_format($totalAmount - $totalDiscount, 2) }}
                                @else
                                    No data available.
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-between">
                                    <a href="{{ URL::to('deleteinvoice', $invoice->id) }}" data-toggle="modal" data-target="#deleteModal" style="color:rgb(250, 89, 82);">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                    <a href="{{ URL::to('editinvoice', $invoice->id) }}" style="color:blue;">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{ URL::to('downloadinvoice', $invoice->id) }}" style="color:green;">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        <!-- End of PHP Blade loop -->
                    </tbody>
                </table>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Hide success message after 2 seconds
            setTimeout(function () {
                var successMessage = document.querySelector('.alert.alert-success');
                if (successMessage) {
                    successMessage.style.display = 'none';
                }
            }, 2000);

            // Hide error message after 2 second
            setTimeout(function () {
                var errorMessage = document.querySelector('.alert.alert-danger');
                if (errorMessage) {
                    errorMessage.style.display = 'none';
                }
            }, 2000);
        });
    </script>


@endsection
