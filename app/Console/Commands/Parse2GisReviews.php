<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Panther\Client;
use App\Models\Review;
use Facebook\WebDriver\WebDriverBy;

class Parse2GisReviews extends Command
{
    protected $signature = 'parse:2gis-reviews {organizationId}';
    protected $description = 'Parses reviews for a given organization from 2gis.ru';

    public function handle()
    {
        $organizationId = $this->argument('organizationId');
        $url = "https://2gis.ru/firm/{$organizationId}/tab/reviews";

        $this->info("Начинаю парсинг отзывов для организации ID: {$organizationId}");
        $this->info("URL: {$url}");

        $chromeArguments = [
            '--window-size=1200,1100',
            '--disable-gpu',
            '--no-sandbox',
            '--user-agent=Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36'
        ];

        $client = Client::createChromeClient(
            base_path('drivers/chromedriver.exe'),
            $chromeArguments
        );

        try {
            $crawler = $client->request('GET', $url);
            
            $this->info('Ожидаю загрузки списка отзывов...');
            $client->wait(20)->until(
                fn($client) => $client->findElement(WebDriverBy::cssSelector('._1k5soqfl'))
            );
            $this->info('Список загружен. Прокручиваю страницу...');

            for ($i = 0; $i < 5; $i++) { // Делаем 5 прокруток для загрузки всех отзывов
                $client->executeScript('window.scrollTo(0, document.body.scrollHeight);');
                sleep(3);
            }

            $reviews = $crawler->filter('._1k5soqfl');

            if ($reviews->count() === 0) {
                $this->warn('Не найдено ни одного отзыва. Проверьте URL или CSS-селекторы.');
                $client->takeScreenshot(storage_path('logs/parser_error_2gis.png'));
                $this->info('Скриншот страницы сохранен в storage/logs/parser_error_2gis.png');
                return;
            }

            $this->info("Найдено отзывов на странице: " . $reviews->count());
            $savedCount = 0;

            $reviews->each(function ($node) use (&$savedCount) {
                
                // ================================================================
                // ИЗМЕНЕНИЕ: Используем новые, точные селекторы из вашего HTML
                // ================================================================
                $authorName = $node->filter('._16s5yj36')->text('Аноним');
                $comment = $node->filter('._49x36f')->text(''); // Берем текст из общего контейнера
                $rating = $node->filter('._1fkin5c > span')->count();
                
                if ($rating === 0) $rating = 5;

                // Создаем уникальный ID из имени и комментария
                $sourceId = md5($authorName . trim($comment));

                if (empty(trim($comment))) {
                    return;
                }

                Review::updateOrCreate(
                    [
                        'source' => '2gis',
                        'source_id' => $sourceId,
                    ],
                    [
                        'author_name' => $authorName,
                        'rating' => $rating,
                        'comment' => $comment,
                        'is_published' => true,
                    ]
                );
                
                $this->line("-> Сохранен отзыв от: {$authorName} (Рейтинг: {$rating})");
                $savedCount++;
            });

            $this->info("Обработано и сохранено {$savedCount} отзывов.");

        } catch (\Exception $e) {
            $this->error("Произошла ошибка: " . $e->getMessage());
            $client->takeScreenshot(storage_path('logs/parser_error_2gis.png'));
            $this->info('Скриншот страницы с ошибкой сохранен в storage/logs/parser_error_2gis.png');
        } finally {
            $client->quit();
        }

        $this->info('Парсинг успешно завершен!');
        return 0;
    }
}
