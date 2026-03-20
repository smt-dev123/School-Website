<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('images')->truncate();

        $images = [
            ['url' => 'https://api.saladigital.org/public/orgs/6633190c3604bd5053dda4dd/images/61fb952d-da1f-4ba2-8c91-9710e8f40703.png', 'desc' => 'Slide Image 1'],
            ['url' => 'https://sala.moeys.gov.kh/_next/image?url=https%3A%2F%2Fapi.weteka.org%2Fpublic%2Forgs%2F68107d80b6cd11f124fe8f3a%2Fimages%2F9c7d6ea8-ab0f-427a-9b23-1f144764893e.image%5B1%5D&w=1920&q=75', 'desc' => 'Slide Image 2'],
            ['url' => 'https://scontent.fpnh11-1.fna.fbcdn.net/v/t39.30808-6/550575402_1497555994578866_1092853810458993332_n.jpg?_nc_cat=103&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeGDOwIOREtYm7VrfAYsJwbZHUseueVdtO8dSx655V207_1s8Wx4vDQj3Lh9E5-I7LoYihtxWcgQrPWvmXLzXxta&_nc_ohc=XmcCCivOuZkQ7kNvwFmdVzP&_nc_oc=Adnjt_B5n9-gtqnnbbOFu1G-b2yYcGEvdHAm-c-lDJinw5xuL7hl8cfsfTI2zfBGqB8&_nc_zt=23&_nc_ht=scontent.fpnh11-1.fna&_nc_gid=Mp6zk-g2Vr1hmMg9AzAcsA&oh=00_AfpsXrgJy4wvZcP_E-hfCLqPSA-JmckWUNOAd0C4c0i6tQ&oe=6978ED21', 'desc' => 'Teacher Profile Image 1'],
            ['url' => 'https://via.placeholder.com/400x300?text=Teacher+5', 'desc' => 'Teacher Profile Image 2'],
            ['url' => 'https://via.placeholder.com/400x300?text=Teacher+6', 'desc' => 'Teacher Profile Image 3'],
            ['url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/60/MoEYS-Cambodia.svg/960px-MoEYS-Cambodia.svg.png', 'desc' => 'Partner Organization Logo 1'],
            ['url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRA2gqQo8iNViwK5xwaTBOExhHkVuevRI18lg&s', 'desc' => 'Partner Organization Logo 1'],
            ['url' => 'https://sala.moeys.gov.kh/_next/image?url=https%3A%2F%2Fapi.weteka.org%2Fpublic%2Forgs%2F63fc7c5751508ff62e6ce857%2Fimages%2F287ea2c8-265d-4c3f-926b-8bb1c53701bd.png&w=1920&q=75', 'desc' => 'Partner Organization Logo 3'],
            ['url' => 'https://api.saladigital.org/public/orgs/6633190c3604bd5053dda4dd/images/61fb952d-da1f-4ba2-8c91-9710e8f40703.png', 'desc' => 'Image 1'],
            ['url' => 'https://api.saladigital.org/public/orgs/6633190c3604bd5053dda4dd/images/61fb952d-da1f-4ba2-8c91-9710e8f40703.png', 'desc' => 'Image 2'],
            ['url' => 'https://api.saladigital.org/public/orgs/6633190c3604bd5053dda4dd/images/61fb952d-da1f-4ba2-8c91-9710e8f40703.png', 'desc' => 'Image 3'],
            ['url' => 'https://api.saladigital.org/public/orgs/6633190c3604bd5053dda4dd/images/61fb952d-da1f-4ba2-8c91-9710e8f40703.png', 'desc' => 'Image 4'],
        ];

        foreach ($images as $image) {
            DB::table('images')->insert([
                'image_url' => $image['url'],
                'description' => $image['desc'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
