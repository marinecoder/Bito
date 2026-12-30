<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Settings;
use App\Models\ExchangeRate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    //Updating Profile Route
    public function updateprofile(Request $request)
    {
        $updateData = [
            'name' => $request->name,
            'dob' => $request->dob,
            'phone' => $request->phone,
            'address' => $request->address,
            'state' => $request->state,
            'zipcode' =>  $request->zipcode,
        ];

        // Update currency if provided and valid
        if ($request->filled('currency_code')) {
            $exists = ExchangeRate::where('currency_code', $request->currency_code)
                ->where('is_active', true)
                ->exists();
            if ($exists) {
                $updateData['currency_code'] = $request->currency_code;
                // Clear cached rate for this user
                ExchangeRate::clearCache($request->currency_code);
            }
        }

        User::where('id', Auth::user()->id)->update($updateData);

            return redirect()->back()
            ->with('success', 'Action Sucessful! Profile Information Updated Sucessfully!.');
        
    }

    //update account and contact info
    public function updateacct(Request $request)
    {
        User::where('id', Auth::user()->id)
            ->update([
                'bank_name' => $request['bank_name'],
                'account_name' => $request['account_name'],
                'account_number' => $request['account_no'],
                'swift_code' => $request['swiftcode'],
                'btc_address' => $request['btc_address'],
                'eth_address' => $request['eth_address'],
                'ltc_address' => $request['ltc_address'],
                'usdt_address' => $request['usdt_address'],
            ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['status' => 200, 'success' => 'Withdrawal Info updated Sucessfully']);
        }

        return redirect()->back()->with('success', 'Withdrawal info updated successfully.');
    }

    //Update Password
    public function updatepass(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        $user = User::find(Auth::user()->id);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('message', 'Current password does not match!');
        }
        $user->password = Hash::make($request->password);
        $user->save();
        return back()->with('success', 'Password updated successfully');
    }

    // Update email preference logic
    public function updateemail(Request $request)
    {
        $user = User::find(Auth::user()->id);

        $user->sendotpemail = $request->otpsend;
        $user->sendroiemail = $request->roiemail;
        $user->sendinvplanemail = $request->invplanemail;
        $user->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['status' => 200, 'success' => 'Email Preference updated']);
        }

        return redirect()->back()->with('success', 'Email preferences updated successfully.');
    }




     //Updating Profile Route
     public function updateprofileimage(Request $request){
        
        $this->validate($request, [
            'profileimage' => 'mimes:jpg,jpeg,png|max:4000|image',
        ]);
        
        $settings = Settings::where('id', '=', '1')->first();
        $strtxt = $this->RandomStringGenerator(6);
        
        if($request->hasfile('profileimage')){

            $document1 = $request->file('profileimage');
            // Use content-based extension detection, not client-supplied filename
            $ext = $document1->extension();
            $whitelist = array('jpeg','jpg','png');
  
            if (in_array($ext, $whitelist)) {

                  // Use a random name to prevent filename-based attacks
                  $cardname = $strtxt . time() . '.' . $ext;
                  // save to storage/app/uploads as the new $filename
                  $path = $document1->storeAs('public/photos', $cardname);

                  // Update the user record with the new profile photo filename
                  User::where('id', Auth::user()->id)
                      ->update([
                          'profile_photo_path' => $cardname,
                      ]);

            } else {
                return redirect()->back()
                    ->with('message', 'Unaccepted Image Uploaded');
            }
        }
        return redirect()->back()
            ->with('success', 'Action Successful! Profile Photo Updated Successfully.');
     }

// for front end content management
private function RandomStringGenerator($n) 
{ 
    $generated_string = ""; 
    $domain = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890"; 
    $len = strlen($domain); 
    for ($i = 0; $i < $n; $i++) 
    { 
        $index = rand(0, $len - 1); 
        $generated_string = $generated_string . $domain[$index]; 
    } 
    // Return the random generated string 
    return $generated_string; 
} 

}