<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
use Bitrix\Crm\Service;
use Bitrix\Crm\Item;
\Bitrix\Main\Loader::includeModule("crm");

$factory = Service\Container::getInstance()->getFactory(1224);

$complaints = $factory->getItems([
    'filter' => ['UF_APP_COMPLAINT' => $_POST['app']]
]);

$count = 0;
foreach ($complaints as $complaint) {
    $count++;
}

if($count == 0){
    $stage = 'DT1224_56:NEW';
    if($_POST['type'] == 2) $stage = 'DT1224_56:PREPARATION';

    $item = $factory->createItem();
    $item->set('TITLE', 'Претензия по заявке "' . $_POST['app_title'] . '"');
    $item->set('STAGE_ID', $stage);
    $item->set('UF_SUM_COMPLAINT', (int)$_POST['sum']);
    $item->set('UF_APP_COMPLAINT', $_POST['app']);
    $item->set('COMPANY_ID', $_POST['company']);

    $operation = $factory->getAddOperation($item)
        ->disableCheckAccess()
        ->disableCheckFields();
    $res = $operation->launch();

    if($res->isSuccess()){
        echo 'Претензия создана успешно создана!';
    }
}else{
    echo 'Претензия по этой завке уже существует';
}