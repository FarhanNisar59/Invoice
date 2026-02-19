<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\information;
use App\Models\invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function viewInvoice()
    {
        return view('admin.invoice');
    }


    public function invoice(Request $request)
    {

        $request->validate([
            'profile_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $information = Information::get();
        
        // dd($request->file());

        $invoices = new Invoice();
        $invoices->uid = Auth::id();
        $invoices->Description = $request->input('description');
        $invoices->C_name = $request->clientName;
        $invoices->date = $request->input('date');
        $invoices->no = $request->input('invoice');
        $invoices->purchase_order = $request->input('order_no');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $invoices->image = $imageName;
        }
        
        // Items
        $items = [];

        
        if ($request->has('item_description')) {
            foreach ($request->item_description as $key => $description) {
                // Reset per row to avoid carrying previous filename
                $fileName = '';
                if ($request->hasFile('item_file') && isset($request->file('item_file')[$key])) {
                    $itemFile = $request->file('item_file')[$key];
                    $fileName = $itemFile->getClientOriginalName();
                    $itemFile->move(public_path('fileUploads'), $fileName);
                }

                $items[] = [
                    'item_file' => $fileName ?? '',
                    'item_date' => $request->item_date[$key] ?? null,
                    'item_discount_name' => $request->item_discount_name[$key] ?? null,
                    'item_discount_rate' => $request->discount_item_rate[$key] ?? null,
                    'currency' => $request->currency ?? null,
                    'item_link_name' => $request->item_link_name[$key],
                    'item_link' => $request->item_link[$key],
                    'item_tag' => $request->item_tag[$key],
                    'item_description' => $description,
                    'item_quantity' => $request->item_quantity[$key] ?? null,
                    'item_rate' => $request->item_rate[$key] ?? null,
                    'rate_unit' => $request->rate_unit[$key] ?? null,
                    'item_amount' => $request->item_amount[$key] ?? null,
                ];
            }
        }

        // Expenses
        $expenses = [];
        if ($request->has('expense_description')) {
            foreach ($request->expense_description as $key => $description) {
                // Reset per row to avoid carrying previous filename
                $expensefileName = '';
                if ($request->hasFile('expensefile') && isset($request->file('expensefile')[$key])) {
                    $expenseFile = $request->file('expensefile')[$key];
                    $expensefileName = $expenseFile->getClientOriginalName();
                    $expenseFile->move(public_path('fileUploads'), $expensefileName);
                }
                $expenses[] = [
                    'expense_file' => $expensefileName ?? '',
                    'expense_date' => $request->expense_date[$key] ?? null, 
                    'expense_discount_name' => $request->expense_discount_name[$key] ?? null,
                    'expense_discount_rate' => $request->expense_discount_rate[$key] ?? null,
                    'currency' => $request->currency ?? null,
                    'expense_link_name' => $request->expense_link_name[$key] ?? null,
                    'expense_link' => $request->expense_link[$key] ?? null,
                    'expense_tag' => $request->expense_tag[$key] ?? null,
                    'expense_description' => $description,
                    'expense_quantity' => null,
                    'expense_rate' => null,
                    'expence_amount' => $request->expence_amount[$key] ?? null,
                ];
            }
        }


        // Mileages
        $mileages = [];
        if ($request->has('mileage_description')) {
            foreach ($request->mileage_description as $key => $description) {
                // Reset per row to avoid carrying previous filename
                $mileagefileName = '';
                if ($request->hasFile('mileagefile') && isset($request->file('mileagefile')[$key])) {
                    $mileageFile = $request->file('mileagefile')[$key];
                    $mileagefileName = $mileageFile->getClientOriginalName();
                    $mileageFile->move(public_path('fileUploads'), $mileagefileName);
                }
                $mileages[] = [
                    'mileage_file' => $mileagefileName ?? '',
                    'mileage_date' => $request->mileage_date[$key] ?? null,
                    'mileage_discount_name' => $request->mileage_discount_name[$key] ?? null,
                    'mileage_discount_rate' => $request->mileage_discount_rate[$key] ?? null,
                    'currency' => $request->currency ?? null,
                    'mileage_url_name' => $request->mileage_url_name[$key] ?? null,
                    'mileage_url' => $request->mileage_url_url[$key] ?? null,
                    'mileage_tag' => $request->mileage_tag[$key] ?? null,
                    'mileage_description' => $description,
                    'mileage_quantity' => $request->mileage_quantity[$key] ?? null,
                    'mileage_rate' => $request->mileage_rate[$key] ?? null,
                    'mileage_amount' => $request->mileage_amount[$key] ?? null,
                ];
            }
        }

        // Time
        $time = [];
        if ($request->has('miles_description')) {
            foreach ($request->miles_description as $key => $description) {
                // Reset per row to avoid carrying previous filename
                $milesfileName = '';
                if ($request->hasFile('timefile') && isset($request->file('timefile')[$key])) {
                    $milesFile = $request->file('timefile')[$key];
                    $milesfileName = $milesFile->getClientOriginalName();
                    $milesFile->move(public_path('fileUploads'), $milesfileName);
                }
                $time[] = [
                    'miles_file' => $milesfileName ?? '',
                    'miles_date' => $request->miles_date[$key] ?? null,
                    'time_discount_name' => $request->time_discount_name[$key] ?? null,
                    'time_discount_rate' => $request->time_discount_rate[$key] ?? null,
                    'currency' => $request->currency ?? null,
                    'time_url_name' => $request->time_url_name[$key] ?? null,
                    'time_url' => $request->time_url[$key] ?? null,
                    'time_tag' => $request->time_tag[$key] ?? null,
                    'miles_description' => $description,
                    'miles_quantity' => $request->miles_quantity[$key] ?? null,
                    'miles_rate' => $request->miles_rate[$key] ?? null,
                    'miles_amount' => $request->miles_amount[$key] ?? null,
                ];
            }
        }

        $jsonData = [
            'items' => $items,
            'expenses' => $expenses,
            'mileages' => $mileages,
            'time' => $time,
        ];

        $invoices->items = json_encode($jsonData);
        // dd($jsonData);
        $invoices->save();
        $client = new client();
        $client->u_id = Auth::id();
        $client->invoice_id = $invoices->id;
        $client->name = $request->clientName;
        $client->phone = $request->phone;
        $client->address = $request->address;
        $client->country = $request->country;
        $client->postal_code = $request->postalCode;
        $client->city = $request->city;
        $client->save();

        $items = json_decode($invoices->items, true);
        // dd($items);

        $msg = "Data inserted successfully.";
        return redirect('/showinvoice')->with('success', $msg)->with(compact('information', 'invoices', 'items'));
    }
    function showinvoice($id)
    {
        $information = Information::get();
        $uid = Auth::user()->id;

        $invoices = Invoice::where('id', $id)->get();
        $clientData = Client::where('invoice_id', $id)->first();
        // dd($clientData);
        $decodedData = invoice::get();
        $items = [];

        return view('admin.invoicetemplate', compact('information', 'invoices', 'items', 'clientData'));
    }

    public function displayinvoice()
    {
        $userRole = Auth::user()->Role;
        $uid = Auth::user()->id;

        if ($userRole == 1) {
            $invoices = Invoice::all();
            return view('admin.showinvoice', ['invoices' => $invoices]);
        } elseif ($userRole == 2) {
            $invoices = Invoice::where('uid', $uid)->get();
            // dd($invoices);
            return view('admin.showinvoice', ['invoices' => $invoices]);
        }
        return redirect()->back()->with('error', 'You do not have permission to view invoices.');
    }


    public function deleteinvoice($id)
    {
        $invoices = invoice::find($id);
        $invoices->delete();
        return redirect('/showinvoice')->with('error', 'Data deleted successfully.');
    }
    public function editinvoice($id)
    {

        $invoice = Invoice::findOrFail($id);
        $information = Information::get();
        $Data = json_decode($invoice->items, true);
        $clientData = Client::where('invoice_id', $id)->first();
        //    dd($Data['items']);/
        return view('admin.Editinvoice', compact('invoice', 'information', 'Data', 'clientData'));
    }

    public function updateInvoice(Request $request, $id)
    {
        $request->validate([
            'profile_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $invoice = Invoice::findOrFail($id);
        // dd($request->file());
        // echo"<pre>";
        // print_r($request->file());

        if (!$invoice) {
            return redirect('/showinvoice')->with('error', 'Invoice not found.');
        }

        $invoice->Description = $request->input('description');
        $invoice->date = $request->input('date');
        $invoice->C_name = $request->clientName;
        $invoice->no = $request->input('invoice');
        $invoice->purchase_order = $request->input('order_no');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $invoice->image = $imageName;
        }

        $existingData = json_decode($invoice->items, true) ?? ['items' => [], 'expenses' => [], 'mileages' => [], 'time' => []];

        // Items
        $items = [];
        if ($request->has('item_description')) {
            foreach ($request->item_description as $key => $description) {
                $fileName = $existingData['items'][$key]['item_file'] ?? '';
                if ($request->hasFile('item_file') && isset($request->file('item_file')[$key])) {
                    $itemFile = $request->file('item_file')[$key];
                    $fileName = $itemFile->getClientOriginalName();
                    $itemFile->move(public_path('fileUploads'), $fileName);
                }

                $items[] = [
                    'item_file' => $fileName,
                    'item_date' => $request->item_date[$key] ?? null,
                    'item_discount_name' => $request->item_discount_name[$key] ?? null,
                    'item_discount_rate' => $request->discount_item_rate[$key] ?? null,
                    'currency' => $request->currency ?? null,
                    'item_link_name' => $request->item_link_name[$key] ?? null,
                    'item_link' => $request->item_link[$key] ?? null,
                    'item_tag' => $request->item_tag[$key] ?? null,
                    'item_description' => $description,
                    'item_quantity' => $request->item_quantity[$key] ?? null,
                    'item_rate' => $request->item_rate[$key] ?? null,
                    'rate_unit' => $request->rate_unit[$key] ?? null,
                    'item_amount' => $request->item_amount[$key] ?? null,
                ];
            }
        }
        
        // Expenses
        $expenses = [];
        if ($request->has('expense_description')) {
            foreach ($request->expense_description as $key => $description) {
                // default to existing filename for this index
                $expensefileName = $existingData['expenses'][$key]['expense_file'] ?? '';
                if ($request->hasFile('expensefile') && isset($request->file('expensefile')[$key])) {
                    $expenseFile = $request->file('expensefile')[$key];
                    $expensefileName = $expenseFile->getClientOriginalName();
                    $expenseFile->move(public_path('fileUploads'), $expensefileName);
                }
                $expenses[] = [
                    'expense_file' => $expensefileName,
                    'expense_date' => $request->expense_date[$key] ?? null,
                    'expense_discount_name' => $request->expense_discount_name[$key] ?? null,
                    'expense_discount_rate' => $request->expense_discount_rate[$key] ?? null,
                    'currency' => $request->currency ?? null,
                    'expense_link_name' => $request->expense_link_name[$key] ?? null,
                    'expense_link' => $request->expense_link[$key] ?? null,
                    'expense_tag' => $request->expense_tag[$key] ?? null,
                    'expense_description' => $description,
                    'expense_quantity' => null,
                    'expense_rate' => null,
                    'expence_amount' => $request->expence_amount[$key] ?? null,
                ];
            }
        }

        // Mileages
        $mileages = [];
        if ($request->has('mileage_description')) {
            foreach ($request->mileage_description as $key => $description) {
                // default to existing filename for this index
                $mileagefileName = $existingData['mileages'][$key]['mileage_file'] ?? '';
                if ($request->hasFile('mileagefile') && isset($request->file('mileagefile')[$key])) {
                    $mileageFile = $request->file('mileagefile')[$key];
                    $mileagefileName = $mileageFile->getClientOriginalName();
                    $mileageFile->move(public_path('fileUploads'), $mileagefileName);
                }
                $mileages[] = [
                    'mileage_file' => $mileagefileName,
                    'mileage_date' => $request->mileage_date[$key] ?? null,
                    'mileage_discount_name' => $request->mileage_discount_name[$key] ?? null,
                    'mileage_discount_rate' => $request->mileage_discount_rate[$key] ?? null,
                    'currency' => $request->currency ?? null,
                    'mileage_url_name' => $request->mileage_url_name[$key] ?? null,
                    'mileage_url' => $request->mileage_url_url[$key] ?? null,
                    'mileage_tag' => $request->mileage_tag[$key] ?? null,
                    'mileage_description' => $description,
                    'mileage_quantity' => $request->mileage_quantity[$key] ?? null,
                    'mileage_rate' => $request->mileage_rate[$key] ?? null,
                    'mileage_amount' => $request->mileage_amount[$key] ?? null,
                ];
            }
        }

       // Time
       $time = [];
       if ($request->has('miles_description')) {
           foreach ($request->miles_description as $key => $description) {
               // default to existing filename for this index
               $milesfileName = $existingData['time'][$key]['miles_file'] ?? '';
               if ($request->hasFile('timefile') && isset($request->file('timefile')[$key])) {
                   $milesFile = $request->file('timefile')[$key];
                   $milesfileName = $milesFile->getClientOriginalName();
                   $milesFile->move(public_path('fileUploads'), $milesfileName);
               }
               $time[] = [
                   'miles_file' => $milesfileName,
                   'miles_date' => $request->miles_date[$key] ?? null,
                   'time_discount_name' => $request->time_discount_name[$key] ?? null,
                   'time_discount_rate' => $request->time_discount_rate[$key] ?? null,
                   'currency' => $request->currency ?? null,
                   'time_url_name' => $request->time_url_name[$key] ?? null,
                   'time_url' => $request->time_url[$key] ?? null,
                   'time_tag' => $request->time_tag[$key] ?? null,
                   'miles_description' => $description,
                   'miles_quantity' => $request->miles_quantity[$key] ?? null,
                   'miles_rate' => $request->miles_rate[$key] ?? null,
                   'miles_amount' => $request->miles_amount[$key] ?? null,
               ];
           }
       }

        $jsonData = [
            'items' => $items,
            'expenses' => $expenses,
            'mileages' => $mileages,
            'time' => $time,
        ];

        $invoice->items = json_encode($jsonData);
        // dd($invoice);
        $client = Client::where('invoice_id', $id)->first();
        $client->u_id = Auth::id();
        $client->invoice_id = $invoice->id;
        $client->name = $request->clientName;
        $client->phone = $request->phone;
        $client->address = $request->address;
        $client->country = $request->country;
        $client->postal_code = $request->postalCode;
        $client->city = $request->city;
        $client->save();
        $invoice->save();

        $items = json_decode($invoice->items, true);
        // dd($items);
        $msg = "Invoice updated successfully.";

        return redirect('/showinvoice')->with('success', $msg)->with(compact('invoice', 'items'));
    }


}
