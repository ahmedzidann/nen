<?php

namespace App\Http\Controllers\User\Events;

use App\Http\Controllers\Controller;
use Carbon\Carbon;

class EventController extends Controller
{
    /** Country names for the flags (add a row when an event is in a new country). */
    private const COUNTRIES = [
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

    /**
     * Events page: a month calendar with every event on its days, a card that plays through the events, and
     * the list of all events (upcoming first, then past). The events come from resources/data/events.php until
     * there is an events table; see that file.
     */
    public function index()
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
                'date' => $this->dateRange($start, $end),
                'day' => $start->format('d'),
                'month' => $start->translatedFormat('M'),
                'time' => $pick($e['time'] ?? null),
                'venue' => ($e['venue'] ?? 'onsite') === 'online' ? 'online' : 'onsite',
                'location' => $pick($e['location'] ?? null),
                'country' => $country,
                'countryName' => self::COUNTRIES[$country][$locale] ?? strtoupper($country),
                'image' => $e['image'] ?? null,
                'url' => $e['book_url'] ?? null,
                'past' => $end->lt($today),
            ];
        });

        $upcoming = $events->where('past', false)->sortBy('start')->values();
        $past = $events->where('past', true)->sortByDesc('start')->values();

        return view('user.events.index', [
            'events' => $upcoming->concat($past)->values(),
            'upcoming' => $upcoming,
            'past' => $past,
            'countries' => $events->pluck('country')->filter()->unique()->count(),
        ]);
    }

    /** "3 September 2026", "28–30 July 2026", "30 June – 2 July 2026" (month names in the page language). */
    private function dateRange(Carbon $start, Carbon $end): string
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
