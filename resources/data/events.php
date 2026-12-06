<?php

/*
 | Events shown in the homepage Events section (#events-section), read by App\Http\Controllers\Web\HomeController::getEvents().
 | There is no events table or dashboard screen yet, so they live here: the four events listed on the old website
 | (site.nen-global.org/events), with Arabic added. When the backend adds an Event model, getEvents() can return
 | the same fields from it and this file can go.
 |
 | Fields: id, title/description/location/time ['en' => .., 'ar' => ..], start/end (Y-m-d, end = last day),
 | venue ('onsite' | 'online'), country (ISO code, lower case, used for the flag), image (URL), book_url (optional).
 | The images are still served by the old website.
 */

return [
    [
        'id' => 4,
        'title' => [
            'en' => 'TOEFL International Conference Namangan',
            'ar' => 'مؤتمر TOEFL الدولي في نمنغان',
        ],
        'description' => [
            'en' => 'Bringing TOEFL success from Namangan to the world. Opening university doors and creating global opportunities for every student.',
            'ar' => 'ننقل نجاح TOEFL من نمنغان إلى العالم، ونفتح أبواب الجامعات ونصنع فرصًا عالمية لكل طالب.',
        ],
        'start' => '2026-09-03',
        'end' => '2026-09-03',
        'time' => ['en' => '9:00 – 13:30', 'ar' => '9:00 – 13:30'],
        'venue' => 'onsite',
        'location' => [
            'en' => "MA'RIFAT MASKANI, Namangan",
            'ar' => "MA'RIFAT MASKANI، نمنغان",
        ],
        'country' => 'uz',
        'image' => 'https://site.nen-global.org/uploads/events/file_6a0cf3b917ad7.png',
        'book_url' => 'https://nen-global.org/uzevents',
    ],
    [
        'id' => 1,
        'title' => [
            'en' => 'Propell® Teacher Workshops for the TOEIC Tests',
            'ar' => 'ورش Propell® للمعلمين حول اختبارات TOEIC',
        ],
        'description' => [
            'en' => 'Registrations close soon!',
            'ar' => 'التسجيل يُغلق قريبًا!',
        ],
        'start' => '2026-09-01',
        'end' => '2026-09-01',
        'time' => null,
        'venue' => 'online',
        'location' => null,
        'country' => 'ae',
        'image' => 'https://site.nen-global.org/uploads/events/file_6a8f187f0eb28.jpeg',
        'book_url' => 'https://share-eu1.hsforms.com/1KFGcw_VcRsqvAyj0rPmf2Qfn35g',
    ],
    [
        'id' => 26,
        'title' => [
            'en' => 'EDUGATE 2026 — 19th Edition',
            'ar' => 'EDUGATE 2026 — الدورة التاسعة عشرة',
        ],
        'description' => [
            'en' => "EDUGATE is Egypt's premier international education exhibition — now in its 19th consecutive year.",
            'ar' => 'EDUGATE هو المعرض الدولي الأول للتعليم في مصر، ويُقام هذا العام للعام التاسع عشر على التوالي.',
        ],
        'start' => '2026-07-28',
        'end' => '2026-07-30',
        'time' => null,
        'venue' => 'onsite',
        'location' => [
            'en' => 'Egypt International Exhibition & Conference Center (Al Manara Hall, Fifth Settlement, Cairo)',
            'ar' => 'مركز مصر الدولي للمعارض والمؤتمرات (قاعة المنارة، التجمع الخامس، القاهرة)',
        ],
        'country' => 'eg',
        'image' => 'https://site.nen-global.org/uploads/events/file_6a605dc4e1b3d.jpg',
        'book_url' => null,
    ],
    [
        'id' => 13,
        'title' => [
            'en' => 'Become a Certified TOEFL® Instructor',
            'ar' => 'كن مدرّبًا معتمدًا لاختبار TOEFL®',
        ],
        'description' => [
            'en' => 'Join us for the official launch of the Certified TOEFL Teacher Training Program in Uzbekistan and Central Asia.',
            'ar' => 'انضم إلينا في الإطلاق الرسمي لبرنامج تدريب معلمي TOEFL المعتمدين في أوزبكستان وآسيا الوسطى.',
        ],
        'start' => '2025-06-30',
        'end' => '2025-06-30',
        'time' => ['en' => '11:00 AM – 12:30 PM (Tashkent time)', 'ar' => '11:00 ص – 12:30 م (بتوقيت طشقند)'],
        'venue' => 'online',
        'location' => null,
        'country' => 'uz',
        'image' => 'https://site.nen-global.org/uploads/events/file_68605bb6bcc2b.png',
        'book_url' => 'https://etsemea.clickmeeting.com/ets-certified-toefl-teacher-training-program/register',
    ],
];
