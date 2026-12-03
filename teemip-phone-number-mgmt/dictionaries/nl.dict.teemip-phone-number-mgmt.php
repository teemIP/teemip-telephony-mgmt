<?php
/*
 * @copyright   Copyright (C) 2010-2025 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//
// Class: TipPNObject
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:TipPNObject' => 'Telefoonnummerobject',
    'Class:TipPNObject+' => '',
    'Class:TipPNObject/Attribute:finalclass' => 'Uiteindelijke klasse',
    'Class:TipPNObject/Attribute:finalclass+' => 'Naam van de uiteindelijke klasse',
    'Class:TipPNObject/Attribute:org_id' => 'Organisatie',
    'Class:TipPNObject/Attribute:org_id+' => 'Organisatie waartoe het telefoonnummerobject behoort',
    'Class:TipPNObject/Attribute:org_name' => 'Naam organisatie',
    'Class:TipPNObject/Attribute:org_name+' => '',
    'Class:TipPNObject/Attribute:status' => 'Status',
    'Class:TipPNObject/Attribute:status+' => '',
    'Class:TipPNObject/Attribute:status/Value:reserved' => 'Gereserveerd',
    'Class:TipPNObject/Attribute:status/Value:reserved+' => '',
    'Class:TipPNObject/Attribute:status/Value:allocated' => 'Toegekend',
    'Class:TipPNObject/Attribute:status/Value:allocated+' => '',
    'Class:TipPNObject/Attribute:status/Value:released' => 'Vrijgegeven',
    'Class:TipPNObject/Attribute:status/Value:released+' => '',
    'Class:TipPNObject/Attribute:status/Value:unassigned' => 'Niet toegewezen',
    'Class:TipPNObject/Attribute:status/Value:unassigned+' => '',
    'Class:TipPNObject/Attribute:comment' => 'Notitie',
    'Class:TipPNObject/Attribute:comment+' => '',
    'Class:TipPNObject/Attribute:requestor_id' => 'Aanvrager',
    'Class:TipPNObject/Attribute:requestor_id+' => 'Persoon die het aanmaken van het object heeft aangevraagd',
    'Class:TipPNObject/Attribute:requestor_name' => 'Naam aanvrager',
    'Class:TipPNObject/Attribute:requestor_name+' => '',
    'Class:TipPNObject/Attribute:allocation_date' => 'Datum toekenning',
    'Class:TipPNObject/Attribute:allocation_date+' => 'Datum waarop het telefoonnummerobject is toegekend',
    'Class:TipPNObject/Attribute:release_date' => 'Datum vrijgave',
    'Class:TipPNObject/Attribute:release_date+' => 'Datum waarop het telefoonnummerobject is vrijgegeven en niet meer wordt gebruikt.',
    'Class:TipPNObject/Attribute:contacts_list' => 'Contacten',
    'Class:TipPNObject/Attribute:contacts_list+' => 'Contacten die aan het telefoonnummerobject gekoppeld zijn',
    'Class:TipPNObject/Attribute:documents_list' => 'Documenten',
    'Class:TipPNObject/Attribute:documents_list+' => 'Documenten die aan het telefoonnummerobject gekoppeld zijn',
    'Class:TipPNObject/Attribute:tickets_list' => 'Tickets',
    'Class:TipPNObject/Attribute:tickets_list+' => 'Tickets die aan het telefoonnummerobject gekoppeld zijn',
));

//
// Class: lnkContactToTipPNObject
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:lnkContactToTipPNObject' => 'Koppeling Contact / Telefoonnummerobject',
    'Class:lnkContactToTipPNObject+' => '',
    'Class:lnkContactToTipPNObject/Name' => '%1$s / %2$s',
    'Class:lnkContactToTipPNObject/Attribute:tippnobject_id' => 'Telefoonnummerobject',
    'Class:lnkContactToTipPNObject/Attribute:tippnobject_id+' => '',
    'Class:lnkContactToTipPNObject/Attribute:contact_id' => 'Contact',
    'Class:lnkContactToTipPNObject/Attribute:contact_id+' => '',
    'Class:lnkContactToTipPNObject/Attribute:contact_name' => 'Naam contact',
    'Class:lnkContactToTipPNObject/Attribute:contact_name+' => '',
));

//
// Class: lnkDocToTipPNObject
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:lnkDocToTipPNObject' => 'Koppeling Document / Telefoonnummerobject',
    'Class:lnkDocToTipPNObject+' => '',
    'Class:lnkDocToTipPNObject/Name' => '%1$s / %2$s',
    'Class:lnkDocToTipPNObject/Attribute:tippnobject_id' => 'Telefoonnummerobject',
    'Class:lnkDocToTipPNObject/Attribute:tippnobject_id+' => '',
    'Class:lnkDocToTipPNObject/Attribute:document_id' => 'Document',
    'Class:lnkDocToTipPNObject/Attribute:document_id+' => '',
    'Class:lnkDocToTipPNObject/Attribute:document_name' => 'Naam document',
    'Class:lnkDocToTipPNObject/Attribute:document_name+' => '',
));

//
// Class: lnkTipPNObjectToTicket
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:lnkTipPNObjectToTicket' => 'Koppeling Telefoonnummerobject / Ticket',
    'Class:lnkTipPNObjectToTicket+' => '',
    'Class:lnkTipPNObjectToTicket/Name' => '%1$s / %2$s',
    'Class:lnkTipPNObjectToTicket/Attribute:tippnobject_id' => 'Telefoonnummerobject',
    'Class:lnkTipPNObjectToTicket/Attribute:tippnobject_id+' => '',
    'Class:lnkTipPNObjectToTicket/Attribute:ticket_id' => 'Ticket',
    'Class:lnkTipPNObjectToTicket/Attribute:ticket_id+' => '',
    'Class:lnkTipPNObjectToTicket/Attribute:ticket_ref' => 'Referentie',
    'Class:lnkTipPNObjectToTicket/Attribute:ticket_ref+' => '',
    'Class:lnkTipPNObjectToTicket/Attribute:ticket_title' => 'Titel',
    'Class:lnkTipPNObjectToTicket/Attribute:ticket_title+' => '',
));

//
// Class: TipPNCountryCode
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:TipPNCountryCode' => 'Landnummer',
    'Class:TipPNCountryCode+' => 'Internationaal landnummer (ITU-T E.164) van een land',
    'Class:TipPNCountryCode/Name' => '%1$s (+%2$s)',
    'Class:TipPNCountryCode/Attribute:name' => 'Land',
    'Class:TipPNCountryCode/Attribute:name+' => '',
    'Class:TipPNCountryCode/Attribute:iso_code' => 'ISO-code',
    'Class:TipPNCountryCode/Attribute:iso_code+' => 'ISO 3166-1 alpha-2-code van het land',
    'Class:TipPNCountryCode/Attribute:calling_code' => 'Landnummer',
    'Class:TipPNCountryCode/Attribute:calling_code+' => 'Landnummer, zonder \'+\'',
    'Class:TipPNCountryCode/Attribute:tippnranges_list' => 'Telefoonnummerreeksen',
    'Class:TipPNCountryCode/Attribute:tippnranges_list+' => 'Telefoonnummerreeksen die tot het land behoren',
    'Class:TipPNCountryCode/UniquenessRule:no_duplicate_name' => 'Dit land bestaat al',
    'Class:TipPNCountryCode/UniquenessRule:no_duplicate_iso_code' => 'Deze ISO-code wordt al door een ander land gebruikt',
));

//
// Class: TipPNRange
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:TipPNRange' => 'Telefoonnummerreeks',
	'Class:TipPNRange+' => '',
	'Class:TipPNRange:baseinfo' => 'Algemene informatie',
    'Class:TipPNRange:delegationinfo' => 'Delegatie-informatie',
	'Class:TipPNRange:numberinginfo' => 'Nummeringsinformatie',
    'Class:TipPNRange:DelegatedToChild' => '<delegation_highlight>Gedelegeerd aan organisatie: </delegation_highlight>%1$s',
    'Class:TipPNRange:DelegatedFromParent' => '<delegation_highlight>Gedelegeerd vanuit organisatie: </delegation_highlight>%1$s',
	'Class:TipPNRange/Attribute:name' => 'Naam',
	'Class:TipPNRange/Attribute:name+' => '',
    'Class:TipPNRange/Attribute:parent_org_id' => 'Gedelegeerd vanuit',
    'Class:TipPNRange/Attribute:parent_org_id+' => 'Organisatie van waaruit de telefoonnummerreeks is gedelegeerd',
    'Class:TipPNRange/Attribute:parent_org_name' => 'Naam delegerende organisatie',
    'Class:TipPNRange/Attribute:parent_org_name+' => 'Naam van de organisatie van waaruit de telefoonnummerreeks is gedelegeerd',
    'Class:TipPNRange/Attribute:parent_id' => 'Bovenliggende reeks',
    'Class:TipPNRange/Attribute:parent_id+' => 'Bovenliggende telefoonnummerreeks waartoe de reeks behoort',
    'Class:TipPNRange/Attribute:parent_name' => 'Naam bovenliggende reeks',
    'Class:TipPNRange/Attribute:parent_name+' => '',
    'Class:TipPNRange/Attribute:tippncountrycode_id' => 'Land',
    'Class:TipPNRange/Attribute:tippncountrycode_id+' => 'Land waartoe de reeks behoort. Dit bepaalt het landnummer van de nummers.',
    'Class:TipPNRange/Attribute:tippncountrycode_name' => 'Naam land',
    'Class:TipPNRange/Attribute:tippncountrycode_name+' => '',
    'Class:TipPNRange/Attribute:calling_code' => 'Landnummer',
    'Class:TipPNRange/Attribute:calling_code+' => '',
	'Class:TipPNRange/Attribute:firstnumber' => 'Eerste nummer',
	'Class:TipPNRange/Attribute:firstnumber+' => 'Eerste nummer van de reeks in internationaal E.164-formaat (bijv. +33123456789)',
    'Class:TipPNRange/Attribute:lastnumber' => 'Laatste nummer',
    'Class:TipPNRange/Attribute:lastnumber+' => 'Laatste nummer van de reeks in internationaal E.164-formaat (bijv. +33123456789)',
    'Class:TipPNRange/Attribute:occupancy' => 'Geregistreerde nummers',
    'Class:TipPNRange/Attribute:occupancy+' => 'Percentage telefoonnummerobjecten in de reeks',
    'Class:TipPNRange/Attribute:tipphonenumbers_list' => 'Telefoonnummers',
    'Class:TipPNRange/Attribute:tipphonenumbers_list+' => 'Alle telefoonnummers die tot de reeks behoren',
    'Class:TipPNRange/UniquenessRule:no_duplicate_name' => 'Dezelfde naam bestaat al in de organisatie: duplicaten zijn niet toegestaan.',
    'Class:TipPNRange/UniquenessRule:no_duplicate_range' => 'Dezelfde nummerreeks bestaat al in de organisatie: duplicaten zijn niet toegestaan',
));

//
// Class: TipPhoneNumber
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:TipPhoneNumber' => 'Telefoonnummer',
    'Class:TipPhoneNumber+' => '',
    'Class:TipPhoneNumber:baseinfo' => 'Algemene informatie',
    'Class:TipPhoneNumber:numberinfo' => 'Nummerinformatie',
    'Class:TipPhoneNumber/Attribute:tippnrange_id' => 'Telefoonnummerreeks',
    'Class:TipPhoneNumber/Attribute:tippnrange_id+' => '',
    'Class:TipPhoneNumber/Attribute:tippnrange_name' => 'Naam van de reeks',
    'Class:TipPhoneNumber/Attribute:tippnrange_name+' => '',
    'Class:TipPhoneNumber/Attribute:number' => 'Nummer',
    'Class:TipPhoneNumber/Attribute:number+' => 'Nummer in internationaal E.164-formaat (bijv. +33123456789)',
    'Class:TipPhoneNumber/Attribute:tippnextensions_list' => 'Toestelnummers',
    'Class:TipPhoneNumber/Attribute:tippnextensions_list+' => 'Alle toestelnummers die aan dit nummer gekoppeld zijn',
    'Class:TipPhoneNumber/UniquenessRule:no_duplicate_number' => 'Dit nummer bestaat al in de organisatie',
    'Class:TipPhoneNumber/Tab:ci_list' => 'CI\'s',
    'Class:TipPhoneNumber/Tab:ci_list+' => 'Lijst van CI\'s die dit telefoonnummer gebruiken',
    'Class:TipPhoneNumber/Tab:ci_list_class' => '%1$s-objecten die dit telefoonnummer gebruiken',
));

//
// Class: TipPNExtension
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:TipPNExtension' => 'Toestelnummer',
    'Class:TipPNExtension+' => '',
    'Class:TipPNExtension/Name' => '%1$s - %2$s',
    'Class:TipPNExtension:baseinfo' => 'Algemene informatie',
    'Class:TipPNExtension:numberinfo' => 'Informatie toestelnummer',
    'Class:TipPNExtension/Attribute:tipphonenumber_id' => 'Telefoonnummer',
    'Class:TipPNExtension/Attribute:tipphonenumber_id+' => '',
    'Class:TipPNExtension/Attribute:tipphonenumber_number' => 'Telefoonnummer',
    'Class:TipPNExtension/Attribute:tipphonenumber_number+' => '',
    'Class:TipPNExtension/Attribute:code' => 'Code',
    'Class:TipPNExtension/Attribute:code+' => '',
));

//
// Menus & actions
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Menu:TipTelephonyManagement' => 'Telefoniebeheer',
    'Menu:TipTelephonyManagement+' => '',
    'Menu:TipTelephonySpace' => 'Nummerruimte',
    'Menu:TipTelephonySpace+' => '',
    'Menu:NewTipPNObject' => 'Nieuw telefoonnummerobject',
    'Menu:NewTipPNObject+' => 'Een nieuw telefoonnummerobject aanmaken',
    'Menu:SearchTipPNObject' => 'Telefoonnummerobjecten zoeken',
    'Menu:SearchTipPNObject+' => '',
    'Menu:TipPNRange' => 'Telefoonnummerreeksen',
    'Menu:TipPNRange+' => '',
    'Menu:TipPhoneNumber' => 'Telefoonnummers',
    'Menu:TipPhoneNumber+' => '',
    'Menu:TipPNExtension' => 'Toestelnummers',
    'Menu:TipPNExtension+' => '',
    'Menu:TipTelephonySpace:PNObjects' => 'Telefoonnummers',
    'Menu:PNMgmt:Typology' => 'Telefonietypologieën',

//
// Management of PNRanges
//
    // Creation Management
    'UI:PNManagement:Action:New:Domain:NameCollision' => 'Domeinnaam bestaat al!',
    'UI:PNManagement:Action:New:TipPhoneNumber:NotE164' => '%1$s is geen geldig internationaal nummer. Verwacht formaat: +<landnummer><nummer> (bijv. +33123456789)',
    'UI:PNManagement:Action:New:TipPhoneNumber:NotInRange' => 'Nummer %1$s behoort niet tot reeks %2$s (%3$s - %4$s)',
    'UI:PNManagement:Action:New:TipPNRange:NotSameLength' => 'Het eerste en het laatste nummer van de reeks moeten hetzelfde aantal cijfers hebben',
    'UI:PNManagement:Action:New:TipPNRange:WrongCallingCode' => 'Nummers van de reeks moeten beginnen met +%1$s, het landnummer van %2$s',
    'UI:PNManagement:Action:New:TipPNRange:NotSameCountryAsParent' => 'De reeks moet tot hetzelfde land behoren als de bovenliggende reeks: %1$s',
    'UI:PNManagement:Action:New:TipPNRange:Reverted' => 'Het eerste nummer van de reeks moet kleiner zijn dan het laatste',
    'UI:PNManagement:Action:New:TipPNRange:NotInParent' => 'De reeks moet volledig binnen de bovenliggende reeks vallen: %1$s - %2$s',
    'UI:PNManagement:Action:New:TipPNRange:Collision0' => 'De reeks bestaat al',
    'UI:PNManagement:Action:New:TipPNRange:Collision1' => 'Het eerste nummer van de reeks overlapt met een andere reeks',
    'UI:PNManagement:Action:New:TipPNRange:Collision2' => 'Het laatste nummer van de reeks overlapt met een andere reeks',
    'UI:PNManagement:Action:Delegate:TipPNRange:ConflictWithDelegatedBlockFromOtherOrg' => 'De reeks bevat een reeks die vanuit een andere organisatie is gedelegeerd',

    // Display tree of PNRanges
    'UI:PNManagement:Action:DisplayTree:TipPNRange' => 'Boomstructuur weergeven',
    'UI:PNManagement:Action:DisplayTree:TipPNRange+' => '',
    'UI:IPManagement:Action:DisplayTree:TipPNRange:OrgName' => 'Organisatie %1$s',
    'UI:IPManagement:Action:DisplayTree:TipPNRange:PageTitle_Class' => 'Telefoonnummerreeksen',
    'UI:IPManagement:Action:DisplayTree:TipPNRange:Title_Class' => 'Telefoonnummerreeksen',

    // Display pointers to previous and next PNRanges
    'UI:PNManagement:Action:DisplayPrevious:TipPNRange' => 'Vorige',
    'UI:PNManagement:Action:DisplayNext:TipPNRange' => 'Volgende',

    // Display pointers to previous and next PhoneNumbers
    'UI:PNManagement:Action:DisplayPrevious:TipPhoneNumber' => 'Vorige',
    'UI:PNManagement:Action:DisplayNext:TipPhoneNumber' => 'Volgende',

    // Allocate PhoneNumbers to CIs
    'UI:PNManagement:Action:Allocate:TipPhoneNumber' => 'Nummer aan CI toekennen',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:PageTitle_Object_Class' => 'Telefoonnummer toekennen',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:Done' => '%1$s %2$s is toegekend.',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:Class' => 'Doelklasse',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:CI' => 'Functioneel CI',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:PNAttribute' => 'Telefoonnummerattribuut',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:NoCI' => 'Er zijn in deze organisatie geen CI\'s met telefoonnummerattributen aanwezig!',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:CannotBeAllocated' => 'Nummer kan niet worden toegekend: %1$s',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:NumberAlreadyAllocated' => 'Nummer is al toegekend!',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:WrongAttribute' => 'Het geselecteerde attribuut is geen telefoonnummerattribuut van de geselecteerde klasse!',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:CIDoesNotExist' => 'Het functionele CI bestaat niet in de organisatie van het nummer!',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:CINotModifiable' => 'Je mag CI %1$s niet wijzigen!',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:AttributeIsReadOnly' => 'Het telefoonnummerattribuut van CI %1$s is alleen-lezen!',
    'UI:PNManagement:Action:Allocate:TipPhoneNumber:AttributeIsSynchronized' => 'Het telefoonnummerattribuut van CI %1$s wordt beheerd door een synchronisatie!',

    // Un-allocate PhoneNumbers from CIs
    'UI:PNManagement:Action:UnAllocate:TipPhoneNumber' => 'Toekenning van nummer aan alle CI\'s opheffen',
    'UI:PNManagement:Action:UnAllocate:TipPhoneNumber:PageTitle_Object_Class' => 'Toekenning van telefoonnummer opheffen',
    'UI:PNManagement:Action:UnAllocate:TipPhoneNumber:Done' => 'Toekenning van %1$s %2$s is opgeheven.',
    'UI:PNManagement:Action:UnAllocate:TipPhoneNumber:CannotBeUnallocated' => 'Toekenning van nummer kan niet worden opgeheven: %1$s',
    'UI:PNManagement:Action:UnAllocate:TipPhoneNumber:NumberNotAllocated' => 'Nummer is niet toegekend!',
    'UI:PNManagement:Action:UnAllocate:TipPhoneNumber:AttributeIsReadOnly' => 'Nummer is gekoppeld aan een alleen-lezen attribuut van CI %1$s!',
    'UI:PNManagement:Action:UnAllocate:TipPhoneNumber:AttributeIsSynchronized' => 'Nummer is gekoppeld aan een attribuut van CI %1$s dat door een synchronisatie wordt beheerd!',
    'UI:PNManagement:Action:UnAllocate:TipPhoneNumber:AttributeIsMandatory' => 'Nummer is gekoppeld aan een verplicht attribuut van CI %1$s!',


    'UI:PNManagement:Action:DisplayList:TipPNRange' => 'Lijst weergeven',
    'UI:PNManagement:Action:DisplayList:TipPNRange+' => '',
    'UI:IPManagement:Action:DisplayList:TipPNRange:PageTitle_Class' => 'Telefoonnummerreeksen',
    'UI:PNManagement:Action:DisplayList:TipPNRange:Title_Class' => 'Telefoonnummerreeksen',

));
