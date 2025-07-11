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
            
            // ИЗМЕНЕНИЕ 1: Используем новый, более вероятный селектор для ожидания.
            // Этот класс обычно есть у основного контейнера отзывов.
            $client->waitFor('.business-reviews-card-view__list', 30);
            
            // ИЗМЕНЕНИЕ 2: Прокручиваем страницу вниз, чтобы загрузить все отзывы
            $this->info('Прокручиваю страницу для загрузки всех отзывов...');
            $client->executeScript('window.scrollTo(0, document.body.scrollHeight);');
            sleep(3); // Даем время на подгрузку
            $client->executeScript('window.scrollTo(0, document.body.scrollHeight);');
            sleep(3);

            // ИЗМЕНЕНИЕ 3: Используем селектор, который актуален на данный момент
            $reviews = $crawler->filter('.business-review-view');

            if ($reviews->count() === 0) {
                $this->warn('Не найдено ни одного отзыва. Проверьте URL или CSS-селекторы.');
                // Сохраняем скриншот для отладки
                $client->takeScreenshot(storage_path('logs/parser_error.png'));
                $this->info('Скриншот страницы сохранен в storage/logs/parser_error.png');
                return;
            }

            $this->info("Найдено отзывов на странице: " . $reviews->count());
            $savedCount = 0;

            $reviews->each(function ($node) use (&$savedCount) {
                // ИЗМЕНЕНИЕ 4: ID отзыва теперь часто находится на родительском элементе
                $sourceIdNode = $node->closest('[data-review-id]');
                $sourceId = $sourceIdNode->count() > 0 ? $sourceIdNode->attr('data-review-id') : null;
                
                if (!$sourceId) {
                    $this->warn('Пропущен отзыв без source_id.');
                    return;
                }
                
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
            // Сохраняем скриншот и в случае любой другой ошибки
            $client->takeScreenshot(storage_path('logs/parser_error.png'));
            $this->info('Скриншот страницы с ошибкой сохранен в storage/logs/parser_error.png');
        } finally {
            $client->quit();
        }

        $this->info('Парсинг успешно завершен!');
        return 0;
    }
}
