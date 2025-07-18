<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Panther\Client;
use App\Models\Review;
use Facebook\WebDriver\WebDriverBy;
use Carbon\Carbon; 

class Parse2GisReviews extends Command
{
    protected $signature = 'parse:2gis-reviews {organizationId}';
    protected $description = 'Parses and synchronizes reviews for a given organization from 2gis.ru';

    public function handle()
    {
        $organizationId = $this->argument('organizationId');
        $url = "https://2gis.ru/firm/{$organizationId}/tab/reviews";

        $this->info("Начинаю парсинг отзывов для организации ID: {$organizationId}");
        $this->info("URL: {$url}");

        $chromeArguments = [
            '--window-size=1200,1100', '--disable-gpu', '--no-sandbox',
            '--user-agent=Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36'
        ];

        $client = Client::createChromeClient(base_path('drivers/chromedriver.exe'), $chromeArguments);

        try {
            $crawler = $client->request('GET', $url);
            
            $this->info('Ожидаю загрузки списка отзывов...');
            //  Ждем появления основного контейнера отзывов
            $scrollableContainerSelector = '._1rkbbi0x';
            $client->wait(20)->until(
                fn($client) => $client->findElement(WebDriverBy::cssSelector($scrollableContainerSelector))
            );
            $this->info('Список загружен. Прокручиваю страницу...');

            //  Умная прокрутка конкретного элемента
            $lastHeight = 0;
            $tries = 0;
            while ($tries < 20) { 
                $client->executeScript("document.querySelector('{$scrollableContainerSelector}').scrollTo(0, document.querySelector('{$scrollableContainerSelector}').scrollHeight);");
                sleep(6);
                $newHeight = $client->executeScript("return document.querySelector('{$scrollableContainerSelector}').scrollHeight");
                if ($newHeight == $lastHeight) {
                    $tries++;
                } else {
                    $tries = 0; // Сбрасываем счетчик, если контент еще подгружается
                }
                $lastHeight = $newHeight;
                $this->info("Прокрутка... Новая высота: {$newHeight}");
            }

            $reviews = $crawler->filter('._1k5soqfl');

            if ($reviews->count() === 0) {
                $this->warn('Не найдено ни одного отзыва.');
                return;
            }

            $this->info("Найдено отзывов на странице: " . $reviews->count());
            
            $actualSourceIds = [];

            $reviews->each(function ($node) use (&$actualSourceIds) {
                $authorName = $node->filter('._16s5yj36')->text('Аноним');
                $comment = $node->filter('._49x36f')->text('');
                $rating = $node->filter('._1fkin5c > span')->count() ?: 5;

                //  Парсинг и преобразование даты
                $dateText = $node->filter('._a5f6uz')->text('');
                $reviewDate = $this->parseRussianDate($dateText);

                // if (empty(trim($comment))) return;

                $sourceId = md5($authorName . trim($comment));
                $actualSourceIds[] = $sourceId;

                Review::updateOrCreate(
                    ['source' => '2gis', 'source_id' => $sourceId],
                    [
                        'author_name' => $authorName,
                        'rating' => $rating,
                        'comment' => $comment,
                        'is_published' => true,
                        'created_at' => $reviewDate, // Сохраняем оригинальную дату
                        'updated_at' => $reviewDate, // Обновляем и эту дату для консистентности
                    ]
                );
            });

            $this->info("Обработано " . count($actualSourceIds) . " отзывов.");

            $deletedCount = Review::where('source', '2gis')->whereNotIn('source_id', $actualSourceIds)->delete();
            
            if ($deletedCount > 0) {
                $this->info("Удалено {$deletedCount} старых отзывов.");
            } else {
                $this->info("Старых отзывов не найдено.");
            }


        } catch (\Exception $e) {
            $this->error("Произошла ошибка: " . $e->getMessage());
            $client->takeScreenshot(storage_path('logs/parser_error_2gis.png'));
            $this->info('Скриншот страницы с ошибкой сохранен в storage/logs/parser_error_2gis.png');
        } finally {
            $client->quit();
        }

        $this->info('Парсинг и синхронизация успешно завершены!');
        return 0;
    }

    /**
     * Преобразует русскую дату из текста в объект Carbon.
     */
    private function parseRussianDate(string $dateText): Carbon
    {
        $months = [
            'января'  => 'January', 'февраля' => 'February', 'марта'    => 'March',
            'апреля'  => 'April',   'мая'     => 'May',      'июня'     => 'June',
            'июля'    => 'July',    'августа' => 'August',   'сентября' => 'September',
            'октября' => 'October', 'ноября'  => 'November', 'декабря'  => 'December'
        ];

        // Убираем лишние слова типа ", отредактирован"
        $dateText = trim(explode(',', $dateText)[0]);

        // Логируем текст даты для отладки
        $this->info("Попытка распарсить дату: '{$dateText}'");

        // Обработка относительных дат
        if (stripos($dateText, 'сегодня') !== false) {
            return Carbon::now()->startOfDay();
        } elseif (stripos($dateText, 'вчера') !== false) {
            return Carbon::now()->subDay()->startOfDay();
        } elseif (preg_match('/(\d+)\s*(день|дня|дней)\s*назад/ui', $dateText, $matches)) {
            $days = (int)$matches[1];
            return Carbon::now()->subDays($days)->startOfDay();
        } elseif (preg_match('/(\d+)\s*(неделя|недели|недель)\s*назад/ui', $dateText, $matches)) {
            $weeks = (int)$matches[1];
            return Carbon::now()->subWeeks($weeks)->startOfDay();
        } elseif (preg_match('/(\d+)\s*(месяц|месяца|месяцев)\s*назад/ui', $dateText, $matches)) {
            $monthsCount = (int)$matches[1];
            return Carbon::now()->subMonths($monthsCount)->startOfDay();
        } elseif (preg_match('/(\d+)\s*(год|года|лет)\s*назад/ui', $dateText, $matches)) {
            $years = (int)$matches[1];
            return Carbon::now()->subYears($years)->startOfDay();
        }

        // Обработка дат в формате "день месяц год" или "день месяц"
        $englishDateText = str_replace(array_keys($months), array_values($months), $dateText);
        try {
            $date = Carbon::parse($englishDateText);
            // Если год не указан, подставляем текущий год
            if (!preg_match('/\d{4}/', $dateText)) {
                $now = Carbon::now();
                $date->year($now->year);
                // Если дата в будущем, считаем, что это прошлый год
                if ($date->gt($now)) {
                    $date->subYear();
                }
            }
            return $date;
        } catch (\Exception $e) {
            $this->warn("Не удалось распарсить дату '{$dateText}': " . $e->getMessage());
            return Carbon::now(); // Возвращаем текущую дату только как запасной вариант
        }
    }
}
