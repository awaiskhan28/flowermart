<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\CountryModel;
use App\Models\States;
use App\Models\Cities;
use App\Models\Wishlist;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\Rating;
use App\Models\ServiceBooking;
use App\Models\OrderProductsModel;
use App\Models\UserAdress;
use App\Models\VendorMessage;
use App\Notifications\WelcomeMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use App\Traits\StoreImageTrait;

class UserController extends Controller
{
        use StoreImageTrait;

    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm(Request $request)
    {
        $page_heading = 'Flowermart || Login';
        if (Auth::check()) {
            return redirect()->route('userdashboard');
        }
        if (!$request->session()->has('url.intended') && url()->previous() !== url()->current()) {
            session(['url.intended' => url()->previous()]);
        }
        return view('front_end.auth.login', compact('page_heading'));
    }

    /**
     * Handle user login.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required|min:6',
            ],
            [
                'email.required' => 'The email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'password.required' => 'The password is required.',
                'password.min' => 'The password must be at least 6 characters.',
            ],
        );

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // $redirectUrl = url()->previous;
            return response()->json([
                'status' => 'success',
                'message' => 'Login successful! Redirecting...',
                // 'redirect_url' => $redirectUrl,
                //'redirect_url' => route('userdashboard'),
            ]);
            // Auth::logout();
            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'You are not authorized to access this area.',
                ],
                403,
            );
        }

        return response()->json(
            [
                'status' => 'error',
                'message' => 'Invalid email or password.',
            ],
            401,
        );
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(Str::random(16)), // random password
                    // Add other default fields if needed
                ]);
            }

            Auth::login($user);
            return redirect()->intended('userdashboard'); // or wherever you want
        } catch (\Exception $e) {
            return redirect('/login')->withErrors('Unable to login using Google. Please try again.');
        }
    }

    public function dashboard()
    {
        $page_heading = 'Flowermart || Dashboard';
        $user = Auth::user();
        return view('front_end.userdashboard.dashboard', compact('page_heading'));
    }

    public function profile()
    {
        $page_heading = 'Flowermart || Dashboard';
        $user = Auth::user();
        return view('front_end.userdashboard.edit-profile', compact('page_heading'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate(
            [
                'full_name' => 'required|string|max:255',
                // 'lastname' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'required|string|max:15',
                // 'dial_code' => 'required|string|max:15',
            ],
            [
                // 'firstname.required' => 'First name is required.',
                // 'firstname.string' => 'First name must be a string.',
                // 'firstname.max' => 'First name must not exceed 255 characters.',

                // 'lastname.required' => 'Last name is required.',
                // 'lastname.string' => 'Last name must be a string.',
                // 'lastname.max' => 'Last name must not exceed 255 characters.',

                'email.required' => 'Email is required.',
                'email.email' => 'Please provide a valid email address.',

                'phone.required' => 'Mobile number is required.',
                'phone.string' => 'Mobile number must be a string.',
                'phone.max' => 'Mobile number must not exceed 15 characters.',

                // 'dial_code.required' => 'Location is required.',
                // 'dial_code.string' => 'Location must be a string.',
                // 'dial_code.max' => 'Location must not exceed 255 characters.',

                // 'birthdate.required' => 'Birthdate is required.',
                // 'birthdate.date' => 'Please provide a valid birthdate.',

                // 'about.required' => 'About information is required.',
                // 'about.string' => 'About information must be a string.',
                // 'about.max' => 'About information must not exceed 1000 characters.',
            ],
        );

        $user = Auth::user();
      
        // Update user data
        $user->update([
            'name' => $request->full_name,
            'email' => $request->email,
            // 'location' => $request->location,
            // 'dob' => $request->birthdate,
            // 'about_me' => $request->about,
            'dial_code' => $request->dial_code??'+971',
        ]);

        if($request->phone_verified==1){
            $user->phone=$request->phone;
            $user->save();
        }

        $notification = [
            'alert-type' => 'success',
            'messege' => 'Profile updated successfully',
        ];
        return redirect()->back()->with($notification);
    }

    /**
     * Show the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegisterForm()
    {
        $page_heading = 'Flowermart || Register';
        if (Auth::check()) {
            return redirect()->route('userdashboard');
        }

        return view('front_end.auth.register', compact('page_heading'));
    }

    public function uploadProfileImage(Request $request)
{
    $request->validate([
        'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $user = Auth::user();
  if ($request->file('profile_image')) {
         $file_name=$this->verifyAndStoreImage($request,"profile_image",config("global.user_image_upload_dir"));
                $user->user_image = $file_name ?? '';
                $user->save();
        }

    return response()->json([
        'success' => true,
        'image_url' => get_uploaded_image_url($user->user_image,'user_image_upload_dir')
    ]);
}

    public function register(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|unique:users,phone|regex:/^[1-9][0-9]{8}$/',
                'password' => 'required|string|min:6',
                'terms' => 'required|accepted',
                'phone_verified' => 'required|in:1',
            ],
            [
                'name.required' => 'The name is required.',
                'email.required' => 'The email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email address is already registered.',
                'phone.required' => 'The phone number is required.',
                'phone.unique' => 'This phone number is already registered.',
                'phone.regex' => 'The phone number must be 9 digits and cannot start with 0.',
                'password.required' => 'The password is required.',
                'password.min' => 'The password must be at least 6 characters.',
                'terms.required' => 'You must agree to the terms and conditions.',
                'terms.accepted' => 'You must accept the terms and conditions.',
                'phone_verified.required' => 'Phone verification is required.',
                'phone_verified.in' => 'Phone verification is required.',
            ],
        );

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'dial_code' => $request->dial_code??'+971',
            'password' => Hash::make($request->password),
            'role' => 0,
        ]);        
        Auth::login($user);
        // Notification::route('mail', $user->email)
        //     ->notify(new WelcomeMail($user));
        $name = $user->name;
        $email = $user->email;
        $mailbody = view('email_templates.registration_mail', compact('name', 'email', 'user'))->render();
                send_email($user->email, 'Welcome to FlowersMart', $mailbody);

        return response()->json(['status' => 'success', 'message' => 'Registration successful']);
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'country_code' => 'required',
        ]);

        $otp = 1111;
        session(['phone_otp' => $otp, 'verify_phone' => $request->country_code . $request->phone]);

        // Simulate SMS sending (replace with real SMS service)
        Log::info("Sending OTP: $otp");

        return response()->json(['message' => 'OTP sent successfully']);
    }

    public function verifyOtp(Request $request)
    {
        $fullPhone = $request->country_code . $request->phone;

        if ($request->otp == session('phone_otp') && $fullPhone == session('verify_phone')) {
            session()->forget(['phone_otp', 'verify_phone']);
            return response()->json(['message' => 'Phone verified']);
        }

        return response()->json(['error' => 'Invalid OTP'], 422);
    }

    public function updatePassword(Request $request)
    {
        // Validate the form data
        $request->validate(
            [
                'current_password' => 'required|string|min:6',
                'new_password' => 'required|string|min:6|confirmed',
            ],
            [
                'current_password.required' => 'Current password is required.',
                'new_password.required' => 'New password is required.',
                'new_password.confirmed' => 'The new password confirmation does not match.',
            ],
        );

        // Check if the current password is correct
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            $notification = [
                'alert-type' => 'error',
                'messege' => 'Your old password is wrong',
            ];
            return redirect()->back()->with($notification);
        }

        // Update the password in the database
        Auth::user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        $notification = [
            'alert-type' => 'success',
            'messege' => 'Password updated successfully',
        ];
        return redirect()->back()->with($notification);
    }

    /**
     * Logout the user.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        Auth::logout();
        $notification = [
            'alert-type' => 'success',
            'messege' => 'Logout successfully',
        ];
        return redirect()->route('login')->with($notification);
    }


    public function address()
    {
        $page_heading = 'Flowermart || Address';

        return view('front_end.userdashboard.address', compact('page_heading'));
    }
      public function addAddress()
    {
        $page_heading = 'Flowermart || Address';
   $countries = CountryModel::where('active', 1)->get();
        return view('front_end.userdashboard.add-address', compact('page_heading','countries'));
    }

     public function editAddress($id)
    {
        $page_heading = 'Flowermart || Address';
        $countries = CountryModel::where('active', 1)->get();
        $address=UserAddress::where('id',$id)->where('user_id',Auth::user()->id)->firstOrFail();
        return view('front_end.userdashboard.edit-address', compact('page_heading','countries','address'));
    }

    
    public function saveAddress(Request $request){
        
        // Validate incoming form data
        $request->validate([
            'first_name'      => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'email'     => 'required|email',
            'phone'     => 'required|string|max:20',
            'address_1'   => 'required|string|max:255',
            'address_2'   => 'required|string|max:255',
            'country_id'=> 'required|exists:country,id',
            'state_id'     => 'required|exists:cities,id',
            'area_id'      => 'required|exists:area,id',
            'address_type' => 'required',
            'location'=>'required'
        ],
     [
    'first_name.required' => 'Please enter your first name.',
    'first_name.string' => 'First name must be a valid text.',
    'first_name.max' => 'First name cannot exceed 255 characters.',

    'last_name.required' => 'Please enter your last name.',
    'last_name.string' => 'Last name must be a valid text.',
    'last_name.max' => 'Last name cannot exceed 255 characters.',

    'email.required' => 'Please enter your email address.',
    'email.email' => 'Please enter a valid email address.',

    'phone.required' => 'Please enter your phone number.',
    'phone.string' => 'Phone number must be valid characters.',
    'phone.max' => 'Phone number cannot exceed 20 characters.',

    'location.required' => 'Please select location using google.',
    'address_1.required' => 'Please enter Address Line 1.',
    'address_1.string' => 'Address Line 1 must be valid text.',
    'address_1.max' => 'Address Line 1 cannot exceed 255 characters.',

    'address_2.required' => 'Please enter Address Line 2.',
    'address_2.string' => 'Address Line 2 must be valid text.',
    'address_2.max' => 'Address Line 2 cannot exceed 255 characters.',

    'country_id.required' => 'Please select your country.',
    'country_id.exists' => 'The selected country is invalid.',

    'state_id.required' => 'Please select your state.',
    'state_id.exists' => 'The selected state is invalid.',

    'area_id.required' => 'Please select your area.',
    'area_id.exists' => 'The selected area is invalid.',

    'address_type.required' => 'Please select address type.',
    'address_type.in' => 'The selected address type is invalid.',
]);

        $address = auth()->user()->addresses()->create([
            'first_name'      => $request->first_name,
            'last_name'      => $request->last_name,
            'full_name'      => $request->last_name,
            'dial_code'      => "+971",
             'email'     => $request->email,
            'phone'     => $request->phone,
            'address'   => $request->address_1,
            'address_2'   => $request->address_2,
            'country_id'=> $request->country_id,
            'state_id'     => $request->state_id,
            'city_id'      => $request->area_id,
            'location' => $request->location,
            'longitude' => $request->longitude,
            'latitude' => $request->latitude,
            'address_type'      => $request->address_type,
            'dial_code'      => "+971",
            'is_default' => 1,
        ]);

         $notification=array(
                    'alert-type'=>'success',
                    'messege'=>'Address Added',

                 );
                 return redirect()->route('address')->with($notification);
    }


    public function updateAddress(Request $request,$id){
        
        // Validate incoming form data
        $request->validate([
            'first_name'      => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'email'     => 'required|email',
            'phone'     => 'required|string|max:20',
            'address_1'   => 'required|string|max:255',
            'address_2'   => 'required|string|max:255',
            'country_id'=> 'required|exists:country,id',
            'state_id'     => 'required|exists:cities,id',
            'area_id'      => 'required|exists:area,id',
            'address_type' => 'required',
        ],
     [
    'first_name.required' => 'Please enter your first name.',
    'first_name.string' => 'First name must be a valid text.',
    'first_name.max' => 'First name cannot exceed 255 characters.',

    'last_name.required' => 'Please enter your last name.',
    'last_name.string' => 'Last name must be a valid text.',
    'last_name.max' => 'Last name cannot exceed 255 characters.',

    'email.required' => 'Please enter your email address.',
    'email.email' => 'Please enter a valid email address.',

    'phone.required' => 'Please enter your phone number.',
    'phone.string' => 'Phone number must be valid characters.',
    'phone.max' => 'Phone number cannot exceed 20 characters.',

    'address_1.required' => 'Please enter Address Line 1.',
    'address_1.string' => 'Address Line 1 must be valid text.',
    'address_1.max' => 'Address Line 1 cannot exceed 255 characters.',

    'address_2.required' => 'Please enter Address Line 2.',
    'address_2.string' => 'Address Line 2 must be valid text.',
    'address_2.max' => 'Address Line 2 cannot exceed 255 characters.',

    'country_id.required' => 'Please select your country.',
    'country_id.exists' => 'The selected country is invalid.',

    'state_id.required' => 'Please select your state.',
    'state_id.exists' => 'The selected state is invalid.',

    'area_id.required' => 'Please select your area.',
    'area_id.exists' => 'The selected area is invalid.',

    'address_type.required' => 'Please select address type.',
    'address_type.in' => 'The selected address type is invalid.',
]);

        $address = auth()->user()->addresses()->where('id',$id)->update([
            'first_name'      => $request->first_name,
            'last_name'      => $request->last_name,
            'full_name'      => $request->last_name,
            'address_type'      => $request->address_type,
            'dial_code'      => "+971",
             'email'     => $request->email,
            'phone'     => $request->phone,
            'address'   => $request->address_1,
            'address_2'   => $request->address_2,
            'country_id'=> $request->country_id,
            'state_id'     => $request->state_id,
            'city_id'      => $request->area_id,
                  'longitude' => $request->longitude,
            'latitude' => $request->latitude,
            'location' => $request->location,

            'address_type'      => $request->address_type,
            // 'post_code' => $request->post_code,
            'is_default' => 1,
        ]);
         $notification=array(
                    'alert-type'=>'success',
                    'messege'=>'Address Updated',

                 );
                return redirect()->route('address')->with($notification);
    }

    public function deleteAddress($id)
    {
         UserAdress::where('id', $id)->where('user_id',Auth::user()->id)->update(['deleted'=>1]);
       $notification=array(
                    'alert-type'=>'success',
                    'messege'=>'Address Deleted',

                 );
                 return redirect()->back()->with($notification);
    }

     public function getStates($country_id)
    {
        $states = Cities::where('country_id', $country_id)->get();
        return response()->json([
            'states'=>$states
        ]);
    }

    public function getAreas($state_id)
    {
        $areas = Area::where('city_id', $state_id)->get();
        return response()->json($areas);
    }

    public function invoice(Request $request, $id = '')
    {
        $order=OrderModel::where('order_id',$id)->first();
        $html = view('mail.order_invoice', compact('order'));
        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('Order-Invoice.pdf', 'S')) // 'S' returns content as string
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="Order-Invoice.pdf"');
    }

}
