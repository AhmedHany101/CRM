<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Roles;
use App\Models\Salary;

use App\Models\ErrorLog;
use App\Models\UserCode;
use App\Models\UserData;
use App\Models\UserFiles;
use Illuminate\Http\Request;
use App\Traits\LogActivityTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use App\Http\Requests\Accounts\Update;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Requests\Accounts\StoreAccount;
use App\Traits\UploadFileTrait; // Ensure this is correct

class AccountsCtrl extends Controller
{
    use UploadFileTrait , LogActivityTrait;

      //this method can only access by Hight Admin Account
      public function __construct()
      {
          // Ensure the user is authenticated and has the admin role
          $this->middleware(function ($request, $next) {
              if (Auth::check() && Auth::user()->type === env('ADMIN_USER')) {
                  return $next($request);
              }
              return redirect()->route('home')->with('error', 'الوصول غير المصرح به.');
          });
      }
    //accounts data
    public function accounts()
    {
        try {
            $currentUserId = Auth::id();
            $users = User::where('id', '!=', $currentUserId)->get();
            foreach ($users as $user) {
                $user->last_login = $user->loginHistory()->latest()->first();
            }
            return view('Accounts/accounts', compact('users'));
        } catch (\Exception $e) {
            ErrorLog::create([
                'message' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'حدثت مشكلة الرجاء المحاولة لاحقا !');
        }
    } 
    //add Users
    public function addUsers()
    {
        return view('Accounts/addUsers');
    }
    //save user account
    public function saveAccount(StoreAccount $request)
    {
        DB::beginTransaction(); // Start a transaction
        try {
            $validatedData = $request->validated();

            // Create new user
            $user = new User();
            $user->name = $validatedData['name'];
            $user->username = $validatedData['username'];
            $user->password = Hash::make($validatedData['password']);
            if ($validatedData['type'] == "manager") {
                $user->type = env('MANAGER_USER');
            } elseif ($validatedData['type'] == "support") {
                $user->type = env('SUPPORT_USER');
            } elseif ($validatedData['type'] == "admin") {
                $user->type = env('ADMIN_USER');
            }
            $user->save();
            $this->roles($user->id, $validatedData);
            if ($request->hasFile('files')) {

                $this->saveFiles($user->id, $validatedData);
            }
            $this->logActivity(
                'مستخدمين',
                $user->id,
                'اضافة',
                null,
                $validatedData,
                null
            );
            DB::commit();
            return redirect()->back()->with('success', 'تم حفظ البيانات بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            ErrorLog::create([
                'message' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'حدثت مشكلة الرجاء المحاولة لاحقا !');
        }
    }
    // Save additional user data
    private function userData($userId, $validatedData)
    {
        $userData = new UserData();
        $userData->user_id = $userId; // Corrected field
        $userData->address = $validatedData['address'] ?? null;
        $userData->phone1 = $validatedData['phone1'] ?? null;
        $userData->phone2 = $validatedData['phone2'] ?? null;
        $userData->national_id = $validatedData['national_id'] ?? null;
        $userData->date_of_work =$validatedData['date_of_work'] ?? null;
        $userData->save(); // Save to database
    }
    private function salary($userId, $validatedData)
    {
        $userSalary = new Salary();
        $userSalary->user_id = $userId; // Corrected field
        $userSalary->salary = $validatedData['salary'] ?? 0;
        $salaryPerDay=$validatedData['salary']/ 30;
        $userSalary->cost_per_day = $salaryPerDay ?? 0;
        $userSalary->save(); // Save to database
    }
    private function roles($userId, $validatedData)
    {
        $roles = new Roles();
        $roles->user_id = $userId;
        // Ensure default values are set if checkboxes are unchecked
        $roles->add = $validatedData['add'] ?? 0;
        $roles->edite = $validatedData['edite'] ?? 0;
        $roles->delete = $validatedData['delete'] ?? 0;
        $roles->save();
    }
    private function saveFiles($userId, $validatedData)
    {
        if (isset($validatedData['files']) && count($validatedData['files']) > 0) {
            foreach ($validatedData['files'] as $index => $file) {
                // Get the file name
                $filename = $validatedData['filename'][$index] ?? 'default_name_' . time();

                // Call the method to upload the file
                $folder = 'uploads/userFiles';
                $filePath = $this->uploadFile($file, $folder);

                // You can save the file information (e.g., name and path) into the database
                // For example:
                $userFile = new UserFiles(); // Assuming you have a UserFile model
                $userFile->user_id = $userId;
                $userFile->name = $filename;
                $userFile->file = $filePath;
                $userFile->save();
            }
        }
    }
    //user Info
    public function userInfo($encryptId)
    {
        $id=Crypt::decryptString($encryptId);
        $user=User::find($id);
        if(!$user)
        {
            return redirect()->back()->withErrors(['error' => 'البانات غير موجودة']);
        }
        return view('Accounts/userInfo',compact('user'));
    }
     //delete user 
     public function deleteUser($encryptId)
     {
         try {
             $id = Crypt::decryptString($encryptId);
             $user = User::find($id);
             if ($user) {
                 $user->delete();
                 return redirect()->back()->with('success', 'تم حذف الحساب بنجاح');
             } else {
                 return redirect()->back()->with('error', 'حدث خطأ');
             }
         } catch (\Exception $e) {
             // Log the error message and stack trace
            //  ErrorLog::create([
            //      'message' => $e->getMessage(),
            //      'stack_trace' => $e->getTraceAsString(),
            //  ]);
 
             return redirect()->back()->with('error', 'حدث خطأ');
         }
     }
     //user Trush
     public function userTrush()
     {
         $users = User::onlyTrashed()->get();
         return view('Accounts.trushedUsers', compact('users'));
     }
     //restore user 
     public function restoreUser($encryptId)
     {
         try {
             $id = Crypt::decryptString($encryptId);
             $user = User::onlyTrashed()->where('id', $id)->firstOrFail();
             if ($user) {
                 $user->restore();
                 return redirect()->back()->with('success', 'تم استرجاع المتخدم بنجاح');
             } else {
                 return redirect()->back()->with('error', 'هذا المتخدم غير موجود');
             }
         } catch (\Exception $e) {
            //  ErrorLog::create([
            //      'message' => $e->getMessage(),
            //      'stack_trace' => $e->getTraceAsString(),
            //  ]);
             return redirect()->back()->with('error', 'حدث خطأ');
         }
     }
     //edite user 
     public function editeUser($encryptId)
     {
         try {
             $id = Crypt::decryptString($encryptId); // Decrypt the ID
             $tragetUser = User::findOrFail($id); // Use findOrFail to retrieve the user by ID
             $roleAsAdmin = env('ADMIN');
             $roleAsUser = env('USER');
             return view('admin.UserInfo', compact('tragetUser', 'roleAsAdmin', 'roleAsUser'));
         } catch (\Exception $e) {
             // Log the error message and stack trace
            //  ErrorLog::create([
            //      'message' => $e->getMessage(),
            //      'stack_trace' => $e->getTraceAsString(),
            //  ]);
             return redirect()->back()->with('error', 'حدث خطأ');
         }
     }
      //destroy user
      public function destroyUser($encryptId)
      {
          try {
              $id = Crypt::decryptString($encryptId);
              $user = User::withTrashed()->findOrFail($id);
              $files=$user->files;
              if($user->count() > 0)
             {
                foreach($files as $file)
                {
                    if (file_exists(public_path($file->file))) {
                        unlink(public_path($file->file));
                    }
                    $file->delete();
                }
             }
              $user->forceDelete();
              return redirect()->back()->with('success', 'تم حذف المستخدم بنجاح');
          } catch (\Exception $e) {
              // Log the error message and stack trace
             //  ErrorLog::create([
             //      'message' => $e->getMessage(),
             //      'stack_trace' => $e->getTraceAsString(),
             //  ]);
              return redirect()->back()->with('error', 'حدث خطأ');
          }
      }
     //save Update 
 
     public function editeAccount(Update $request)
     {
        DB::beginTransaction();
        try {
            $validatedData = $request->validated();
                $user = User::find($validatedData['id']);
            if(!$user)
            {
                return redirect()->back()->with('error', 'المستخدم غير موجود');

            }
            $user->name = $validatedData['name'];
            $user->username = $validatedData['username'];
            if ($request->hasFile('password')) {
                
                $user->password = Hash::make($validatedData['password']);
            }
            if ($validatedData['type'] == "manager") {
                $user->type = env('MANAGER_USER');
            } elseif ($validatedData['type'] == "support") {
                $user->type = env('SUPPORT_USER');
            } elseif ($validatedData['type'] == "admin") {
                $user->type = env('ADMIN_USER');
            }
            $user->update();
                $this->updateUserData($user->id, $validatedData);
            $this->Updatasalary($user->id, $validatedData);
            $this->updateRoles($user->id, $validatedData);
            if ($request->hasFile('files')) {
                
                $this->saveFiles($user->id, $validatedData);
            }
            DB::commit();
            return redirect()->back()->with('success', 'تم حفظ البيانات بنجاح');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction on failure
             // Log the error message and stack trace
            //  ErrorLog::create([
            //      'message' => $e->getMessage(),
            //      'stack_trace' => $e->getTraceAsString(),
            //  ]);
             return redirect()->back()->with('error', 'حدث خطأ');
         }
     }
     private function UpdateuserData($userId, $validatedData)
    {
        $userData =  UserData::where('user_id',$userId)->first();
        if (!$userData) {
            throw new \Exception('بيانات المستخدم غير موجودة');
        }
        $userData->address = $validatedData['address'] ?? null;
        $userData->phone1 = $validatedData['phone1'] ?? null;
        $userData->phone2 = $validatedData['phone2'] ?? null;
        $userData->national_id = $validatedData['national_id'] ?? null;
        $userData->date_of_work =$validatedData['date_of_work'] ?? null;
        $userData->save();
         if (!$userData->save()) {
            throw new \Exception('فشل في تحديث بيانات المستخدم');
        }
    }
    private function Updatasalary($userId, $validatedData)
    {
        $userSalary = Salary::where('user_id',$userId)->first();
        if (!$userSalary) {
            throw new \Exception('بيانات المستخدم غير موجودة');
        }
        $userSalary->user_id = $userId; 
        $userSalary->salary = $validatedData['salary'] ?? 0;
        $salaryPerDay=$validatedData['salary']/ 30;
        $userSalary->cost_per_day = $salaryPerDay ?? 0;
        $userSalary->save(); 
        if (!$userSalary->save()) {
            throw new \Exception('فشل في تحديث بيانات المستخدم');
        }
    }
    private function updateRoles($userId, $validatedData)
    {
        $roles = Roles::where('user_id',$userId)->first();
        if (!$roles) {
            throw new \Exception('بيانات المستخدم غير موجودة');
        }
        $roles->add = $validatedData['add'] ?? 0;
        $roles->edite = $validatedData['edite'] ?? 0;
        $roles->delete = $validatedData['delete'] ?? 0;
        $roles->save();
        if (!$roles->save()) {
            throw new \Exception('فشل في تحديث بيانات المستخدم');
        }
    }
    public function deleteFile($fileId)
    {
        $file = UserFiles::findOrFail($fileId);
        if (file_exists(public_path($file->file))) {
            unlink(public_path($file->file));
        }

        $file->delete();

        return redirect()->back()->with('success', 'تم حذف الملف بنجاح');
    }

}
