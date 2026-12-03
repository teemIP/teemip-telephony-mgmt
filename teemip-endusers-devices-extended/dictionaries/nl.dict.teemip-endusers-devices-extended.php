<?php
/*
 * @copyright   Copyright (C) 2010-2025 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//
// Class: TipSimCard
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:TipSimCard' => 'SIM-kaart',
    'Class:TipSimCard+' => 'SIM-kaart die aan een fysiek apparaat gekoppeld kan worden, zoals een mobiele telefoon, tablet, PC...',
    'TipSimCard:baseinfo' => 'Algemene informatie',
    'TipSimCard:techinfo' => 'Technische informatie',
    'TipSimCard:date' => 'Datums',
    'TipSimCard:otherinfo' => 'Overige informatie',
    'Class:TipSimCard/Attribute:format' => 'Formaat',
    'Class:TipSimCard/Attribute:format+' => '',
    'Class:TipSimCard/Attribute:format/Value:full' => 'Volledig formaat',
    'Class:TipSimCard/Attribute:format/Value:full+' => '1FF',
    'Class:TipSimCard/Attribute:format/Value:mini' => 'Mini-SIM',
    'Class:TipSimCard/Attribute:format/Value:mini+' => '2FF',
    'Class:TipSimCard/Attribute:format/Value:micro' => 'Micro-SIM',
    'Class:TipSimCard/Attribute:format/Value:micro+' => '3FF',
    'Class:TipSimCard/Attribute:format/Value:nano' => 'Nano-SIM',
    'Class:TipSimCard/Attribute:format/Value:nano+' => '4FF',
    'Class:TipSimCard/Attribute:format/Value:esim' => 'Ingebouwde SIM',
    'Class:TipSimCard/Attribute:format/Value:esim+' => 'eSIM',
    'Class:TipSimCard/Attribute:format/Value:full_to_micro' => 'Volledig formaat, uit te breken tot micro',
    'Class:TipSimCard/Attribute:format/Value:full_to_nano' => 'Volledig formaat, uit te breken tot nano',
    'Class:TipSimCard/Attribute:format/Value:micro_to_nano' => 'Micro-SIM, uit te breken tot nano',
    'Class:TipSimCard/Attribute:iccid' => 'ICCID',
    'Class:TipSimCard/Attribute:iccid+' => 'ICCID-code of nummer van de SIM-kaart',
    'Class:TipSimCard/Attribute:carrier_id' => 'Provider',
    'Class:TipSimCard/Attribute:carrier_id+' => '',
    'Class:TipSimCard/Attribute:tipphonenumber_id' => 'Telefoonnummer',
    'Class:TipSimCard/Attribute:tipphonenumber_id+' => 'Het telefoonnummer dat aan de SIM-kaart gekoppeld is',
    'Class:TipSimCard/Attribute:tipphonenumber' => 'Telefoonnummer',
    'Class:TipSimCard/Attribute:tipphonenumber+' => '',
    'Class:TipSimCard/Attribute:pin' => 'PIN',
    'Class:TipSimCard/Attribute:pin+' => 'Primaire PIN-code van de SIM-kaart - getal van 4 tot 8 cijfers',
    'Class:TipSimCard/Attribute:pin2' => 'PIN 2',
    'Class:TipSimCard/Attribute:pin2+' => 'Secundaire PIN-code van de SIM-kaart - getal van 4 tot 8 cijfers',
    'Class:TipSimCard/Attribute:puk' => 'PUK',
    'Class:TipSimCard/Attribute:puk+' => 'Primaire PUK-code van de SIM-kaart - getal van 8 cijfers',
    'Class:TipSimCard/Attribute:puk2' => 'PUK 2',
    'Class:TipSimCard/Attribute:puk2+' => 'Secundaire PUK-code van de SIM-kaart - getal van 8 cijfers',
    'Class:TipSimCard/Attribute:contact_id' => 'Hoofdcontact',
    'Class:TipSimCard/Attribute:contact_id+' => 'De persoon of het team dat de SIM-kaart gebruikt',
    'Class:TipSimCard/Attribute:physicaldevice_id' => 'Hostapparaat',
    'Class:TipSimCard/Attribute:physicaldevice_id+' => 'Mobiele telefoon, PC of tablet waarin de SIM-kaart zit',
    'Class:TipSimCard/Attribute:physicaldevice_name' => 'Naam van het fysieke apparaat',
    'Class:TipSimCard/Attribute:physicaldevice_name+' => '',
    'Class:TipSimCard/Attribute:physicalinterface_id' => 'Host-interface',
    'Class:TipSimCard/Attribute:physicalinterface_id+' => 'Interface waarin de SIM-kaart geplaatst is',
    'Class:TipSimCard/Attribute:physicalinterface_name' => 'Naam van de fysieke interface',
    'Class:TipSimCard/Attribute:physicalinterface_name+' => '',
));

//
// Class: TelephonyCI
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:TelephonyCI/Attribute:tipphonenumber_id' => 'Telefoonnummer',
    'Class:TelephonyCI/Attribute:tipphonenumber_id+' => 'Het telefoonnummer dat aan dit CI gekoppeld is',
    'Class:TelephonyCI/Attribute:phonenumber' => 'Telefoonnummer',
    'Class:TelephonyCI/Attribute:phonenumber+' => '',
    'TelephonyCI:baseinfo' => 'Algemene informatie',
    'TelephonyCI:hwinfo' => 'Hardware-informatie',
    'TelephonyCI:date' => 'Datums',
    'TelephonyCI:techinfo' => 'Technische informatie',
));

//
// Class: MobilePhone
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:MobilePhone/Attribute:tipsimcard_format' => 'Formaat SIM-kaart',
    'Class:MobilePhone/Attribute:tipsimcard_format+' => '',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:full' => 'Volledig formaat',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:full+' => '1FF',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:mini' => 'Mini-SIM',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:mini+' => '2FF',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:micro' => 'Micro-SIM',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:micro+' => '3FF',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:nano' => 'Nano-SIM',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:nano+' => '4FF',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:esim' => 'Ingebouwde SIM',
    'Class:MobilePhone/Attribute:tipsimcard_format/Value:esim+' => 'eSIM',
    'Class:MobilePhone/Attribute:tipsimcard1_id' => 'SIM-kaart #1',
    'Class:MobilePhone/Attribute:tipsimcard1_id+' => 'Primaire SIM-kaart van de telefoon',
    'Class:MobilePhone/Attribute:tipsimcard1_name' => 'Naam van de primaire SIM-kaart',
    'Class:MobilePhone/Attribute:tipsimcard1_name+' => '',
    'Class:MobilePhone/Attribute:tipsimcard2_id' => 'SIM-kaart #2',
    'Class:MobilePhone/Attribute:tipsimcard2_id+' => 'Secundaire SIM-kaart van de telefoon',
    'Class:MobilePhone/Attribute:tipsimcard2_name' => 'Naam van de secundaire SIM-kaart',
    'Class:MobilePhone/Attribute:tipsimcard2_name+' => '',
));

//
// Class: PC
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:PC/Attribute:tipsimcard_format' => 'Formaat SIM-kaart',
    'Class:PC/Attribute:tipsimcard_format+' => '',
    'Class:PC/Attribute:tipsimcard_format/Value:full' => 'Volledig formaat',
    'Class:PC/Attribute:tipsimcard_format/Value:full+' => '1FF',
    'Class:PC/Attribute:tipsimcard_format/Value:mini' => 'Mini-SIM',
    'Class:PC/Attribute:tipsimcard_format/Value:mini+' => '2FF',
    'Class:PC/Attribute:tipsimcard_format/Value:micro' => 'Micro-SIM',
    'Class:PC/Attribute:tipsimcard_format/Value:micro+' => '3FF',
    'Class:PC/Attribute:tipsimcard_format/Value:nano' => 'Nano-SIM',
    'Class:PC/Attribute:tipsimcard_format/Value:nano+' => '4FF',
    'Class:PC/Attribute:tipsimcard_format/Value:esim' => 'Ingebouwde SIM',
    'Class:PC/Attribute:tipsimcard_format/Value:esim+' => 'eSIM',
    'Class:PC/Attribute:tipsimcard_id' => 'SIM-kaart',
    'Class:PC/Attribute:tipsimcard_id+' => 'SIM-kaart van de PC',
    'Class:PC/Attribute:tipsimcard_name' => 'Naam van de SIM-kaart',
    'Class:PC/Attribute:tipsimcard_name+' => '',
));

//
// Class: Tablet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:Tablet/Attribute:tipsimcard_format' => 'Formaat SIM-kaart',
    'Class:Tablet/Attribute:tipsimcard_format+' => '',
    'Class:Tablet/Attribute:tipsimcard_format/Value:full' => 'Volledig formaat',
    'Class:Tablet/Attribute:tipsimcard_format/Value:full+' => '1FF',
    'Class:Tablet/Attribute:tipsimcard_format/Value:mini' => 'Mini-SIM',
    'Class:Tablet/Attribute:tipsimcard_format/Value:mini+' => '2FF',
    'Class:Tablet/Attribute:tipsimcard_format/Value:micro' => 'Micro-SIM',
    'Class:Tablet/Attribute:tipsimcard_format/Value:micro+' => '3FF',
    'Class:Tablet/Attribute:tipsimcard_format/Value:nano' => 'Nano-SIM',
    'Class:Tablet/Attribute:tipsimcard_format/Value:nano+' => '4FF',
    'Class:Tablet/Attribute:tipsimcard_format/Value:esim' => 'Ingebouwde SIM',
    'Class:Tablet/Attribute:tipsimcard_format/Value:esim+' => 'eSIM',
    'Class:Tablet/Attribute:tipsimcard_id' => 'SIM-kaart',
    'Class:Tablet/Attribute:tipsimcard_id+' => 'SIM-kaart van de tablet',
    'Class:Tablet/Attribute:tipsimcard_name' => 'Naam van de SIM-kaart',
    'Class:Tablet/Attribute:tipsimcard_name+' => '',
    'Tablet:baseinfo' => 'Algemene informatie',
    'Tablet:hwinfo' => 'Hardware-informatie',
    'Tablet:date' => 'Datums',
    'Tablet:techinfo' => 'Technische informatie',
));

//
// Class: Peripheral
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:Peripheral/Attribute:tipsimcard_format' => 'Formaat SIM-kaart',
    'Class:Peripheral/Attribute:tipsimcard_format+' => '',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:full' => 'Volledig formaat',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:full+' => '1FF',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:mini' => 'Mini-SIM',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:mini+' => '2FF',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:micro' => 'Micro-SIM',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:micro+' => '3FF',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:nano' => 'Nano-SIM',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:nano+' => '4FF',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:esim' => 'Ingebouwde SIM',
    'Class:Peripheral/Attribute:tipsimcard_format/Value:esim+' => 'eSIM',
    'Class:Peripheral/Attribute:tipsimcard_id' => 'SIM-kaart',
    'Class:Peripheral/Attribute:tipsimcard_id+' => 'SIM-kaart van het randapparaat',
    'Class:Peripheral/Attribute:tipsimcard_name' => 'Naam van de SIM-kaart',
    'Class:Peripheral/Attribute:tipsimcard_name+' => '',
    'Peripheral:baseinfo' => 'Algemene informatie',
    'Peripheral:hwinfo' => 'Hardware-informatie',
    'Peripheral:date' => 'Datums',
    'Peripheral:techinfo' => 'Technische informatie',
));

//
// Class: NetworkDevice
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:NetworkDevice/Attribute:tipsimcard_format' => 'Formaat SIM-kaart',
    'Class:NetworkDevice/Attribute:tipsimcard_format+' => '',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:full' => 'Volledig formaat',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:full+' => '1FF',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:mini' => 'Mini-SIM',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:mini+' => '2FF',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:micro' => 'Micro-SIM',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:micro+' => '3FF',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:nano' => 'Nano-SIM',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:nano+' => '4FF',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:esim' => 'Ingebouwde SIM',
    'Class:NetworkDevice/Attribute:tipsimcard_format/Value:esim+' => 'eSIM',
    'Class:NetworkDevice/Attribute:tipsimcard_id' => 'SIM-kaart',
    'Class:NetworkDevice/Attribute:tipsimcard_id+' => 'SIM-kaart van het netwerkapparaat',
    'Class:NetworkDevice/Attribute:tipsimcard_name' => 'Naam van de SIM-kaart',
    'Class:NetworkDevice/Attribute:tipsimcard_name+' => '',
));

//
// Menus & actions
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Menu:TelefonySpace:TelephonyDevices' => 'Telefonieapparaten',
    'Menu:TelefonySpace:DevicesWithSIM' => 'Apparaten met een SIM-kaart',
    'Title:DevicesWithSIM:NetworkDevice' => 'Netwerkapparaten',
    'Title:DevicesWithSIM:PC' => 'PC\'s',
    'Title:DevicesWithSIM:Peripheral' => 'Randapparatuur',
    'Title:DevicesWithSIM:Tablet' => 'Tablets',

    // SIM card checks
    'UI:EndusersDevicesExtended:Action:New:TipSimCard:WrongPhysicalDevice' => 'Het geselecteerde apparaat kan geen SIM-kaart bevatten',
    'UI:EndusersDevicesExtended:Action:New:TipSimCard:IncompatibleSIMs' => 'Het formaat van de SIM-kaart is niet compatibel met het SIM-kaartformaat van het apparaat',
));

