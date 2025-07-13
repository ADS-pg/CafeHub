<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Panther\Client;
use App\Models\Review;
use Facebook\WebDriver\WebDriverBy;

class ParseYandexReviews extends Command
{
    protected $signature = 'parse:yandex-reviews {organizationId}';
    protected $description = 'Parses reviews for a given organization from Yandex Maps';

    public function handle()
    {
        $organizationId = $this->argument('organizationId');
        $url = "https://yandex.ru/maps/org/{$organizationId}/reviews/";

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
            
            // ИЗМЕНЕНИЕ 1: Ждем появления первого элемента с атрибутом data-review-id
            $this->info('Ожидаю загрузки отзывов...');
            $client->wait(20, 500)->until(
                fn($client) => $client->findElement(WebDriverBy::cssSelector('[data-review-id]'))
            );
            $this->info('Отзывы загружены. Прокручиваю страницу...');
            
            // Прокручиваем страницу вниз, чтобы подгрузить все отзывы
            $client->executeScript('window.scrollTo(0, document.body.scrollHeight);');
            sleep(3);

            // ИЗМЕНЕНИЕ 2: Ищем элементы напрямую по атрибуту, а не по классу.
            $reviews = $crawler->filter('[data-review-id]');

            if ($reviews->count() === 0) {
                $this->warn('Не найдено ни одного отзыва. Проверьте URL или селектор.');
                $client->takeScreenshot(storage_path('logs/parser_error.png'));
                $this->info('Скриншот страницы сохранен в storage/logs/parser_error.png');
                return;
            }

            $this->info("Найдено отзывов на странице: " . $reviews->count());
            $savedCount = 0;

            $reviews->each(function ($node) use (&$savedCount) {
                
                // ИЗМЕНЕНИЕ 3: Получаем ID напрямую с найденного элемента.
                $sourceId = $node->attr('data-review-id');
                
                if (!$sourceId) {
                    $this->warn('Пропущен блок без source_id.');
                    return;
                }
                
                // Селекторы для поиска внутри каждого блока отзыва
                $authorName = $node->filter('.business-review-view__author-name')->text('Аноним');
                $comment = $node->filter('.business-review-view__body-text')->text('');
                $rating = $node->filter('.business-review-view__star._full')->count();
                if ($rating === 0) $rating = 5;

                if (empty(trim($comment))) {
                    $this->line("Пропущен пустой отзыв от: {$authorName}");
                    return;
                }

                Review::updateOrCreate(
                    ['source' => 'yandex', 'source_id' => $sourceId],
                    ['author_name' => $authorName, 'rating' => $rating, 'comment' => $comment, 'is_published' => true]
                );
                
                $this->line("-> Сохранен отзыв от: {$authorName} (Рейтинг: {$rating})");
                $savedCount++;
            });

            $this->info("Обработано и сохранено {$savedCount} отзывов.");

        } catch (\Exception $e) {
            $this->error("Произошла ошибка: " . $e->getMessage());
            $client->takeScreenshot(storage_path('logs/parser_error.png'));
            $this->info('Скриншот страницы с ошибкой сохранен в storage/logs/parser_error.png');
        } finally {
            $client->quit();
        }

        $this->info('Парсинг успешно завершен!');
        return 0;
    }
}
