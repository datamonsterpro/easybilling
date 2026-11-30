function EasyBillingClick() {

    this.apiHost = 'https://api.easybilling.pro/';

    this.customerId = null;

    this.url = null;

    this.run = function () {
        this.trace('EasyBillingClick start')
        this.init();
    }

    this.init = function () {
        let config = this.getConfig();

        if ('apiHost' in config) {
            this.apiHost = config.apiHost;
        }

        if ('customerId' in config) {
            this.customerId = config.customerId;
        }

        this.url = window.location.href;

        this.trace('apiHost: ' + this.apiHost);
        this.trace('customerId: ' + this.customerId);
        this.trace('url: ' + this.url);

        this.sendClick();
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

    this.sendClick = function () {
        let $this = this;
        let xhr = new XMLHttpRequest();
        let url = $this.trim($this.apiHost, '/') + '/click/send';

        let data = {
            customer_id: parseInt($this.customerId),
            url: $this.url,
        };

        xhr.open('POST', url, true);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('Authorization', 'Bearer ' + $this.getConfig().hash);
        xhr.onload = function () {
            let response = JSON.parse(this.responseText);
        };
        xhr.send(JSON.stringify(data));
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
        return window['easyBillingClickClientConf'];
    };

}

if (typeof eb_start === 'undefined') {
    var eb_start = Date.now();
}

let easyBillingClickClient = new EasyBillingClick();
easyBillingClickClient.run();