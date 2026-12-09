<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
       $user = User::firstOrCreate(
            ['email' => 'demo-owner@toletmama.local'],
            ['name' => 'Demo Owner', 'password' => 'password', 'role' => 'owner']
       );

       foreach ([
            ['Demo Student One', 'demo-student-1@toletmama.edu.bd'],
            ['Demo Student Two', 'demo-student-2@toletmama.edu.bd'],
            ['Demo Student Three', 'demo-student-3@toletmama.edu.bd'],
            ['Demo Student Four', 'demo-student-4@toletmama.edu.bd'],
       ] as [$name, $email]) {
            User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password', 'role' => 'student']
            );
       }

        $listings = [
            [
                'title' => 'Cozy Single Room in Banani',
                'price' => '8,500',
                'location' => 'Banani, Dhaka',
                'type' => 'Single Room',
                'status' => 'available',
                'description' => 'Furnished single room in a quiet residential area of Banani. Close to Banani DOHS and market.',
                'images' => [
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['Furnished', 'Near Metro', 'Quiet Area'],
                'specs' => ['1 Bed', '1 Bath', '120 sqft'],
                'amenities' => ['WiFi', 'AC', 'Parking', 'Security'],
                'rules' => ['No Smoking', 'No Pets', 'No Guests after 10 PM'],
                'nearby' => ['Banani Market', 'Khilgaon Flyover', 'Apollo Hospital'],
                'available_from' => '2026-09-01',
            ],
            [
                'title' => 'Modern Apartment in Dhanmondi',
                'price' => '22,000',
                'location' => 'Dhanmondi, Dhaka',
                'type' => 'Apartment',
                'status' => 'available',
                'description' => '2-bedroom apartment with modern finishing. Walking distance to Dhanmondi Lake.',
                'images' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['Lake View', 'New Building', 'Lift'],
                'specs' => ['2 Bed', '2 Bath', '950 sqft'],
                'amenities' => ['WiFi', 'AC', 'Generator', 'Lift', 'Parking'],
                'rules' => ['No Smoking', 'No Loud Music'],
                'nearby' => ['Dhanmondi Lake', 'Jigatola Market', 'Shwapno'],
                'available_from' => '2026-09-15',
            ],
            [
                'title' => 'Shared Room for Students - Mirpur',
                'price' => '4,500',
                'location' => 'Mirpur 10, Dhaka',
                'type' => 'Shared Room',
                'status' => 'available',
                'description' => 'Shared room near Mirpur 10. Ideal for bachelor students. All utilities included.',
                'images' => [
                    'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['Utilities Included', 'Near Metro', 'Mess Facility'],
                'specs' => ['2 Beds', '1 Bath', '180 sqft'],
                'amenities' => ['WiFi', 'Fan', 'Mess'],
                'rules' => ['No Smoking', 'Mess Timing 8 PM'],
                'nearby' => ['Mirpur 10 Metro', 'Pallabi Market', 'Emergency Hospital'],
                'available_from' => '2026-08-28',
            ],
            [
                'title' => 'Luxury Studio in Gulshan',
                'price' => '35,000',
                'location' => 'Gulshan 2, Dhaka',
                'type' => 'Studio',
                'status' => 'available',
                'description' => 'Premium studio apartment in Gulshan 2 with city view. Fully furnished with high-end appliances.',
                'images' => [
                    'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1502672023488-70e25813eb80?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['City View', 'Fully Furnished', 'Premium Location'],
                'specs' => ['1 Bed', '1 Bath', '650 sqft'],
                'amenities' => ['WiFi', 'AC', 'Washing Machine', 'Microwave', 'Concierge', 'Gym'],
                'rules' => ['No Smoking', 'No Pets'],
                'nearby' => ['Gulshan 2 Circle', 'Jamuna Future Park', 'Mermaid Cafe'],
                'available_from' => '2026-10-01',
            ],
            [
                'title' => 'Bachelor Flat for 3 Students in Uttara',
                'price' => '28,000',
                'location' => 'Uttara Sector 7, Dhaka',
                'type' => 'Flat',
                'status' => 'available',
                'description' => 'Spacious 3-bedroom flat for a group of bachelor students to share. Close to Uttara metro and universities in Uttara.',
                'images' => [
                    'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['Bachelors Welcome', 'Near Metro', 'Split Rent ~9,300 Each'],
                'specs' => ['3 Bed', '2 Bath', '1400 sqft'],
                'amenities' => ['WiFi', 'AC', 'Generator', 'Lift', 'Parking', 'CCTV'],
                'rules' => ['No Smoking', 'No Pets', 'No Subletting'],
                'nearby' => ['Uttara Metro', 'Sector 7 Market', 'RAJLOKHI Hospital'],
                'available_from' => '2026-09-10',
            ],
            [
                'title' => 'Budget Room in Mohammadpur',
                'price' => '5,500',
                'location' => 'Mohammadpur, Dhaka',
                'type' => 'Single Room',
                'status' => 'available',
                'description' => 'Affordable single room in Mohammadpur with basic amenities. Good for a bachelor student on a tight budget.',
                'images' => [
                    'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1507089947368-19c1da9775ae?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['Affordable', 'Market Nearby', 'Bus Route'],
                'specs' => ['1 Bed', '1 Bath', '100 sqft'],
                'amenities' => ['Fan', 'Shared Kitchen', 'Water Filter'],
                'rules' => ['No Smoking', 'No Guests after 9 PM'],
                'nearby' => ['Mohammadpur Bus Stand', 'Star Kabab', 'Geneva Camp'],
                'available_from' => '2026-08-25',
            ],
            [
                'title' => 'New Apartment in Bashundhara R/A',
                'price' => '45,000',
                'location' => 'Bashundhara R/A Block C, Dhaka',
                'type' => 'Apartment',
                'status' => 'booked',
                'description' => 'Brand new 3-bedroom apartment in Bashundhara, near NSU and IUB. Suits a group of bachelor students sharing rent. Club facilities, 24/7 security.',
                'images' => [
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1600566753376-24-666-6743?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['Club Access', '24/7 Security', 'Brand New'],
                'specs' => ['3 Bed', '3 Bath', '1800 sqft'],
                'amenities' => ['WiFi', 'AC', 'Generator', 'Lift', 'Swimming Pool', 'Gym', 'Parking'],
                'rules' => ['No Smoking', 'No Pets', 'Visitors Must Register'],
                'nearby' => ['Bashundhara City Mall', 'Apollo Hospital', 'Jamuna Future Park'],
                'available_from' => '2026-10-15',
            ],
            [
                'title' => 'Flat Near University of Dhaka',
                'price' => '15,000',
                'location' => 'Nilkhet, Dhaka',
                'type' => 'Flat',
                'status' => 'available',
                'description' => '2-bedroom flat very close to Dhaka University campus. Great for two students sharing.',
                'images' => [
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['Near DU Campus', 'Books Market', 'Historic Area'],
                'specs' => ['2 Bed', '1 Bath', '700 sqft'],
                'amenities' => ['WiFi', 'Fan', 'Shared Kitchen'],
                'rules' => ['No Smoking', 'No Loud Music'],
                'nearby' => ['Dhaka University', 'New Market', 'Curzon Hall'],
                'available_from' => '2026-09-01',
            ],
            [
                'title' => 'Shared Room for Students near AUST',
                'price' => '6,000',
                'location' => 'Tejgaon, Dhaka',
                'type' => 'Shared Room',
                'status' => 'available',
                'description' => 'Shared room a short walk from AUST in Tejgaon. Ideal for bachelor students, with mess facility and study-friendly rules.',
                'images' => [
                    'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['Near AUST', 'Mess Facility', 'Bus Route'],
                'specs' => ['2 Beds', '1 Bath', '160 sqft'],
                'amenities' => ['WiFi', 'AC', 'Mess', 'Laundry'],
                'rules' => ['No Smoking', 'Mess Hours Fixed', 'Quiet Hours after 11 PM'],
                'nearby' => ['AUST Campus', 'Tejgaon Industrial Area', 'Farmgate Bus Stop'],
                'available_from' => '2026-09-05',
            ],
            [
                'title' => 'Student Studio in Farmgate',
                'price' => '12,000',
                'location' => 'Farmgate, Dhaka',
                'type' => 'Studio',
                'status' => 'pending',
                'description' => 'Compact studio for a single student in Farmgate, with easy bus and metro access to most universities in the city.',
                'images' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?auto=format&fit=crop&w=1200&q=80',
                ],
                'highlights' => ['Central Location', 'Near Metro', 'Coaching Area'],
                'specs' => ['1 Bed', '1 Bath', '300 sqft'],
                'amenities' => ['WiFi', 'AC', 'Lift'],
                'rules' => ['No Smoking', 'No Pets'],
                'nearby' => ['Farmgate Metro Station', 'Ananda Cinema', 'Karwan Bazar'],
                'available_from' => '2026-10-01',
            ],
        ];

       foreach ($listings as $data) {
            Listing::firstOrCreate(
                ['user_id' => $user->id, 'title' => $data['title']],
                $data
            );
       }
    }
}
