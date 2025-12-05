<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            ['name' => 'Alabama', 'code' => 'AL', 'fips_code' => '01'],
            ['name' => 'Alaska', 'code' => 'AK', 'fips_code' => '02'],
            ['name' => 'Arizona', 'code' => 'AZ', 'fips_code' => '04'],
            ['name' => 'Arkansas', 'code' => 'AR', 'fips_code' => '05'],
            ['name' => 'California', 'code' => 'CA', 'fips_code' => '06'],
            ['name' => 'Colorado', 'code' => 'CO', 'fips_code' => '08'],
            ['name' => 'Connecticut', 'code' => 'CT', 'fips_code' => '09'],
            ['name' => 'Delaware', 'code' => 'DE', 'fips_code' => '10'],
            ['name' => 'District of Columbia', 'code' => 'DC', 'fips_code' => '11'],
            ['name' => 'Florida', 'code' => 'FL', 'fips_code' => '12'],
            ['name' => 'Georgia', 'code' => 'GA', 'fips_code' => '13'],
            ['name' => 'Hawaii', 'code' => 'HI', 'fips_code' => '15'],
            ['name' => 'Idaho', 'code' => 'ID', 'fips_code' => '16'],
            ['name' => 'Illinois', 'code' => 'IL', 'fips_code' => '17'],
            ['name' => 'Indiana', 'code' => 'IN', 'fips_code' => '18'],
            ['name' => 'Iowa', 'code' => 'IA', 'fips_code' => '19'],
            ['name' => 'Kansas', 'code' => 'KS', 'fips_code' => '20'],
            ['name' => 'Kentucky', 'code' => 'KY', 'fips_code' => '21'],
            ['name' => 'Louisiana', 'code' => 'LA', 'fips_code' => '22'],
            ['name' => 'Maine', 'code' => 'ME', 'fips_code' => '23'],
            ['name' => 'Maryland', 'code' => 'MD', 'fips_code' => '24'],
            ['name' => 'Massachusetts', 'code' => 'MA', 'fips_code' => '25'],
            ['name' => 'Michigan', 'code' => 'MI', 'fips_code' => '26'],
            ['name' => 'Minnesota', 'code' => 'MN', 'fips_code' => '27'],
            ['name' => 'Mississippi', 'code' => 'MS', 'fips_code' => '28'],
            ['name' => 'Missouri', 'code' => 'MO', 'fips_code' => '29'],
            ['name' => 'Montana', 'code' => 'MT', 'fips_code' => '30'],
            ['name' => 'Nebraska', 'code' => 'NE', 'fips_code' => '31'],
            ['name' => 'Nevada', 'code' => 'NV', 'fips_code' => '32'],
            ['name' => 'New Hampshire', 'code' => 'NH', 'fips_code' => '33'],
            ['name' => 'New Jersey', 'code' => 'NJ', 'fips_code' => '34'],
            ['name' => 'New Mexico', 'code' => 'NM', 'fips_code' => '35'],
            ['name' => 'New York', 'code' => 'NY', 'fips_code' => '36'],
            ['name' => 'North Carolina', 'code' => 'NC', 'fips_code' => '37'],
            ['name' => 'North Dakota', 'code' => 'ND', 'fips_code' => '38'],
            ['name' => 'Ohio', 'code' => 'OH', 'fips_code' => '39'],
            ['name' => 'Oklahoma', 'code' => 'OK', 'fips_code' => '40'],
            ['name' => 'Oregon', 'code' => 'OR', 'fips_code' => '41'],
            ['name' => 'Pennsylvania', 'code' => 'PA', 'fips_code' => '42'],
            ['name' => 'Rhode Island', 'code' => 'RI', 'fips_code' => '44'],
            ['name' => 'South Carolina', 'code' => 'SC', 'fips_code' => '45'],
            ['name' => 'South Dakota', 'code' => 'SD', 'fips_code' => '46'],
            ['name' => 'Tennessee', 'code' => 'TN', 'fips_code' => '47'],
            ['name' => 'Texas', 'code' => 'TX', 'fips_code' => '48'],
            ['name' => 'Utah', 'code' => 'UT', 'fips_code' => '49'],
            ['name' => 'Vermont', 'code' => 'VT', 'fips_code' => '50'],
            ['name' => 'Virginia', 'code' => 'VA', 'fips_code' => '51'],
            ['name' => 'Washington', 'code' => 'WA', 'fips_code' => '53'],
            ['name' => 'West Virginia', 'code' => 'WV', 'fips_code' => '54'],
            ['name' => 'Wisconsin', 'code' => 'WI', 'fips_code' => '55'],
            ['name' => 'Wyoming', 'code' => 'WY', 'fips_code' => '56'],
        ];

        foreach ($states as $state) {
            State::updateOrCreate(
                ['code' => $state['code']],
                $state
            );
        }
    }
}
