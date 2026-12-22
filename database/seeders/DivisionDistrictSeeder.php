<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Division;
use App\Models\District;

class DivisionDistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Bangladesh has 8 administrative divisions and 64 districts.
     */
    public function run(): void
    {
        // Clear existing data
        District::query()->delete();
        Division::query()->delete();

        // Bangladesh Divisions and Districts
        $divisionsData = [
            [
                'name' => 'Barishal',
                'bn_name' => 'বরিশাল',
                // 'order' => 1,
                'districts' => [
                    ['name' => 'Barguna', 'bn_name' => 'বরগুনা'],
                    ['name' => 'Barishal', 'bn_name' => 'বরিশাল'],
                    ['name' => 'Bhola', 'bn_name' => 'ভোলা'],
                    ['name' => 'Jhalokati', 'bn_name' => 'ঝালকাঠি'],
                    ['name' => 'Patuakhali', 'bn_name' => 'পটুয়াখালী'],
                    ['name' => 'Pirojpur', 'bn_name' => 'পিরোজপুর'],
                ],
            ],
            [
                'name' => 'Chattogram',
                'bn_name' => 'চট্টগ্রাম',
                // 'order' => 2,
                'districts' => [
                    ['name' => 'Bandarban', 'bn_name' => 'বান্দরবান'],
                    ['name' => 'Brahmanbaria', 'bn_name' => 'ব্রাহ্মণবাড়িয়া'],
                    ['name' => 'Chandpur', 'bn_name' => 'চাঁদপুর'],
                    ['name' => 'Chattogram', 'bn_name' => 'চট্টগ্রাম'],
                    ['name' => 'Comilla', 'bn_name' => 'কুমিল্লা'],
                    ['name' => "Cox's Bazar", 'bn_name' => 'কক্সবাজার'],
                    ['name' => 'Feni', 'bn_name' => 'ফেনী'],
                    ['name' => 'Khagrachari', 'bn_name' => 'খাগড়াছড়ি'],
                    ['name' => 'Lakshmipur', 'bn_name' => 'লক্ষ্মীপুর'],
                    ['name' => 'Noakhali', 'bn_name' => 'নোয়াখালী'],
                    ['name' => 'Rangamati', 'bn_name' => 'রাঙ্গামাটি'],
                ],
            ],
            [
                'name' => 'Dhaka',
                'bn_name' => 'ঢাকা',
                // 'order' => 3,
                'districts' => [
                    ['name' => 'Dhaka', 'bn_name' => 'ঢাকা'],
                    ['name' => 'Faridpur', 'bn_name' => 'ফরিদপুর'],
                    ['name' => 'Gazipur', 'bn_name' => 'গাজীপুর'],
                    ['name' => 'Gopalganj', 'bn_name' => 'গোপালগঞ্জ'],
                    ['name' => 'Kishoreganj', 'bn_name' => 'কিশোরগঞ্জ'],
                    ['name' => 'Madaripur', 'bn_name' => 'মাদারীপুর'],
                    ['name' => 'Manikganj', 'bn_name' => 'মানিকগঞ্জ'],
                    ['name' => 'Munshiganj', 'bn_name' => 'মুন্সীগঞ্জ'],
                    ['name' => 'Narayanganj', 'bn_name' => 'নারায়ণগঞ্জ'],
                    ['name' => 'Narsingdi', 'bn_name' => 'নরসিংদী'],
                    ['name' => 'Rajbari', 'bn_name' => 'রাজবাড়ী'],
                    ['name' => 'Shariatpur', 'bn_name' => 'শরীয়তপুর'],
                    ['name' => 'Tangail', 'bn_name' => 'টাঙ্গাইল'],
                ],
            ],
            [
                'name' => 'Khulna',
                'bn_name' => 'খুলনা',
                'order' => 4,
                'districts' => [
                    ['name' => 'Bagerhat', 'bn_name' => 'বাগেরহাট'],
                    ['name' => 'Chuadanga', 'bn_name' => 'চুয়াডাঙ্গা'],
                    ['name' => 'Jessore', 'bn_name' => 'যশোর'],
                    ['name' => 'Jhenaidah', 'bn_name' => 'ঝিনাইদহ'],
                    ['name' => 'Khulna', 'bn_name' => 'খুলনা'],
                    ['name' => 'Kushtia', 'bn_name' => 'কুষ্টিয়া'],
                    ['name' => 'Magura', 'bn_name' => 'মাগুরা'],
                    ['name' => 'Meherpur', 'bn_name' => 'মেহেরপুর'],
                    ['name' => 'Narail', 'bn_name' => 'নড়াইল'],
                    ['name' => 'Satkhira', 'bn_name' => 'সাতক্ষীরা'],
                ],
            ],
            [
                'name' => 'Mymensingh',
                'bn_name' => 'ময়মনসিংহ',
                // 'order' => 5,
                'districts' => [
                    ['name' => 'Jamalpur', 'bn_name' => 'জামালপুর'],
                    ['name' => 'Mymensingh', 'bn_name' => 'ময়মনসিংহ'],
                    ['name' => 'Netrokona', 'bn_name' => 'নেত্রকোণা'],
                    ['name' => 'Sherpur', 'bn_name' => 'শেরপুর'],
                ],
            ],
            [
                'name' => 'Rajshahi',
                'bn_name' => 'রাজশাহী',
                // 'order' => 6,
                'districts' => [
                    ['name' => 'Bogura', 'bn_name' => 'বগুড়া'],
                    ['name' => 'Chapainawabganj', 'bn_name' => 'চাঁপাইনবাবগঞ্জ'],
                    ['name' => 'Joypurhat', 'bn_name' => 'জয়পুরহাট'],
                    ['name' => 'Naogaon', 'bn_name' => 'নওগাঁ'],
                    ['name' => 'Natore', 'bn_name' => 'নাটোর'],
                    ['name' => 'Nawabganj', 'bn_name' => 'নবাবগঞ্জ'],
                    ['name' => 'Pabna', 'bn_name' => 'পাবনা'],
                    ['name' => 'Rajshahi', 'bn_name' => 'রাজশাহী'],
                    ['name' => 'Sirajganj', 'bn_name' => 'সিরাজগঞ্জ'],
                ],
            ],
            [
                'name' => 'Rangpur',
                'bn_name' => 'রংপুর',
                // 'order' => 7,
                'districts' => [
                    ['name' => 'Dinajpur', 'bn_name' => 'দিনাজপুর'],
                    ['name' => 'Gaibandha', 'bn_name' => 'গাইবান্ধা'],
                    ['name' => 'Kurigram', 'bn_name' => 'কুড়িগ্রাম'],
                    ['name' => 'Lalmonirhat', 'bn_name' => 'লালমনিরহাট'],
                    ['name' => 'Nilphamari', 'bn_name' => 'নীলফামারী'],
                    ['name' => 'Panchagarh', 'bn_name' => 'পঞ্চগড়'],
                    ['name' => 'Rangpur', 'bn_name' => 'রংপুর'],
                    ['name' => 'Thakurgaon', 'bn_name' => 'ঠাকুরগাঁও'],
                ],
            ],
            [
                'name' => 'Sylhet',
                'bn_name' => 'সিলেট',
                // 'order' => 8,
                'districts' => [
                    ['name' => 'Habiganj', 'bn_name' => 'হবিগঞ্জ'],
                    ['name' => 'Moulvibazar', 'bn_name' => 'মৌলভীবাজার'],
                    ['name' => 'Sunamganj', 'bn_name' => 'সুনামগঞ্জ'],
                    ['name' => 'Sylhet', 'bn_name' => 'সিলেট'],
                ],
            ],
        ];

        foreach ($divisionsData as $divisionData) {
            $districts = $divisionData['districts'];
            unset($divisionData['districts']);
            
            $division = Division::create($divisionData);
            
            $order = 1;
            foreach ($districts as $districtData) {
                $districtData['division_id'] = $division->id;
                // $districtData['order'] = $order++;
                District::create($districtData);
            }
        }

        $this->command->info('Bangladesh divisions and districts seeded successfully!');
        $this->command->info('Total divisions: ' . Division::count());
        $this->command->info('Total districts: ' . District::count());
    }
}







