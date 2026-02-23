<?php

class SmsPilot
{
    /**
     * Отправка SMS через smspilot.ru
     * Используется ключ-эмулятор 'apikey'
     */
    public static function send($phone, $text)
    {
        $apikey = 'apikey';

        $url = '[https://smspilot.ru/api.php](https://smspilot.ru/api.php)'
            . '?send=' . urlencode($text)
            . '&to=' . urlencode($phone)
            . '&apikey=' . $apikey
            . '&format=json';

        // GET запрос к API
        $response = @file_get_contents($url);

        if ($response) {
            return CJSON::decode($response); // Возвращается ответ в виде массива
        }
        return false;
    }
}
