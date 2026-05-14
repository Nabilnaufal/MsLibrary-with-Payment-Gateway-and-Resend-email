<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'library_name' => 'LibraryMS',
            'contact_email' => 'contact@libraryms.com',
            'contact_phone' => '+62 8960 110',
            'address' => 'Jalan Kapten Tsubasa Nomor 93, Medan Kota,Sumatera Utara',

            'borrow_duration' => 14,
            'max_books' => 5,

            'fine_per_day' => 5000,
            'max_fine' => 50000,

            'auto_suspend' => true,
        ]);
    }
}
