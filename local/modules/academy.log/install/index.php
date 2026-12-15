<?php

use Bitrix\Main\ModuleManager;

class academy_log extends CModule
{
    public $MODULE_ID = 'academy.log';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME = 'Academy: task 5';
    public $MODULE_DESCRIPTION = 'Пишет журнал изменений элементов инфоблоков и чистит старые записи';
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
        $this->installAgents();
    }

    public function DoUninstall()
    {
        $this->unInstallAgents();
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function installAgents()
    {
        CAgent::AddAgent(
            'academyLogAgent();',
            $this->MODULE_ID,
            'N',
            3600,
            '',
            'Y',
            '',
            100,
            false,
            false
        );
    }

    public function unInstallAgents()
    {
        CAgent::RemoveAgent('academyLogAgent();', $this->MODULE_ID);
    }
}
