<?php

namespace App\Http\Controllers\Admin;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Client\Store;

use App\Http\Requests\Client\Update;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\ProblemStatus;
use Illuminate\Support\Facades\Crypt;

class ClientsCtrl extends Controller
{
    //clients list
    public function clients()
    {
        $clients=Client::where('status',0)->get();
        return view('Clients/clients',compact('clients'));
    }
    //add clients
    public function addClients()
    {
        $classification1 = array_map('trim', array_values(Client::select('classification1')->distinct()->pluck('classification1')->filter()->toArray()));
        $secondClass = array_map('trim', array_values(Client::select('classification2')->distinct()->pluck('classification2')->filter()->toArray()));
        $classification3 = array_map('trim', array_values(Client::select('classification3')->distinct()->pluck('classification3')->filter()->toArray()));

        return view('Clients.addClients', compact('classification1', 'secondClass', 'classification3'));
    }

    //save client information
    public function saveClient(Store $request)
    {
        DB::beginTransaction(); // Start a transaction
        $validatedData = $request->validated();
        try {

            $code = str_pad(mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT);
            $client = Client::create([
                'name' => $validatedData['name'],
                'phone' => $validatedData['phone'],
                'country' => $validatedData['country'],
                'city' => $validatedData['city'],
                'subscription_type' => $validatedData['subscription_type'],
                'address' => $validatedData['address'],
                'governorate' => $validatedData['governorate'],
                'phone2' => $validatedData['phone2'],
                'landline_number' => $validatedData['landline_number'],
                'email' => $validatedData['email'],
                'book_number' => $validatedData['book_number'],
                'delegate' => $validatedData['delegate'],
                'classification1' => $validatedData['classification1'],
                'classification2' => $validatedData['classification2'],
                'classification3' => $validatedData['classification3'],
                'status' => 0,
                'client_color' => $validatedData['report_color'],
                'report_color' => $validatedData['report_color'],
                'fingerprint' => $validatedData['fingerprint'],
                'code' => $code,
            ]);
            DB::commit();
            return redirect()->back()->with('success', 'تم حفظ البيانات بنجاح');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction on failure

            // Log the error details
            Log::error('Error saving project:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->withErrors(['error' => 'فشل في حفظ البيانات']);
        }
    }
    //delete Client
    public function deleteClient($encryptId)
    {
        try {
            $id = Crypt::decryptString($encryptId);
            $user = Client::find($id);
            if ($user) {
                $user->delete();
                return redirect()->back()->with('success', 'تم حذف العميل بنجاح');
            } else {
                return redirect()->back()->with('error', 'حدث خطأ');
            }
        } catch (\Exception $e) {
            // Log the error message and stack trace
            // ErrorLog::create([
            //     'message' => $e->getMessage(),
            //     'stack_trace' => $e->getTraceAsString(),
            // ]);

            return redirect()->back()->with('error', 'حدث خطأ');
        }
    }
    //mulity delete 
    public function deleteSelectedUsers(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'users' => 'required|array',
                'users.*' => 'numeric|exists:clients,id'
            ]);

            // Delete selected users
            Client::whereIn('id', $request->users)->delete();

            return response()->json(['success' => true, 'message' => 'Users deleted successfully!']);
        } catch (\Exception $exception) {
            return response()->json([
                'success' => false,
                'error' => $exception->getMessage(),
            ], 400);
        }
    }

   
    //user Client
    public function trushedClient()
    {
        $clients = Client::onlyTrashed()->get();
    
        return view('Clients.trushedClients', compact('clients'));

    }
    //restore client 
    public function restoreClient($encryptId)
    {
        try {
            $id = Crypt::decryptString($encryptId);
            $user = Client::onlyTrashed()->where('id', $id)->firstOrFail();
            if ($user) {
                $user->restore();
                return redirect()->back()->with('success', 'تم استرجاع العميل بنجاح');
            } else {
                return redirect()->back()->with('error', 'هذا العميل غير موجود');
            }
        } catch (\Exception $e) {
            // Log the error message and stack trace
            // ErrorLog::create([
            //     'message' => $e->getMessage(),
            //     'stack_trace' => $e->getTraceAsString(),
            // ]);
            return redirect()->back()->with('error', 'حدث خطأ');
        }
    }
     //destroy user
     public function destroyClient($encryptId)
     {
         try {
             $id = Crypt::decryptString($encryptId); // Decrypt the ID
             $user = Client::withTrashed()->findOrFail($id); // Get the user, including soft-deleted ones
             
             $user->forceDelete(); // Permanently delete the user
             return redirect()->back()->with('success', 'تم حذف العميل بنجاح');
         } catch (\Exception $e) {
             // Log the error message and stack trace
            //  ErrorLog::create([
            //      'message' => $e->getMessage(),
            //      'stack_trace' => $e->getTraceAsString(),
            //  ]);
             return redirect()->back()->with('error', 'حدث خطأ');
         }
     }
    //client info 
    public function clientInfo($encryptId)
    {
        try {
            $id=Crypt::decryptString($encryptId);
            $client=Client::find($id);
            if(!$client)
            {
                return redirect()->back()->withErrors(['error' => 'البيانات غير متوفرة']);
            }
            $classification1 = array_map('trim', array_values(Client::select('classification1')->distinct()->pluck('classification1')->filter()->toArray()));
            $secondClass = array_map('trim', array_values(Client::select('classification2')->distinct()->pluck('classification2')->filter()->toArray()));
            $classification3 = array_map('trim', array_values(Client::select('classification3')->distinct()->pluck('classification3')->filter()->toArray()));
            return view('Clients/clientInfo',compact('client','classification1','secondClass','classification3'));
        } catch (\Exception $e) {

            // Log the error details
            Log::error('Error saving project:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->withErrors(['error' => 'فشل في حفظ البانات']);
        }
    }
    //edite Client
    public function editeClient(Update $request)
    {

        DB::beginTransaction(); // Start a transaction
        $validatedData = $request->validated();
        try {

            $client=Client::find($validatedData['id']);
            if(!$client)
            {
                return redirect()->back()->withErrors(['error' => 'البيانات غير متوفرة']);

            }
            $client->Update([
                'name' => $validatedData['name'],
                'phone' => $validatedData['phone'],
                'country' => $validatedData['country'],
                'city' => $validatedData['city'],
                'subscription_type' => $validatedData['subscription_type'],
                'address' => $validatedData['address'],
                'governorate' => $validatedData['governorate'],
                'phone2' => $validatedData['phone2'],
                'landline_number' => $validatedData['landline_number'],
                'email' => $validatedData['email'],
                'book_number' => $validatedData['book_number'],
                'delegate' => $validatedData['delegate'],
                'classification1' => $validatedData['classification1'],
                'classification2' => $validatedData['classification2'],
                'classification3' => $validatedData['classification3'],
                'status' => 0,
                'client_color' => $validatedData['client_color'],
                'report_color' => $validatedData['report_color'],
                'fingerprint' => $validatedData['fingerprint'],
            ]);
            DB::commit();
            return redirect()->back()->with('success', 'تم تعديل البيانات بنجاح');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction on failure

            // Log the error details
            Log::error('Error saving project:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->withErrors(['error' => 'فشل في حفظ البيانات']);
        }
    }
    public function store(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string|max:255',
        ]);
    
        // Save or process barcode (if needed)
        // Example: BarcodeData::create(['barcode' => $request->barcode]);
    
        return response()->json(['message' => 'Barcode saved successfully!', 'barcode' => $request->barcode]);
    }
    //client Report
    // public function clientReport($encryptId)
    // {
    //     $id = Crypt::decryptString($encryptId); // Decrypt the client ID
    //     $client = Client::find($id);

    //     if (!$client) {
    //         return redirect()->back()->with('error', 'البيانات غير متوفرة');
    //     }

    //     // Get all problems related to the client
    //     $problems = $client->problem; // Ensure this is the correct relation name

    //     // Get all status records for the client's problems
    //     $statuses = ProblemStatus::whereIn('problem_id', $problems->pluck('id'))->get();

    //     // Pass the client and statuses to the view
    //     return view('Clients.clientsReportes', compact('client', 'statuses'));
    // }
    public function clientReport($encryptId)
    {
        $id = Crypt::decryptString($encryptId); // Decrypt the client ID
        $client = Client::find($id);

        if (!$client) {
            return redirect()->back()->with('error', 'البيانات غير متوفرة');
        }

        // Fetch problems along with related statuses and users
        $problems = $client->problem()->with(['statues.user', 'user', 'statement'])->get();

        // Pass the client and problems to the view
        return view('Clients.clientsReportes', compact('client', 'problems'));
    }

    public function filterClients(Request $request)
    {
        $clients = Client::query();


        if ($request->classification1) {
            $clients->where('classification1', $request->classification1);
        }
        if ($request->classification2) {
            $clients->where('classification2', $request->classification2);
        }
        if ($request->classification3) {
            $clients->where('classification3', $request->classification3);
        }
        return response()->json($clients->get());
    }

 

}