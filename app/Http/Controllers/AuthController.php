<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
class AuthController extends Controller
{
    // صفحة تسجيل الدخول
    public function showLogin()
    {
        return view('auth.login');
    }

    // صفحة إنشاء الحساب
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showForgetPassword()
    {
        return view('auth.forget-password');
    }

    // ✅ تسجيل الدخول
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // توليد session جديدة لتجنب مشاكل العودة للصفحة القديمة
            $request->session()->regenerate();

            $user = Auth::user();
            $role = $user->getRoleNames()->first(); 


            return response()->json([
                'status' => true,
                'message' => 'تم تسجيل الدخول بنجاح 🎉',
                'role' => $role,
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة ⚠️',
        ]);
    }

    // ✅ إنشاء حساب جديد
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // 🔹 إعطاء صلاحية user افتراضياً
        $user->assignRole('user');

        // 🔹 تسجيل الدخول مباشرة بعد الإنشاء
        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'status' => true,
            'message' => 'تم إنشاء الحساب بنجاح 🎉',
            'redirect' => route('home'),
        ]);
    }

    // ✅ إرسال رابط إعادة تعيين كلمة المرور
    public function forgetPassword(Request $request)
    {
        // التحقق من صحة الإدخال
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.exists' => 'البريد الإلكتروني غير مسجل لدينا.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // محاولة إرسال رابط إعادة التعيين
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'status' => true,
                'message' => 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني ✅',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'حدث خطأ أثناء إرسال الرابط، حاول مرة أخرى لاحقاً.',
        ]);
    }
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'تم إعادة تعيين كلمة المرور بنجاح!');
        } else {
            return back()->withErrors(['email' => __($status)]);
        }
    }

    // public function logout(Request $request)
    // {
    //     $user = auth()->user(); // المستخدم الحالي
    //     auth()->logout(); // تسجيل الخروج
        
    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     // توجيه حسب الدور
    //     if ($user->hasRole('admin')) {
    //         return redirect()->route('login')->with('status', 'تم تسجيل خروج المشرف بنجاح.');
    //     } elseif ($user->hasRole('user')) {
    //         return redirect()->route('home')->with('status', 'تم تسجيل خروجك بنجاح.');
    //     } else {
    //         return redirect('/'); // في حال ملوش role محدد
    //     }
    // }

    // ✅ تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // التحويل للصفحة الرئيسية بعد تسجيل الخروج
        return redirect()->route('login');
    }
}
