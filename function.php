<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Crm\Service\Container;

\Bitrix\Main\Loader::includeModule("crm");

\Bitrix\Main\UI\Extension::load("ui.buttons");
\Bitrix\Main\UI\Extension::load("ui.forms");
\Bitrix\Main\UI\Extension::load('ui.entity-selector');
\CJSCore::init("sidepanel");

$start = strtotime(date('Y-m-01'));
$finish = strtotime(date('Y-m-t'));

if($_GET['start'] != ''){
    $start = strtotime($_GET['start']);
}

if($_GET['finish'] != ''){
    $finish = strtotime($_GET['finish']);
}

$dayMonth = [];
for ($i = $start; $i <= $finish; $i += 86400) {
    $list = explode('.', date('d.m', $i));
    $dayMonth[] = implode('.', $list);
}

$filter = ['>=CREATED_TIME' => '01.07.2025 00:00:00', '!STAGE_ID' => 'DT1058_11:FAIL'];

if($_GET['app'] != ''){
    $filter['ID'] = explode(',', $_GET['app']);
}
if($_GET['company'] != ''){
    $filter['MYCOMPANY_ID'] = $_GET['company'];
}
if($_GET['client'] != ''){
    $filter['COMPANY_ID'] = explode(',', $_GET['client']);
}
if($_GET['carrier'] != ''){
    $filter['UF_APP_CARRIER'] = explode(',', $_GET['carrier']);
}
$filter['!UF_APP_CLIENT_PAY_RATE'] = null;
$filter['!UF_APP_CARRIER_PAY_RATE'] = null;

function listApps($dayMonth, $start, $finish, $filter)
{
    $arResult = [];
    $factory = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1058);
    $factoryDocs = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1090);
    $factoryClient = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1098);
    $factoryCarrier = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1136);
    $db = \Bitrix\Main\Application::getConnection();

    $apps = $factory->getItems([
        'order' => ['ID' => 'DESC'],
        'filter' => $filter
    ]);

    foreach ($apps as $app) {
        $appData = $app->getData();

        $client = '';
        $rsCompany = CCrmCompany::GetList(array(), ['ID' => $appData['COMPANY_ID']], ['ID', 'TITLE']);
        if ($arCompany = $rsCompany->Fetch()) {
            $client = $arCompany['TITLE'];
        }

        $carrier = '';
        $rsCompany = CCrmCompany::GetList(array(), ['ID' => $appData['UF_APP_CARRIER']], ['ID', 'TITLE']);
        if ($arCompany = $rsCompany->Fetch()) {
            $carrier = $arCompany['TITLE'];
        }

        $myCompany = '';
        if($appData['MYCOMPANY_ID'] == 6) $myCompany = 'Николь ТЭК | ИНН: 6161099591';
        if($appData['MYCOMPANY_ID'] == 1795) $myCompany = 'ИП Франчук Павел Сергеевич | ИНН: 940200353596';

        $stage = '';
        if ($appData['STAGE_ID'] == 'DT1058_11:SUCCESS') $stage = 'Перевозка завершена';
        if ($appData['STAGE_ID'] == 'DT1058_11:PREPARATION') $stage = 'Оформление документов';
        if ($appData['STAGE_ID'] == 'DT1058_11:UC_ZZCCHJ') $stage = 'На доработку';
        if ($appData['STAGE_ID'] == 'DT1058_11:UC_C1TDHR') $stage = 'Согласовано';
        if ($appData['STAGE_ID'] == 'DT1058_11:CLIENT') $stage = 'Погрузка';
        if ($appData['STAGE_ID'] == 'DT1058_11:UC_EQ2T13') $stage = 'В пути';
        if ($appData['STAGE_ID'] == 'DT1058_11:UC_3KE2QF') $stage = 'Разгрузка';
        if ($appData['STAGE_ID'] == 'DT1058_11:UC_DZD5VM') $stage = 'В работе юр. отдела';
        if ($appData['STAGE_ID'] == 'DT1058_11:FAIL') $stage = 'Заявка провалена';

        $arResult[$appData['ID']]['ID'] = $appData['ID'];
        $arResult[$appData['ID']]['LINK'] = '<a href="/page/otdel_logistiki/zayavki/type/1058/details/'.$appData['ID'].'/">'.$appData['ID'].'</a>';
        $arResult[$appData['ID']]['DATE'] = date('d.m.Y', strtotime($appData['CREATED_TIME']));
        $arResult[$appData['ID']]['STATUS'] = $stage;
        $arResult[$appData['ID']]['CLIENT'] = $client;
        $arResult[$appData['ID']]['CARRIER'] = $carrier;
        $arResult[$appData['ID']]['COMPANY'] = $myCompany;

        if ($appData['UF_APP_CLIENT_PAY_RATE'] != '') {
            $arResult[$appData['ID']]['SUM_CLIENT'] = explode('|', $appData['UF_APP_CLIENT_PAY_RATE'])[0];
        } else {
            $arResult[$appData['ID']]['SUM_CLIENT'] = 0;
        }
        if ($appData['UF_APP_CARRIER_PAY_RATE'][0] != '') {
            $arResult[$appData['ID']]['SUM_CARRIER'] = explode('|', $appData['UF_APP_CARRIER_PAY_RATE'][0])[0];
        } else {
            $arResult[$appData['ID']]['SUM_CARRIER'] = 0;
        }

        if ($appData['UF_CLIENT_DEBT'] != '') {
            $arResult[$appData['ID']]['DEBT_CLIENT'] = (int)explode('|', $appData['UF_CLIENT_DEBT'])[0];
        } else {
            if ($appData['PARENT_ID_1090'] != '') {
                $docsObj = $factoryDocs->getItems(['filter' => ['ID' => $appData['PARENT_ID_1090']]]);
                foreach ($docsObj as $doc) {
                    $docData = $doc->getData();
                    $accountClient = (int)$docData['UF_DOCS_CLIENT_CHECK'][0];
                    $res = $db->query("SELECT `ID`, `UF_CHECK_PAY_SUM` FROM b_crm_dynamic_items_1098 WHERE `ID` = {$accountClient}");
                    foreach ($res as $row) {
                        $arResult[$appData['ID']]['DEBT_CLIENT'] = (int)explode('|', $row['UF_CHECK_PAY_SUM'])[0];
                    }
                }
            } else {
                $arResult[$appData['ID']]['DEBT_CLIENT'] = $arResult[$appData['ID']]['SUM_CLIENT'];
            }
        }

        if ($appData['UF_CARRIER_DEBT'] != '') {
            $arResult[$appData['ID']]['DEBT_CARRIER'] = (int)explode('|', $appData['UF_CARRIER_DEBT'])[0];
        } else {
            if ($appData['PARENT_ID_1090'] != '') {
                $docsObj = $factoryDocs->getItems(['filter' => ['ID' => $appData['PARENT_ID_1090']]]);
                foreach ($docsObj as $doc) {
                    $docData = $doc->getData();
                    $accountCarrier = (int)$docData['UF_DOCS_CARRIER_CHECK'][0];
                    $res = $db->query("SELECT `ID`, `UF_CARRIERCHECK_PAY_LEFT` FROM b_crm_dynamic_items_1136 WHERE `ID` = {$accountCarrier}");
                    foreach ($res as $row) {
                        $arResult[$appData['ID']]['DEBT_CARRIER'] = (int)explode('|', $row['UF_CARRIERCHECK_PAY_LEFT'])[0];
                    }
                }
            } else {
                $arResult[$appData['ID']]['DEBT_CARRIER'] = $arResult[$appData['ID']]['SUM_CARRIER'];
            }
        }

        if ((int)$arResult[$appData['ID']]['DEBT_CLIENT'] < (int)$arResult[$appData['ID']]['SUM_CLIENT']) {
            $arResult[$appData['ID']]['COLOR_CLIENT'] = 'bisque';
        }
        if ((int)$arResult[$appData['ID']]['DEBT_CLIENT'] == 0) {
            $arResult[$appData['ID']]['COLOR_CLIENT'] = '#34EC83FF';
        }
        if ((int)$arResult[$appData['ID']]['DEBT_CARRIER'] < (int)$arResult[$appData['ID']]['SUM_CARRIER']) {
            $arResult[$appData['ID']]['COLOR_CARRIER'] = 'bisque';
        }
        if ((int)$arResult[$appData['ID']]['DEBT_CARRIER'] == 0) {
            $arResult[$appData['ID']]['COLOR_CARRIER'] = '#34EC83FF';
        }

        foreach ($dayMonth as $day) {
            $arResult[$appData['ID']]['DATE_PAY'][$day] = [
                'PLUS' => '',
                'MINUS' => '',
                'PREPAY' => ''
            ];
        }

        if ($appData['UF_APP_CLIENT_PAY_PREPAY'] != '') {
            $prePayApp = (int)explode('|', $appData['UF_APP_CLIENT_PAY_PREPAY'])[0];
            if ($appData['UF_APP_CLIENT_PREPAY_PLAN'] != '') {
                $datePrePay = date('d.m', strtotime($appData['UF_APP_CLIENT_PREPAY_PLAN']));
                $arResult[$appData['ID']]['DATE_PAY'][$datePrePay]['PREPAY'] = $prePayApp;
            }
        }

        $documentObj1 = $factoryDocs->getItems([
            'filter' => [
                '>=UF_DOCS_CLIENT_PAY_DAY_PLAN' => date('d.m.Y', $start),
                '<=UF_DOCS_CLIENT_PAY_DAY_PLAN' => date('d.m.Y', $finish),
                'ID' => $appData['PARENT_ID_1090']
            ]
        ]);

        $documentObj2 = $factoryDocs->getItems([
            'filter' => [
                '>=UF_DOCS_CARRIER_PAY_DAY_PLAN' => date('d.m.Y', $start),
                '<=UF_DOCS_CARRIER_PAY_DAY_PLAN' => date('d.m.Y', $finish),
                'ID' => $appData['PARENT_ID_1090']
            ]
        ]);

        $arDocs1 = [];
        foreach ($documentObj1 as $item) {
            $arDocs1[] = $item->getData();
        }

        $arDocs2 = [];
        foreach ($documentObj2 as $item) {
            $arDocs2[] = $item->getData();
        }

        $arDocs = array_merge($arDocs1, $arDocs2);

        foreach ($arDocs as $docData) {
            $accountClient = (int)$docData['UF_DOCS_CLIENT_CHECK'][0];
            $accountCarrier = (int)$docData['UF_DOCS_CARRIER_CHECK'][0];
            $dateClient = $docData['UF_DOCS_CLIENT_PAY_DAY_PLAN'];
            $dateCarrier = $docData['UF_DOCS_CARRIER_PAY_DAY_PLAN'];
            $appID = $docData['PARENT_ID_1058'];
            $nowMonth = date('m', $start);

            $clientObj = $factoryClient->getItems(['filter' => ['ID' => $accountClient]]);
            foreach ($clientObj as $cl) {
                $clientData = $cl->getData();
                if ($clientData['STAGE_ID'] != 'DT1098_21:FAIL') {
                    $arResult[$appID]['DEBT_CLIENT'] = (int)explode('|', $clientData['UF_CHECK_PAY_SUM'])[0];
                } else {
                    $arResult[$appID]['DEBT_CLIENT'] = (int)explode('|', $clientData['OPPORTUNITY_ACCOUNT'])[0];
                }
            }

            $carrierObj = $factoryCarrier->getItems(['filter' => ['ID' => $accountCarrier]]);
            foreach ($carrierObj as $cr) {
                $carrierData = $cr->getData();
                if ($carrierData['STAGE_ID'] != 'DT1136_35:FAIL') {
                    $arResult[$appID]['DEBT_CARRIER'] = (int)explode('|', $carrierData['UF_CARRIERCHECK_PAY_LEFT'])[0];
                } else {
                    $arResult[$appID]['DEBT_CARRIER'] = (int)explode('|', $carrierData['OPPORTUNITY_ACCOUNT'])[0];
                }
            }

            $dayPayClient = date('d.m', strtotime($dateClient));
            $monthPayClient = date('m', strtotime($dateClient));
//            if (date('m', $start) == $monthPayClient || date('m', $finish) == $monthPayClient) {
                $arResult[$appID]['DATE_PAY'][$dayPayClient]['PLUS'] = $arResult[$appID]['DEBT_CLIENT'];
//            }

            $dayPayCarrier = date('d.m', strtotime($dateCarrier));
            $monthPayCarrier = date('m', strtotime($dateCarrier));
//            if (date('m', $start) == $monthPayCarrier || date('m', $finish) == $monthPayCarrier) {
                $arResult[$appID]['DATE_PAY'][$dayPayCarrier]['MINUS'] = $arResult[$appID]['DEBT_CARRIER'];
//            }
        }
        foreach ($arResult[$appID]['DATE_PAY'] as $key => $item) {
            if(!in_array($key, $dayMonth)){
                unset($arResult[$appID]['DATE_PAY'][$key]);
            }
        }
    }

    return $arResult;
}

$plus = 0;
$minus = 0;
$sum = 0;
$prepay = 0;
foreach (listApps($dayMonth, $start, $finish, $filter) as $item) {
    foreach ($item['DATE_PAY'] as $key => $pay) {
        if ($pay['PLUS'] == '') $pay['PLUS'] = 0;
        if ($pay['MINUS'] == '') $pay['MINUS'] = 0;
        if ($pay['PREPAY'] == '') $pay['PREPAY'] = 0;
        $plus += $pay['PLUS'];
        $minus += $pay['MINUS'];
        $prepay += $pay['PREPAY'];
    }
}
$sum = $plus - $minus;

$arMonth = [];
for ($i = $start; $i <= $finish; $i += 86400) {
    $list = explode('.', date('m', $i));
    $arMonth[] = implode('.', $list);
}
$arMonth = array_unique($arMonth);
$arMonth = array_filter($arMonth);

$monthInput = '';
foreach ($arMonth as $item) {
    $monthInput .= $item . '|';
}