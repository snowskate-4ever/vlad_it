<?php
/**
 * Модуль «Расписание врача» (vit.doctor.schedule)
 * Управление рабочей неделей: рабочие дни, время начала и окончания.
 */

use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses(
    'vit.doctor.schedule',
    [
        'Vit\\DoctorSchedule\\ScheduleTable' => 'lib/ScheduleTable.php',
        'Vit\\DoctorSchedule\\ScheduleManager' => 'lib/ScheduleManager.php',
    ]
);
