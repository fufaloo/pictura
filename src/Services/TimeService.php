<?php

namespace App\Services;

use DateTime;
use DateTimeZone;

class TimeService
{
    public function timeAgo($timestamp, $timezone = 'UTC') {
        // Устанавливаем часовой пояс
        $dateTimeZone = new DateTimeZone($timezone);

        // Преобразуем переданную дату в объект DateTime с учетом часового пояса
        $date = new DateTime($timestamp, $dateTimeZone);

        // Текущее время с учетом часового пояса
        $now = new DateTime("now", $dateTimeZone);

        // Разница во времени
        $diff = $now->getTimestamp() - $date->getTimestamp();

        // Если разница в времени меньше нуля (дата в будущем), возвращаем ошибку
        if ($diff < 0) {
            return "Дата в будущем";
        }

        // Определяем сколько времени прошло
        if ($diff < 60) {
            // Меньше минуты
            return $diff . ' сек.';
        } elseif ($diff < 3600) {
            // Меньше часа
            $minutes = floor($diff / 60);
            return $minutes . ' мин.';
        } elseif ($diff < 86400) {
            // Меньше суток
            $hours = floor($diff / 3600);
            return $hours . ' ч.';
        } elseif ($diff < 2592000) {
            // Меньше месяца
            $days = floor($diff / 86400);
            return $days . ' д.';
        } elseif ($diff < 31536000) {
            // Меньше года
            $months = floor($diff / 2592000);
            return $months . ' мес.';
        } else {
            $years = floor($diff / 31536000);

            // Склонение лет/годов
            $mod10 = $years % 10;
            $mod100 = $years % 100;

            if ($mod10 == 1 && $mod100 != 11) {
                return $years . ' г.';   // 1 год
            } elseif ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14)) {
                return $years . ' г.';   // 2–4 года
            } else {
                return $years . ' л.';   // 5+ лет
            }
        }
    }
}