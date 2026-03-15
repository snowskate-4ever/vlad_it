<?php
namespace Vit\DoctorSchedule;

use Bitrix\Main\Application;

/**
 * Работа с расписанием врача (рабочая неделя).
 * Хранение: таблица b_vit_doctor_schedule, одна запись на день недели (1–7).
 */
class ScheduleManager
{
    private const TABLE = 'b_vit_doctor_schedule';

    /** Дни недели: 1 = понедельник, 7 = воскресенье */
    public const DAYS = [
        1 => 'Понедельник',
        2 => 'Вторник',
        3 => 'Среда',
        4 => 'Четверг',
        5 => 'Пятница',
        6 => 'Суббота',
        7 => 'Воскресенье',
    ];

    /**
     * Получить расписание по дням недели.
     * @return array [ day => ['from' => '09:00', 'to' => '18:00'] или null если выходной ]
     */
    public static function getSchedule(): array
    {
        $result = [];
        foreach (array_keys(self::DAYS) as $day) {
            $result[$day] = null;
        }

        $connection = Application::getConnection();
        $sql = 'SELECT DAY_OF_WEEK, TIME_FROM, TIME_TO FROM ' . self::TABLE . ' ORDER BY DAY_OF_WEEK';
        $rs = $connection->query($sql);
        while ($row = $rs->fetch()) {
            $result[(int)$row['DAY_OF_WEEK']] = [
                'from' => $row['TIME_FROM'],
                'to'   => $row['TIME_TO'],
            ];
        }

        return $result;
    }

    /**
     * Сохранить расписание. Передаётся массив [ day => ['from'=>'HH:MM','to'=>'HH:MM'] или null ].
     * @param array $schedule
     * @return bool
     */
    public static function saveSchedule(array $schedule): bool
    {
        $connection = Application::getConnection();
        $connection->query('DELETE FROM ' . self::TABLE);

        foreach (array_keys(self::DAYS) as $day) {
            $slot = $schedule[$day] ?? null;
            if (!is_array($slot) || empty($slot['from']) || empty($slot['to'])) {
                continue;
            }
            $from = self::normalizeTime($slot['from']);
            $to   = self::normalizeTime($slot['to']);
            if ($from === null || $to === null) {
                continue;
            }
            $connection->query(
                "INSERT INTO " . self::TABLE . " (DAY_OF_WEEK, TIME_FROM, TIME_TO) VALUES (" . (int)$day . ", '" . $connection->getSqlHelper()->forSql($from) . "', '" . $connection->getSqlHelper()->forSql($to) . "')"
            );
        }

        return true;
    }

    private static function normalizeTime(string $value): ?string
    {
        if (preg_match('/^(\d{1,2}):(\d{2})$/', trim($value), $m)) {
            $h = (int)$m[1];
            $min = (int)$m[2];
            if ($h >= 0 && $h <= 23 && $min >= 0 && $min <= 59) {
                return sprintf('%02d:%02d', $h, $min);
            }
        }
        return null;
    }
}
