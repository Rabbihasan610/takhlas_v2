<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Admin;
use App\Models\Media;
use App\Models\Contact;
use App\Models\Service;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\training;
use App\Constants\Status;
use App\Models\Education;
use App\Models\Mail\User;
use App\Models\Membership;
use App\Models\Subscriber;
use App\Models\Appointment;
use App\Models\SocialMedia;
use Illuminate\Http\Request;
use App\Models\RequestSubmit;
use App\Models\SupportTicket;
use App\Models\SupportMessage;
use App\Services\EmailService;
use App\Models\ServiceCategory;
use App\Models\AdminNotification;

use App\Models\Development\DevelopmentCategory;
use App\Models\EducationCategory;
use App\Models\DevelopmentService;
use App\Models\EventCategory;
use App\Models\TrainingCategory;
use App\Models\Workshops\Workshop;
use phpseclib3\Crypt\EC\Curves\Ed448;

use Illuminate\Support\Facades\Cookie;
use App\Models\Development\Development;
use Illuminate\Support\Facades\Validator;

class WebController extends Controller
{
    public function index()
    {
        $sections = Page::where('slug', '/')->first();
        $data['services'] = Service::get();
        return view('web.home', compact('sections'),$data);
    }

    public function contact()
    {
        $user = auth()->user();
        $sections = Page::where('slug', 'contact')->first();
        return view('web.contact', compact('user', 'sections'));
    }
    public function workshop()
    {
        $user = auth()->user();
        $sections = Page::where('slug', 'workshop')->first();

        $workshops = Workshop::where('status', Status::ENABLE)
            ->orderBy('id', 'desc')
            ->with(['items'])
            ->get();

        return view('web.pages.workshop', compact('user', 'sections', 'workshops'));
    }

    public function legal(){
        $sections = Page::where('slug', 'legal')->first();
        return view('web.pages.legal', compact('sections'));
    }

    public function contactSubmit(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => ['required'],
            'country' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', 'regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix'],
            'message' => 'required',
        ]);

        if ($validator->fails()) {
            $notify[] = ['error', $validator->errors()->first()];

            return back()->withNotify($notify);
        }

        $request->session()->regenerateToken();

        $random = getNumber();


        $data = new Contact();
        $input = $request->except('_token');
        $data->fill($input)->save();


        $ticket = new SupportTicket();
        $ticket->user_id = auth()->id() ?? 0;
        $ticket->name = $request->name;
        $ticket->email = $request->email;

        $ticket->ticket = $random;
        $ticket->subject = $request->message;
        $ticket->last_reply = Carbon::now();
        $ticket->status = Status::TICKET_OPEN;
        $ticket->save();

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title = 'A new contact message has been submitted';
        $adminNotification->click_url = urlPath('admin.support.view', $ticket->id);
        $adminNotification->save();

        $message = new SupportMessage();
        $message->support_ticket_id = $ticket->id;
        $message->message = $request->message;
        $message->save();


        $notify[] = ['success', 'Thank you. We will contact you soon'];
        return back()->withNotify($notify);
    }

    public function blogs()
    {

        $sections = Page::where('slug', 'blogs')->first();

        return view('web.blog', compact('sections'));
    }

    public function blogDetails($slug)
    {
        $blog = Blog::where('slug', $slug)->first();

        $blog->view = $blog->view + 1;
        $blog->save();

        $recentPosts = Blog::active()->where('id', '!=', $blog->id)->orderBy('id', 'desc')->limit(5)->get();
        $popularPosts = Blog::active()->where('id', '!=', $blog->id)->orderBy('view', 'desc')->limit(5)->get();

        return view('web.blog_details', compact('blog', 'recentPosts', 'popularPosts'));
    }


    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        if (!$language) {
            $lang = 'en';
        }

        session()->put('lang', $lang);

        return back();
    }

    public function cookieAccept()
    {
        Cookie::queue('gdpr_cookie', gs('site_name'), 43200);
    }

    public function cookiePolicy()
    {
        $cookie = Frontend::where('data_keys', 'cookie.data')->first();
        return view('cookie', compact('cookie'));
    }

    // public function placeholderImage($size = null)
    // {
    //     $imgWidth = explode('x', $size)[0];
    //     $imgHeight = explode('x', $size)[1];
    //     $text = $imgWidth . '×' . $imgHeight;
    //     $fontFile = realpath('assets/font/RobotoMono-Regular.ttf');
    //     $fontSize = round(($imgWidth - 50) / 8);
    //     if ($fontSize <= 9) {
    //         $fontSize = 9;
    //     }
    //     if ($imgHeight < 100 && $fontSize > 30) {
    //         $fontSize = 30;
    //     }

    //     $image = imagecreatetruecolor($imgWidth, $imgHeight);
    //     $colorFill = imagecolorallocate($image, 100, 100, 100);
    //     $bgFill = imagecolorallocate($image, 175, 175, 175);
    //     imagefill($image, 0, 0, $bgFill);
    //     $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
    //     $textWidth = abs($textBox[4] - $textBox[0]);
    //     $textHeight = abs($textBox[5] - $textBox[1]);
    //     $textX = ($imgWidth - $textWidth) / 2;
    //     $textY = ($imgHeight + $textHeight) / 2;
    //     header('Content-Type: image/jpeg');
    //     imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
    //     imagejpeg($image);
    //     imagedestroy($image);
    // }

    public function pages($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        $title = $page->name;
        $sections = $page->secs;

        return view('pages', compact('title', 'sections'));
    }

    public function policyPages($slug, $id)
    {
        $policy = Frontend::where('id', $id)->where('data_keys', 'policy_pages.element')->firstOrFail();
        $title = $policy->data_values->title;
        return view('policy', compact('policy', 'title'));
    }

    public function maintenance()
    {
        if (gs('maintenance_mode') == Status::DISABLE) {
            return to_route('home');
        }
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->first();
        return view('maintenance', compact('maintenance'));
    }

    public function subscribe(Request $request)
    {
        $rules = [
            'email' => 'required|email|unique:subscribers,email',
        ];
        $message = [
            "email.unique" => 'You have already subscribed',
        ];
        $validator = validator()->make($request->all(), $rules, $message);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->getMessages()]);
        }

        $subscribe = new Subscriber();
        $subscribe->email = $request->email;
        $subscribe->save();

        return response()->json(['success' => true, 'message' => 'Thanks for subscribe']);
    }



    public function about()
    {
        $sections = Page::where('slug', 'about')->first();
        return view('web.about', compact('sections'));
    }


    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'mobile' => ['required', 'numeric'],
            'country' => ['required'],
            'email' => ['required', 'string', 'email', 'max:255', 'regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix'],
            'message' => 'required',

        ]);

        $data = new Contact();
        $input = $request->except('_token');
        $data->fill($input)->save();


        $notify[] = ['success', 'Contact form submitted successfully'];
        $notify[] = ['success', 'We will contact you soon'];
        $notify[] = ['success', 'Thank you for your interest in our membership program.'];
        $notify[] = ['success', 'We appreciate your patience as we review your application.'];
        $notify[] = ['success', 'If you have any questions or need further assistance, please feel free to reach out to us.'];
        $notify[] = ['success', 'Best regards,'];

        return back()->withNotify($notify);
    }

    public function successD()
    {
        return view('web.success');
    }


    public function serviceRequest($id)
    {
        $data['developments'] = Development::get();
        return  view('web.request', $data);
    }

    public function requestSubmit(Request $request)
    {
        $request->validate([
            'mobile' => 'required',
            'email' => 'required',
            'address' => 'required',
            'required_service' => 'required',
        ]);

        $request_submits = new RequestSubmit();
        $request_submits->mobile            = $request->mobile;
        $request_submits->email             = $request->email;
        $request_submits->address    = $request->address;
        $request_submits->required_service           = $request->required_service;
        $request_submits->status            = 'Pending';
        $request_submits->save();


        $notify[] = ['success', 'Request send Successfully.'];
        return back()->withNotify($notify);
    }


    public function servicedetails($slug)
    {
        $service = Service::where('slug', $slug)->first();

        if (!$service) {
            abort(404);
        }
        elseif ($service->id == 7) {
            return view('web.services.psychological', compact('service'));
        }
        elseif ($service->id == 6) {
            return view('web.services.recovery_rehabilitation', compact('service'));
        }
        elseif ($service->id == 5) {
            return view('web.services.residential_treatment', compact('service'));
        }
        elseif ($service->id == 4) {
            return view('web.services.physical_and_drug_treatment', compact('service'));
        }
        elseif ($service->id == 3) {
            return view('web.services.cognitive_behavioral_therapy', compact('service'));
        }
        elseif ($service->id == 2) {
            return view('web.services.Lists_of_treatments', compact('service'));
        }
        elseif ($service->id == 1) {
            return view('web.services.private_psychological', compact('service'));
        }

        return view('web.service_details', compact('service', 'sections'));
    }


    public function educationResources()
    {
        $sections = Page::where('slug', 'education-resources')->first();

        $basic_categories = EducationCategory::where('status', Status::ENABLE)
            ->where('type', 'basic')
            ->orderBy('id', 'asc')
            ->with(['educations' => function ($query) {
                $query->where('status', Status::ENABLE)
                    ->orderBy('id', 'asc');
            }])
            ->get();

        $online_categories = EducationCategory::where('status', Status::ENABLE)
            ->where('type', 'online')
            ->orderBy('id', 'asc')
            ->with(['educations' => function ($query) {
                $query->where('status', Status::ENABLE)
                    ->orderBy('id', 'asc');
            }])
            ->get();


        return view('web.pages.educational_resources', compact('sections', 'basic_categories', 'online_categories'));
    }

    public function training()
    {
        $sections = Page::where('slug', 'training')->first();

        $training_categories = TrainingCategory::where('status', 'Active')
            ->orderBy('id', 'desc')
            ->with(['trainings' => function ($query) {
                $query->where('status', 'Active')
                    ->orderBy('id', 'desc');
            }])
            ->get();

           // return $training_categories;

        return view('web.pages.training', compact('sections', 'training_categories'));
    }


    public function researchDevelopment()
    {
        $sections = Page::where('slug', 'research-development')->first();


        $development_categories = DevelopmentCategory::where('status', Status::ENABLE)
            ->orderBy('id', 'desc')
            ->with(['developments' => function ($query) {
                $query->where('status', Status::ENABLE)
                    ->orderBy('id', 'desc');
            }])
            ->get();

        return view('web.pages.research_development', compact('sections', 'development_categories'));
    }


    public function events()
    {
        $sections = Page::where('slug', 'events')->first();

        $event_categories = EventCategory::where('status', "Active")
            ->orderBy('id', 'desc')
            ->with(['events' => function ($query) {
                $query->where('status', "Active")
                    ->orderBy('id', 'asc');
            }])
            ->get();

        return view('web.pages.events', compact('sections', 'event_categories'));
    }

    public function jobs(){
        $sections = Page::where('slug', 'jobs')->first();


        return view('web.pages.jobs', compact('sections'));
    }
}
