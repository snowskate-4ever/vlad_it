<?php
/**
 * Установщик модуля vit.doctor.schedule
 */

use Bitrix\Main\Application;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class vit_doctor_schedule extends CModule
{
    public $MODULE_ID = 'vit.doctor.schedule';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';
        $this->MODULE_VERSION      = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME         = Loc::getMessage('VIT_DOCTOR_SCHEDULE_MODULE_NAME');
        $this->MODULE_DESCRIPTION  = Loc::getMessage('VIT_DOCTOR_SCHEDULE_MODULE_DESC');
        $this->PARTNER_NAME        = Loc::getMessage('VIT_DOCTOR_SCHEDULE_PARTNER_NAME');
        $this->PARTNER_URI         = Loc::getMessage('VIT_DOCTOR_SCHEDULE_PARTNER_URI');
    }

    public function DoInstall(): bool
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallDB();
        $this->InstallEvents();
        $this->InstallFiles();
        return true;
    }

    public function DoUninstall(): bool
    {
        $this->UnInstallFiles();
        $this->UnInstallEvents();
        $this->UnInstallDB();
        ModuleManager::unRegisterModule($this->MODULE_ID);
        return true;
    }

    public function InstallDB(): bool
    {
        $connection = Application::getConnection();
        $sql = "
            CREATE TABLE IF NOT EXISTS b_vit_doctor_schedule (
                ID INT AUTO_INCREMENT NOT NULL,
                DAY_OF_WEEK TINYINT NOT NULL COMMENT '1=Пн..7=Вс',
                TIME_FROM VARCHAR(5) NOT NULL DEFAULT '09:00',
                TIME_TO VARCHAR(5) NOT NULL DEFAULT '18:00',
                PRIMARY KEY (ID),
                UNIQUE KEY UX_DAY (DAY_OF_WEEK)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Рабочая неделя врача';
        ";
        $connection->query($sql);
        return true;
    }

    public function UnInstallDB(): bool
    {
        $connection = Application::getConnection();
        $connection->query("DROP TABLE IF EXISTS b_vit_doctor_schedule");
        Option::delete($this->MODULE_ID);
        return true;
    }

    public function InstallEvents(): bool
    {
        return true;
    }

    public function UnInstallEvents(): bool
    {
        return true;
    }

    public function InstallFiles(): bool
    {
        CopyDirFiles(
            __DIR__ . '/admin',
            Application::getDocumentRoot() . '/bitrix/admin',
            true,
            true
        );
        CopyDirFiles(
            __DIR__ . '/pub',
            Application::getDocumentRoot(),
            true,
            true
        );
        return true;
    }

    public function UnInstallFiles(): bool
    {
        DeleteDirFilesEx('/bitrix/admin/vit_doctor_schedule.php');
        DeleteDirFilesEx('/bitrix/admin/lang/ru/vit_doctor_schedule.php');
        DeleteDirFilesEx('/doctor_schedule.php');
        return true;
    }

    public function GetModuleRightList(): array
    {
        return [
            'reference_id' => ['D', 'R', 'W'],
            'reference'    => [
                '[D] ' . Loc::getMessage('VIT_DOCTOR_SCHEDULE_RIGHT_DENIED'),
                '[R] ' . Loc::getMessage('VIT_DOCTOR_SCHEDULE_RIGHT_READ'),
                '[W] ' . Loc::getMessage('VIT_DOCTOR_SCHEDULE_RIGHT_WRITE'),
            ],
        ];
    }
}
