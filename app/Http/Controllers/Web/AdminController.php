<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Models\Card;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Auth;
use Hash;

class AdminController extends Controller
{
    public function dashboard(Request $request) {
        try{
            return view('admin.pages.dashboard');
        }catch(\Exception $e){
            return view('status');
        }       
    }

    public function changepassword(Request $request){
        try{
            if($request->isMethod('post')){
                $rule = [
                    'current_password' => 'required|min:8|max:16',
                    'new_password' => 'required|min:8|max:16',
                    'confirm_password' => 'required|min:8|max:16|same:new_password',
                ];
        
                if($validate = validateRequest($request, $rule)){
                    return returnWithError($validate);
                }
                $id = Auth::id();
                $dbpass = User::find($id)->password;
                if(Hash::check($request->current_password, $dbpass)){
                    if ($request->new_password != $request->current_password) {
                        if ($request->new_password == $request->confirm_password) {
                            User::find($id)->password = Hash::make($request->new_password);
                            return returnSuccess('Password Changed successfully.','/change-password');
                        }else{
                            session()->put('error', 'your confirm password must be same to new password');
                            return redirect()->back();
                        }
                    }else{
                        session()->put('error', 'your new password can not be old password');
                        return redirect()->back();
                    }
                }else{
                    session()->put('error', 'your current password is wrong');
                    return redirect()->back();
                }
            }else{
                return view('changePassword');
            }
        } catch (Exception $e) {
            return view('status');
        }
        
    }

    public function view($model){
        try{
            if($model == 'user')
                $data = User::all();
            if($model == 'card')
                $data = Card::all();
            return view('admin.'. $model. '.'. $model, ['records' => $data]);
        }catch(\Exception $e){
            return view('status');
        }
    }

    public function delete($model,$id){
        try{
            if($model == 'card'){
                Card::where('id',$id)->delete();
                return returnSuccess('Card Deleted successfully.','/'.Auth::user()->roles.'/card');
            }
        }catch(\Exception $e){
            return view('status');
        }
    }

    public function viewPdf($model,$id){
        try{
            if($model == 'card'){
                $data = Card::find($id);
                $lang = new GoogleTranslate('en');
                $card = $data->cardtype;
                $image = $data->photo;
                if($data->cardlang == 'hi'){
                    foreach($data->toArray() as $key => $input){
                        $data[$key] = $lang->setSource('en')->setTarget('hi')->translate($input); 
                    }
                }
                return view("admin.template.$card",['data'=>$data,'image'=>$image]);
            }
        }catch(\Exception $e){
            return view('status');
        }
    }

    public function addCard(Request $request){
        try{
            if($request->isMethod('post')){
                $rule = [
                    'cardlang' => 'required',
                    'name' => 'required',
                    'fathername' => 'required',
                    'mothername' => 'required',
                ];
                if($request->photo){
                    $photo = uploadFiles($request, 'photo', 'photo');
                }
                $card = new Card;
                $card->userid = Auth::id(); 
                $card->cardno = $request->cardno;
                $card->cardlang = $request->cardlang;
                $card->name = $request->name;
                $card->fathername = $request->fathername;
                $card->mothername = $request->mothername;
                $card->class = $request->class;
                $card->dob = $request->dob;
                $card->email = $request->email;
                $card->phone = $request->phone;
                $card->cardtype = $request->cardtype;
                $card->photo = $photo ? $photo: null;
                $card->college = $request->college;
                $card->post = $request->post;
                $card->address = $request->address;
                $card->adhar = $request->adhar;
                $card->save();
                if(Auth::user()->roles == 'admin'){
                    return returnSuccess('Card Added successfully. Please download your card','/admin/card');
                }else{
                    return returnSuccess('Card Added successfully. Please download your card','/user/card');
                }
            }else{
                if(Auth::user()->roles == 'admin'){
                    return view('admin.card.addCard');
                }else{
                    return view('user.addCard');
                }
            }

        }catch(\Exception $e){
            return view('status');
        }
    }
}
