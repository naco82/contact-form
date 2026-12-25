<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //タグ候補を固定で５件投入する
        foreach ([
            '質問',
            '要望',
            '不具合報告',
            'ご意見',
            'その他'
        ] as $name) {
            Tag::updateOrCreate(['name' => $name]);
        }
    }
}
