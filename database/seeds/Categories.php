<?php

use App\Director;
use App\Genre;
use App\Star;
use App\Writer;
use Illuminate\Database\Seeder;

class genres extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $genres=['action','adventure', 'animation', 'Comedy', 'Crime', 'documentary','drama','fantasy','family', 'history', 'horror', 'Musical','romance', 'sport', 'war'];
        foreach ($genres as  $category) {
            Genre::create([
                'name'=>$category
            ]);
        }

        

    }
}
