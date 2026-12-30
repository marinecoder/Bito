<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Settings;
use App\Models\Plans;
use App\Models\Agent;
use App\Models\User_plans;
use App\Models\Admin;
use App\Models\Faq;
use App\Models\Images;
use App\Models\Testimony;
use App\Models\Content;
use App\Models\Asset;
use Illuminate\Support\Facades\Validator;
use App\Models\Mt4Details;
use App\Models\Deposit;
use App\Models\Wdmethod;
use App\Models\Withdrawal;
use App\Models\Cp_transaction;
use App\Models\TermsPrivacy;
use App\Models\Tp_Transaction;
use App\Models\TradingAsset;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Mail\NewNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class HomePageController extends Controller
{
    public function index(){
        // Static/rarely-changing data — cache 60 minutes
        $settings = Cache::remember('homepage.settings', 3600, fn() =>
            Settings::where('id', '=', '1')->first()
        );

        $plans = Cache::remember('homepage.plans', 3600, fn() =>
            Plans::all()
        );

        $mplans = Cache::remember('homepage.plans.main', 3600, fn() =>
            Plans::where('type', 'Main')->get()
        );

        $pplans = Cache::remember('homepage.plans.promo', 3600, fn() =>
            Plans::where('type', 'Promo')->get()
        );

        $faqs = Cache::remember('homepage.faqs', 3600, fn() =>
            Faq::orderby('id', 'desc')->get()
        );

        $test = Cache::remember('homepage.testimonials', 3600, fn() =>
            Testimony::orderby('id', 'desc')->get()
        );

        // Semi-dynamic — cache 5 minutes (updated by cron / price commands)
        $trading_assets = Cache::remember('homepage.trading_assets', 300, fn() =>
            TradingAsset::where('is_active', 1)->orderBy('market_cap', 'desc')->take(8)->get()
        );

        // Aggregate counters — cache 10 minutes
        $total_users = Cache::remember('homepage.total_users', 600, fn() =>
            User::count()
        );

        $total_deposits = Cache::remember('homepage.total_deposits', 600, fn() =>
            DB::table('deposits')->select(DB::raw("SUM(amount) as total"))->where('status', 'Processed')->get()
        );

        $total_withdrawals = Cache::remember('homepage.total_withdrawals', 600, fn() =>
            DB::table('withdrawals')->select(DB::raw("SUM(amount) as total"))->where('status', 'Processed')->get()
        );

        // Recent transactions — cache 5 minutes
        $withdrawals = Cache::remember('homepage.recent_withdrawals', 300, fn() =>
            Withdrawal::orderby('id', 'DESC')->take(7)->get()
        );

        $deposits = Cache::remember('homepage.recent_deposits', 300, fn() =>
            Deposit::orderby('id', 'DESC')->take(7)->get()
        );

        return view('home.index')->with(array(
            'settings'          => $settings,
            'total_users'       => $total_users,
            'plans'             => $plans,
            'total_deposits'    => $total_deposits,
            'total_withdrawals' => $total_withdrawals,
            'faqs'              => $faqs,
            'test'              => $test,
            'withdrawals'       => $withdrawals,
            'deposits'          => $deposits,
            'title'             => $settings->site_title,
            'mplans'            => $mplans,
            'pplans'            => $pplans,
            'trading_assets'    => $trading_assets,
        ));
    }

    //Licensing and registration route
    public function licensing(){
        return redirect()->route('home');
    }

    //Template-era licence route (retained as an alias to the home page).
    public function licences(){
        return redirect()->route('home');
    }

    //Terms of service route
    public function terms(){
        
        return view('home.terms')
        ->with(array(
            'mplans' => Plans::where('type','Main')->get(),
            'title' => 'Terms of Service',
            'settings' => Settings::where('id', '=', '1')->first(),
        ));
    }

    //Privacy policy route
    public function privacy(){
        return view('home.privacy')
        ->with(array(
            'mplans' => Plans::where('type','Main')->get(),
            'title' => 'Privacy Policy',
            'settings' => Settings::where('id', '=', '1')->first(),
        ));
    }

    //FAQ route
    public function faq(){
         $settings=Settings::where('id', '=', '1')->first();
        return view('home.faq')
        ->with(array(
            'title' => 'FAQs',
            'faqs'=> Faq::orderby('id', 'desc')->get(),
            'settings' => Settings::where('id', '=', '1')->first(),
        ));
    }


 //FAQ route
    public function pricing(){
         $settings=Settings::where('id', '=', '1')->first();
        return view('home.pricing')
        ->with(array(
            'title' => 'Pricing',
            'settings' => Settings::where('id', '=', '1')->first(),
           'plans' => Plans::all(),
        ));
    }
    //about route
    public function about(){
         $settings=Settings::where('id', '=', '1')->first();
        return view('home.about')
        ->with(array(
            'mplans' => Plans::where('type','Main')->get(),
            
                
            'title' => 'About',
            'settings' => Settings::where('id', '=', '1')->first(),
        ));
    }
    
   // safety route
    public function safety(){
         $settings=Settings::where('id', '=', '1')->first();
        return view('home.safety')
        ->with(array(
           
            
                
            'title' => 'Safety',
            'settings' => Settings::where('id', '=', '1')->first(),
        ));
    }
    
 
    
     // safety  trading  
    public function trading(){
         $settings=Settings::where('id', '=', '1')->first();
        return view('home.trading')
        ->with(array(
            'title' => 'Trading',
            'settings' => Settings::where('id', '=', '1')->first(),
        ));
    }
    
    
    // safety route
    public function service(){
         $settings=Settings::where('id', '=', '1')->first();
        return view('home.service')
        ->with(array(
           
            
                
            'title' => 'Service',
            'settings' => Settings::where('id', '=', '1')->first(),
             'plans' => Plans::all(),
        ));
    }
   
   
   
     //route risk
    public function risk(){
         $settings=Settings::where('id', '=', '1')->first();
        return view('home.risk')
        ->with(array(
            
            
                
            'title' => 'Risk',
            'settings' => Settings::where('id', '=', '1')->first(),
        ));
    }
    
    //Contact route
    public function contact(){
         $settings=Settings::where('id', '=', '1')->first();
        return view('home.contact')
        ->with(array(
            'mplans' => Plans::where('type','Main')->get(),
                'pplans' => Plans::where('type','Promo')->get(),
                
                
            'title' => 'Contact',
            'settings' => Settings::where('id', '=', '1')->first(),
        ));
    }

  

    //send contact message to admin email
    public function sendcontact(Request $request){

        $settings=Settings::where('id','1')->first();
        $objDemo = new \stdClass();
        $objDemo->message = substr(wordwrap($request['message'],70),0,350);
        $objDemo->sender = "$settings->site_name";
        $objDemo->date = \Carbon\Carbon::Now();
        $objDemo->subject = "$request->subject,  my email $request->email";
        Mail::bcc($settings->contact_email)->send(new NewNotification($objDemo));
        return redirect()->back()
        ->with('success', ' Your message was sent successfully!');
    }
}
