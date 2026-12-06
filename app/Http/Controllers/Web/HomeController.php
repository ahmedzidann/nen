<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\ContactUsService;
use App\Models\Country;
use App\Models\Education;
use App\Models\FeatureAdvantages;
use App\Models\FindUs;
use App\Models\HomeDocValidation;
use App\Models\HomeVideo;
use App\Models\Page;
use App\Models\Project;
use App\Models\SidebarResource;
use App\Models\Solution;
use App\Models\Technology;
use App\Models\Testing;
use Carbon\Carbon;
use Hamcrest\FeatureMatcher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   /** Country names for the event flags (add a row when an event is in a new country). */
   private const EVENT_COUNTRIES = [
      'ae' => ['en' => 'United Arab Emirates', 'ar' => 'الإمارات العربية المتحدة'],
      'az' => ['en' => 'Azerbaijan', 'ar' => 'أذربيجان'],
      'de' => ['en' => 'Germany', 'ar' => 'ألمانيا'],
      'eg' => ['en' => 'Egypt', 'ar' => 'مصر'],
      'gb' => ['en' => 'United Kingdom', 'ar' => 'المملكة المتحدة'],
      'jo' => ['en' => 'Jordan', 'ar' => 'الأردن'],
      'kg' => ['en' => 'Kyrgyzstan', 'ar' => 'قيرغيزستان'],
      'om' => ['en' => 'Oman', 'ar' => 'عُمان'],
      'sa' => ['en' => 'Saudi Arabia', 'ar' => 'السعودية'],
      'tj' => ['en' => 'Tajikistan', 'ar' => 'طاجيكستان'],
      'tr' => ['en' => 'Turkey', 'ar' => 'تركيا'],
      'us' => ['en' => 'United States', 'ar' => 'الولايات المتحدة'],
      'uz' => ['en' => 'Uzbekistan', 'ar' => 'أوزبكستان'],
   ];

   public function getHome()
   {
      $projects = $this->getProjects();
      $upperDidebarResources = $this->getSidebarResources(1);
      $lowerDidebarResources = $this->getSidebarResources(2);
      $educations = $this->getEducation();
      $testings = $this->getTesting();
      $solutions = $this->getSolutions();
      $technologies = $this->getTechnologies();
      $home = $this->getHomeData();
      $blogs = $this->getOurBlogs();
      $feature = $this->getFeatureAdvantages();
      $findus = $this->getFindUsData();
      $countries = $this->getCountries();
      $homeVideo = $this->getHomeVideo();
      $homeDocValidation = $this->getHomeDocValidation();
      $joinUs = $this->getJoinUs();
      $educationPages = $this->getEducationPages();
      $solutionPages = $this->getSolutionPages();
      [$techParent, $techItems] = $this->getTechParentAndItems();
      [$testingParent, $testingItems] = $this->getTestingParentAndItems();
      [$findusParent, $findusItems] = $this->getFindUsParentAndItems();
      // redesign: the network countries (Find Us country filter + map) and the Contact Us service desks (department
      // emails beside the contact form). Our Locations moved to the Contact Us page (ContactUsController).
      $networkCountries = Country::query()->get();
      $contactServices = ContactUsService::with('media')->get();
      $homeEvents = $this->getEvents();

      return view('user.home.home', \compact(
         'networkCountries',
         'contactServices',
         'homeEvents',
         'projects',
         'upperDidebarResources',
         'lowerDidebarResources',
         'educations',
         'educationPages',
         'solutionPages',
         'testings',
         'solutions',
         'technologies',
         'techParent',
         'techItems',
         'testingParent',
         'testingItems',
         'findusParent',
         'findusItems',
         'home',
         'blogs',
         'feature',
         'findus',
         'countries',
         'homeVideo',
         'homeDocValidation',
         'joinUs',
      ));
   }

   /**
    * getProjects
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getProjects()
   {
      return Project::where('show_in_home', true)->latest()->limit(5)->get();
   }

   /**
    * getSidebarResources
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getSidebarResources(int $type)
   {
      return SidebarResource::where('show_in_home', true)->where('type', $type)->latest()->get();
   }

   /**
    * getEducation
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getEducation()
   {
      return Education::where('show_in_home', true)->where('status', 'Active')->latest()->limit(3)->get();
   }

   /**
    * getTesting
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getTesting()
   {
      return Testing::where('show_in_home', true)->where('status', 'Active')->latest()->limit(2)->get();
   }

   /**
    * getSolutions
    * The solutions marked "show in home", grouped by their page (Education / Business ...). The homepage shows
    * at least 3 per group: when fewer are marked, the group is filled with that page's latest other active solutions.
    *
    * @return Illuminate\Support\Collection
    */
   public function getSolutions()
   {
      $minPerGroup = 3;
      return Solution::with('Page')->where('show_in_home', true)->where('status', 'Active')->latest()->get()->groupBy('pages_id')
         ->map(function ($group, $pageId) use ($minPerGroup) {
            $missing = $minPerGroup - $group->count();
            if ($missing <= 0) {
               return $group;
            }
            $more = Solution::with('Page')->where('pages_id', $pageId)->where('status', 'Active')
               ->whereNotIn('id', $group->pluck('id'))->latest()->take($missing)->get();
            return $group->concat($more)->values();
         });
   }

   /**
    * getTechnologies
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getTechnologies()
   {
      return Technology::query()->where('show_in_home', true)->where('status', 'Active')->latest()->limit(6)->get();
   }

   /**
    * getHomeData
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getHomeData()
   {
      return Page::whereSlug('Home')->latest()->first();
   }

   /**
    * getOurBlogs
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getOurBlogs()
   {
      return Blog::where('show_in_home', true)->latest()->limit(6)->get();
   }

   /**
    * getOurBlogs
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getFeatureAdvantages()
   {
      return FeatureAdvantages::with('files')->first();
   }

   public function getHomeVideo()
   {
      return HomeVideo::first();
   }

   public function getHomeDocValidation()
   {
      return HomeDocValidation::with('items.details')->where('is_active', true)->first();
   }

   public function getFindUsParentAndItems(): array
   {
      $parent = Page::where('slug', 'find-us')->first();
      if (!$parent) return [null, collect()];
      $items = Page::where('parent_id', $parent->id)
         ->where('status', 'Active')
         ->orderBy('sort')
         ->get();
      return [$parent, $items];
   }

   public function getTestingParentAndItems(): array
   {
      $parent = Page::where('slug', 'testing')->first();
      if (!$parent) return [null, collect()];
      $items = Page::where('parent_id', $parent->id)
         ->where('status', 'Active')
         ->orderBy('sort')
         ->get();
      return [$parent, $items];
   }

   public function getTechParentAndItems(): array
   {
      $parent = Page::where('slug', 'technology')->first();
      if (!$parent) return [null, collect()];
      $items = Page::where('parent_id', $parent->id)
         ->where('status', 'Active')
         ->orderBy('sort')
         ->get();
      return [$parent, $items];
   }

   public function getSolutionPages()
   {
      $parent = Page::where('slug', 'solutions')->first();
      if (!$parent) return collect();
      return Page::where('parent_id', $parent->id)
         ->where('status', 'Active')
         ->orderBy('sort')
         ->with(['childe' => function ($q) {
            $q->where('status', 'Active')->orderBy('sort');
         }])
         ->get();
   }

   public function getEducationPages()
   {
      $parent = Page::where('slug', 'education')->first();
      if (!$parent) return collect();
      return Page::where('parent_id', $parent->id)
         ->where('status', 'Active')
         ->orderBy('sort')
         ->get();
   }

   public function getJoinUs()
   {
      $parent = Page::where('slug', 'join-us')->first();
      if (!$parent) return null;
      $cards = Page::where('parent_id', $parent->id)
         ->where('status', 'Active')
         ->orderBy('sort')
         ->get();
      return (object) ['page' => $parent, 'cards' => $cards];
   }

   /**
    * getFindUsData
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getFindUsData()
   {
      return Page::where('parent_id', Page::where('slug', 'find-us')->first()->id)
         ->where('navbar', 'Active')->latest()->limit(6)->get();
   }

   /**
    * getCountries
    *
    * @return Illuminate\Database\Eloquent\Collection
    */
   public function getCountries()
   {
      return FindUs::query()->with('state.country')->get();
   }

   /**
    * getEvents
    * The homepage Events section (calendar + rotating card): every event, upcoming first (soonest first), then past
    * (latest first), with its text in the page language. The events come from resources/data/events.php until there
    * is an events table; see that file.
    *
    * @return \Illuminate\Support\Collection
    */
   public function getEvents()
   {
      $locale = app()->getLocale() === 'ar' ? 'ar' : 'en';
      $pick = fn ($value) => is_array($value) ? ($value[$locale] ?? $value['en'] ?? null) : $value;
      $today = Carbon::today();

      $events = collect(require resource_path('data/events.php'))->map(function (array $e) use ($locale, $pick, $today) {
         $start = Carbon::parse($e['start'])->locale($locale);
         $end = Carbon::parse($e['end'] ?? $e['start'])->locale($locale);
         $country = strtolower((string) ($e['country'] ?? ''));

         return [
            'id' => (string) $e['id'],
            'title' => (string) $pick($e['title']),
            'description' => (string) $pick($e['description'] ?? ''),
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'date' => $this->eventDateRange($start, $end),
            'day' => $start->format('d'),
            'month' => $start->translatedFormat('M'),
            'time' => $pick($e['time'] ?? null),
            'venue' => ($e['venue'] ?? 'onsite') === 'online' ? 'online' : 'onsite',
            'location' => $pick($e['location'] ?? null),
            'country' => $country,
            'countryName' => self::EVENT_COUNTRIES[$country][$locale] ?? strtoupper($country),
            'image' => $e['image'] ?? null,
            'url' => $e['book_url'] ?? null,
            'past' => $end->lt($today),
         ];
      });

      return $events->where('past', false)->sortBy('start')
         ->concat($events->where('past', true)->sortByDesc('start'))
         ->values();
   }

   /** "3 September 2026", "28–30 July 2026", "30 June – 2 July 2026" (month names in the page language). */
   private function eventDateRange(Carbon $start, Carbon $end): string
   {
      if ($start->isSameDay($end)) {
         return $start->translatedFormat('j F Y');
      }
      if ($start->isSameMonth($end)) {
         return $start->format('j') . '–' . $end->translatedFormat('j F Y');
      }
      if ($start->isSameYear($end)) {
         return $start->translatedFormat('j F') . ' – ' . $end->translatedFormat('j F Y');
      }

      return $start->translatedFormat('j F Y') . ' – ' . $end->translatedFormat('j F Y');
   }
}
