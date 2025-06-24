<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Главная',
                'content' => '<div>Насладитесь лучшими блюдами, приготовленными с любовью. Посмотрите наше.</div>'
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'О нас',
                'content' => '<div>Приглашаем вас посетить наше кафе «CafeHub». Оно расположено по адресу: г. Санкт-Петербург, Невский проспект, 72. Здесь вы сможете насладиться изысканным ароматом свежеобжаренного кофе, попробовать вкуснейшие десерты домашнего приготовления и погрузиться в приятную атмосферу комфорта и гостеприимства.</div>'
            ]
        );
    }
}
