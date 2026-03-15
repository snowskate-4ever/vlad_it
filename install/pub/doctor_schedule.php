<?php
/**
 * Публичная страница: расписание врача для посетителей сайта.
 * URL: /doctor_schedule.php
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

use Bitrix\Main\Loader;
use Vit\DoctorSchedule\ScheduleManager;

$APPLICATION->SetTitle('Расписание приёма');

if (!Loader::includeModule('vit.doctor.schedule')) {
    echo '<p>Модуль расписания не установлен.</p>';
    require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
    return;
}

$schedule = ScheduleManager::getSchedule();
?>
<div class="vit-doctor-schedule" style="max-width: 500px; margin: 20px 0;">
    <h2 style="margin-bottom: 1em;">Расписание приёма</h2>
    <table class="vit-schedule-table" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #333;">
                <th style="text-align: left; padding: 8px 12px;">День недели</th>
                <th style="text-align: left; padding: 8px 12px;">Время приёма</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (ScheduleManager::DAYS as $day => $dayName):
                $slot = $schedule[$day] ?? null;
                $timeStr = $slot ? htmlspecialchars($slot['from'] . ' – ' . $slot['to']) : 'Выходной';
                ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 8px 12px;"><?= htmlspecialchars($dayName) ?></td>
                    <td style="padding: 8px 12px;"><?= $timeStr ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
