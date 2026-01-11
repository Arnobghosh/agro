<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;

class FrontendController extends Controller
{
    public function login()
    {
        if (Auth::user()) {
            return redirect()->intended('/shop');
        }
        return view('frontend.login');
    }

    public function userlogin(Request $request)
    {
        $this->validate($request, [
            'mobile'    => 'required|size:11',
            'password'  => 'required',
        ]);

        $credentials = $request->only('mobile', 'password');
        // dd($credentials);

        if (Auth::guard('web_customer')->attempt($credentials)) {
            // Authentication passed...
            $user = Customer::where('mobile', $request->mobile)->first();

            return redirect()->intended(RouteServiceProvider::WEB);
        }

        // return redirect()->back()->withErrors(['mobile' => 'Invalid credentials']);

    }
}
