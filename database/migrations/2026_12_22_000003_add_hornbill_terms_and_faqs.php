<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('packages')->where('slug', 'hornbill-festival-escape')->update([
            'terms' => "Booking & payment: A booking is confirmed after the agreed deposit is received. The remaining balance is due before the trip, as stated in your confirmation.\n\nFestival dates: The Hornbill Festival normally runs in early December. Festival dates and event schedules are set by the organisers and may change; the final itinerary will be confirmed before departure.\n\nChanges & cancellation: Please contact ZGANG as soon as possible if you need to change or cancel. Any applicable charges will follow the supplier terms and the cancellation schedule shared with your booking.\n\nTravel documents & conduct: Guests are responsible for carrying valid identification and any permits required for their route. Please follow local guidance and ask permission before photographing people or ceremonies.\n\nIncluded services: Accommodation, meals, transport and activities are limited to the inclusions listed in this package. Personal expenses and listed exclusions are payable by the traveller.\n\nSafety & disruption: The itinerary may be adjusted for weather, road conditions, safety or local events. We will communicate material changes and arrange a reasonable alternative where possible.",
            'faqs' => json_encode([
                'When does the Hornbill Festival take place? | The festival is usually held in early December at Kisama Heritage Village. Exact dates and event schedules are confirmed by the organisers each year.',
                'How many travellers can join this package? | The group size is capped at 12 guests. Private departures can also be arranged on request.',
                'What is included in the package price? | The listed price covers the accommodation, internal transport, festival entry and experiences shown under What’s Included. Flights to Dimapur and personal expenses are excluded.',
                'Where does the tour start? | The trip begins with arrival at Dimapur, followed by a transfer to Kohima. We can help coordinate arrival details after booking.',
                'Can the itinerary or travel dates be customised? | Yes. Private departures and reasonable itinerary adjustments can be discussed with our team, subject to festival schedules and availability.',
                'What should I pack for the trip? | Bring warm layers, comfortable walking shoes, rain protection and personal medication. We will share a current packing note before departure.',
                'Are festival dates guaranteed? | Festival dates and programmes are managed by the organisers and can change. We will confirm the latest schedule before your departure.',
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    public function down(): void
    {
        DB::table('packages')->where('slug', 'hornbill-festival-escape')->update([
            'terms' => null,
            'faqs' => json_encode([]),
        ]);
    }
};
