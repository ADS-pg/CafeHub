<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $homeContent = json_encode([
            'time' => now()->timestamp,
            'blocks' => [
                [
                    'id' => 'abc1',
                    'type' => 'paragraph',
                    'data' => [
                        'text' => 'главная страница вашего кафе.'
                    ]
                ]
            ],
            'version' => '2.29.1'
        ]);

        $aboutContent = json_encode([
            'time' => now()->timestamp,
            'blocks' => [
                [
                    'id' => 'def2',
                    'type' => 'paragraph',
                    'data' => [
                        'text' => 'Приглашаем вас посетить наше кафе «CafeHub». Оно расположено по адресу: г. Санкт-Петербург, Невский проспект, 72. Здесь вы сможете насладиться изысканным ароматом свежеобжаренного кофе, попробовать вкуснейшие десерты домашнего приготовления и погрузиться в приятную атмосферу комфорта и гостеприимства.'
                    ]
                ]
            ],
            'version' => '2.29.1'
        ]);

        Page::updateOrCreate(['slug' => 'home'], ['title' => 'Главная', 'content' => $homeContent]);
        Page::updateOrCreate(['slug' => 'about'], ['title' => 'О нас', 'content' => $aboutContent]);
    }
}
