<?php

namespace App\Http\Controllers\User\ContactUs;

use App\Enums\OfficeType;
use App\Http\Controllers\Controller;
use App\Models\ContactUsCountry;
use App\Models\ContactUsService;
use App\Models\Country;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    /**
     * Contact Us (redesign): Our Locations, moved here from the homepage (the network countries on the dotted map +
     * the dashboard's offices as tabs, pins and cards), then the contact form beside the dashboard's service desks.
     * ?contact_offices=regional-offices|authorized-offices|regional-representatives opens that tab.
     * The previous page (amCharts map + office tables) is kept in user/contact_us/index_old.blade.php, not routed.
     */
    public function index(Request $request): View
    {
        $networkCountries = Country::query()->get();
        $contactOffices = ContactUsCountry::query()->with('country')->orderBy('type')->orderBy('id')->get();
        $contactServices = ContactUsService::with('media')->get();
        $officeType = $request->contact_offices ? (int) OfficeType::getValue((string) $request->contact_offices) : null;

        return view('user.contact_us.index', compact('networkCountries', 'contactOffices', 'contactServices', 'officeType'));
    }

}
