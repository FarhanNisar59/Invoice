@extends('admin.layout.master')
@section('title')
Download
@endsection


@section('content')

<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .card {
        margin: 20px auto;
        max-width: 800px;
        border: 1px solid #dcdcdc;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 20px;
    }

    ul.list-unstyled {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .text-black {
        color: #000;
    }
    .paragraph{
        margin-top: 3px;
        margin-bottom: 0rem;
        text-align: end;
        margin-right: 8px;
    }
    .text-muted {
        color: #6c757d;
    }

    hr {
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
        border: 0;
        border-top: 1px solid #000;
    }

    p.float-end {
        float: right;
        margin: 0;
    }
    .fw-bold {
        font-weight: bold;
    }
    .tag_item_box {
        margin-top: 5px;
    display: inline-block;
    background-color: #FF8000;
    color: #fff;
    margin-left: 0px;
    padding: 0px 4px;
    border-radius: 1px;
    margin-bottom: 2px;
}
.tag_item_discount {
        margin-top: 5px;
    display: inline-block;
    background-color:rgb(169,169,169);
    color: #fff;
    margin-left: 0px;
    padding: 0px 4px;
    border-radius: 1px;
    margin-bottom: 2px;
}
.tag_item_tag {
        margin-top: 5px;
    display: inline-block;
    background-color:#00BFFF;
    color: #fff;
    margin-left: 0px;
    padding: 0px 4px;
    border-radius: 1px;
    margin-bottom: 2px;
}
    .text-center {
        text-align: center;
    }

    a.text-info {
        color: #17a2b8;
        text-decoration: none;
    }

    a.text-info:hover {
        text-decoration: underline;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        /* margin-top: 1rem; */
    }

    th,
    td {
        padding: 8px;
        text-align: left;
        font-size: 11px;
    }

    th {
        background-color: #f2f2f2;
    }
    .download-icon {
        display: inline-block;
        position: relative;
        animation: moveUpDown 1s infinite alternate;
    }

    @keyframes moveUpDown {
        0% {
            transform: translateY(-5px);
        }
        100% {
            transform: translateY(5px);
        }
    }
</style>
@section('content')
<main id="main" class="main">
<div class="card">
    <div style="text-align: end; margin-right:20px; margin-top:10px;">
        <span class="download-icon" id="downloadPdfBtn">
            <i class="fas fa-download"></i>
        </span>
    </div>

    <div class="card-body col-lg-12">
        <div class="row">
            <div class="col-lg-4">
                <p class="my-4" style="font-size: 18px;"><b>Invoice</b></p>
                <h6 style="font-size: 14px;margin:0px;"><span class="text-black"><b>From</b></span></h6>
                <ul class="list-unstyled" style="font-size: 12px;">
                    <li class="text-muted mt-1"><span class="text-black">{{ Auth::user()->name }}</span></li>
                    <li class="text-muted mt-1"><span class="text-black">{{ Auth::user()->email }}</span></li>
                 </ul>
                 <br>
                <h6 style="font-size: 14px;"><span class="text-black"><b>To</b></span></h6>   
                <ul class="list-unstyled" style="font-size: 12px;">
                    {{-- @foreach ($invoices as $invoice) --}}
                    {{-- @endforeach --}}
                    {{-- @foreach ($clientData as $client) --}}
                    <li class="text-muted mt-1"><span class="text-black">{{$clientData->name}}</span></li>
                    <li class="text-muted mt-1"><span class="text-black">{{ $clientData->address }}</span></li>
                    {{-- @endforeach --}}

                 </ul> 
            </div>
            <div class="col-lg-4">
                <ul class="list-unstyled" style=" margin-top:80px; font-size: 12px;">
                    @foreach ($invoices as $invoice)
                             <li class="text-muted mt-1"><span class="text-black"><b>Invoice No #</b></span><br>{{ $invoice->no }}</li>
                             <li class="text-muted mt-1"><span class="text-black"><b>Purchase Order No #</b></span><br>{{ $invoice->purchase_order }}</li>
                             <li class="text-black mt-1"><span class="text-black"><b>Invoice Date</b></span><br>{{ $invoice->date }}</li>
                         @endforeach
                 </ul> 
            </div>
            <div class="col-lg-4" style="margin-top: 50px;">
                @foreach ($invoices as $invoice)
                @if (!empty($invoice->image))
                <img src="{{ asset('uploads/' . $invoice->image) }}" alt="Invoice Image"
                    style="border-radius:50px; width: 100px; height: 100px; margin-bottom: 20px; display: block; margin: 0 auto;">
                @endif
                @endforeach
            </div>
        </div>
        <hr>

        <table class="table">
            <thead>
                <tr>
                    <th class="col-lg-6">Items</th>
                    <th class="col-lg-2 text-end">Quantity</th>
                    <th class="col-lg-2 text-end">Rate</th>
                    <th class="col-lg-2 text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $data = json_decode($invoice->items, true);
                @endphp
                @if(is_array($data))
                    @foreach($data as $key => $value)
                        @if(is_array($value))
                            @foreach($value as $subValue)
                                <tr>
                                    <td>
                                        @if(isset($subValue['item_description']))
                                            {{ $subValue['item_description'] }}<br>
                                            @if(!empty($subValue['item_file']))
                                            <div class="tag_item_box">
                                                <span class="item_file">{{ $subValue['item_file'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['item_date']))
                                            <div class="tag_item_box">
                                                <span class="item_date">{{ $subValue['item_date'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['item_link']))
                                            <div class="tag_item_box">
                                                <span class="item_url">{{ $subValue['item_link'] }}</span>
                                            </div>
                                            @endif
                                            <br>
                                            @if(!empty($subValue['item_tag']))
                                            <div class="tag_item_tag">
                                                <span class="item_tag">{{ $subValue['item_tag'] }}</span>
                                            </div>
                                            @endif
                                            
                                            @if(!empty($subValue['item_discount_name']))
                                            <div class="tag_item_discount">
                                                <span class="item_discount">
                                                    {{ $subValue['item_discount_name'] }} ({{ number_format($subValue['item_discount_rate'], 2) }}) = {{ number_format(-$subValue['item_discount_rate'], 2) }}
                                                </span>
                                            </div>
                                        @endif
                                        @elseif(isset($subValue['expense_description']))
                                            {{ $subValue['expense_description'] }}<br>
                                            @if(!empty($subValue['expense_file']))
                                            <div class="tag_item_box">
                                                <span class="expense_file">{{ $subValue['expense_file'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['expense_date']))
                                            <div class="tag_item_box">
                                                <span class="expense_date">{{ $subValue['expense_date'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['expense_link']))
                                            <div class="tag_item_box">
                                                <span class="expense_link">{{ $subValue['expense_link'] }}</span>
                                            </div>
                                            @endif
                                            <br>
                                            @if(!empty($subValue['expense_tag']))
                                            <div class="tag_item_tag">
                                                <span class="expense_tag">{{ $subValue['expense_tag'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['expense_discount_name']) && isset($subValue['expense_discount_rate']) && is_numeric($subValue['expense_discount_rate']))
                                            <div class="tag_item_discount">
                                                <span class="item_discount">
                                                    {{ $subValue['expense_discount_name'] }} ({{ number_format($subValue['expense_discount_rate'], 2) }}) = {{ $subValue['currency'] }}{{ number_format(-$subValue['expense_discount_rate'], 2) }}
                                                </span>
                                            </div>
                                            @endif
                                        @elseif(isset($subValue['mileage_description']))
                                            {{ $subValue['mileage_description'] }}<br>
                                            @if(!empty($subValue['mileage_file']))
                                            <div class="tag_item_box">
                                                <span class="mileage_file">{{ $subValue['mileage_file'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['mileage_date']))
                                            <div class="tag_item_box">
                                                <span class="mileage_date">{{ $subValue['mileage_date'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['mileage_url']))
                                            <div class="tag_item_box">
                                                <span class="mileage_url">{{ $subValue['mileage_url'] }}</span>
                                            </div>
                                            @endif
                                            <br>
                                            @if(!empty($subValue['mileage_tag']))
                                            <div class="tag_item_tag">
                                                <span class="mileage_tag">{{ $subValue['mileage_tag'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['mileage_discount_name']) && isset($subValue['mileage_discount_rate']) && is_numeric($subValue['mileage_discount_rate']))
                                            <div class="tag_item_discount">
                                                <span class="item_discount">
                                                    {{ $subValue['mileage_discount_name'] }} ({{ number_format($subValue['mileage_discount_rate'], 2) }}) = {{ number_format(-$subValue['mileage_discount_rate'], 2) }}
                                                </span>
                                            </div>
                                            @endif
                                        @elseif(isset($subValue['miles_description']))
                                            {{ $subValue['miles_description'] }}<br>
                                            @if(!empty($subValue['miles_file']))
                                            <div class="tag_item_box">
                                                <span class="miles_file">{{ $subValue['miles_file'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['miles_date']))
                                            <div class="tag_item_box">
                                                <span class="miles_date">{{ $subValue['miles_date'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['time_url']))
                                            <div class="tag_item_box">
                                                <span class="time_url">{{ $subValue['time_url'] }}</span>
                                            </div>
                                            @endif
                                            <br>
                                            @if(!empty($subValue['time_tag']))
                                            <div class="tag_item_tag">
                                                <span class="time_tag">{{ $subValue['time_tag'] }}</span>
                                            </div>
                                            @endif
                                            @if(!empty($subValue['time_discount_name']) && isset($subValue['time_discount_rate']) && is_numeric($subValue['time_discount_rate']))
                                            <div class="tag_item_discount">
                                                <span class="item_discount">
                                                    {{ $subValue['time_discount_name'] }} ({{ number_format($subValue['time_discount_rate'], 2) }}) = {{ number_format(-$subValue['time_discount_rate'], 2) }}
                                                </span>
                                            </div>
                                        @endif
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if(isset($subValue['item_quantity']))
                                            {{ $subValue['item_quantity'] }}
                                        @elseif(isset($subValue['expense_quantity']))
                                            {{ $subValue['expense_quantity'] }}
                                        @elseif(isset($subValue['mileage_quantity']))
                                            {{ $subValue['mileage_quantity'] }}
                                        @elseif(isset($subValue['miles_quantity']))
                                            {{ $subValue['miles_quantity'] }}
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if(isset($subValue['item_rate']))
                                            {{ $subValue['item_rate'] }} ({{ $subValue['rate_unit'] }})
                                        @elseif(isset($subValue['expense_rate']))
                                            {{ $subValue['expense_rate'] }} 
                                        @elseif(isset($subValue['mileage_rate']))
                                            {{ $subValue['mileage_rate'] }} 
                                        @elseif(isset($subValue['miles_rate']))
                                            {{ $subValue['miles_rate'] }} 
                                        @elseif(isset($subValue['mileage_unit']))
                                            {{ $subValue['mileage_unit'] }}
                                        @elseif(isset($subValue['time_unit']))
                                            {{ $subValue['time_unit'] }}
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if(isset($subValue['item_amount']))
                                            {{ $subValue['item_amount'] }}
                                        @elseif(isset($subValue['expence_amount']))
                                            {{ $subValue['expence_amount'] }}
                                        @elseif(isset($subValue['mileage_amount']))
                                            {{ $subValue['mileage_amount'] }}
                                        @elseif(isset($subValue['miles_amount']))
                                            {{ $subValue['miles_amount'] }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    @endforeach
                @else
                    <tr>
                        <td colspan="4">No data available.</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <hr style="margin: 0;">
        @php
            $data = json_decode($invoice->items, true);
        @endphp
        @if(is_array($data))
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
            <div class="row text-end text-black">
                <div class="col-lg-5"></div>
                <div class="col-lg-3" style="font-size: 12px;">
                    <p class="paragraph">
                        <b>Total Amount:</b><br>
                        <b>Discount Amount:</b><br>
                        <b>Grand Total:</b> 
                    </p>
                </div>
                <div class="col-lg-1"></div>
                <div class="col-lg-3" style="font-size: 12px;">
                    <p class="paragraph">
                        {{ $subValue['currency'] }} {{ number_format($totalAmount, 2) }}
                        <br>
                        - {{ $subValue['currency'] }} {{ number_format($totalDiscount, 2) }}
                        <br>
                        @if(!empty($nonNumericValue))
                            {{ $nonNumericValue }}
                        @endif 
                        {{ number_format($totalAmount - $totalDiscount, 2) }}
                    </p>
                </div>
                <div ></div>
            </div>
        @else
            <div class="row text-end text-black">
                <div class="col-lg-10" style="margin-left: 18px;">
                    <p class="fw-bold">Total: No data available.</p>
                </div>
            </div>
        @endif
        <hr style="margin: 0;">
        <h6 class="text-end" style="margin-top: 5px;">powered by <b style="color: #6776f4;">Nwlogics</b></h6>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        // Function to convert HTML to PDF and trigger download
        $("#downloadPdfBtn").on("click", function () {
            const element = document.querySelector(".card-body");
            const opt = {
                margin: 0.1,
                filename: 'invoice.pdf',
                image: { type: 'jpeg', quality: 1 }, // Set quality to 1 (maximum)
                html2canvas: { scale: 3 }, // Increase scale for higher resolution
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().from(element).set(opt).save();
        });
    });
</script>

</main>
@endsection

