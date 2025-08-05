<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php'); ?>
<? include "./function.php"; ?>
<!doctype html>
<html lang="en">
<head>
    <title><? $APPLICATION->SetTitle('Платежный календарь') ?></title>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="./css/main.css" rel="stylesheet"/>
</head>
<body>
<input type="hidden" value="<?= $monthInput ?>" id="month_input">
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <form method="get" class="form mb-3">
                <div class="ui-ctl ui-ctl-textbox">
                    <input type="text" class="ui-ctl-element" name="app" id="app"
                           <? if ($_GET['app'] != ''): ?>value="<?= $_GET['app'] ?>"<? endif; ?> placeholder="Заявка">
                </div>
                <div class="ui-ctl ui-ctl-textbox">
                    <select class="ui-ctl-element form-select" name="company">
                        <option selected value="">Выберите компанию</option>
                        <option <? if ($_GET['company'] == '6'): ?> selected <? endif; ?> value="6">Николь ТЭК | ИНН:
                            6161099591
                        </option>
                        <option <? if ($_GET['company'] == '1795'): ?> selected <? endif; ?> value="1795">ИП Франчук
                            Павел Сергеевич | ИНН: 940200353596
                        </option>
                    </select>
                </div>
                <div class="ui-ctl ui-ctl-textbox">
                    <input type="text" class="ui-ctl-element" name="client" id="client"
                           <? if ($_GET['client'] != ''): ?>value="<?= $_GET['client'] ?>"<? endif; ?>
                           placeholder="Заказчик">
                </div>
                <div class="ui-ctl ui-ctl-textbox">
                    <input type="text" class="ui-ctl-element" name="carrier" id="carrier"
                           <? if ($_GET['carrier'] != ''): ?>value="<?= $_GET['carrier'] ?>"<? endif; ?>
                           placeholder="Перевозчик">
                </div>
                <div class="grid_form">
                    <div class="ui-ctl ui-ctl-textbox">
                        <input type="date" class="ui-ctl-element" name="start" id="start" value="<?=$_GET['start']?>">
                    </div>
                    <span>-</span>
                    <div class="ui-ctl ui-ctl-textbox">
                        <input type="date" class="ui-ctl-element" name="finish" id="finish" value="<?=$_GET['finish']?>">
                    </div>
                </div>
                <button type="submit" class="ui-btn ui-btn-success">Применить</button>
                <a href="/local/test/debts_report/" class="ui-btn ui-btn-danger">Сбросить</a>
            </form>
            <div class="itog add">Планируемые поступления: <b><?= number_format($plus, 0, '', ' ') ?> руб.</b></div>
            <div class="itog back">Планируемые оплаты: <b><?= number_format($minus, 0, '', ' ') ?> руб.</b></div>
            <div class="itog prepay">Планируемые предоплаты заказчика: <b><?= number_format($prepay, 0, '', ' ') ?>
                    руб.</b></div>
            <div class="itog sum">Итог: <b><?= number_format($sum, 0, '', ' ') ?> руб.</b></div>
            <div class="table-responsive table-scroll mt-3" data-mdb-perfect-scrollbar="true">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                    <tr>
                        <th class="align-middle">№ заявки</th>
                        <th class="align-middle">Дата</th>
                        <th class="align-middle">Статус</th>
                        <th class="align-middle">Компания</th>
                        <th class="align-middle">Заказчик</th>
                        <th class="align-middle">Перевозчик</th>
                        <th class="align-middle">
                            <div>Ставка заказчика</div>
                            <div class="sum_client"></div>
                        </th>
                        <th class="align-middle">
                            <div>Ставка перевозчика</div>
                            <div class="sum_carrier"></div>
                        </th>
                        <th class="align-middle">
                            <div>Долг заказчика</div>
                            <div class="debt_client"></div>
                        </th>
                        <th class="align-middle">
                            <div>Долг перевозчику</div>
                            <div class="debt_carrier"></div>
                        </th>
                        <? foreach ($dayMonth as $item): ?>
                            <th data-day="<?= $item ?>">
                                <div class="day"><?= $item ?></div>
                                <div class="all_prepay" data-day="<?= $item ?>"></div>
                                <div class="all_plus" data-day="<?= $item ?>"></div>
                                <div class="all_minus" data-day="<?= $item ?>"></div>
                                <div class="all_itog" data-day="<?= $item ?>"></div>
                            </th>
                        <? endforeach; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <? foreach (listApps($dayMonth, $start, $finish, $filter) as $item): ?>
                        <tr class="focus_string" data-app="<?= $item['ID'] ?>"
                            data-client="<?= str_replace('"', '', $item['CLIENT']) ?>"
                            data-carrier="<?= str_replace('"', '', $item['CARRIER']) ?>"
                            data-href="/page/otdel_logistiki/zayavki/type/1058/details/<?=$item['ID']?>/"
                        >
                            <td><?= $item['LINK'] ?></td>
                            <td><?= $item['DATE'] ?></td>
                            <td><?= $item['STATUS'] ?></td>
                            <td><?= $item['COMPANY'] ?></td>
                            <td><?= $item['CLIENT'] ?></td>
                            <td><?= $item['CARRIER'] ?></td>
                            <td class="sum_cl"><?= $item['SUM_CLIENT'] ?></td>
                            <td class="sum_cr"><?= $item['SUM_CARRIER'] ?></td>
                            <td class="debt_cl"
                                style="background: <?= $item['COLOR_CLIENT'] ?>"><?= $item['DEBT_CLIENT'] ?></td>
                            <td class="debt_cr"
                                style="background: <?= $item['COLOR_CARRIER'] ?>"><?= $item['DEBT_CARRIER'] ?></td>
                            <? foreach ($item['DATE_PAY'] as $key => $pay): ?>
                                <td class="rows" data-day="<?= $key ?>" data-plus="<?= $pay['PLUS'] ?>"
                                    data-minus="<?= $pay['MINUS'] ?>" data-prepay="<?= $pay['PREPAY'] ?>">
                                    <? if ($pay['PREPAY'] != ''): ?>
                                        <div class="prepay"><?= number_format($pay['PREPAY'], 0, '', ' ') ?></div>
                                    <? endif; ?>
                                    <? if ($pay['PLUS'] != ''): ?>
                                        <div class="plus">+ <?= number_format($pay['PLUS'], 0, '', ' ') ?></div>
                                    <? endif; ?>
                                    <? if ($pay['MINUS'] != ''): ?>
                                        <div class="minus">- <?= number_format($pay['MINUS'], 0, '', ' ') ?></div>
                                    <? endif; ?>
                                </td>
                            <? endforeach; ?>
                        </tr>
                    <? endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="info_modal">
    <div class="info_app"></div>
    <div class="info_client"></div>
    <div class="info_carrier"></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
<script src="./js/jquery.js"></script>
<script src="./js/main.js"></script>
</body>
</html>
<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'); ?>v