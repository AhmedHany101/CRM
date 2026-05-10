<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthCtrl extends Controller
{
    //sigin page 
    public function loginPage(Request $request)
    {
        if (auth()->check()) {
            $user = auth()->user();
                switch ($user->type) {
                case env('ADMIN_USER'):
                    return redirect('/admin/dashboard');
                case env('SUPPORT_USER'):
                    return redirect('/support/dashboard');
                case env('ATTENDANCE_RECORDER_USER'):
                    return redirect('/recorder/attendance');
                default:
                    return redirect('/');
            }
        }
            return view('Auth/login');
    }

    //login
    public function login(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'username' => 'required',
                'password' => 'required',
            ]);


            if (Auth::attempt(['username' => $validatedData['username'], 'password' => $validatedData['password']])) {
            
                if (Auth::user()->type == env('ADMIN_USER')) {
        
                    // Create login history entry
               
                    // Regenerate the session to avoid session fixation
                    $request->session()->regenerate();
                
                    $login_history = new LoginHistory();

                    $login_history->user_id = auth()->user()->id;
                    $login_history->login_time = now();
                    $login_history->login_ip = $request->ip();
                    
                    // Get the browser name from the user-agent
                    $userAgent = $request->header('User-Agent');
                    $browserName = $this->getBrowserName($userAgent); // Ensure this function is defined
                    $login_history->login_agent = $browserName;
                    
                    // Save login history
                    $login_history->save();
                    // Redirect to the admin dashboard
                    return redirect('/admin/dashboard');
                }
               
            }

            return redirect()->back()->with('error', 'Incorrect email or password');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'An error occurred. Please try again.');
        }
    }
    //login hisory
    public function getBrowserName($userAgent)
    {
        if (strpos($userAgent, 'Firefox') !== false) {
            return 'Firefox';
        } elseif (strpos($userAgent, 'Chrome') !== false) {
            return 'Chrome';
        } elseif (strpos($userAgent, 'Safari') !== false) {
            return 'Safari';
        }
        return 'Unknown';
    }

    //logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    //sign up
    public function register(Request $request)
    {
        DB::beginTransaction();
        try {
            // Validate the request inputs
            $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users',
                'password' => 'required|string|min:6',
            ], [
                'name.required' => 'حقل الاسم مطلوب.',
                'name.string' => 'يجب أن يكون الاسم نصاً.',
                'name.max' => 'يجب ألا يتجاوز الاسم 255 حرفاً.',
    
                'username.required' => 'اسم المستخدم مطلوب.',
                'username.string' => 'يجب أن يكون اسم المستخدم نصاً.',
                'username.max' => 'يجب ألا يتجاوز اسم المستخدم 255 حرفاً.',
                'username.unique' => 'اسم المستخدم مسجل مسبقاً.',
    
                'password.required' => 'حقل كلمة المرور مطلوب.',
                'password.string' => 'يجب أن تكون كلمة المرور نصاً.',
                'password.min' => 'يجب أن تكون كلمة المرور على الأقل 6 أحرف.',
            ]);
    
            // Create and save the user
            $user = new User();
            $user->name = $request->name;
            $user->username = $request->username;
            $user->password = Hash::make($request->password);
            $user->save();
    
            DB::commit();
    
            // Return success response
            return response()->json([
                'message' => 'Registration success',
            ], 200);
        } catch (\Exception $exception) {
            // Roll back the transaction on any error
            DB::rollBack();
    
            // Return the error to the user
            return response()->json([
                'message' => 'Registration failed',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //user Profile
    public function userProfile()
    {
        return view('Auth/userProfile');

    }
    //update Profile
    public function updateProfile(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $request->id,
            'password' => 'required|string|min:6',
        ], [
            'username.required' => 'اسم المستخدم مطلوب.',
            'username.string' => 'يجب أن يكون اسم المستخدم نصاً.',
            'username.max' => 'يجب ألا يتجاوز اسم المستخدم 255 حرفاً.',
            'username.unique' => 'اسم المستخدم مسجل مسبقاً.',

            'password.required' => 'حقل كلمة المرور مطلوب.',
            'password.string' => 'يجب أن تكون كلمة المرور نصاً.',
            'password.min' => 'يجب أن تكون كلمة المرور على الأقل 6 أحرف.',
        ]);
        $user = User::find($request->id);
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->update();
        return redirect()->back()->with('success', 'تم تعديل البيانات بنجاح');

    }
}