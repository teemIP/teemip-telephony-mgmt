<?php
/*
 * @copyright   Copyright (C) 2010-2025 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

SetupWebPage::AddModule(
    __FILE__, // Path to the current file, all other file names are relative to the directory containing this file
    'teemip-endusers-devices-extended/1.0.1-dev',
    array(
        // Identification
        //
        'label' => 'End-user Devices Management Extended',
        'category' => 'business',

        // Setup
        //
        'dependencies' => array(
            'teemip-endusers-devices-adaptor/3.2.0',
            'teemip-phone-number-mgmt/1.0.0-dev',
        ),
        'mandatory' => false,
        'visible' => false,
        'auto_select' => 'SetupInfo::ModuleIsSelected("teemip-phone-number-mgmt") && SetupInfo::ModuleIsSelected("teemip-endusers-devices-adaptor")',
        'installer' => 'EndUsersDevicesExtendedInstaller',

        // Components
        //
        'datamodel' => array(
        ),
        'data.struct' => array(//'data.struct.IPAudit.xml',
        ),
        'data.sample' => array(
        ),

        // Documentation
        //
        'doc.manual_setup' => '',
        'doc.more_information' => '',

        // Default settings
        //
        'settings' => array(),
    )
);

if (!class_exists('EndUsersDevicesExtendedInstaller')) {
    // Module installation handler
    //
    class EndUsersDevicesExtendedInstaller extends ModuleInstallerAPI
    {
        /**
         * Handler called after the creation/update of the database schema
         * @param $oConfiguration Config The new configuration of the application
         * @param $sPreviousVersion string Previous version number of the module (empty string in case of first install)
         * @param $sCurrentVersion string Current version number of the module
         */
        public static function AfterDatabaseCreation(Config $oConfiguration, $sPreviousVersion, $sCurrentVersion)
        {
            // Load audit domain, categories and rules related to the module
            if (version_compare($sPreviousVersion, $sCurrentVersion, '!=')) {
                $oDataLoader = new XMLDataLoader();

                CMDBObject::SetTrackInfo("Initialization");
                $oMyChange = CMDBObject::GetCurrentChange();

                $sLang = null;
                // Try to get app. language from configuration file (app. upgrade)
                $sConfigFileName = APPCONF.'production/'.ITOP_CONFIG_FILE;
                if (file_exists($sConfigFileName)) {
                    $oFileConfig = new Config($sConfigFileName);
                    if (is_object($oFileConfig)) {
                        $sLang = str_replace(' ', '_', strtolower($oFileConfig->GetDefaultLanguage()));
                    }
                }

                // If still no language, get the default one
                if (null === $sLang) {
                    $sLang = str_replace(' ', '_', strtolower($oConfiguration->GetDefaultLanguage()));
                }

                $sModuleDir = APPROOT.'env-'.MetaModel::GetEnvironment().'/teemip-endusers-devices-extended';
                if (!is_dir($sModuleDir.'/data')) {
                    $sModuleDir = dirname(__FILE__);
                }

                $sFileName = $sModuleDir."/data/".$sLang.".data.teemip-endusers-devices-extended.xml";
                SetupLog::Info("Searching file: $sFileName");
                if (!file_exists($sFileName)) {
                    $sFileName = $sModuleDir."/data/en_us.data.teemip-endusers-devices-extended.xml";
                }
                SetupLog::Info("Loading file: $sFileName");
                $oDataLoader->StartSession($oMyChange);
                $oDataLoader->LoadFile($sFileName, false, true);
                $oDataLoader->EndSession();
            }
        }
    }
}
