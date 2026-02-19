@extends('admin.layout.master')
<link href="{{ asset('/') }}assets/img/favicon.png" rel="icon">
@section('title')
    Edit-Invoice
@endsection
@section('content')
    <style>
        .error-message {
            color: red;
            font-size: 12px;
        }
    </style>
    <main id="main" class="main">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

        <div class="card">
            <div class="card-body">
                <form class="row" id="outerForm" method="Post" enctype="multipart/form-data"
                    action="{{ route('updateinvoice', ['id' => $invoice->id]) }}">
                    {{ csrf_field() }}
                    @method('PUT')
                    <div class="row">
                        <div class="col-lg-8">
                            <h5 class="card-title text-start" style="font-size: 20px;">Edit Invoice</h5>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <h6>Add Description</h6>
                        <textarea type="text" name="description" id="description" placeholder="Add description" required>{{ $invoice->Description }}</textarea>
                    </div>

                    <div class="col-lg-4 text-center ">
                        <label for="image" style="cursor: pointer; display: inline-block; position: relative;">
                            <div
                                style="width: 100px; height: 100px; border: 1px solid #ccc; border-radius: 50%; overflow: hidden; position: relative;">
                                <input type="file" id="image" name="image" accept="image/*" style="display: none;"
                                    onchange="previewImage(event)">
                                <i id="uploadIcon" class="fas fa-upload"
                                    style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 24px;"></i>
                                <img id="imagePreview" src="#" alt="Image Preview"
                                    style="width: 100%; height: 100%; display: none;">
                            </div>
                        </label>
                    </div>

                    <script>
                        function previewImage(event) {
                            var input = event.target;
                            var reader = new FileReader();

                            reader.onload = function() {
                                var imagePreview = document.getElementById('imagePreview');
                                imagePreview.src = reader.result;

                                imagePreview.style.display = 'block';

                                var uploadIcon = document.getElementById('uploadIcon');
                                uploadIcon.style.display = 'none';
                            };

                            reader.readAsDataURL(input.files[0]);
                        }

                        var lastImageURL = '<?php echo !empty($invoice->image) ? asset('uploads/' . $invoice->image) : ''; ?>'; // Replace this with your PHP logic to fetch the last image URL
                        if (lastImageURL) {
                            var imagePreview = document.getElementById('imagePreview');
                            imagePreview.src = lastImageURL;
                            imagePreview.style.display = 'block';

                            var uploadIcon = document.getElementById('uploadIcon');
                            uploadIcon.style.display = 'none';
                        }
                    </script>
                    @php
                        $currency = null;
                        $sources = ['items', 'expenses', 'mileages', 'miles'];

                        foreach ($sources as $source) {
                            if (isset($Data[$source][0]['currency'])) {
                                $currency = $Data[$source][0]['currency'];
                                break;
                            }
                        }
                    @endphp

                    <div class="col-lg-4 mb-4">
                        <select class="currency" id="currencySelect" name="currency">
                            <option value="$" {{ $currency == '$' ? 'selected' : '' }}>United States Dollar - USD
                            </option>
                            <option value="€"{{ $currency == '€' ? 'selected' : '' }}>Euro - EUR</option>
                            <option value="£"{{ $currency == '£' ? 'selected' : '' }}>British Pound - GBP</option>
                            <option value="A$"{{ $currency == 'A$' ? 'selected' : '' }}>Australian Dollar - AUD</option>
                            <option value="C$"{{ $currency == 'C$' ? 'selected' : '' }}>Canadian Dollar - CAD</option>
                            <option value="CHF"{{ $currency == 'CHF' ? 'selected' : '' }}>Swiss Franc - CHF</option>
                            <option value="Kč"{{ $currency == 'Kč' ? 'selected' : '' }}>Czech Koruna - CZK</option>
                            <option value="kr"{{ $currency == 'kr' ? 'selected' : '' }}>Danish Krone - DKK</option>
                            <option value="HK$"{{ $currency == 'HK$' ? 'selected' : '' }}>Hong Kong Dollar - HKD
                            </option>
                            <option value="Ft"{{ $currency == 'Ft' ? 'selected' : '' }}>Hungarian Forint - HUF</option>
                            <option value="₪"{{ $currency == '₪' ? 'selected' : '' }}>Israeli New Sheqel - ILS
                            </option>
                            <option value="¥"{{ $currency == '¥' ? 'selected' : '' }}>Japanese Yen - JPY</option>
                            <option value="Mex$"{{ $currency == 'Mex$' ? 'selected' : '' }}>Mexican Peso - MXN</option>
                            <option value="kr"{{ $currency == 'kr' ? 'selected' : '' }}>Norwegian Krone - NOK</option>
                            <option value="NZ$"{{ $currency == 'NZ$' ? 'selected' : '' }}>New Zealand Dollar - NZD
                            </option>
                            <option value="zł"{{ $currency == 'zł' ? 'selected' : '' }}>Polish Złoty - PLN</option>
                            <option value="kr"{{ $currency == 'kr' ? 'selected' : '' }}>Swedish Krona - SEK</option>
                            <option value="S$"{{ $currency == 'S$' ? 'selected' : '' }}>Singapore Dollar - SGD
                            </option>
                        </select>
                    </div>

                    <hr>
                    <div class="col-lg-6">
                        @if (Auth::check())
                            <h6>{{ Auth::user()->name }}</h6>
                            <h6>{{ Auth::user()->address }}</h6>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div style="display: inline;">To
                                {{-- <span id="newClientLink" style="margin-left: 220px;" data-toggle="modal"
                                    data-target="#exampleModal">New Client</span> --}}
                                <span id="editClientLink" style="margin-left: 220px; display:none;" data-toggle="modal"
                                    data-target="#exampleModal">Edit Client</span>

                                <!-- Add Client Modal -->
                                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable modal-md" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel"></h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">

                                                <div class="container mt-4">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="form-group">
                                                                <label for="clientName">Name:</label>
                                                                <input type="text" id="clientName" name="clientName"
                                                                    value="{{ $clientData->name }}"
                                                                    class="form-control form-control-lg"><br>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="phone">Phone:</label>
                                                                <input type="text" id="phone" name="phone"
                                                                    value="{{ $clientData->phone }}"
                                                                    class="form-control form-control-lg"
                                                                    maxlength="11"><br>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="address">Address:</label>
                                                                <input type="text" id="address" name="address"
                                                                    value="{{ $clientData->address }}"
                                                                    class="form-control form-control-lg"><br>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="country">Country:</label>
                                                                <input type="text" id="country" name="country"
                                                                    value="{{ $clientData->country }}"
                                                                    class="form-control form-control-lg"><br>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="postalCode">Postal Code:</label>
                                                                <input type="text" id="postalCode" name="postalCode"
                                                                    value="{{ $clientData->postal_code }}" }}"
                                                                    class="form-control form-control-lg"><br>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="city">City:</label>
                                                                <input type="text" id="city" name="city"
                                                                    value="{{ $clientData->city }}"
                                                                    class="form-control form-control-lg"><br>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Close</button>
                                                <button type="button" class="btn btn-primary" id="submitBtnnn"
                                                    data-dismiss="modal"></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="client-data">
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <h6>Date:</h6>
                            <input type="date" class="form-control" name="date" id="name"
                                style="resize: none;"value="{{ $invoice->date }}">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-lg-6">
                            <h6>Invoice no.</h6>
                            <input type="number"class="form-control" name="invoice" id="invoice" placeholder="No:"
                                min="0" value="{{ $invoice->no }}">
                        </div>
                        <div class="col-lg-5">
                            <h6>Purchase Order Number:</h6>
                            <input type="number"class="form-control" name="order_no" id="order_no"
                                min="0"value="{{ $invoice->purchase_order }}">
                        </div>
                    </div>
                    <hr>
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-5">
                                <h2 style="font-size: 14px; margin-bottom: 0;">Description</h2>
                            </div>
                            <div class="col-lg-2">
                                <h2 style="font-size: 14px; margin-bottom: 0;">Quantity</h2>
                            </div>
                            <div class="col-lg-2">
                                <h2 style="font-size: 14px; margin-bottom: 0;">Rate</h2>
                            </div>
                            <div class="col-lg-2">
                                <h2 style="font-size: 14px; margin-bottom: 0;">Amount</h2>
                            </div>
                            <div class="col-lg-1"></div>
                        </div>
                    </div>
                    <hr class="mb-4 mt-3">

                    <div id="dynamicForm" style="margin-top:0px; padding-left:0px;">
                        @foreach ($Data['items'] as $index => $item)
                            <div class="container" id='appendItem_{{ $index }}'>
                                <div class="row">
                                    <div class="col-lg-5">
                                        <div class="item_textarea_container">
                                            <textarea class="form-control" id="item_description" name="item_description[]"
                                                placeholder="Item Name & Description">{{ $item['item_description'] }}</textarea>
                                            <div id="fileitem_{{ $index }}">
                                                @if (!empty($item['item_file']))
                                                    <div class="tag_item_box" id="tag_item_{{ $index }}">
                                                        <span class="tag_item"> {{ $item['item_file'] }}</span>
                                                        <span class="delete_tag" data-counter="{{ $index }}"
                                                            data-index="{{ $index }}"><i
                                                                class="fas fa-times"></i></span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="dateitem_{{ $index }}">
                                                @if (!empty($item['item_date']))
                                                    <div class="formatted-date-container">
                                                        <input type="hidden" value="{{ $item['item_date'] }}"
                                                            name="item_date[]" />
                                                        <span>{{ $item['item_date'] }}</span>
                                                        <i class="fas fa-times delete-icon"
                                                            onclick="deleteDate({{ $index }})"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="item_inside_{{ $index }}">
                                                @if (!empty($item['item_tag']))
                                                    <div class="tag_item_box" id="tag_item_${counter}">
                                                        {{ $item['item_tag'] }}<span class="tag_item"
                                                            name='tag_name[]'></span><span class="delete_tag"><i
                                                                class="fas fa-times"></i></span></div>
                                                @endif
                                                @if (!empty($item['item_link_name']))
                                                    <div class="link_item" id="${linkId}" name='link_item'>
                                                        [{{ $item['item_link_name'] }}]({{ $item['item_link'] }})<span
                                                            class="delete_link"><i class="fas fa-times"></i></span></div>
                                                @endif
                                                @if (!empty($item['item_discount_name']))
                                                    <div class="discount_item" id="discount_item_${counter}"
                                                        name='discount_item'
                                                        data-rate="{{ $item['item_discount_rate'] }}">
                                                        {{ $item['item_discount_name'] }}
                                                        ({{ $item['item_discount_rate'] }}) = {{ $item['currency'] }}
                                                        {{ $item['item_discount_rate'] }}<span class="delete_discount"><i
                                                                class="fas fa-times"></i></span></div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="my-1-custom">
                                            <span class="circle-option" id="itemFile_{{ $index }}"><i
                                                    class="fas fa-file"></i>
                                                <input type="file" name="item_file[]"
                                                    id="itemfile_{{ $index }}" multiple
                                                    onchange="GetFileSizeNameAndType({{ $index }})" />
                                            </span>
                                            <span class="circle-option" id="insertDate_{{ $index }}"><i
                                                    class="far fa-calendar-alt"></i></span>
                                            <div id="calendarContainer_{{ $index }}" style="display: none;">
                                                <div class="calendar-header">
                                                    <span class="calendar-prev"
                                                        onclick="prevMonth({{ $index }})">&#8249;</span>
                                                    <span id="currentMonthYear_{{ $index }}"></span>
                                                    <span class="calendar-next"
                                                        onclick="nextMonth({{ $index }})">&#8250;</span>
                                                </div>
                                                <div class="calendar-days" id="calendarDays_{{ $index }}"></div>
                                            </div>
                                            <span class="circle-option" id="itemLink_{{ $index }}"><i
                                                    class="fas fa-link"></i></span>
                                            <ul class="custom-dropdown-menu popover link"
                                                id="itemLinkMenu_{{ $index }}"
                                                style="display: none; margin-top:30px;">
                                                <li class="gray border" style="width: 130px;">
                                                    <section class="new_tag_link_form">
                                                        <input type="text" class="new_link_input"
                                                            name='item_link_name[]' value="{{ $item['item_link_name'] }}"
                                                            placeholder="Link Name">
                                                        <input type="text" class="new_link_url_input"
                                                            name='item_link[]' value="{{ $item['item_link'] }}">
                                                        <div class="form_row" style="margin-top: 14px;">
                                                            <label class="save_button ccfg_button_secondary"
                                                                data-create-tag="itemLink"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                            <span class="circle-option" id="itemTag_{{ $index }}"><i
                                                    class="fas fa-tag"></i></span>
                                            <ul class="custom-dropdown-menu popover tag"
                                                id="itemTagMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width: 130px;">
                                                    <section class="new_tag_item_form">
                                                        <input type="text" class="new_item_tag" name="item_tag[]"
                                                            placeholder="Name" value="{{ $item['item_tag'] }}">
                                                        <div class="form_row">
                                                            <label class="save_tag_button ccfg_button_secondary"
                                                                data-create-tag="itemTag"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                            <span class="circle-option" id="insertDiscount_{{ $index }}"><i
                                                    class="fas fa-percent"></i></span>
                                            <ul class="custom-dropdown-menu popover discount"
                                                id="discountMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width:130px;">
                                                    <section class="new_tag_discount_form">
                                                        <input type="text" class="new_discount_item_input"
                                                            name="item_discount_name[]"
                                                            value="{{ $item['item_discount_name'] }}"
                                                            placeholder="Item Discount">
                                                        <input type="text" class="new_discount_item_rate_input"
                                                            name="discount_item_rate[]"
                                                            value="{{ $item['item_discount_rate'] }}" placeholder="Rate">
                                                        <div class="form_row">
                                                            <label class="discount_button ccfg_button_secondary"
                                                                data-create-discount="discount"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="number" class="form-control" name="item_quantity[]"
                                            placeholder="Quantity" min="0" value="{{ $item['item_quantity'] }}">
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="number" class="form-control" name="item_rate[]" placeholder="Rate"
                                            min="0" value="{{ $item['item_rate'] }}">
                                        <select class="form-control" name="rate_unit[]" id="rate_unit[]"
                                            style="margin-top:5px;">
                                            <option value="unit" {{ $item['rate_unit'] == 'unit' ? 'selected' : '' }}>
                                                unit</option>
                                            <option value="pc" {{ $item['rate_unit'] == 'pc' ? 'selected' : '' }}>pc
                                            </option>
                                            <option value="Ib" {{ $item['rate_unit'] == 'Ib' ? 'selected' : '' }}>Ib
                                            </option>
                                            <option value="ft" {{ $item['rate_unit'] == 'ft' ? 'selected' : '' }}>ft
                                            </option>
                                            <option value="hrs" {{ $item['rate_unit'] == 'hrs' ? 'selected' : '' }}>hrs
                                            </option>
                                            <option value="d" {{ $item['rate_unit'] == 'd' ? 'selected' : '' }}>d
                                            </option>
                                            <option value="m" {{ $item['rate_unit'] == 'm' ? 'selected' : '' }}>m
                                            </option>
                                            <option value="y" {{ $item['rate_unit'] == 'y' ? 'selected' : '' }}>y
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="text" class="form-control" name="item_amount[]"
                                            value="{{ $item['item_amount'] }}" readonly>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" id="deleteRow">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                    <hr style="margin-top:2px;">
                                </div>
                            </div>
                        @endforeach
                        @foreach ($Data['expenses'] as $index => $expense)
                            <div class="container" id='appendexpence_{{ $index }}'>
                                <div class="row">
                                    <div class="col-lg-5">
                                        <div class="item_textarea_container">
                                            <textarea class="form-control" id="expense_description" name="expense_description[]"
                                                placeholder="Expense Name & Description">{{ $expense['expense_description'] }}</textarea>
                                            <div id="expencefile_{{ $index }}">
                                                @if (!empty($expense['expense_file']))
                                                    <div class="tag_item_box" id="expense_file_{{ $index }}">
                                                        <span class="expense_file">{{ $expense['expense_file'] }}</span>
                                                        <span class="delete_tag"
                                                            data-expense_counter="{{ $index }}"
                                                            data-index="{{ $index }}"><i
                                                                class="fas fa-times"></i></span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="expencedate_{{ $index }}">
                                                @if (!empty($expense['expense_date']))
                                                    <div class="formatted-expense-date-container">
                                                        <input type="hidden" value="{{ $expense['expense_date'] }}"
                                                            name="expense_date[]" />
                                                        <span>{{ $expense['expense_date'] }}</span>
                                                        <i class="fas fa-times delete-icon"
                                                            onclick="deleteExpenseDate({{ $index }})"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="expence_inside_{{ $index }}">
                                                {{-- @if (!empty($expense['expense_link_name'])) --}}
                                                @if (!empty($expense['expense_link_name']))
                                                    <div class="expense_item" id="expense_${expence_counter}"
                                                        name='expense_item'>
                                                        [{{ $expense['expense_link_name'] }}]({{ $expense['expense_link'] }})<span
                                                            class="delete_expense"><i class="fas fa-times"></i></span>
                                                    </div>
                                                @endif
                                                @if (!empty($expense['expense_tag']))
                                                    <div class="tag_item_box" id="exp_tag_item_${expence_counter}">
                                                        {{ $expense['expense_tag'] }}<span class="tag_item"></span><span
                                                            class="delete_tag"><i class="fas fa-times"></i></span></div>
                                                @endif
                                                @if (!empty($expense['expense_discount_name']) && !empty($expense['expense_discount_rate']))
                                                    <div class="discount_expense" id="discount_expense_${expence_counter}"
                                                        data-rate="{{ $expense['expense_discount_rate'] }}">
                                                        {{ $expense['expense_discount_name'] }}
                                                        ({{ $expense['expense_discount_rate'] }})
                                                        ={{ $expense['currency'] }}
                                                        {{ $expense['expense_discount_rate'] }}.00<span
                                                            class="delete_discount"><i class="fas fa-times"></i></span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="my-1-custom">
                                            <span class="circle-option" id="ExpenseFile_{{ $index }}"><i
                                                    class="fas fa-file"></i>
                                                <input type="file" name="expensefile[]"
                                                    id="Expensefile_{{ $index }}" multiple
                                                    onchange="getfileexpense({{ $index }})" />
                                            </span>
                                            <span class="circle-option" id="expensedate_{{ $index }}"><i
                                                    class="far fa-calendar-alt"></i></span>
                                            <div id="expensecalendarContainer_{{ $index }}" name='expense_date'
                                                style="display: none;">
                                                <div class="expense-calendar-header">
                                                    <span class="expense-calendar-prev"
                                                        onclick="prevExpenseMonth({{ $index }})">&#8249;</span>
                                                    <span id="expenseCurrentMonthYear_{{ $index }}"></span>
                                                    <span class="expense-calendar-next"
                                                        onclick="nextExpenseMonth({{ $index }})">&#8250;</span>
                                                </div>
                                                <div class="calendar-days" id="expenseCalendarDays_{{ $index }}">
                                                </div>
                                            </div>
                                            <span class="circle-option" id="expenseLink_{{ $index }}"><i
                                                    class="fas fa-link"></i></span>
                                            <ul class="custom-dropdown-menu popover link"
                                                id="expenseLinkMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width: 130px;">
                                                    <section class="new_tag_expense_form">
                                                        <input type="text" class="new_tag_expense_input"
                                                            name='expense_link_name[]'
                                                            placeholder="Expense Link Name"value="{{ $expense['expense_link_name'] }}">
                                                        <input type="text" class="new_tag_expense_url_input"
                                                            name="expense_link[]" placeholder="URL"
                                                            value="{{ $expense['expense_link'] }}">
                                                        <div class="form_row" style="margin-top: 14px;">
                                                            <label class="expensesave_button ccfg_button_secondary"
                                                                data-create-tag="expenseLink"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                            <span class="circle-option" id="expenseTag_{{ $index }}"><i
                                                    class="fas fa-tag"></i></span>
                                            <ul class="custom-dropdown-menu popover tag"
                                                id="expenseTagMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width: 130px;">
                                                    <section class="new_tag_tag_form">
                                                        <input type="text" class="new_tag_tag_input"
                                                            name="expense_tag[]" placeholder="Name"
                                                            value="{{ $expense['expense_tag'] }}">
                                                        <div class="form_row">
                                                            <label class="expensetagsave_button ccfg_button_secondary"
                                                                data-create-tag="expenseTag"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                            <span class="circle-option" id="expenseDiscount_{{ $index }}"><i
                                                    class="fas fa-percent"></i></span>
                                            <ul class="custom-dropdown-menu popover discount"
                                                id="expenseDiscountMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width: 130px;">
                                                    <section class="new_tag_discountexpence_form">
                                                        <input type="text" class="new_discount_expence_input"
                                                            name="expense_discount_name[]" placeholder="Expense Discount"
                                                            value="{{ $expense['expense_discount_name'] }}">
                                                        <input type="text" class="new_discount_expence_rate_input"
                                                            data-input-restriction="percentage"
                                                            name="expense_discount_rate[]" placeholder="Rate"
                                                            value="{{ $expense['expense_discount_rate'] }}">
                                                        <div class="form_row">
                                                            <label class="expencediscount_button ccfg_button_secondary"
                                                                data-expense-counter="{{ $index }}"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-2">
                                        <input type="text" class="form-control" name="expence_amount[]"
                                            value="{{ $expense['expence_amount'] }}" placeholder="Amount">
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" id="deleteRow">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                    <hr style="margin-top:2px;">
                                </div>
                            </div>
                        @endforeach

                        @foreach ($Data['mileages'] as $index => $mileage)
                            <div class="container" id="appendmileage_{{ $index }}">
                                <div class="row">
                                    <div class="col-lg-5">
                                        <div class="item_textarea_container">
                                            <textarea class="form-control" id="mileage_description" name="mileage_description[]"
                                                placeholder="Trip Name & Description">{{ $mileage['mileage_description'] }}</textarea>
                                            <div id="mileage_file_{{ $index }}">
                                                @if (!empty($mileage['mileage_file']))
                                                    <div class="tag_item_box" id="mileage_file_{{ $index }}">
                                                        <span class="time_file">{{ $mileage['mileage_file'] }}</span>
                                                        <span class="delete_tag" data-mileage_counter=" $index "
                                                            data-index="$index"><i class="fas fa-times"></i></span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="mileage_date_{{ $index }}">
                                                @if (!empty($mileage['mileage_date']))
                                                    <div class="formatted-mileage-date-container">
                                                        <input type="hidden" value="{{ $mileage['mileage_date'] }}"
                                                            name="mileage_date[]" />
                                                        <span>{{ $mileage['mileage_date'] }}</span>
                                                        <i class="fas fa-times delete-icon"
                                                            onclick="deleteMileageDate({{ $index }})"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="mileage_inside_{{ $index }}">
                                                @if (!empty($mileage['mileage_tag']))
                                                    <div class="tag_item_box" id="mileage_tag_item_${mileage_counter}">
                                                        {{ $mileage['mileage_tag'] }}<span class="tag_item"></span><span
                                                            class="delete_tag"><i class="fas fa-times"></i></span></div>
                                                @endif
                                                @if (!empty($mileage['mileage_url_name']))
                                                    <div class="mileage_item" id="mileage_${mileage_counter}"
                                                        name='mileage_item'>
                                                        [{{ $mileage['mileage_url_name'] }}]({{ $mileage['mileage_url'] }})<span
                                                            class="delete_mileage"><i class="fas fa-times"></i></span>
                                                    </div>
                                                @endif
                                                @if (!empty($mileage['mileage_discount_name']))
                                                    <div class="discount_mileage" id="discount_mileage_${mileage_counter}"
                                                        data-rate="{{ $mileage['mileage_discount_rate'] }}">
                                                        {{ $mileage['mileage_discount_name'] }}
                                                        ({{ $mileage['mileage_discount_rate'] }})
                                                        ={{ $mileage['currency'] }}
                                                        {{ $mileage['mileage_discount_rate'] }}.00<span
                                                            class="delete_discount"><i class="fas fa-times"></i></span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="my-1-custom">
                                            <span class="circle-option" id="mileageFile_{{ $index }}"><i
                                                    class="fas fa-file"></i>
                                                <input type="file" name="mileagefile[]"
                                                    id="mileagefile_{{ $index }}" multiple
                                                    onchange="getfilemileage({{ $index }})" />
                                            </span>
                                            <span class="circle-option" id="mileagedate_{{ $index }}"><i
                                                    class="far fa-calendar-alt"></i></span>
                                            <div id="mileagecalendarContainer_{{ $index }}" name='mileage_date'
                                                style="display: none;">
                                                <div class="mileage-calendar-header">
                                                    <span class="mileage-calendar-prev"
                                                        onclick="prevMileageMonth({{ $index }})">&#8249;</span>
                                                    <span id="mileagecurrentMonthYear_{{ $index }}"></span>
                                                    <span class="mileage-calendar-next"
                                                        onclick="nextMileageMonth({{ $index }})">&#8250;</span>
                                                </div>
                                                <div class="calendar-days" id="mileagecalendarDays_{{ $index }}">
                                                </div>
                                            </div>
                                            <span class="circle-option" id="mileageLink_{{ $index }}"><i
                                                    class="fas fa-link"></i></span>
                                            <ul class="custom-dropdown-menu popover link"
                                                id="mileageLinkMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width: 130px;">
                                                    <section class="new_tag_mileage_form">
                                                        <input type="text" class="new_link_mileage_input"
                                                            name="mileage_url_name[]" placeholder="Mileage Link Name"
                                                            value="{{ $mileage['mileage_url_name'] }}">
                                                        <input type="text" class="new_mileage_url_input"
                                                            name="mileage_url_url[]"
                                                            value="{{ $mileage['mileage_url'] }}">
                                                        <div class="form_row" style="margin-top: 14px;">
                                                            <label class="mileagesave_button ccfg_button_secondary"
                                                                data-create-tag="mileageLink"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                            <span class="circle-option" id="mileageTag_{{ $index }}"><i
                                                    class="fas fa-tag"></i></span>
                                            <ul class="custom-dropdown-menu popover tag"
                                                id="mileageTagMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width: 130px;">
                                                    <section class="new_tag_mileage_form">
                                                        <input type="text" class="new_mileage_tag"
                                                            name="mileage_tag[]" placeholder="Name"
                                                            value="{{ $mileage['mileage_tag'] }}">
                                                        <div class="form_row">
                                                            <label class="mileage_tag_save_button ccfg_button_secondary"
                                                                data-create-tag="mileageTag"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                            <span class="circle-option" id="mileageDiscount_{{ $index }}"><i
                                                    class="fas fa-percent"></i></span>
                                            <ul class="custom-dropdown-menu popover discount"
                                                id="mileageDiscountMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width: 130px;">
                                                    <section class="new_tag_mileage_form">
                                                        <input type="text" class="new_tag_mileage_input"
                                                            name="mileage_discount_name[]" placeholder="Mileage Discount"
                                                            value="{{ $mileage['mileage_discount_name'] }}">
                                                        <input type="text" class="new_tag_mileage_rate_input"
                                                            name="mileage_discount_rate[]"
                                                            data-input-restriction="percentage" placeholder="Rate"
                                                            value="{{ $mileage['mileage_discount_rate'] }}">
                                                        <div class="form_row">
                                                            <label class="mileagediscount_button ccfg_button_secondary"
                                                                data-create-tag="mileageDiscount"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="number" class="form-control" name="mileage_quantity[]"
                                            placeholder="quantity" min="0"
                                            value="{{ $mileage['mileage_quantity'] }}">
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="number" class="form-control" name="mileage_rate[]"
                                            placeholder="rate" min="0" value="{{ $mileage['mileage_rate'] }}">
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="text" class="form-control" name="mileage_amount[]"
                                            placeholder="Amount" value="{{ $mileage['mileage_amount'] }}" readonly>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton"
                                                style="right: 0;">
                                                <a class="dropdown-item" id="deleteRow">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr style="margin-top: 2px;">
                            </div>
                        @endforeach

                        @foreach ($Data['time'] as $index => $miles)
                            <div class="container" id="timeappend_{{ $index }}">
                                <div class="row">
                                    <div class="col-lg-5">
                                        <div class="item_textarea_container">
                                            <textarea class="form-control" id="time_description" name="miles_description[]"
                                                placeholder="Task Name & Description">{{ $miles['miles_description'] }}</textarea>
                                            <div id="time_file_{{ $index }}">
                                                @if (!empty($miles['miles_file']))
                                                    <div class="tag_item_box" id="time_file_{{ $index }}">
                                                        <span class="time_file">{{ $miles['miles_file'] }}</span>
                                                        <span class="delete_tag" data-time_counter="$index"
                                                            data-index="$index"><i class="fas fa-times"></i></span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="time_date_{{ $index }}">
                                                @if (!empty($miles['miles_date']))
                                                    <div class="formatted-miles-date-container">
                                                        <input type="hidden" value="{{ $miles['miles_date'] }}"
                                                            name="miles_date[]" />
                                                        <span>{{ $miles['miles_date'] }}</span>
                                                        <i class="fas fa-times delete-icon"
                                                            onclick="deleteMilesDate({{ $index }})"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="time_inside_{{ $index }}">
                                                @if (!empty($miles['time_discount_name']))
                                                    <div class="discount_time" id="discount_time_${time_counter}"
                                                        data-rate="{{ $miles['time_discount_rate'] }}">
                                                        {{ $miles['time_discount_name'] }}
                                                        ({{ $miles['time_discount_rate'] }}) ={{ $miles['currency'] }}
                                                        {{ $miles['time_discount_rate'] }}.00<span
                                                            class="delete_discount"><i class="fas fa-times"></i></span>
                                                    </div>
                                                @endif
                                                @if (!empty($miles['time_url_name']))
                                                    <div class="time_item" id="time_${time_counter}" name='time_item'>
                                                        [{{ $miles['time_url_name'] }}]({{ $miles['time_url'] }})<span
                                                            class="delete_time"><i class="fas fa-times"></i></span></div>
                                                @endif
                                                @if (!empty($miles['time_tag']))
                                                    <div class="tag_item_box" id="time_tag_item_${time_counter}"><span
                                                            class="tag_item">{{ $miles['time_tag'] }}</span><span
                                                            class="delete_tag"><i class="fas fa-times"></i></span></div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="my-1-custom">
                                            <span class="circle-option" id="timeFile_${time_counter}"><i
                                                    class="fas fa-file"></i>
                                                <input type="file" name="timefile[]"
                                                    id="timefile_{{ $index }}" multiple
                                                    onchange="getfiletime({{ $index }})" /></span>
                                            <span class="circle-option" id="milesdate_{{ $index }}"><i
                                                    class="far fa-calendar-alt"></i></span>
                                            <div id="milescalendarContainer_{{ $index }}" name='miles_date'
                                                style="display: none;">
                                                <div class="miles-calendar-header">
                                                    <span class="miles-calendar-prev"
                                                        onclick="prevMilesMonth({{ $index }})">&#8249;</span>
                                                    <span id="milescurrentMonthYear_{{ $index }}"></span>
                                                    <span class="miles-calendar-next"
                                                        onclick="nextMilesMonth({{ $index }})">&#8250;</span>
                                                </div>
                                                <div class="calendar-days" id="milescalendarDays_{{ $index }}">
                                                </div>
                                            </div>
                                            <span class="circle-option" id="timeLink_{{ $index }}"><i
                                                    class="fas fa-link"></i></span>
                                            <ul class="custom-dropdown-menu popover link"
                                                id="timelinkMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width:130px;">
                                                    <section class="new_tag_time_form">
                                                        <input type="text" class="new_tag_time_input"
                                                            name="time_url_name[]" placeholder="miles Link Name"
                                                            value="{{ $miles['time_url_name'] }}">
                                                        <input type="text" class="new_tag_time_url_input"
                                                            name="time_url[]" placeholder="URL"
                                                            value="{{ $miles['time_url'] }}">
                                                        <div class="form_row" style="margin-top: 14px;">
                                                            <label class="timesave_button ccfg_button_secondary"
                                                                data-create-tag="link" data-dropdown="submit">Add</label>

                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                            <span class="circle-option" id="timeTag_{{ $index }}"><i
                                                    class="fas fa-tag"></i></span>
                                            <ul class="custom-dropdown-menu popover tag"
                                                id="timetagMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width:130px;">
                                                    <section class="new_tag_time_form">
                                                        <input type="text" class="new_tag_time_input"
                                                            name="time_tag[]"
                                                            placeholder="Name"value="{{ $miles['time_tag'] }}">
                                                        <div class="form_row" style="margin-top: 14px;">
                                                            <label class="timetagsave_button ccfg_button_secondary"
                                                                data-create-tag="tag" data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                            <span class="circle-option" id="timeDiscount_{{ $index }}"><i
                                                    class="fas fa-percent"></i></span>
                                            <ul class="custom-dropdown-menu popover discount"
                                                id="timeDiscountMenu_{{ $index }}" style="display: none;">
                                                <li class="gray border" style="width: 130px;">
                                                    <section class="new_tag_time_form">
                                                        <input type="text" class="new_tag_time_input"
                                                            name="time_discount_name[]"
                                                            placeholder="Time Discount"value="{{ $miles['time_discount_name'] }}">
                                                        <input type="text" class="new_tag_time_rate_input"
                                                            data-input-restriction="percentage"
                                                            name="time_discount_rate[]" placeholder="Rate"
                                                            value="{{ $miles['time_discount_rate'] }}">
                                                        <div class="form_row" style="margin-top: 14px;">
                                                            <label class="timediscount_button ccfg_button_secondary"
                                                                data-create-tag="timeDiscount"
                                                                data-dropdown="submit">Add</label>
                                                        </div>
                                                    </section>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="number" class="form-control" name="miles_quantity[]"
                                            placeholder="Miles" min="0" value="{{ $miles['miles_quantity'] }}">
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="number" class="form-control" name="miles_rate[]" min="0"
                                            value="{{ $miles['miles_rate'] }}">
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="text" class="form-control" name="miles_amount[]" readonly
                                            value="{{ $miles['miles_amount'] }}">
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" id="deleteRow">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                    <hr style="margin-top:2px;">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr>
                    <div class="col-lg-2 mb-3">
                        <div class="btn-group">
                            <button type="button" class="form-control dropdown-toggle" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false" id="selectOption">
                                New line
                            </button>
                            <div class="dropdown-menu" aria-labelledby="selectOption">
                                <a class="dropdown-item" value="item">Item</a>
                                <a class="dropdown-item" value="expense">Expense</a>
                                <a class="dropdown-item" value="mileage">Mileage</a>
                                <a class="dropdown-item" value="time">Time</a>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4"></div>
                            <div class="col-lg-8">
                                <h2 class="item_column_heading">Total:<span class="text-end " style="float: right;"
                                        id="grandtotal"></span></h2>
                                <h2 class="item_column_heading">Discount:<span class="text-end " style="float: right;"
                                        id="discounttotal"></span></h2>
                                <h2 class="item_column_heading">Sub Total:</h2>
                                <div class="text-end">
                                    <input type="text" name="grandtotal1" id="grandtotal1"
                                        class="form-control text-end" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" id="submitBtn" class="btn btn-primary"
                            style="background-color: #6776f4; border:none;">Submit</button>
                    </div>
                </form>
                <hr>
                @if (Auth::user()->Role == 2)
                    <h6><b>Email:</b> {{ Auth::user()->email }}</h6>
                @endif
            </div>


    </main>
@endsection

<style>
    .circle-option {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: #9b9c9c;
        color: #fff;
        cursor: pointer;
    }

    .circle-option i {
        font-size: 12px;
    }

    textarea.form-control {
        border: none;
    }
</style>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
</script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    function previewImage(event) {
        var input = event.target;
        var reader = new FileReader();

        reader.onload = function() {
            var imagePreview = document.getElementById('imagePreview');
            imagePreview.src = reader.result;

            // Show the image preview
            imagePreview.style.display = 'block';

            // Hide the upload icon
            var uploadIcon = document.getElementById('uploadIcon');
            uploadIcon.style.display = 'none';
        };

        reader.readAsDataURL(input.files[0]);
    }
</script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        var modalLabel = document.getElementById('exampleModalLabel');
        var newClientLink = document.getElementById('newClientLink');
        var editClientLink = document.getElementById('editClientLink');
        var clientNameInput = document.getElementById('clientName');
        var phoneInput = document.getElementById('phone');
        var addressInput = document.getElementById('address');
        var countryInput = document.getElementById('country');
        var postalCodeInput = document.getElementById('postalCode');
        var cityInput = document.getElementById('city');
        var submitBtn = document.getElementById('submitBtnnn');
        var clientData = @json($clientData);

        // console.log(clientData, 'clienen')

        var currentClientData = {}; // Object to store current client data for editing
        currentClientData = clientData;
        // console.log(currentClientData, 'current')

        // newClientLink.addEventListener('click', function() {
        //     // Reset the form fields
        //     modalLabel.innerHTML = 'ADD CLIENT INFORMATION';
        //     submitBtn.innerHTML = 'Add Client'
        //     clientNameInput.value = '';
        //     phoneInput.value = '';
        //     addressInput.value = '';
        //     countryInput.value = '';
        //     postalCodeInput.value = '';
        //     cityInput.value = '';

        //     // Hide edit client link
        //     $('#newClientLink').show();
        //     $('#editClientLink').hide();
        // });

        editClientLink.addEventListener('click', function() {
            modalLabel.innerHTML = 'EDIT CLIENT INFORMATION';
            submitBtn.innerHTML = 'Update Client';
            // Populate form fields with current client data for editing
            clientNameInput.value = currentClientData.name || '';
            phoneInput.value = currentClientData.phone || '';
            addressInput.value = currentClientData.address || '';
            countryInput.value = currentClientData.country || '';
            postalCodeInput.value = currentClientData.postal_code || '';
            cityInput.value = currentClientData.city || '';
        });

        function displayClientData(clientInfo) {
            var val = "";
            val += `
                    <div class="client-box">
                        <div class="client-info">
                            <span class="remove-client">&times;</span>
                            <div>${clientInfo.name}</div>
                            <div>${clientInfo.address}</div>
                            <div>${clientInfo.phone}</div>
                            <div>${clientInfo.city}</div>
                            <div>${clientInfo.country}</div>
                            <div>${clientInfo.postal_code}</div>
                        </div>
                    </div>
                `;


            $('#client-data').html(val);
        }
        $(document).on('click', '.remove-client', function() {
            $(this).closest('.client-box')
                .remove(); // Remove the parent .client-box element
            // $('#newClientLink').show();
            // $('#editClientLink').hide();
        });

        submitBtn.addEventListener('click', function() {
            // Collect data from form fields
            var updateClient = {
                name: clientNameInput.value,
                phone: phoneInput.value,
                address: addressInput.value,
                country: countryInput.value,
                postal_code: postalCodeInput.value,
                city: cityInput.value
            };

            currentClientData = updateClient
            console.log(currentClientData, 'ssss')

            // Remove client on click of remove-client icon


            // Do something with the data (e.g., send it to the server)
            console.log('Client Data:', clientData);
            displayClientData(updateClient)
            // Store current client data for editing


            // Show edit client link after submitting data
            // $('#newClientLink').hide();

        });
        displayClientData(clientData)
        $('#editClientLink').show();

    });
</script>


<script>
    $(document).ready(function() {
        $('#submitBtn').click(function() {
            $('.error-message').remove();

            var isValid = true;

            // var client = $('#client').val();
            // if(client == ''){
            //     $('#client').after('<div class="error-message">Please enter client name.</div>');
            //     isValid = false;
            // }

            var date = $('#name').val();
            if (date == '') {
                $('#name').after('<div class="error-message">Please select date.</div>');
                isValid = false;
            }

            var invoice = $('#invoice').val();
            if (invoice == '') {
                $('#invoice').after('<div class="error-message">Please enter invoice number.</div>');
                isValid = false;
            }
            var description = $('#description').val();
            if (description == '') {
                $('#description').after(
                    '<div class="error-message">Please enter description number.</div>');
                isValid = false;
            }

            var order_no = $('#order_no').val();
            if (order_no == '') {
                $('#order_no').after(
                    '<div class="error-message">Please enter purchase order number.</div>');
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        const selectOption = document.getElementById('selectOption');
        const dynamicForm = document.getElementById('dynamicForm');
        // const dynamicForm1 = document.getElementById('dynamicForm1');
        //     function updateGrandTotal() {
        //     let grandTotal = 0;
        //     const currency = $('#currencySelect').val();
        //     $('.form-control[name="item_amount[]"], .form-control[name="miles_amount[]"], .form-control[name="mileage_amount[]"],.form-control[name="expence_amount[]"]').each(function () {
        //         const amountString = $(this).val();
        //         const amount = parseFloat(amountString.split(' ')[1]) || 0;
        //         grandTotal += amount;
        //     });

        //     $('#grandtotal').val(currency.toUpperCase() + ' ' + grandTotal.toFixed(2));
        // }
        $(document).ready(function() {

            function updateGrandTotal() {
                let grandTotal = 0;
                let discountTotal = 0;
                const currency = $('#currencySelect').val();

                // Calculate discount total for all types of discounts
                $('.discount_item, .discount_expense, .discount_mileage, .discount_time').each(
                    function() {
                        const discountAmount = parseFloat($(this).data('rate')) || 0;
                        discountTotal += discountAmount;
                    });

                // Calculate grand total without discount
                $('.form-control[name="item_amount[]"], .form-control[name="miles_amount[]"], .form-control[name="mileage_amount[]"], .form-control[name="expence_amount[]"]')
                    .each(function() {
                        const amountString = $(this).val();
                        const amount = parseFloat(amountString.split(' ')[1]) || 0;
                        grandTotal += amount;
                    });

                const newGrandTotal = grandTotal - discountTotal;

                $('#grandtotal').text(currency.toUpperCase() + ' ' + grandTotal.toFixed(2));
                $('#discounttotal').text(' -' + currency.toUpperCase() + ' ' + discountTotal.toFixed(2));
                $('#grandtotal1').val(currency.toUpperCase() + ' ' + newGrandTotal.toFixed(2));
            }

            // Toggle discount menu visibility
            $(document).on('click', '[id^="insertDiscount_"]', function() {
                const idParts = this.id.split('_');
                const counter = idParts[idParts.length - 1];

                const discountMenu = $(`#discountMenu_${counter}`);
                discountMenu.toggle();
            });

            // Add discount
            $(document).on('click', '.discount_button', function() {
                const idParts = $(this).closest('ul.custom-dropdown-menu').attr('id').split(
                    '_');
                const counter = idParts[idParts.length - 1];

                const discountName = $(`#discountMenu_${counter}`).find(
                    '.new_discount_item_input').val().trim();
                const discountRate = $(`#discountMenu_${counter}`).find(
                    '.new_discount_item_rate_input').val().trim();

                const currency = $('#currencySelect').val();

                if (discountName !== '' && discountRate !== '') {
                    const formattedDiscount =
                        `${discountName} (${discountRate}) = ${currency} ${parseFloat(discountRate).toFixed(2)}`;
                    const discountItem =
                        `<div class="discount_item" id="discount_item_${counter}" name='discount_item' data-rate="${discountRate}">${formattedDiscount}<span class="delete_discount"><i class="fas fa-times"></i></span></div>`;
                    $(`#item_inside_${counter}`).append(discountItem);

                    $(`#discountMenu_${counter}`).css('display', 'none');

                    updateGrandTotal(); // Update the grand total after adding a discount
                }
            });

            // Delete discount
            $(document).on('click', '.delete_discount', function() {
                $(this).closest(
                        '.discount_item, .discount_expense, .discount_mileage, .discount_time')
                    .remove();
                updateGrandTotal(); // Update the grand total after deleting a discount
            });

            // Toggle expense discount menu visibility
            $(document).on('click', '[id^="expenseDiscount_"]', function() {
                const expence_counter = this.id.split('_')[1];
                const expenseDiscountMenu = $(`#expenseDiscountMenu_${expence_counter}`);
                expenseDiscountMenu.toggle();
            });

            // Add expense discount
            $(document).on('click', '.expencediscount_button', function() {
                const expence_counter = $(this).data('expense-counter');
                const discountName = $(`#expenseDiscountMenu_${expence_counter}`).find(
                    '.new_discount_expence_input').val().trim();
                const discountRate = $(`#expenseDiscountMenu_${expence_counter}`).find(
                    '.new_discount_expence_rate_input').val().trim();
                const currency = $('#currencySelect').val();

                if (discountName !== '' && discountRate !== '') {
                    const formattedDiscount =
                        `${discountName} (${discountRate}) = ${currency} ${parseFloat(discountRate).toFixed(2)}`;
                    const discountItem =
                        `<div class="discount_expense" id="discount_expense_${expence_counter}" data-rate="${discountRate}">${formattedDiscount}<span class="delete_discount"><i class="fas fa-times"></i></span></div>`;
                    $(`#expence_inside_${expence_counter}`).append(discountItem);
                    $(`#expenseDiscountMenu_${expence_counter}`).hide();

                    updateGrandTotal(); // Update the grand total after adding a discount
                }
            });

            // Toggle mileage discount menu visibility
            $(document).on('click', '[id^="mileageDiscount_"]', function() {
                const mileage_counter = $(this).attr('id').split('_')[1];
                const mileageDiscountMenu = $(`#mileageDiscountMenu_${mileage_counter}`);
                mileageDiscountMenu.toggle();
            });

            // Add mileage discount
            $(document).on('click', '.mileagediscount_button', function() {
                const mileage_counter = $(this).closest('ul.custom-dropdown-menu').attr('id')
                    .split('_').pop();
                const discountName = $(`#mileageDiscountMenu_${mileage_counter}`).find(
                    '.new_tag_mileage_input').val().trim();
                const discountRate = $(`#mileageDiscountMenu_${mileage_counter}`).find(
                    '.new_tag_mileage_rate_input').val().trim();
                const currency = $('#currencySelect').val();

                if (discountName !== '' && discountRate !== '') {
                    const formattedDiscount =
                        `${discountName} (${discountRate}) = ${currency} ${parseFloat(discountRate).toFixed(2)}`;
                    const discountItem =
                        `<div class="discount_mileage" id="discount_mileage_${mileage_counter}" data-rate="${discountRate}">${formattedDiscount}<span class="delete_discount"><i class="fas fa-times"></i></span></div>`;
                    $(`#mileage_inside_${mileage_counter}`).append(discountItem);
                    $(`#mileageDiscountMenu_${mileage_counter}`).hide();

                    updateGrandTotal(); // Update the grand total after adding a discount
                }
            });

            // Toggle time discount menu
            // Toggle time discount menu visibility
            $(document).on('click', '[id^="timeDiscount_"]', function() {
                const time_counter = $(this).attr('id').split('_')[1];
                const timeDiscountMenu = $(`#timeDiscountMenu_${time_counter}`);
                timeDiscountMenu.toggle();
            });

            // Add time discount
            $(document).on('click', '.timediscount_button', function() {
                const time_counter = $(this).closest('ul.custom-dropdown-menu').attr('id')
                    .split('_').pop();
                const discountName = $(`#timeDiscountMenu_${time_counter}`).find(
                    '.new_tag_time_input').val().trim();
                const discountRate = $(`#timeDiscountMenu_${time_counter}`).find(
                    '.new_tag_time_rate_input').val().trim();
                const currency = $('#currencySelect').val();

                if (discountName !== '' && discountRate !== '') {
                    const formattedDiscount =
                        `${discountName} (${discountRate}) = ${currency} ${parseFloat(discountRate).toFixed(2)}`;
                    const discountItem =
                        `<div class="discount_time" id="discount_time_${time_counter}" data-rate="${discountRate}">${formattedDiscount}<span class="delete_discount"><i class="fas fa-times"></i></span></div>`;
                    $(`#time_inside_${time_counter}`).append(discountItem);
                    $(`#timeDiscountMenu_${time_counter}`).hide();

                    updateGrandTotal(); // Update the grand total after adding a discount
                }
            });

            // Initial calculation on document ready
            updateGrandTotal();
        });

        function updateGrandTotal() {
            let grandTotal = 0;
            let discountTotal = 0;
            const currency = $('#currencySelect').val();

            // Calculate discount total
            $('.form-control[name="discount_item_rate[]"], .form-control[name="expense_discount_rate[]"], .form-control[name="mileage_discount_rate[]"], .form-control[name="time_discount_rate[]"]')
                .each(function() {
                    const discountAmountString = $(this).val();
                    const discountAmount = parseFloat(discountAmountString) || 0;
                    discountTotal += discountAmount;
                    // console.log(discountAmount, 'ttott');
                });

            // Calculate grand total without discount
            $('.form-control[name="item_amount[]"], .form-control[name="miles_amount[]"], .form-control[name="mileage_amount[]"], .form-control[name="expence_amount[]"]')
                .each(function() {
                    const amountString = $(this).val();
                    const amount = parseFloat(amountString.split(' ')[1]) || 0;
                    grandTotal += amount;
                });

            const newGrandTotal = grandTotal - discountTotal;

            $('#grandtotal').text(currency.toUpperCase() + ' ' + grandTotal.toFixed(2));
            $('#discounttotal').text(' -' + discountTotal.toFixed(2));
            $('#grandtotal1').val(currency.toUpperCase() + ' ' + newGrandTotal.toFixed(2));
        }


        function updateRowAmounts(row) {
            const quantity = parseFloat(row.find('.form-control[name="item_quantity[]"]').val()) || 0;
            const rate = parseFloat(row.find('.form-control[name="item_rate[]"]').val()) || 0;
            const amount = quantity * rate;
            const currency = $('#currencySelect').val();
            row.find('.form-control[name="item_amount[]"]').val(currency.toUpperCase() + ' ' + amount.toFixed(
                2));
        }

        function mileageupdateRowAmounts(row) {
            const mileage_quantity = parseFloat(row.find('.form-control[name="mileage_quantity[]"]').val()) ||
                0;
            const mileage_rate = parseFloat(row.find('.form-control[name="mileage_rate[]"]').val()) || 0;
            const mileage_amount = mileage_quantity * mileage_rate;
            const currency = $('#currencySelect').val();
            row.find('.form-control[name="mileage_amount[]"]').val(currency.toUpperCase() + ' ' + mileage_amount
                .toFixed(2));
        }

        function milesupdateRowAmounts(row) {
            const miles_quantity = parseFloat(row.find('.form-control[name="miles_quantity[]"]').val()) || 0;
            const miles_rate = parseFloat(row.find('.form-control[name="miles_rate[]"]').val()) || 0;
            const miles_amount = miles_quantity * miles_rate;
            const currency = $('#currencySelect').val();
            row.find('.form-control[name="miles_amount[]"]').val(currency.toUpperCase() + ' ' + miles_amount
                .toFixed(2));
        }

        function expenceupdateRowAmounts(row) {

            const inputField = row.find('.form-control[name="expence_amount[]"]').val();
            const inputValue = inputField;

            const cleanedValue = (inputValue || '').replace(/[^0-9.]/g, '');
            const expence_amount = parseFloat(cleanedValue) || 0;
            const currency = $('#currencySelect').val();
            row.find('.form-control[name="expence_amount[]"]').val(currency.toUpperCase() + ' ' + expence_amount
                .toFixed(2));
        }




        $(document).on('input', '.form-control[name="item_quantity[]"], .form-control[name="item_rate[]"]',
            function() {
                const row = $(this).closest('.row');
                updateRowAmounts(row);
                updateGrandTotal();
            });

        $(document).on('input',
            '.form-control[name="mileage_quantity[]"], .form-control[name="mileage_rate[]"]',
            function() {
                const row = $(this).closest('.row');
                mileageupdateRowAmounts(row);
                updateGrandTotal();
            });
        $(document).ready(function() {
            $(document).on('input',
                '.form-control[name="miles_quantity[]"], .form-control[name="miles_rate[]"]',
                function() {
                    const row = $(this).closest('.row');
                    milesupdateRowAmounts(row);
                    updateGrandTotal();

                });
        });
        $(document).on('input', '.form-control[name="expence_amount[]"]', function() {
            const row = $(this).closest('.row');
            expenceupdateRowAmounts(row);
            updateGrandTotal();
        });



        $(document).on('click', '#deleteRow', function() {
            $(this).closest('.row').remove();
            updateGrandTotal();
        });

        // $('.dropdown-item[value="item"]').trigger('click');




        $(document).ready(function() {
            let counter = @json(count($Data['items']));
            let expence_counter = @json(count($Data['expenses']));
            let mileage_counter = @json(count($Data['mileages']));
            let time_counter = @json(count($Data['time']));
            $('.dropdown-item').on('click', function() {
                const selectedValue = $(this).attr('value');
                let formFields = '';

                if (selectedValue === 'item') {
                    formFields = `
           <!-- // NEW LINE -->
            <div class="container" id='appendItem_${counter}'>
    <div class="row" >
        <div class="col-lg-5">
            <div class="item_textarea_container">
            <textarea class="form-control" id="item_description" name="item_description[]" placeholder="Item Name & Description"></textarea>
            <div id="fileitem_${counter}">
                </div>
                <div id="dateitem_${counter}">
                </div>
            <div id="item_inside_${counter}">
            </div>
        </div>
            <div class="my-1-custom">
                  <span class="circle-option" id="itemFile_${counter}"><i class="fas fa-file"></i>
        <input type="file" name="item_file[]" id="itemfile_${counter}" multiple onchange="GetFileSizeNameAndType(${counter})" />
    </span>
                <span class="circle-option" id="insertDate_${counter}"><i class="far fa-calendar-alt"></i></span>
                    <div id="calendarContainer_${counter}" style="display: none;">
                    <div class="calendar-header">
                        <span class="calendar-prev" onclick="prevMonth(${counter})">&#8249;</span>
                        <span id="currentMonthYear_${counter}"></span>
                        <span class="calendar-next" onclick="nextMonth(${counter})">&#8250;</span>
                    </div>
                    <div class="calendar-days" id="calendarDays_${counter}"></div>
                </div>

                <span class="circle-option" id="itemLink_${counter}"><i class="fas fa-link"></i></span>
                <ul class="custom-dropdown-menu popover link" id="itemLinkMenu_${counter}" style="display: none; margin-top:30px;">
           <li class="gray border" style="width: 130px;">
            <section class="new_tag_link_form">
            <input type="text" class="new_link_input" name='item_link_name[]' placeholder="Link Name">
            <input type="text" class="new_link_url_input" name='item_link[]'  placeholder="URL">
            <div class="form_row" style="margin-top: 14px;">
                <label class="save_button ccfg_button_secondary" data-create-tag="itemLink" data-dropdown="submit">Add</label>
            </div>
        </section>
    </li>
</ul>

                <span class="circle-option" id="itemTag_${counter}"><i class="fas fa-tag"></i></span>
            <ul class="custom-dropdown-menu popover tag" id="itemTagMenu_${counter}" style="display: none;">
                <li class="gray border" style="width: 130px;">
                    <section class="new_tag_item_form">
                        <input type="text" class="new_item_tag" name="item_tag[]" placeholder="Name">
                        <div class="form_row">
                            <label class="save_tag_button ccfg_button_secondary" data-create-tag="itemTag" data-dropdown="submit">Add</label>
                        </div>
                    </section>
                </li>
            </ul>
            <span class="circle-option" id="insertDiscount_${counter}"><i class="fas fa-percent"></i></span>
<ul class="custom-dropdown-menu popover discount" id="discountMenu_${counter}" style="display: none;">
    <li class="gray border" style="width:130px;">
        <section class="new_tag_discount_form"> <!-- Corrected class name -->
            <input type="text" class="new_discount_item_input" name="item_discount_name[]" placeholder="Item Discount">
            <input type="text" class="new_discount_item_rate_input" name="discount_item_rate[]" placeholder="Rate">
            <div class="form_row" >
                <label class="discount_button ccfg_button_secondary" data-create-discount="discount" data-dropdown="submit">Add</label>
            </div>
        </section>
    </li>
</ul>

            </div>
        </div>
        <div class="col-lg-2">
            <input type="number" class="form-control" name="item_quantity[]" placeholder="Quantity" min="0">
        </div>
        <div class="col-lg-2">
            <input type="number" class="form-control" name="item_rate[]"  placeholder="Rate" min="0">
            <select class="form-control" name="rate_unit[]" style="margin-top:5px;">
                <option value="unit">unit</option>
                <option value="pc">pc</option>
                <option value="Ib">Ib</option>
                <option value="ft">ft</option>
                <option value="hrs">hrs</option>
                <option value="d">d</option>
                <option value="m">m</option>
                <option value="y">y</option>
            </select>
        </div>
        <div class="col-lg-2">
            <input type="text" class="form-control" name="item_amount[]" readonly>
        </div>
        <div class="col-lg-1">
            <div class="dropdown" ">
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-cog"></i>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item"  id="deleteRow">Delete</a>
                </div>
            </div>
        </div>
    <hr style="margin-top:2px;">
    </div>
</div>
            `;
                    counter++;

                } else if (selectedValue === 'expense') {
                    formFields = `
            <!-- New Expence -->
                <div class="container" id='appendexpence_${expence_counter}'>
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="item_textarea_container">
                            <textarea class="form-control" id="expense_description" name="expense_description[]" placeholder="Expense Name & Description"></textarea>
                            <div id="expencefile_${expence_counter}">
                            </div>
                            <div id="expencedate_${expence_counter}">
                            </div>
                            <div id="expence_inside_${expence_counter}">
                            </div>
                            </div>
                            <div class="my-1-custom">
                            <span class="circle-option" id="ExpenseFile_${expence_counter}"><i class="fas fa-file"></i>
                            <input type="file" name="expensefile[]" id="Expensefile_${expence_counter}" multiple onchange="getfileexpense(${expence_counter})" />
                            </span>    
                            <span class="circle-option" id="expensedate_${expence_counter}"><i class="far fa-calendar-alt"></i></span>
                            <div id="expensecalendarContainer_${expence_counter}" name='expense_date' style="display: none;">
                                <div class="expense-calendar-header">
                                    <span class="expense-calendar-prev" onclick="prevExpenseMonth(${expence_counter})">&#8249;</span>
                                    <span id="expenseCurrentMonthYear_${expence_counter}"></span>
                                    <span class="expense-calendar-next" onclick="nextExpenseMonth(${expence_counter})">&#8250;</span>
                                </div>
                                <div class="calendar-days" id="expenseCalendarDays_${expence_counter}"></div>
                            </div>

                            <span class="circle-option" id="expenseLink_${expence_counter}"><i class="fas fa-link"></i></span>
                             <ul class="custom-dropdown-menu popover link" id="expenseLinkMenu_${expence_counter}" style="display: none;">
                                  <li class="gray border" style="width: 130px;">
                                  <section class="new_tag_expense_form">
                                  <input type="text" class="new_tag_expense_input" name='expense_link_name[]' placeholder="Expense Link Name">
                                  <input type="text" class="new_tag_expense_url_input" name="expense_link[]" placeholder="https://">
                                  <div class="form_row" style="margin-top: 14px;">
                                  <label class="expensesave_button ccfg_button_secondary" data-create-tag="expenseLink" data-dropdown="submit">Add</label>
                             </div>
                        </section> 
                         </li> 
                            </ul>
                            <span class="circle-option" id="expenseTag_${expence_counter}"><i class="fas fa-tag"></i></span>
                            <ul class="custom-dropdown-menu popover tag" id="expenseTagMenu_${expence_counter}" style="display: none;">
                            <li class="gray border" style="width: 130px;">
                            <section class="new_tag_tag_form">
                            <input type="text" class="new_tag_tag_input" name="expense_tag[]" placeholder="Name">
                            <div class="form_row">
                            <label class="expensetagsave_button ccfg_button_secondary" data-create-tag="expenseTag" data-dropdown="submit">Add</label>
                            </div>
                            </section>
                            </li>
                            </ul>
                            <span class="circle-option" id="expenseDiscount_${expence_counter}"><i class="fas fa-percent"></i></span>
                            <ul class="custom-dropdown-menu popover discount" id="expenseDiscountMenu_${expence_counter}" style="display: none;">
                                <li class="gray border" style="width: 130px;">
                                    <section class="new_tag_discountexpence_form"> 
                                        <input type="text" class="new_discount_expence_input" name="expense_discount_name[]" placeholder="Expense Discount">
                                        <input type="text" class="new_discount_expence_rate_input" data-input-restriction="percentage" name="expense_discount_rate[]" placeholder="Rate"> 
                                        <div class="form_row">
                                            <label class="expencediscount_button ccfg_button_secondary" data-expense-counter="expenseDiscount" data-dropdown="submit">Add</label>
                                        </div>
                                    </section>
                                </li>
                            </ul>
                            </div>
                            </div>
                        <div class="col-lg-2"></div>
                        <div class="col-lg-2"></div>
                        <div class="col-lg-2">
                            <input type="text" class="form-control" name="expence_amount[]" placeholder="Amount">
                        </div>
                        <div class="col-lg-1">
                            <div class="dropdown" >
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-cog"></i>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" id="deleteRow">Delete</a>
                </div>
            </div>
                            </div>
    <hr style="margin-top:2px;">
                    </div>
                </div>
            `;
                    expence_counter++;
                } else if (selectedValue === 'mileage') {
                    formFields = `
            <div class="container" id="appendmileage_${mileage_counter}">
    <div class="row">
        <div class="col-lg-5">
            <div class="item_textarea_container">
                <textarea class="form-control" id="mileage_description" name="mileage_description[]" placeholder="Trip Name & Description"></textarea>
                <div id="mileage_file_${mileage_counter}">
                </div>
                <div id="mileage_date_${mileage_counter}">
                </div>
                <div id="mileage_inside_${mileage_counter}">
                </div>
            </div>
            <div class="my-1-custom">
                <span class="circle-option" id="mileageFile_${mileage_counter}"><i class="fas fa-file"></i>
            <input type="file" name="mileagefile[]" id="mileagefile_${mileage_counter}" multiple onchange="getfilemileage(${mileage_counter})" />
            </span>
                <span class="circle-option" id="mileagedate_${mileage_counter}"><i class="far fa-calendar-alt"></i></span>
                <div id="mileagecalendarContainer_${mileage_counter}" name='mileage_date' style="display: none;">
                    <div class="mileage-calendar-header">
                        <span class="mileage-calendar-prev" onclick="prevMileageMonth(${mileage_counter})">&#8249;</span>
                        <span id="mileagecurrentMonthYear_${mileage_counter}"></span>
                        <span class="mileage-calendar-next" onclick="nextMileageMonth(${mileage_counter})">&#8250;</span>
                    </div>
                    <div class="calendar-days" id="mileagecalendarDays_${mileage_counter}"></div>
                </div>
                <span class="circle-option" id="mileageLink_${mileage_counter}"><i class="fas fa-link"></i></span>
                <ul class="custom-dropdown-menu popover link" id="mileageLinkMenu_${mileage_counter}" style="display: none;">
                    <li class="gray border" style="width: 130px;">
                        <section class="new_tag_mileage_form">
                            <input type="text" class="new_link_mileage_input" name="mileage_url_name[]" placeholder="Mileage Link Name">
                            <input type="text" class="new_mileage_url_input" name="mileage_url_url[]" placeholder="https://">
                            <div class="form_row" style="margin-top: 14px;">
                                <label class="mileagesave_button ccfg_button_secondary" data-create-tag="mileageLink" data-dropdown="submit">Add</label>
                            </div>
                        </section>
                    </li>
                </ul>
                <span class="circle-option" id="mileageTag_${mileage_counter}">
                    <i class="fas fa-tag"></i>
                </span>
                <ul class="custom-dropdown-menu popover tag" id="mileageTagMenu_${mileage_counter}" style="display: none;">
                    <li class="gray border" style="width: 130px;">
                        <section class="new_tag_mileage_form">
                            <input type="text" class="new_mileage_tag" name="mileage_tag[]" placeholder="Name">
                            <div class="form_row">
                                <label class="mileage_tag_save_button ccfg_button_secondary" data-create-tag="mileageTag" data-dropdown="submit">Add</label>
                            </div>
                        </section>
                    </li>
                </ul>
                <span class="circle-option" id="mileageDiscount_${mileage_counter}">
                    <i class="fas fa-percent"></i>
                </span>
                <ul class="custom-dropdown-menu popover discount" id="mileageDiscountMenu_${mileage_counter}" style="display: none;">
                    <li class="gray border" style="width: 130px;">
                        <section class="new_tag_mileage_form">
                            <input type="text" class="new_tag_mileage_input" name="mileage_discount_name[]" placeholder="Mileage Discount">
                            <input type="text" class="new_tag_mileage_rate_input" name="mileage_discount_rate[]" data-input-restriction="percentage" placeholder="Rate">
                            <div class="form_row">
                                <label class="mileagediscount_button ccfg_button_secondary" data-create-tag="mileageDiscount" data-dropdown="submit">Add</label>
                            </div>
                        </section>
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-lg-2">
            <input type="number" class="form-control" name="mileage_quantity[]" placeholder="quantity" min="0">
        </div>
        <div class="col-lg-2">
            <input type="number" class="form-control" name="mileage_rate[]" placeholder="rate" min="0">
        </div>
        <div class="col-lg-2">
            <input type="text" class="form-control" name="mileage_amount[]" placeholder="Amount" readonly>
        </div>
        <div class="col-lg-1">
            <div class="dropdown" >
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-cog"></i>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="right: 0;">
                    <a class="dropdown-item" id="deleteRow">Delete</a>
                </div>
            </div>
        </div>
        <hr style="margin-top:2px;">

        </div>
</div>

            `;
                    mileage_counter++;
                } else if (selectedValue === 'time') {
                    formFields = `
            <div class="container" id="timeappend_${time_counter}">
    <div class="row">
        <div class="col-lg-5">
            <div class="item_textarea_container">
            <textarea class="form-control" id="time_description" name="miles_description[]" placeholder="Task Name & Description"></textarea>
            <div id="time_file_${time_counter}">
            </div>
            <div id="time_date_${time_counter}">
            </div>
            <div id="time_inside_${time_counter}">
            </div>
            </div>
            <div class="my-1-custom">
                <span class="circle-option" id="timeFile_${time_counter}"><i class="fas fa-file"></i>
                <input type="file" name="timefile[]" id="timefile_${time_counter}" multiple onchange="getfiletime(${time_counter})" /></span>
                <span class="circle-option" id="milesdate_${time_counter}"><i class="far fa-calendar-alt"></i></span>
                <div id="milescalendarContainer_${time_counter}" name='miles_date' style="display: none;">
                    <div class="miles-calendar-header">
                        <span class="miles-calendar-prev" onclick="prevMilesMonth(${time_counter})">&#8249;</span>
                        <span id="milescurrentMonthYear_${time_counter}"></span>
                        <span class="miles-calendar-next" onclick="nextMilesMonth(${time_counter})">&#8250;</span>
                    </div>
                    <div class="calendar-days" id="milescalendarDays_${time_counter}"></div>
                </div>
                <span class="circle-option" id="timeLink_${time_counter}"><i class="fas fa-link"></i></span>
                <ul class="custom-dropdown-menu popover link" id="timelinkMenu_${time_counter}" style="display: none;">
                    <li class="gray border" style="width:130px;">
                        <section class="new_tag_time_form">
                            <input type="text" class="new_tag_time_input" name="time_url_name[]" placeholder="Link Name">
                            <input type="text" class="new_tag_time_url_input"  name="time_url[]" placeholder="https://">
                            <div class="form_row" style="margin-top: 14px;">
                                <label class="timesave_button ccfg_button_secondary" data-create-tag="link" data-dropdown="submit">Add</label>

                            </div>
                        </section>
                    </li>
                </ul>
                <span class="circle-option" id="timeTag_${time_counter}"><i class="fas fa-tag"></i></span>
                <ul class="custom-dropdown-menu popover tag" id="timetagMenu_${time_counter}" style="display: none;">
                    <li class="gray border" style="width:130px;">
                        <section class="new_tag_time_form">
                            <input type="text" class="new_tag_time_input" name="time_tag[]" placeholder="Name">
                            <div class="form_row" style="margin-top: 14px;">
                                <label class="timetagsave_button ccfg_button_secondary" data-create-tag="tag" data-dropdown="submit">Add</label>
                            </div>
                        </section>
                    </li>
                </ul>
                <span class="circle-option" id="timeDiscount_${time_counter}"><i class="fas fa-percent"></i></span>
            <ul class="custom-dropdown-menu popover discount" id="timeDiscountMenu_${time_counter}" style="display: none;">
                <li class="gray border" style="width: 130px;">
                    <section class="new_tag_time_form">
                        <input type="text" class="new_tag_time_input" name="time_discount_name[]" placeholder="Time Discount">
                        <input type="text" class="new_tag_time_rate_input" data-input-restriction="percentage" name="time_discount_rate[]" placeholder="Rate">
                        <div class="form_row" style="margin-top: 14px;">
                            <label class="timediscount_button ccfg_button_secondary" data-create-tag="timeDiscount" data-dropdown="submit">Add</label>
                        </div>
                    </section>
                </li>
            </ul>
            </div>
        </div>
        <div class="col-lg-2">
            <input type="number" class="form-control" name="miles_quantity[]" placeholder="Miles" min="0">
        </div>
        <div class="col-lg-2">
            <input type="number" class="form-control" name="miles_rate[]" placeholder="Rate" min="0">
        </div>
        <div class="col-lg-2">
            <input type="text" class="form-control" name="miles_amount[]" placeholder="Amount" readonly>
        </div>
        <div class="col-lg-1">
            <div class="dropdown" >
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-cog"></i>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" id="deleteRow">Delete</a>
                </div>
            </div>
        </div>
        <hr style="margin-top:2px;">
    </div>
</div>

            `;
                    time_counter++;
                }
                $('#dynamicForm').append(formFields);
                updateRowAmounts($('#dynamicForm .row:last'));
                updateGrandTotal();

            });
            // $('.dropdown-item[value="item"]').trigger('click');

        });

    });


    //item file
    function GetFileSizeNameAndType(counter) {
        var fi = document.getElementById(`itemfile_${counter}`);
        console.log(fi, 'counter')

        if (!fi) {
            console.error(`File input element not found with id: itemfile_${counter}`);
            return;
        }

        var outputDivId = `fileitem_${counter}`;
        var outputDiv = document.getElementById(outputDivId);
        if (!outputDiv) {
            console.error(`Output div not found with id: ${outputDivId}`);
            return;
        }

        outputDiv.innerHTML = '';

        if (fi.files.length > 0) {
            for (var i = 0; i < fi.files.length; i++) {
                var fname = fi.files.item(i).name;
                var ftype = fi.files.item(i).type;
                var tagItem =
                    `<div class="tag_item_box" id="tag_item_${counter}_${i}">
                        <span class="tag_item">${fname}</span>
                        <span class="delete_file" data-counter="${counter}" data-index="${i}"><i class="fas fa-times"></i></span>
                     </div>`;
                outputDiv.innerHTML += tagItem;
            }
        }

        // Bind delete file handler
        $(`.delete_file`).off('click').on('click', function() {
            var counter = $(this).data('counter');
            var index = $(this).data('index');

            // Remove file from input
            var fileInput = $(`#itemfile_${counter}`);
            // fileInput.val(null);

            // Remove tag item from display
            $(`#tag_item_${counter}_${index}`).remove();
        });
    }
    // end item file
    // expense file
    function getfileexpense(expence_counter) {
        var fi = document.getElementById(`Expensefile_${expence_counter}`);

        if (!fi) {
            console.error(`File input element not found with id: Expensefile_${expence_counter}`);
            return;
        }

        var outputDivId = `expencefile_${expence_counter}`;
        var outputDiv = document.getElementById(outputDivId);
        if (!outputDiv) {
            console.error(`Output div not found with id: ${outputDivId}`);
            return;
        }

        outputDiv.innerHTML = '';

        if (fi.files.length > 0) {
            for (var i = 0; i < fi.files.length; i++) {
                var fname = fi.files.item(i).name;
                var ftype = fi.files.item(i).type;
                var expensefile =
                    `<div class="tag_item_box" id="expense_file_${expence_counter}">
                    <span class="expense_file">${fname}</span>
                    <span class="delete_tag" data-expence_counter="${expence_counter}" data-index="${expence_counter}"><i class="fas fa-times"></i></span>
                 </div>`;
                outputDiv.innerHTML += expensefile;
            }
        }

        // Bind delete expense handler
        $(`.delete_expense`).off('click').on('click', function() {
            var expence_counter = $(this).data('expence_counter');
            var index = $(this).data('index');

            // Remove file from input
            var fileInput = $(`#expensefile_${expence_counter}`);
            fileInput.val(null);

            // Remove expense file from display
            $(`#expense_file_${expence_counter}_${index}`).remove();
        });
    }

    // end expense file

    // mileage file
    function getfilemileage(mileage_counter) {
        var fi = document.getElementById(`mileagefile_${mileage_counter}`);

        if (!fi) {
            console.error(`File input element not found with id: mileagefile_${mileage_counter}`);
            return;
        }

        var outputDivId = `mileage_file_${mileage_counter}`;
        var outputDiv = document.getElementById(outputDivId);
        if (!outputDiv) {
            console.error(`Output div not found with id: ${outputDivId}`);
            return;
        }

        outputDiv.innerHTML = '';

        if (fi.files.length > 0) {
            for (var i = 0; i < fi.files.length; i++) {
                var fname = fi.files.item(i).name;
                var ftype = fi.files.item(i).type;
                var mileageTag =
                    `<div class="tag_item_box" id="mileage_file_${mileage_counter}" >
                        <span class="mileage_file">${fname}</span>
                        <span class="delete_tag" data-mileage_counter="${mileage_counter}" data-index="${mileage_counter}"><i class="fas fa-times"></i></span>
                     </div>`;
                outputDiv.innerHTML += mileageTag;
            }
        }

        // Bind delete mileage handler
        $(`.delete_mileage`).off('click').on('click', function() {
            var mileage_counter = $(this).data('mileage_counter');
            var index = $(this).data('index');

            // Remove file from input
            var fileInput = $(`#mileagefile_${mileage_counter}`);
            fileInput.val(null);

            // Remove mileage file from display
            $(`#mileage_file_${mileage_counter}_${index}`).remove();
        });
    }
    // time file 
    function getfiletime(time_counter) {
        var fi = document.getElementById(`timefile_${time_counter}`);

        if (!fi) {
            console.error(`File input element not found with id: timefile_${time_counter}`);
            return;
        }

        var outputDivId = `time_file_${time_counter}`;
        var outputDiv = document.getElementById(outputDivId);
        if (!outputDiv) {
            console.error(`Output div not found with id: ${outputDivId}`);
            return;
        }

        outputDiv.innerHTML = '';

        if (fi.files.length > 0) {
            for (var i = 0; i < fi.files.length; i++) {
                var fname = fi.files.item(i).name;
                var ftype = fi.files.item(i).type;
                var timeTag =
                    `<div class="tag_item_box" id="time_file_${time_counter}_${i}">
                        <span class="time_file">${fname}</span>
                        <span class="delete_tag" data-time_counter="${time_counter}" data-index="${i}"><i class="fas fa-times"></i></span>
                     </div>`;
                outputDiv.innerHTML += timeTag;
            }
        }

        // Bind delete time handler
        $(`.delete_time`).off('click').on('click', function() {
            var time_counter = $(this).data('time_counter');
            var index = $(this).data('index');

            // Remove file from input
            var fileInput = $(`#timefile_${time_counter}`);
            fileInput.val(null);

            // Remove time file from display
            $(`#time_file_${time_counter}_${index}`).remove();
        });
    }
    //end time file

    // item link
    $(document).ready(function() {


        $(document).on('click', '[id^="itemLink_"]', function() {
            const idParts = this.id.split('_');
            const counter = idParts[idParts.length - 1];
            $(`#itemLinkMenu_${counter}`).toggle();
        });

        $(document).on('click', '.save_button', function() {
            const idParts = $(this).closest('ul.custom-dropdown-menu').attr('id').split('_');
            const counter = idParts[idParts.length - 1];

            const linkNameInput = $(`#itemLinkMenu_${counter}`).find('.new_link_input');
            const linkURLInput = $(`#itemLinkMenu_${counter}`).find('.new_link_url_input');

            const linkName = linkNameInput.val().trim();
            const linkURL = linkURLInput.val().trim();

            if (linkName && linkURL) {
                const linkItem = `[${linkName}](${linkURL})`;
                const linkId = `link_${counter}`;
                const linkItemHtml =
                    `<div class="link_item" id="${linkId}" name='link_item'>${linkItem}<span class="delete_link"><i class="fas fa-times"></i></span></div>`;
                $(`#item_inside_${counter}`).append(linkItemHtml);
                $(`#itemLinkMenu_${counter}`).hide();
                // linkNameInput.val('');
                // linkURLInput.val('');
            }
        });


        $(document).on('click', '.delete_link', function() {
            $(this).closest('.link_item').remove();
        });
    });


    // Expense Link
    $(document).ready(function() {
        // Expense Link Functionality
        $(document).on('click', '[id^="expenseLink_"]', function() {
            const expence_counter = this.id.split('_')[1]; // Extract expence_counter value from ID
            $(`#expenseLinkMenu_${expence_counter}`).toggle();
        });

        $(document).on('click', '.expensesave_button', function() {
            const expence_counter = $(this).closest('ul.custom-dropdown-menu').attr('id').split('_')[1];
            const linkNameInput = $(`#expenseLinkMenu_${expence_counter}`).find(
                '.new_tag_expense_input');
            const linkURLInput = $(`#expenseLinkMenu_${expence_counter}`).find(
                '.new_tag_expense_url_input');

            const linkName = linkNameInput.val().trim();
            const linkURL = linkURLInput.val().trim();

            if (linkName && linkURL) {
                const linkExpense =
                    `<div class="expense_item" id="expense_${expence_counter}" name='expense_item'>[${linkName}](${linkURL})<span class="delete_expense"><i class="fas fa-times"></i></span></div>`;
                $(`#expence_inside_${expence_counter}`).append(linkExpense);
                $(`#expenseLinkMenu_${expence_counter}`).hide();
                // linkNameInput.val('');
                // linkURLInput.val('');
            }

        });
        // Delete Expense Functionality

        $(document).on('click', '.delete_expense', function() {
            $(this).closest('.expense_item').remove();
        });
    });


    // mileage link
    $(document).ready(function() {
        // Mileage Link Functionality
        $(document).on('click', '[id^="mileageLink_"]', function() {
            const mileage_counter = this.id.split('_')[1];
            $(`#mileageLinkMenu_${mileage_counter}`).toggle();
        });

        $(document).on('click', '.mileagesave_button', function() {
            const mileage_counter = $(this).closest('ul.custom-dropdown-menu').attr('id').split('_')[
                1]; // Extract mileage_counter value from parent ul ID
            const linkNameInput = $(`#mileageLinkMenu_${mileage_counter}`).find(
                '.new_link_mileage_input');
            const linkURLInput = $(`#mileageLinkMenu_${mileage_counter}`).find(
                '.new_mileage_url_input');

            const linkName = linkNameInput.val().trim();
            const linkURL = linkURLInput.val().trim();

            if (linkName && linkURL) {
                const linkMileage =
                    `<div class="mileage_item" id="mileage_${mileage_counter}" name='mileage_item'>[${linkName}](${linkURL})<span class="delete_mileage"><i class="fas fa-times"></i></span></div>`;
                $(`#mileage_inside_${mileage_counter}`).append(linkMileage);
                $(`#mileageLinkMenu_${mileage_counter}`).hide();
                // linkNameInput.val('');
                // linkURLInput.val('');
            }

        });

        // Delete Mileage Functionality
        $(document).on('click', '.delete_mileage', function() {
            $(this).closest('.mileage_item').remove();
        });
    });


    //time link
    $(document).ready(function() {
        // Time Link Functionality
        $(document).on('click', '[id^="timeLink_"]', function() {
            const time_counter = $(this).attr('id').split('_')[1]; // Extract time_counter value from ID
            $(`#timelinkMenu_${time_counter}`).toggle();
        });

        $(document).on('click', '.timesave_button', function() {
            const time_counter = $(this).closest('ul.custom-dropdown-menu.popover.link').attr('id')
                .split('_').pop();
            const linkNameInput = $(`#timelinkMenu_${time_counter}`).find('.new_tag_time_input');
            const linkURLInput = $(`#timelinkMenu_${time_counter}`).find('.new_tag_time_url_input');

            const linkName = linkNameInput.val().trim();
            const linkURL = linkURLInput.val().trim();
            if (linkName && linkURL) {
                const linkTime =
                    `<div class="time_item" id="time_${time_counter}" name='time_item'>[${linkName}](${linkURL})<span class="delete_time"><i class="fas fa-times"></i></span></div>`;
                $(`#time_inside_${time_counter}`).append(linkTime);
                $(`#timelinkMenu_${time_counter}`).hide();
                // linkNameInput.val('');
                // linkURLInput.val('');
            }

        });

        // Delete Time Functionality
        $(document).on('click', '.delete_time', function() {
            $(this).closest('.time_item').remove();
        });
    });



    // item tag
    $(document).ready(function() {

        $(document).on('click', '[id^= "itemTag_"]', function() {
            const idParts = this.id.split('_');
            const counter = idParts[idParts.length - 1];
            const itemTagMenu = $(`#itemTagMenu_${counter}`);
            if (itemTagMenu.css('display') === 'none') {
                itemTagMenu.css('display', 'block');
            } else {
                itemTagMenu.css('display', 'none');
            }
        });

        $(document).on('click', '.save_tag_button', function() {
            const idParts = $(this).closest('ul.custom-dropdown-menu').attr('id').split('_');
            const counter = idParts[idParts.length - 1];

            const tagName = $(`#itemTagMenu_${counter}`).find('.new_item_tag').val().trim();
            if (tagName !== '') {
                const tagItem =
                    `<div class="tag_item_box" id="tag_item_${counter}"><span class="tag_item" name='tag_name[]'>${tagName}</span><span class="delete_tag"><i class="fas fa-times"></i></span></div>`;
                $(`#item_inside_${counter}`).append(tagItem);
                $(`#itemTagMenu_${counter}`).css('display', 'none');
                // $(`#itemTagMenu_${counter}`).find('.new_tag_item_input').val('');
            }
        });


        $(document).on('click', '.delete_tag', function() {
            $(this).closest('.tag_item_box').remove();
        });
    });


    // expence tag
    $(document).ready(function() {
        $(document).on('click', '[id^="expenseTag_"]', function() {
            const idParts = this.id.split('_');
            const expence_counter = idParts[idParts.length -
                1]; // Extract expence_counter value from ID

            const expenseTagMenu = $(`#expenseTagMenu_${expence_counter}`);
            if (expenseTagMenu.css('display') === 'none') {
                expenseTagMenu.css('display', 'block');
            } else {
                expenseTagMenu.css('display', 'none');
            }
        });

        $(document).on('click', '.expensetagsave_button', function() {
            const expence_counter = $(this).closest('ul.custom-dropdown-menu').attr('id').split('_')
                .pop();
            const tagName = $(`#expenseTagMenu_${expence_counter}`).find('.new_tag_tag_input').val()
                .trim();
            if (tagName !== '') {
                const tagexpence =
                    `<div class="tag_item_box" id="exp_tag_item_${expence_counter}"><span class="tag_item">${tagName}</span><span class="delete_tag"><i class="fas fa-times"></i></span></div>`;
                $(`#expence_inside_${expence_counter}`).append(tagexpence);
                $(`#expenseTagMenu_${expence_counter}`).hide();
                // $(`#expenseTagMenu_${expence_counter}`).find('.new_tag_tag_input').val('');
            }
        });

        $(document).on('click', '.delete_tag', function() {
            $(this).closest('.tag_item_box').remove();
        });
    });

    // mileage tag
    $(document).ready(function() {
        $(document).on('click', '[id^="mileageTag_"]', function() {
            const idParts = this.id.split('_');
            const mileage_counter = idParts[idParts.length -
                1]; // Extract mileage_counter value from ID

            const mileageTagMenu = $(`#mileageTagMenu_${mileage_counter}`);
            if (mileageTagMenu.css('display') === 'none') {
                mileageTagMenu.css('display', 'block');
            } else {
                mileageTagMenu.css('display', 'none');
            }
        });

        $(document).on('click', '.mileage_tag_save_button', function() {
            const mileage_counter = $(this).closest('ul.custom-dropdown-menu').attr('id').split('_')
                .pop();
            const tagName = $(`#mileageTagMenu_${mileage_counter}`).find('.new_mileage_tag').val()
                .trim();
            if (tagName !== '') {
                const tagItem =
                    `<div class="tag_item_box" id="mileage_tag_item_${mileage_counter}"><span class="tag_item">${tagName}</span><span class="delete_tag"><i class="fas fa-times"></i></span></div>`;
                $(`#mileage_inside_${mileage_counter}`).append(tagItem);
                $(`#mileageTagMenu_${mileage_counter}`).hide();
                // $(`#mileageTagMenu_${mileage_counter}`).find('.new_tag_mileage_input').val('');
            }
        });

        $(document).on('click', '.delete_tag', function() {
            $(this).closest('.tag_item_box').remove();
        });
    });



    // time tag
    $(document).ready(function() {
        $(document).on('click', '[id^="timeTag_"]', function() {
            const idParts = this.id.split('_');
            const time_counter = idParts[idParts.length - 1]; // Extract time_counter value from ID

            const timetagMenu = $(`#timetagMenu_${time_counter}`);
            if (timetagMenu.css('display') === 'none') {
                timetagMenu.css('display', 'block');
            } else {
                timetagMenu.css('display', 'none');
            }
        });

        $(document).on('click', '.timetagsave_button', function() {
            const time_counter = $(this).closest('ul.custom-dropdown-menu').attr('id').split('_').pop();
            const tagName = $(`#timetagMenu_${time_counter}`).find('.new_tag_time_input').val().trim();
            if (tagName !== '') {
                const tagItem =
                    `<div class="tag_item_box" id="time_tag_item_${time_counter}"><span class="tag_item">${tagName}</span><span class="delete_tag"><i class="fas fa-times"></i></span></div>`;
                $(`#time_inside_${time_counter}`).append(tagItem);
                $(`#timetagMenu_${time_counter}`).hide();
                // $(`#timetagMenu_${time_counter}`).find('.new_tag_time_input').val('');
            }
        });

        $(document).on('click', '.delete_tag', function() {
            $(this).closest('.tag_item_box').remove();
        });
    });

    // //  // item date code 
    //  const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
    //         'October', 'November', 'December'
    //     ];
    //     const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    //     let currentMonth = new Date().getMonth();
    //     let currentYear = new Date().getFullYear();

    //     function generateCalendar(counter) {
    //         const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    //         const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
    //         const calendarDays = document.getElementById(`calendarDays_${counter}`);
    //         calendarDays.innerHTML = '';

    //         // Generate calendar header
    //         document.getElementById(`currentMonthYear_${counter}`).textContent = `${monthNames[currentMonth]} ${currentYear}`;

    //         // Generate calendar days
    //         for (let i = 0; i < weekdays.length; i++) {
    //             calendarDays.innerHTML += `<div class="calendar-day">${weekdays[i]}</div>`;
    //         }

    //         let dayCount = 1;
    //         for (let i = 0; i < firstDay; i++) {
    //             calendarDays.innerHTML += '<div class="calendar-day"></div>';
    //             dayCount++;
    //         }
    //         for (let i = 1; i <= daysInMonth; i++) {
    //             calendarDays.innerHTML += `<div class="calendar-day" onclick="selectDate(${i}, ${counter})">${i}</div>`;
    //             dayCount++;
    //         }
    //         while (dayCount <= 42) { // 6 rows * 7 days
    //             calendarDays.innerHTML += '<div class="calendar-day"></div>';
    //             dayCount++;
    //         }
    //     }

    //     function selectDate(day, counter) {
    //         const selectedDate = new Date(currentYear, currentMonth, day);
    //         const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    //         const month = months[selectedDate.getMonth()];
    //         const year = selectedDate.getFullYear();
    //         const formattedDate = `${month} ${day} ${year}`;
    //         document.getElementById(`dateitem_${counter}`).innerHTML = `
    //             <div class="formatted-date-container">
    //                 <input type="hidden" value="${formattedDate}" name="item_date[]" />
    //                 <span>${formattedDate}</span>
    //                 <i class="fas fa-times delete-icon" onclick="deleteDate(${counter})"></i>
    //             </div>`;
    //         document.getElementById(`calendarContainer_${counter}`).style.display = 'none';
    //         const selectedDay = document.querySelector(`#calendarDays_${counter} .calendar-day.calendar-selected`);
    //         if (selectedDay) {
    //             selectedDay.classList.remove('calendar-selected');
    //         }
    //         event.target.classList.add('calendar-selected');

    //     }
    //     function deleteDate(counter) {
    //         document.getElementById(`dateitem_${counter}`).innerHTML = '';
    //     }
    //     function prevMonth(counter) {
    //         if (currentMonth === 0) {
    //             currentMonth = 11;
    //             currentYear--;
    //         } else {
    //             currentMonth--;
    //         }
    //         generateCalendar(counter);
    //     }

    //     function nextMonth(counter) {
    //         if (currentMonth === 11) {
    //             currentMonth = 0;
    //             currentYear++;
    //         } else {
    //             currentMonth++;
    //         }
    //         generateCalendar(counter);
    //     }

    //     $(document).on('click', '[id^="insertDate_"]', function() {
    //     const idParts = this.id.split('_');
    //     const counter = idParts[idParts.length - 1];
    //     const calendarContainer = $(`#calendarContainer_${counter}`);
    //     if (calendarContainer.css('display') === 'none') {
    //         calendarContainer.show(); 
    //         generateCalendar(counter);
    //     } else {
    //         calendarContainer.hide(); 
    //     }
    // });
    // item date code 
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
        'October', 'November', 'December'
    ];
    const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    let currentMonth = new Date().getMonth();
    let currentYear = new Date().getFullYear();

    function generateCalendar(counter) {
        const firstDay = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        const calendarDays = document.getElementById(`calendarDays_${counter}`);
        calendarDays.innerHTML = '';

        // Generate calendar header
        document.getElementById(`currentMonthYear_${counter}`).textContent =
            `${monthNames[currentMonth]} ${currentYear}`;

        // Generate calendar days
        for (let i = 0; i < weekdays.length; i++) {
            calendarDays.innerHTML += `<div class="calendar-day">${weekdays[i]}</div>`;
        }

        let dayCount = 1;
        for (let i = 0; i < firstDay; i++) {
            calendarDays.innerHTML += '<div class="calendar-day"></div>';
            dayCount++;
        }
        for (let i = 1; i <= daysInMonth; i++) {
            calendarDays.innerHTML += `<div class="calendar-day" onclick="selectDate(${i}, ${counter})">${i}</div>`;
            dayCount++;
        }
        while (dayCount <= 42) { // 6 rows * 7 days
            calendarDays.innerHTML += '<div class="calendar-day"></div>';
            dayCount++;
        }
    }

    function selectDate(day, counter) {
        const selectedDate = new Date(currentYear, currentMonth, day);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const month = months[selectedDate.getMonth()];
        const year = selectedDate.getFullYear();
        const formattedDate = `${month} ${day} ${year}`;
        document.getElementById(`dateitem_${counter}`).innerHTML = `
            <div class="formatted-date-container">
                <input type="hidden" value="${formattedDate}" name="item_date[]" />
                <span>${formattedDate}</span>
                <i class="fas fa-times delete-icon" onclick="deleteDate(${counter})"></i>
            </div>`;
        document.getElementById(`calendarContainer_${counter}`).style.display = 'none';
        const selectedDay = document.querySelector(`#calendarDays_${counter} .calendar-day.calendar-selected`);
        if (selectedDay) {
            selectedDay.classList.remove('calendar-selected');
        }
        event.target.classList.add('calendar-selected');

    }

    function deleteDate(counter) {
        document.getElementById(`dateitem_${counter}`).innerHTML = '';
    }

    function prevMonth(counter) {
        if (currentMonth === 0) {
            currentMonth = 11;
            currentYear--;
        } else {
            currentMonth--;
        }
        generateCalendar(counter);
    }

    function nextMonth(counter) {
        if (currentMonth === 11) {
            currentMonth = 0;
            currentYear++;
        } else {
            currentMonth++;
        }
        generateCalendar(counter);
    }

    $(document).on('click', '[id^="insertDate_"]', function() {
        const idParts = this.id.split('_');
        const counter = idParts[idParts.length - 1];
        const calendarContainer = $(`#calendarContainer_${counter}`);
        if (calendarContainer.css('display') === 'none') {
            calendarContainer.show();
            generateCalendar(counter);
        } else {
            calendarContainer.hide();
        }
    });


    // mileage date start 
    const mileage_monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
        'October', 'November', 'December'
    ];
    const mileage_weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    let mileage_currentMonth = new Date().getMonth();
    let mileage_currentYear = new Date().getFullYear();

    function generateMileageCalendar(mileage_counter) {
        const mileage_firstDay = new Date(mileage_currentYear, mileage_currentMonth, 1).getDay();
        const mileage_daysInMonth = new Date(mileage_currentYear, mileage_currentMonth + 1, 0).getDate();
        const mileage_calendarDays = document.getElementById(`mileagecalendarDays_${mileage_counter}`);
        mileage_calendarDays.innerHTML = '';

        // Generate calendar header
        document.getElementById(`mileagecurrentMonthYear_${mileage_counter}`).textContent =
            `${mileage_monthNames[mileage_currentMonth]} ${mileage_currentYear}`;

        // Generate calendar days
        for (let i = 0; i < mileage_weekdays.length; i++) {
            mileage_calendarDays.innerHTML += `<div class="mileage-calendar-day">${mileage_weekdays[i]}</div>`;
        }

        let mileage_dayCount = 1;
        for (let i = 0; i < mileage_firstDay; i++) {
            mileage_calendarDays.innerHTML += '<div class="mileage-calendar-day"></div>';
            mileage_dayCount++;
        }
        for (let i = 1; i <= mileage_daysInMonth; i++) {
            mileage_calendarDays.innerHTML +=
                `<div class="mileage-calendar-day" onclick="selectMileageDate(event, ${i}, ${mileage_counter})">${i}</div>`;
            mileage_dayCount++;
        }
        while (mileage_dayCount <= 42) { // 6 rows * 7 days
            mileage_calendarDays.innerHTML += '<div class="mileage-calendar-day"></div>';
            mileage_dayCount++;
        }
    }

    function selectMileageDate(event, day, mileage_counter) {
        const selectedMileageDate = new Date(mileage_currentYear, mileage_currentMonth, day);
        const mileage_months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const mileage_month = mileage_months[selectedMileageDate.getMonth()];
        const mileage_year = selectedMileageDate.getFullYear();
        const formattedMileageDate = `${mileage_month} ${day} ${mileage_year}`;
        document.getElementById(`mileage_date_${mileage_counter}`).innerHTML = `
            <div class="formatted-mileage-date-container">
                <input type="hidden" value="${formattedMileageDate}" name="mileage_date[]" />
                <span>${formattedMileageDate}</span>
                <i class="fas fa-times delete-icon" onclick="deleteMileageDate(${mileage_counter})"></i>
            </div>`;
        document.getElementById(`mileagecalendarContainer_${mileage_counter}`).style.display = 'none';
        const selectedMileageDay = document.querySelector(
            `#mileagecalendarDays_${mileage_counter} .mileage-calendar-day.mileage-calendar-selected`);
        if (selectedMileageDay) {
            selectedMileageDay.classList.remove('mileage-calendar-selected');
        }
        event.target.classList.add('mileage-calendar-selected');
    }

    function deleteMileageDate(mileage_counter) {
        document.getElementById(`mileage_date_${mileage_counter}`).innerHTML = '';
    }

    function prevMileageMonth(mileage_counter) {
        if (mileage_currentMonth === 0) {
            mileage_currentMonth = 11;
            mileage_currentYear--;
        } else {
            mileage_currentMonth--;
        }
        generateMileageCalendar(mileage_counter);
    }

    function nextMileageMonth(mileage_counter) {
        if (mileage_currentMonth === 11) {
            mileage_currentMonth = 0;
            mileage_currentYear++;
        } else {
            mileage_currentMonth++;
        }
        generateMileageCalendar(mileage_counter);
    }

    $(document).on('click', '[id^="mileagedate_"]', function() {
        const idParts = this.id.split('_');
        const mileage_counter = idParts[idParts.length - 1];
        const mileage_calendarContainer = $(`#mileagecalendarContainer_${mileage_counter}`);
        if (mileage_calendarContainer.css('display') === 'none') {
            mileage_calendarContainer.show();
            generateMileageCalendar(mileage_counter);
        } else {
            mileage_calendarContainer.hide();
        }
    });
    // mileage date end
    // expence date start
    const expense_monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
        'October', 'November', 'December'
    ];
    const expense_weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    let expense_currentMonth = new Date().getMonth();
    let expense_currentYear = new Date().getFullYear();

    function generateExpenseCalendar(expence_counter) {
        const expense_firstDay = new Date(expense_currentYear, expense_currentMonth, 1).getDay();
        const expense_daysInMonth = new Date(expense_currentYear, expense_currentMonth + 1, 0).getDate();
        const expense_calendarDays = document.getElementById(`expenseCalendarDays_${expence_counter}`);
        expense_calendarDays.innerHTML = '';

        // Generate calendar header
        document.getElementById(`expenseCurrentMonthYear_${expence_counter}`).textContent =
            `${expense_monthNames[expense_currentMonth]} ${expense_currentYear}`;

        // Generate calendar days
        for (let i = 0; i < expense_weekdays.length; i++) {
            expense_calendarDays.innerHTML += `<div class="expense-calendar-day">${expense_weekdays[i]}</div>`;
        }

        let expense_dayCount = 1;
        for (let i = 0; i < expense_firstDay; i++) {
            expense_calendarDays.innerHTML += '<div class="expense-calendar-day"></div>';
            expense_dayCount++;
        }
        for (let i = 1; i <= expense_daysInMonth; i++) {
            expense_calendarDays.innerHTML +=
                `<div class="expense-calendar-day" onclick="selectExpenseDate(event, ${i}, ${expence_counter})">${i}</div>`;
            expense_dayCount++;
        }
        while (expense_dayCount <= 42) { // 6 rows * 7 days
            expense_calendarDays.innerHTML += '<div class="expense-calendar-day"></div>';
            expense_dayCount++;
        }
    }

    function selectExpenseDate(event, day, expence_counter) {
        const selectedExpenseDate = new Date(expense_currentYear, expense_currentMonth, day);
        const expense_months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const expense_month = expense_months[selectedExpenseDate.getMonth()];
        const expense_year = selectedExpenseDate.getFullYear();
        const formattedExpenseDate = `${expense_month} ${day} ${expense_year}`;
        document.getElementById(`expencedate_${expence_counter}`).innerHTML = `
            <div class="formatted-expense-date-container">
                <input type="hidden" value="${formattedExpenseDate}" name="expense_date[]" />
                <span>${formattedExpenseDate}</span>
                <i class="fas fa-times delete-icon" onclick="deleteExpenseDate(${expence_counter})"></i>
            </div>`;
        document.getElementById(`expensecalendarContainer_${expence_counter}`).style.display = 'none';
        const selectedExpenseDay = document.querySelector(
            `#expenseCalendarDays_${expence_counter} .expense-calendar-day.expense-calendar-selected`);
        if (selectedExpenseDay) {
            selectedExpenseDay.classList.remove('expense-calendar-selected');
        }
        event.target.classList.add('expense-calendar-selected');
    }

    function deleteExpenseDate(expence_counter) {
        document.getElementById(`expencedate_${expence_counter}`).innerHTML = '';
    }

    function prevExpenseMonth(expence_counter) {
        if (expense_currentMonth === 0) {
            expense_currentMonth = 11;
            expense_currentYear--;
        } else {
            expense_currentMonth--;
        }
        generateExpenseCalendar(expence_counter);
    }

    function nextExpenseMonth(expence_counter) {
        if (expense_currentMonth === 11) {
            expense_currentMonth = 0;
            expense_currentYear++;
        } else {
            expense_currentMonth++;
        }
        generateExpenseCalendar(expence_counter);
    }

    $(document).on('click', '[id^="expensedate_"]', function() {
        const idParts = this.id.split('_');
        const expence_counter = idParts[idParts.length - 1];
        const expense_calendarContainer = $(`#expensecalendarContainer_${expence_counter}`);
        if (expense_calendarContainer.css('display') === 'none') {
            expense_calendarContainer.show();
            generateExpenseCalendar(expence_counter);
        } else {
            expense_calendarContainer.hide();
        }
    });
    // expence date end
    //miles date start 
    const miles_monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
        'October', 'November', 'December'
    ];
    const miles_weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    let miles_currentMonth = new Date().getMonth();
    let miles_currentYear = new Date().getFullYear();

    function generateMilesCalendar(time_counter) {
        const miles_firstDay = new Date(miles_currentYear, miles_currentMonth, 1).getDay();
        const miles_daysInMonth = new Date(miles_currentYear, miles_currentMonth + 1, 0).getDate();
        const miles_calendarDays = document.getElementById(`milescalendarDays_${time_counter}`);
        miles_calendarDays.innerHTML = '';

        // Generate calendar header
        document.getElementById(`milescurrentMonthYear_${time_counter}`).textContent =
            `${miles_monthNames[miles_currentMonth]} ${miles_currentYear}`;

        // Generate calendar days
        for (let i = 0; i < miles_weekdays.length; i++) {
            miles_calendarDays.innerHTML += `<div class="miles-calendar-day">${miles_weekdays[i]}</div>`;
        }

        let miles_dayCount = 1;
        for (let i = 0; i < miles_firstDay; i++) {
            miles_calendarDays.innerHTML += '<div class="miles-calendar-day"></div>';
            miles_dayCount++;
        }
        for (let i = 1; i <= miles_daysInMonth; i++) {
            miles_calendarDays.innerHTML +=
                `<div class="miles-calendar-day" onclick="selectMilesDate(event, ${i}, ${time_counter})">${i}</div>`;
            miles_dayCount++;
        }
        while (miles_dayCount <= 42) { // 6 rows * 7 days
            miles_calendarDays.innerHTML += '<div class="miles-calendar-day"></div>';
            miles_dayCount++;
        }
    }

    function selectMilesDate(event, day, time_counter) {
        const selectedMilesDate = new Date(miles_currentYear, miles_currentMonth, day);
        const miles_months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const miles_month = miles_months[selectedMilesDate.getMonth()];
        const miles_year = selectedMilesDate.getFullYear();
        const formattedMilesDate = `${miles_month} ${day} ${miles_year}`;
        document.getElementById(`time_date_${time_counter}`).innerHTML = `
            <div class="formatted-miles-date-container">
                <input type="hidden" value="${formattedMilesDate}" name="miles_date[]" />
                <span>${formattedMilesDate}</span>
                <i class="fas fa-times delete-icon" onclick="deleteMilesDate(${time_counter})"></i>
            </div>`;
        document.getElementById(`milescalendarContainer_${time_counter}`).style.display = 'none';
        const selectedMilesDay = document.querySelector(
            `#milescalendarDays_${time_counter} .miles-calendar-day.miles-calendar-selected`);
        if (selectedMilesDay) {
            selectedMilesDay.classList.remove('miles-calendar-selected');
        }
        event.target.classList.add('miles-calendar-selected');
    }

    function deleteMilesDate(time_counter) {
        document.getElementById(`time_date_${time_counter}`).innerHTML = '';
    }

    function prevMilesMonth(time_counter) {
        if (miles_currentMonth === 0) {
            miles_currentMonth = 11;
            miles_currentYear--;
        } else {
            miles_currentMonth--;
        }
        generateMilesCalendar(time_counter);
    }

    function nextMilesMonth(time_counter) {
        if (miles_currentMonth === 11) {
            miles_currentMonth = 0;
            miles_currentYear++;
        } else {
            miles_currentMonth++;
        }
        generateMilesCalendar(time_counter);
    }

    $(document).on('click', '[id^="milesdate_"]', function() {
        const idParts = this.id.split('_');
        const time_counter = idParts[idParts.length - 1];
        const miles_calendarContainer = $(`#milescalendarContainer_${time_counter}`);
        if (miles_calendarContainer.css('display') === 'none') {
            miles_calendarContainer.show();
            generateMilesCalendar(time_counter);
        } else {
            miles_calendarContainer.hide();
        }
    });

    $(document).ready(function() {
        $(document).on('click', '#deleteRow', function() {
            $(this).closest('.row').remove();
        });
    });
</script>

<style>
    /* Common styles for client boxes */
    .client-box {
        background-color: #f0f0f0;
        border: 1px solid #ddd;
        padding: 5px;
        margin-bottom: 5px;
        position: relative;
        width: 100%;
        box-sizing: border-box;
        display: inline-block;
    }

    /* Common styles for client info */
    .client-info {
        margin-bottom: 10px;
    }

    /* Styles for edit and remove client buttons */
    .edit-client,
    .remove-client {
        position: absolute;
        top: 5px;
        cursor: pointer;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
    }

    .edit-client {
        right: 30px;
        color: black;
    }

    .remove-client {
        right: 5px;
        background-color: red;
    }

    .remove-client:hover {
        background-color: darkred;
    }

    /* Common styles for discount and tag containers */
    .discount_time,
    .discount_mileage,
    .discount_expense,
    .discount_item,
    .formatted-date-container,
    .formatted-mileage-date-container,
    .formatted-miles-date-container,
    .formatted-expense-date-container,
    .tag_item_box {
        display: inline-block;
        background-color: #6776f4;
        color: #fff;
        margin-left: 3px;
        padding: 0px 4px;
        border-radius: 1px;
        margin-bottom: 2px;
    }

    .item_file {
        display: inline-block;
        background-color: #00BFFF;
        color: #fff;
        margin-left: 3px;
        padding: 0px 4px;
        border-radius: 1px;
        margin-bottom: 2px;
    }

    .expence_file {
        display: inline-block;
        background-color: #00BFFF;
        color: #fff;
        margin-left: 3px;
        padding: 0px 4px;
        border-radius: 1px;
        margin-bottom: 2px;
    }

    .mileage_file {
        display: inline-block;
        background-color: #00BFFF;
        color: #fff;
        margin-left: 3px;
        padding: 0px 4px;
        border-radius: 1px;
        margin-bottom: 2px;
    }

    /* Common styles for delete icons */
    .delete_discount,
    .delete_file,
    .delete_tag {
        cursor: pointer;
        margin-left: 5px;
    }

    .delete_discount i,
    .delete_file i,
    .delete_tag i {
        color: #fff;
        font-size: 12px;
    }

    .delete_discount i:hover,
    .delete_file i:hover,
    .delete_tag i:hover {
        color: #f00;
    }

    /* Styles for circle option */
    .circle-option {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        background-color: #c5c5c5;
        color: #fff;
        cursor: pointer;
        /* margin-left: 1px; */
    }

    .circle-option i {
        font-size: 14px;
        line-height: 20px;
        color: #0f0f0f;
    }

    textarea.form-control {
        border: none;
    }

    .item_textarea_container {
        width: 100%;
        float: left;
        border-radius: 4px;
        border: 1px solid #d7d7d9;
        outline: none;
        position: relative;
        z-index: 9;
    }


    /* Hide the default file input */
    /* Target all file input elements with IDs starting with 'itemfile_' */
    [id^="itemfile_"],
    [id^="Expensefile_"],
    [id^="mileagefile_"],
    [id^="timefile_"] {
        position: absolute;
        width: 1%;
        height: 1%;
        opacity: 0;
        cursor: pointer;
    }


    /* Custom dropdown menu styles */
    .custom-dropdown-menu {
        position: absolute;
        z-index: 1000;
        background-color: #fff;
        border: 1px solid #ccc;
        box-shadow: 0px 0px 0px rgba(0, 0, 0, 0.1);
        padding: 10px;
        max-width: 100px;
        border-radius: 0px;
        margin-top: 30px;
    }

    .custom-dropdown-menu li {
        list-style-type: none;
        margin: 0;
        padding: 0;
    }

    .custom-dropdown-menu li.gray {
        background-color: #f5f5f5;
        padding: 5px;
        border-radius: 5px;
        margin-bottom: 5px;
    }

    /* Form styles */
    .new_tag_item_form {
        margin-bottom: 10px;
    }

    .new_tag_item_input,
    .new_tag_item_rate_input,
    textarea,
    input[type="text"],
    input[type="date"] {
        width: 100%;
        padding: 8px;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 3px;
        margin-bottom: 16px;
        resize: vertical;
        font-size: 12px;
    }
     .my-1-custom
    {
        margin-top: 0.25rem !important;
        margin-bottom: 0.25rem !important;
    }

    .form_row {
        margin-bottom: 10px;
    }

    /* Remember tag styles */
    .remember_tag {
        margin-right: 5px;
    }

    /* Save button styles */
    .save_tag_button,
    .mileage_tag_save_button,
    .discount_button,
    .mileagediscount_button,
    .expencediscount_button,
    .expensetagsave_button,
    .expensesave_button,
    .timediscount_button,
    .timetagsave_button,
    .timesave_button,
    .mileagesave_button,
    .save_button,
    .btn-primary {
        padding: 2px 10px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 3px;
        cursor: pointer;
    }

    .save_button:hover,
    .btn-primary:hover {
        background-color: #0056b3;
    }

    /* Existing tag item styles */
    .use_existing_tag_item {
        color: #007bff;
        cursor: pointer;
    }

    .use_existing_tag_item:hover {
        text-decoration: underline;
    }

    /* Main container styles */
    #main {
        margin: 20px;
    }

    /* Card styles */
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

    h5.card-title {
        text-align: center;
        color: #333;
    }

    /* Rate unit and currency styles */
    .rate-unit,
    .currency {
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
        /* margin-left: 16px; */
        color: #868484;
        background-color: #fff;
    }

    .rate-unit {
        margin-top: 5px;
    }

    .currency {
        margin-top: 15px;
        width: 100%;
        box-sizing: border-box;
    }

    /* Row and column styles */
    .row {
        display: flex;
        justify-content: space-between;
        /* margin-bottom: 16px; */
    }

    .col-lg-6 {
        width: 58%;
    }

    .text-end {
        text-align: right;
    }

    /* Item rows and columns styles */
    .item_rows {
        margin: 10px 0;
    }

    .one_item_line {
        border: 1px solid #ccc;
    }

    .item_row {
        display: flex;
        justify-content: space-between;
    }

    .item_column {
        flex: 1;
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

    /* Name and description styles */
    .name_description {
        flex: 6;
        text-align: start;
    }

    /* Quantity, unit, and amount styles */
    .quantity,
    .year .unit,
    .amount {
        flex: 2;
        text-align: start;
    }


    /* Common styles for all calendar containers */
    [id^="calendarContainer"],
    [id^="milescalendarContainer"],
    [id^="expensecalendarContainer"],
    [id^="mileagecalendarContainer"] {
        display: none;
        position: absolute;
        background-color: #fff;
        border: 1px solid #ccc;
        padding: 20px;
        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        font-family: Arial, sans-serif;
        font-size: 14px;
    }

    /* Common styles for calendar headers */
    .calendar-header,
    .expense-calendar-header,
    .mileage-calendar-header,
    .miles-calendar-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-weight: bold;
    }

    .calendar-header span,
    .expense-calendar-header span,
    .mileage-calendar-header span,
    .miles-calendar-header span {
        cursor: pointer;
    }

    /* Common styles for calendar days */
    [id^="calendarDays"],
    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 5px;
    }

    .calendar-day,
    .miles-calendar-day {
        /* padding: 5px; */
        text-align: center;
        border-radius: 5px;
    }

    .calendar-day:hover,
    .miles-calendar-day:hover {
        background-color: #f0f0f0;
    }

    .calendar-selected,
    .miles-calendar-selected {
        background-color: #007bff;
        color: #fff;
    }

    /* Common styles for formatted date containers */
    .formatted-date-container,
    .formatted-mileage-date-container,
    .formatted-miles-date-container,
    .formatted-expense-date-container {
        display: inline-block;
        background-color: #FF8000;
        color: #fff;
        margin-left: 3px;
        padding: 0px 4px;
        border-radius: 1px;
        margin-bottom: 2px;
    }

    .circle-option {
        cursor: pointer;
        margin-top: 4px;
    }

    .delete-icon {
        cursor: pointer;
        margin-left: 5px;
    }
</style>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
