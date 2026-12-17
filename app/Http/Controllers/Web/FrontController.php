<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Card;
use Auth;

class FrontController extends Controller
{
    public function login(Request $request){
        try{
            if($request->isMethod('post')){
                $rule = [
                    'email'=>'required|email',
                    'password'=>'required|min:8|max:16',
                ];
                if($validate = validateRequest($request, $rule)){
                    return returnWithError($validate);
                }else{
                    $data = User::where('email', $request->email)->first();
                    if(empty($data)){
                        return returndanger('Your email or password is incorrect.');
                    }else{
                        if(!Hash::check($request->password, $data->password)){
                            return returndanger('Your email or password is incorrect.');
                        }else{
                            Auth::login($data);
                            if($data->roles == 'admin')
                                return returnSuccess('', '/admin');
                            else
                                return returnSuccess('', '/user/dashboard');
                        }
                    }               
                }
            }else{
                if(Auth::user()){
                    if (Auth::user()->roles == 'admin')
                        return returnSuccess('', '/admin');
                    else
                        return returnSuccess('', '/user/dashboard');
                }
                return view('frontend.login');
            }
        }catch(\Exception $e){
            return $e;
        }
    }
    public function signup(Request $request){
        try{
            if($request->isMethod('post')){
                $rule = [
                    'name'=>'required|min:3|max:25',
                    'email'=>'required|email|unique:users',
                    'phone'=>'required',
                    'password'=>'required|min:8|max:16',
                    'confirm_password'=>'required|min:8|max:16|same:password',
                ];
                if($validate = validateRequest($request, $rule)){
                    return returnWithError($validate);
                }else{
                    $user = new User;
                    $user->name = $request->name;
                    $user->email = $request->email;
                    $user->phone = $request->phone;
                    $user->password = Hash::make($request->password);
                    $user->save();
                    return returnSuccess('Your signin successfully.Please login to your email and password');
                }
            }else{
                return view('frontend.signup');
            }
        }catch(\Exception $e){
            return $e;
        }
    }
    public function logout(Request $request) {
        try{
            Auth::logout();
            return redirect('/');
        }catch(\Exception $e){
            return $e;
        }
    }

    public function userDashboard(){
        try{
            return view('user.dashboard');
        }catch(\Exception $e){
            return view('status');
        }
    }

    public function userView(){
        try{
            $data = Card::where('userid',Auth::id())->get();
            return view('user.card', ['records' => $data]);
        }catch(\Exception $e){
            return $e;
        }
    }
}
