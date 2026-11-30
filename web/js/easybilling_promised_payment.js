function EasyBillingPromisedPayment() {

    this.apiHost = 'https://api.easybilling.pro/';

    this.selector = '.easybilling_promised_payment'

    this.customerId = null;

    this.promisedPaymentId = null;

    this.run = function () {
        this.trace('EasyBillingPromisedPayment start')
        this.init();
    }

    this.init = function () {
        let config = this.getConfig();

        if ('apiHost' in config) {
            this.apiHost = config.apiHost;
        }

        if ('selector' in config) {
            this.selector = config.selector;
        }

        if ('customerId' in config) {
            this.customerId = config.customerId;
        }

        if ('promisedPaymentId' in config) {
            this.promisedPaymentId = config.promisedPaymentId;
        }


        this.trace('apiHost: ' + this.apiHost);
        this.trace('selector: ' + this.selector);
        this.trace('customerId: ' + this.customerId);
        this.trace('promisedPaymentId: ' + this.promisedPaymentId);

        this.loadData();
    }

    this.trim = function (str, charlist) {
        let whitespace = [' ', '\n', '\r', '\t', '\f', '\x0b', '\xa0', '\u2000', '\u2001', '\u2002', '\u2003', '\u2004', '\u2005', '\u2006', '\u2007', '\u2008', '\u2009', '\u200a', '\u200b', '\u2028', '\u2029', '\u3000'].join('');
        let l = 0;
        let i = 0;
        str += '';
        if (charlist) {
            whitespace = (charlist + '').replace(/([[\]().?/*{}+$^:])/g, '$1');
        }
        l = str.length;
        for (i = 0; i < l; i++) {
            if (whitespace.indexOf(str.charAt(i)) === -1) {
                str = str.substring(i);
                break;
            }
        }
        l = str.length;
        for (i = l - 1; i >= 0; i--) {
            if (whitespace.indexOf(str.charAt(i)) === -1) {
                str = str.substring(0, i + 1);
                break;
            }
        }
        return whitespace.indexOf(str.charAt(0)) === -1 ? str : '';
    };

    this.trace = function (msg, prefix = undefined, force = false) {
        if (this.isDebug() || force || true) {
            if (prefix === undefined) {
                prefix = '';
            }
            console.log('eb - ' + ((Date.now() - eb_start) / 1000) + ' sec - ' + prefix + ' ' + msg);
        }
    };

    this.isDebug = function () {
        return this.getParam('eb_debug') > 0;
    };

    this.drawTable = function (data) {
        let content = '';

        let btnDomId = 'easybilling_promised_payment_btn';
        let messageDomId = 'easybilling_promised_payment_message';
        if (data['is_available']) {
            content = '<div><p id="' + messageDomId + '">Доступная сумма: <code>' + data['amount'] + ' руб.</code> на период: <code>' + data['period'] + ' дн</code>. Пополнить баланс?</p></div>';
            content += '<button id="' + btnDomId + '" class="btn btn-primary btn-sm">Применить обещанный платеж на сумму  ' + data['amount'] + '</button>';
        } else {
            content = '<div><p id="' + messageDomId + '">Обещанный платеж не доступен. Причина: <strong>' + data['comment'] + '</strong></p></div>';
        }
        document.querySelector(this.selector).innerHTML = content;
        let btn = document.querySelector('#' + btnDomId);
        let msg = document.querySelector('#' + messageDomId);
        let $this = this;
        let $data = data;
        btn.addEventListener('click', (e) => {
            console.log(btn);
            btn.disabled = true;
            btn.textContent = 'Отправляем...';

            let xhr = new XMLHttpRequest();
            let url = $this.trim($this.apiHost, '/') + '/promised-payment'

            let data = {
                customer_id: $this.customerId,
                promised_payment_id: $this.promisedPaymentId,
                amount: $data['amount'],
            };

            xhr.open('POST', url, true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('Authorization', 'Bearer ' + $this.getConfig().hash);
            xhr.onload = function () {
                let response = JSON.parse(this.responseText);
                btn.textContent = 'Готово';
                if (xhr.status === 200) {
                    msg.innerHTML = 'Платеж зачислится на баланс в течение в 10 минут';
                } else {
                    msg.innerHTML = '<code>Ошибка: ' + response['message'] + '</code>';
                }
            };
            xhr.send(JSON.stringify(data));
        });
    }

    this.loadData = function () {
        let $this = this;
        let xhr = new XMLHttpRequest();
        let url = $this.trim($this.apiHost, '/') + '/promised-payment/get-affordable-promised-payment?customer_id=' + $this.customerId + '&promised_payment_id=' + $this.promisedPaymentId;

        document.querySelector(this.selector).innerHTML = 'Загрузка...';

        xhr.open('GET', url, false);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('Authorization', 'Bearer ' + $this.getConfig().hash);
        xhr.onload = function () {
            let response = JSON.parse(this.responseText);


            $this.drawTable(response.data);
        };
        xhr.send();
    }

    this.buildGetParams = function (data) {
        let result = [];
        for (let i in data) {
            result.push(encodeURIComponent(i) + '=' + encodeURIComponent(data[i]));
        }
        return result.join('&');
    };


    this.setCookie = function (name, value, domain, duration) {

        if (!duration) {
            duration = 60 * 1000 * 86400 * 365;
        }

        var date = new Date(new Date().getTime() + duration);
        var str = name + '=' + value;

        if (!domain) {
            domain = this.getDomain();
        }

        document.cookie = str + "; path=/; expires=" + date.toUTCString() + "; domain=." + domain;
    };

    this.getDomain = function () {
        return window.location.hostname;
    };

    this.getParam = function (param) {
        var res = (window.location.search.match(new RegExp('[?&]' + param + '=([^&]+)')) || [, null])[1];
        if (res === null || res === undefined) {
            res = '';
        }
        return res;
    };

    this.getConfig = function () {
        return window['easyBillingPromisedPaymentConf'];
    };

}

if (typeof eb_start === 'undefined') {
    var eb_start = Date.now();
}

let easyBillingPromisedPaymentClient = new EasyBillingPromisedPayment();
easyBillingPromisedPaymentClient.run();