$(document).ready(function () {
    let plus = new Map()
    let minus = new Map()
    let itog = new Map()
    let prepay = new Map()
    let month = $('#month_input').val().split('|')
    console.log(month)
    for (let i = 1; i <= 31; i++) {
        let key = ''
        month.forEach(function (value, key){
            key = i + '.' + value
            if (i < 10) {
                key = '0' + i + '.' + value
            }
            let plusNum = 0
            let minusNum = 0
            let itogNum = 0
            let prepayNum = 0
            $('.rows[data-day="' + key + '"]').each(function () {
                plusNum += Number($(this).attr('data-plus'))
                minusNum += Number($(this).attr('data-minus'))
                prepayNum += Number($(this).attr('data-prepay'))
            });
            itogNum = plusNum - minusNum
            plus.set(key, plusNum)
            minus.set(key, minusNum)
            itog.set(key, itogNum)
            prepay.set(key, prepayNum)
        })
    }
    plus.forEach(function (value, key) {
        $('.all_plus[data-day="' + key + '"]').text(value.toLocaleString('ru') + ' руб.')
    });
    minus.forEach(function (value, key) {
        $('.all_minus[data-day="' + key + '"]').text(value.toLocaleString('ru') + ' руб.')
    });
    itog.forEach(function (value, key) {
        $('.all_itog[data-day="' + key + '"]').text(value.toLocaleString('ru') + ' руб.')
    });
    prepay.forEach(function (value, key) {
        $('.all_prepay[data-day="' + key + '"]').text(value.toLocaleString('ru') + ' руб.')
    });

    let sumClient = 0;
    $('.sum_cl').each(function () {
        if ($(this).text() != '') {
            sumClient += Number($(this).text())
        }
    });
    $('.sum_client').text(sumClient.toLocaleString('ru') + ' руб.')

    let sumCarrier = 0
    $('.sum_cr').each(function () {
        if ($(this).text() != '') {
            sumCarrier += Number($(this).text())
        }
    });
    $('.sum_carrier').text(sumCarrier.toLocaleString('ru') + ' руб.')

    let debtClient = 0
    $('.debt_cl').each(function () {
        if ($(this).text() != '') {
            debtClient += Number($(this).text())
        }
    });
    $('.debt_client').text(debtClient.toLocaleString('ru') + ' руб.')

    let debtCarrier = 0
    $('.debt_cr').each(function () {
        if ($(this).text() != '') {
            debtCarrier += Number($(this).text())
        }
    });
    $('.debt_carrier').text(debtCarrier.toLocaleString('ru') + ' руб.')

    let arApplication = []
    let dialog1 = new BX.UI.EntitySelector.Dialog({
        targetNode: $('#app'),
        enableSearch: true,
        context: 'CRM',
        multiple: true,
        entities: [
            {
                id: 'dynamic_multiple',
                dynamicLoad: true,
                dynamicSearch: true,
                options: {
                    'dynamicTypeIds': [1058]
                }
            }
        ],
        events: {
            'Item:onSelect': function (event) {
                let applicationID = event.getData().item.id.split(':')[1]
                arApplication.push(applicationID)
            },
            'Item:onDeselect': function (event) {
                let deselectedItem = event.getData().item.id.split(':')[1]
                for (let i = 0; i <= arApplication.length - 1; i++) {
                    if (arApplication[i] === deselectedItem) {
                        arApplication.splice(i, 1);
                    }
                }
            },
            'onHide': function (event) {
                $('#app').val(arApplication)
            }
        }
    });
    $(document).on('click', '#app', function (e) {
        dialog1.show()
    })

    let arClient = []
    let dialog2 = new BX.UI.EntitySelector.Dialog({
        targetNode: $('#client'),
        enableSearch: true,
        context: 'CRM',
        multiple: true,
        entities: [
            {
                id: 'company',
                dynamicLoad: true,
                dynamicSearch: true
            }
        ],
        events: {
            'Item:onSelect': function (event) {
                let applicationID = event.getData().item.id
                arClient.push(applicationID)
            },
            'Item:onDeselect': function (event) {
                let deselectedItem = event.getData().item.id
                for (let i = 0; i <= arClient.length - 1; i++) {
                    if (arClient[i] === deselectedItem) {
                        arClient.splice(i, 1);
                    }
                }
            },
            'onHide': function (event) {
                $('#client').val(arClient)
            }
        }
    });
    $(document).on('click', '#client', function (e) {
        dialog2.show()
    })

    let arCarrier = []
    let dialog3 = new BX.UI.EntitySelector.Dialog({
        targetNode: $('#carrier'),
        enableSearch: true,
        context: 'CRM',
        multiple: true,
        entities: [
            {
                id: 'company',
                dynamicLoad: true,
                dynamicSearch: true
            }
        ],
        events: {
            'Item:onSelect': function (event) {
                let applicationID = event.getData().item.id
                arCarrier.push(applicationID)
            },
            'Item:onDeselect': function (event) {
                let deselectedItem = event.getData().item.id
                for (let i = 0; i <= arCarrier.length - 1; i++) {
                    if (arCarrier[i] === deselectedItem) {
                        arCarrier.splice(i, 1);
                    }
                }
            },
            'onHide': function (event) {
                $('#carrier').val(arCarrier)
            }
        }
    });
    $(document).on('click', '#carrier', function (e) {
        dialog3.show()
    })

    $('th').each(function () {
        let data = $(this).attr('data-day')
        if (data) {
            if (
                $('.all_prepay[data-day="' + data + '"]').text() === '0 руб.' &&
                $('.all_plus[data-day="' + data + '"]').text() === '0 руб.' &&
                $('.all_minus[data-day="' + data + '"]').text() === '0 руб.' &&
                $('.all_itog[data-day="' + data + '"]').text() === '0 руб.'
            ) {
                $(this).remove()
                $('.rows[data-day="' + data + '"]').remove()
            }
        }
    });

    $('.focus_string').on({
        mouseenter: function(){
            let app = $(this).attr('data-app')
            let client = $(this).attr('data-client')
            let carrier = $(this).attr('data-carrier')
            $('.info_app').text('Заявка: ' + app)
            $('.info_client').text('Заказчик: ' + client)
            $('.info_carrier').text('Перевозчик: ' + carrier)
            $('.info_modal').fadeIn(100);
        },
        mouseleave: function(){
            $('.info_modal').hide();
        },
        mousemove: function(e){
            var X = e.pageX;
            var Y = e.pageY;
            var top = Y  - 50 + 'px';
            var left = X  - 430 + 'px';
            var id = $(this).data('tooltip');
            $('.info_modal').css({
                display:"block",
                top: top,
                left: left
            });
        }
    });

    $(document).on('click', '.focus_string', function (){
        BX.SidePanel.Instance.open($(this).attr('data-href'));
    })
})