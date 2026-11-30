function EasyBillingRateSelector() {

    this.apiHost = 'https://api.easybilling.pro/';

    this.selector = '.easybilling_rate_selector'

    this.productId = null;

    this.customerEmail = null;

    this.run = function () {
        this.trace('EasyBillingRateSelector start!')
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

        if ('productId' in config) {
            this.productId = config.productId;
        }

        if ('customerEmail' in config) {
            this.customerEmail = config.customerEmail;
        }

        this.trace('apiHost: ' + this.apiHost);
        this.trace('selector: ' + this.selector);
        this.trace('productId: ' + this.productId);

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

        content += '<table class="table eb-table">';
        content += '<tr><th>ID</th><th>Название</th><th>Комментарий</th><th></th></tr>';

        let linkClass = 'eb-change-rate';

        for (let i = 0; i < data.length; i++) {
            let item = data[i];
            let cls = 'eb_tr_' + item['id'];
            if (item['is_current']) {
                cls += ' table-success';
            }
            content += '<tr class="' + cls + '"><td>' + item['id'] + '</td><td>' + item['name'] + '</td><td>' + item['comment'] + '</td><td><button data-rate-id="' + item['id'] + '" class="btn btn-link ' + linkClass + '">Установить</button></td></tr>';
        }

        content += "</table>";
        document.querySelector(this.selector).innerHTML = content;

        let btns = document.querySelectorAll('.' + linkClass);
        btns.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                // e.target.disabled = true;
                let rateId = e.target.dataset.rateId;
                let productId = this.productId;
                let customerEmail = this.customerEmail;

                let $this = this;
                let xhr = new XMLHttpRequest();
                let url = $this.trim($this.apiHost, '/') + '/subscription';

                let data = {
                    rate_id: parseInt(rateId),
                    product_id: parseInt(productId),
                    customer_email: customerEmail
                };

                let trs = document.querySelectorAll('.eb-table > tbody > tr');

                trs.forEach((tr) => {
                    tr.classList.remove('table-success')
                })

                let tr = document.querySelector('.eb_tr_' + rateId);

                tr.classList.add('table-warning');

                xhr.open('POST', url, false);
                xhr.setRequestHeader('Content-Type', 'application/json');
                xhr.setRequestHeader('Authorization', 'Bearer ' + $this.getConfig().hash);
                xhr.onload = function () {
                    let response = JSON.parse(this.responseText);
                    tr.classList.remove('table-warning');
                    tr.classList.add('table-success');
                };
                xhr.send(JSON.stringify(data));
            });
        })
    }

    this.loadData = function () {
        let $this = this;
        let xhr = new XMLHttpRequest();
        let url = $this.trim($this.apiHost, '/') + '/rate/get-active-rate-list?product_id=' + $this.productId + '&customer_email=' + $this.customerEmail;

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
        return window['easyBillingRateSelectorConf'];
    };

}

if (typeof eb_start === 'undefined') {
    var eb_start = Date.now();
}

let easyBillingRateSelector = new EasyBillingRateSelector();
easyBillingRateSelector.run();