<?php

use Bitrix\Main\EventManager;
use Bitrix\Main\ModuleManager;

class academy_cprop extends CModule
{
    public $MODULE_ID = 'academy.cprop';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME = 'Academy: комплексное свойство';
    public $MODULE_DESCRIPTION = 'Комплексное свойство инфоблока и комплексное пользовательское поле';
    public $PARTNER_NAME = 'Academy';
    public $PARTNER_URI = 'https://example.com';

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
    }

    public function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->installEvents();
    }

    public function DoUninstall()
    {
        $this->UnInstallEvents();
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function installEvents(): void
    {
        EventManager::getInstance()->registerEventHandler(
            'iblock',
            'OnIBlockPropertyBuildList',
            $this->MODULE_ID,
            'Academy\\CProp\\Property',
            'getUserTypeDescription',
        );
    }

    public function uninstallEvents(): void
    {
        EventManager::getInstance()->unRegisterEventHandler(
            'iblock',
            'OnIBlockPropertyBuildList',
            $this->MODULE_ID,
            'Academy\\Cprop\\Property',
            'getUserTypeDescription',
        );
    }
}
