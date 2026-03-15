<?php
/**
 * Админ-страница: настройка рабочей недели врача
 * Путь: /bitrix/admin/vit_doctor_schedule.php
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php';

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Vit\DoctorSchedule\ScheduleManager;

Loc::loadMessages(__FILE__);

$MODULE_ID = 'vit.doctor.schedule';
if (!Loader::includeModule($MODULE_ID)) {
    require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';
    echo Loc::getMessage('VIT_DS_ADMIN_MODULE_NOT_INSTALLED');
    require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
    die();
}

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$save = $request->getPost('save_schedule');

if ($save === 'Y' && check_bitrix_sessid()) {
    $schedule = [];
    foreach (array_keys(ScheduleManager::DAYS) as $day) {
        $enabled = $request->getPost('day_' . $day) === 'Y';
        if ($enabled) {
            $from = trim((string) $request->getPost('from_' . $day));
            $to   = trim((string) $request->getPost('to_' . $day));
            $schedule[$day] = [
                'from' => $from ?: '09:00',
                'to'   => $to   ?: '18:00',
            ];
        } else {
            $schedule[$day] = null;
        }
    }
    ScheduleManager::saveSchedule($schedule);
    LocalRedirect($request->getRequestUri());
}

$schedule = ScheduleManager::getSchedule();

$APPLICATION->SetTitle(Loc::getMessage('VIT_DS_ADMIN_TITLE'));
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';
?>

<form method="post" action="" id="vit_doctor_schedule_form">
    <?= bitrix_sessid_post() ?>
    <input type="hidden" name="save_schedule" value="Y">

    <table class="adm-detail-content-table edit-table" style="max-width: 600px;">
        <thead>
            <tr>
                <th><?= Loc::getMessage('VIT_DS_ADMIN_DAY') ?></th>
                <th><?= Loc::getMessage('VIT_DS_ADMIN_WORKING') ?></th>
                <th><?= Loc::getMessage('VIT_DS_ADMIN_TIME_FROM') ?></th>
                <th><?= Loc::getMessage('VIT_DS_ADMIN_TIME_TO') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (ScheduleManager::DAYS as $day => $dayName): ?>
                <?php
                $slot = $schedule[$day] ?? null;
                $isWorking = $slot !== null;
                $from = $isWorking ? $slot['from'] : '09:00';
                $to   = $isWorking ? $slot['to']   : '18:00';
                ?>
                <tr>
                    <td><?= htmlspecialchars($dayName) ?></td>
                    <td>
                        <input type="checkbox" name="day_<?= (int) $day ?>" value="Y" id="day_<?= (int) $day ?>"
                            <?= $isWorking ? ' checked' : '' ?>>
                    </td>
                    <td>
                        <input type="time" name="from_<?= (int) $day ?>" value="<?= htmlspecialchars($from) ?>"
                            step="300" style="width: 100px;">
                    </td>
                    <td>
                        <input type="time" name="to_<?= (int) $day ?>" value="<?= htmlspecialchars($to) ?>"
                            step="300" style="width: 100px;">
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p style="margin-top: 15px;">
        <input type="submit" name="apply" value="<?= Loc::getMessage('VIT_DS_ADMIN_SAVE') ?>" class="adm-btn-green">
    </p>
</form>

<p class="adm-info-message-wrap">
    <?= Loc::getMessage('VIT_DS_ADMIN_HINT') ?>
</p>

<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
