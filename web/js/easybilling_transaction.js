function EasyBillingTransaction() {

    this.apiHost = 'https://api.easybilling.pro/';

    this.selector = '.easybilling_transaction'

    this.customerEmail = null;

    this.run = function () {
        this.trace('EasyBillingTransaction start!')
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

        if ('customerEmail' in config) {
            this.customerEmail = config.customerEmail;
        }


        this.trace('apiHost: ' + this.apiHost);
        this.trace('selector: ' + this.selector);
        this.trace('customerEmail: ' + this.customerEmail);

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

        content += '<table class="table table-bordered">';
        content += '<tr><th>ID</th><th>Дата</th><th>Внешний ID</th><th>Сумма</th><th>Комментарий</th></tr>';

        Object.entries(data).forEach(([key, category]) => {
            if (category.items.length) {
                content += '<tr><th colspan="4">' + category.category.name + '</th></tr>';
                category.items.forEach((item) => {
                    let domClass = '';
                    switch (item['category_id']) {
                        case 1:
                            domClass = 'table-success'
                            break;
                        case 4:
                            domClass = 'table-danger'
                            break;
                    }
                    content += '<tr class="' + domClass + '"><td>' + item['id'] + '</td><td>' + this.timestampToDateTime(item['created_at']) + '</td><td>' + (item['external_transaction_id'] === null ? '' : item['external_transaction_id']) + '</td><td style="text-align: right">' + item['amount_abs'] + '</td><td>' + item['comment'] + '</td></tr>';
                })
            }
        });


        content += "</table>";
        document.querySelector(this.selector).innerHTML = content;
    }

    this.loadData = function () {
        let $this = this;
        let xhr = new XMLHttpRequest();
        let url = $this.trim($this.apiHost, '/') + '/transaction/history-by-customer-all-categories?email=' + $this.customerEmail;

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
        return window['easyBillingTransactionConf'];
    };

    this.timestampToDateTime = function (timestamp) {
        // Если timestamp в секундах (Unix), умножаем на 1000
        const date = new Date(timestamp * 1000);

        const pad = (num) => String(num).padStart(2, '0');

        const year = date.getFullYear();
        const month = pad(date.getMonth() + 1);
        const day = pad(date.getDate());
        const hours = pad(date.getHours());
        const minutes = pad(date.getMinutes());
        const seconds = pad(date.getSeconds());

        return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
    }


}

if (typeof eb_start === 'undefined') {
    var eb_start = Date.now();
}

let easyBillingTransaction = new EasyBillingTransaction();
easyBillingTransaction.run();