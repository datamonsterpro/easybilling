function EasyBillingPaymentForm() {
    this.apiHost = 'https://api.easybilling.pro/';

    this.containerSelector = '.eb_form';
    this.customerEmail = null;
    this.purpose = null;

    this.run = function () {
        this.trace('EasyBillingPaymentForm start')
        this.init();
        this.loadScript('https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js', 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js');
        // this.draw();
        this.loadPayments();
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

    this.loadPayments = function () {
        let $this = this;
        let xhr = new XMLHttpRequest();
        let url = $this.trim($this.apiHost, '/') + '/payment-form-method';


        xhr.open('GET', url, false);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('Authorization', 'Bearer ' + $this.getConfig().hash);
        xhr.onload = function () {
            let response = JSON.parse(this.responseText);
            let payments = response.data;
            $this.draw(payments);
        };
        xhr.send();
    }

    this.loadCardPaymentUrl = function (paymentMethodId, amount, savePaymentMethod) {
        let $this = this;
        let xhr = new XMLHttpRequest();
        let url = $this.trim($this.apiHost, '/') + '/card-payment-method/get-payment-url';

        let data = {
            payment_method_id: parseInt(paymentMethodId),
            email: this.customerEmail,
            amount: amount,
            purpose: this.purpose,
            save_payment_method: savePaymentMethod
        };

        xhr.open('POST', url, false);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('Authorization', 'Bearer ' + $this.getConfig().hash);
        xhr.onload = function () {
            let response = JSON.parse(this.responseText);
            let payment_url = response.data.payment_url;
            if (payment_url) {
                window.location.href = payment_url;
            }
        };
        xhr.send(JSON.stringify(data));
    }

    this.loadInvoicePaymentUrl = function (templateId, amount) {
        let $this = this;
        let xhr = new XMLHttpRequest();
        let url = $this.trim($this.apiHost, '/') + '/invoice-payment-method/get-invoice-url'

        let data = {
            doc_template_id: parseInt(templateId),
            email: this.customerEmail,
            invoice_product_name: this.purpose,
            invoice_product_price: amount,
            invoice_product_count: 1
        };


        xhr.open('POST', url, false);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('Authorization', 'Bearer ' + $this.getConfig().hash);
        xhr.onload = function () {
            let response = JSON.parse(this.responseText);
            let doc_url = response.data.doc_url;
            if (doc_url) {
                window.location.href = doc_url;
            }
        };
        xhr.send(JSON.stringify(data));
    }


    this.init = function () {
        let config = this.getConfig();
        this.apiHost = config.apiHost;
        this.customerEmail = config.customerEmail;
        this.purpose = config.purpose;

        this.trace('apiHost: ' + this.apiHost);
        this.trace('containerSelector: ' + this.containerSelector);
        this.trace('customerEmail: ' + this.customerEmail);
        this.trace('purpose: ' + this.purpose);
    }

    this.loadScript = function t(src, integrity) {
        new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = src;
            script.integrity = integrity;
            script.crossOrigin = 'anonymous';
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        }).then(() => console.log('Bootstrap готов!')).catch(() => console.error('Ошибка'));
    }

    this.draw = function (payments) {
        let $this = this;
        let tabs = '';
        let tabsContent = '';
        let content = '';

        console.log(payments);
        if (this.hasInvoicePaymentMethod) {
            let item = {
                id: 'invoice',
                name: 'Оплата по счету',
                payment_amount_min: 1
            };
            payments.push(item);
            console.log(payments);
        }

        for (let i = 0; i < payments.length; i++) {
            let item = payments[i];
            let domId = 'ebp_' + item['id'];
            let tabActive = '';
            let tabContentActive = '';
            let formContent = ''
            if (i === 0) {
                tabActive = 'active';
                tabContentActive = 'show active';
            }

            tabs += '<li class="nav-item" role="presentation">' +
                '<button class="nav-link ' + tabActive + '" id="' + domId + '-tab" data-toggle="tab" data-target="#' + domId + '" type="button" role="tab" aria-controls="' + domId + '" aria-selected="true">' + item['name'] + '</button>' +
                '</li>'

            formContent =
                '<div class="eb-payment-form" style="padding-top: 20px; padding-left: 10px">' +
                '<form id="' + domId + '_form" method="post">  ' +
                '<div class="mb-3 required">' +
                '<label for="' + domId + '_amount">Сумма платежа</label>' +
                '<input type="text" id="' + domId + '_amount" class="form-control" name="CheckoutForm[amount]" value="0" aria-required="true">' +
                '<div class="invalid-feedback"></div>' +
                '</div>';

            if (item['type_id'] === 1) {
                formContent +=
                    '<div class="mb-3 form-check">' +
                        '<input type="checkbox" id="' + domId + '_savepaymentmethod" class="form-check-input" value="1">' +
                        '<label class="custom-control-label" for="' + domId + '_savepaymentmethod">Повторять платеж каждый месяц.</label>' +
                        '<div class="invalid-feedback"></div>' +
                    '</div>';
            }

            formContent += '<button id="' + domId + '_pay_button" type="button" data-payment-id="' + item['card_payment_method_id'] + '" data-invoice-template-id="' + item['invoice_template_id'] + '" data-payment-amount-min="' + item['payment_amount_min'] + '" data-payment-type-id="' + item['type_id'] + '" class="btn btn-success"> Оплатить</button>';

            if (item['type_id'] === 1) {
                formContent += '<div class="mb-3"><small class="text-muted">Срок зачисления ~15 минут.</small></div>';
            }

            if (item['type_id'] === 2) {
                formContent += '<div class="mb-3"><small class="text-muted">Срок зачисления от 1 часа до нескольких дней - зависит от вашего банка.</small></div>'
            }

            formContent += '</form></div>';


            tabsContent += '<div class="tab-pane fade ' + tabContentActive + '" id="' + domId + '" role="tabpanel" aria-labelledby="' + domId + '-tab">' + formContent + '</div>'
        }

        content =
            '<ul class="nav nav-tabs" id="myTab" role="tablist">' + tabs + '</ul>' +
            '<div class="tab-content" id="myTabContent">' + tabsContent + '</div>';

        document.querySelector(this.containerSelector).innerHTML = content;

        for (let i = 0; i < payments.length; i++) {
            let item = payments[i];
            let domId = 'ebp_' + item['id'];
            let selector = '#' + domId + '_pay_button';
            this.trace(selector);
            let btn = document.querySelector(selector);
            btn.addEventListener('click', (e) => {
                e.target.disabled = true;
                let paymentId = e.target.dataset.paymentId;
                let paymentTypeId = e.target.dataset.paymentTypeId;
                let invoiceTemplateId = e.target.dataset.invoiceTemplateId;
                let paymentAmountMin = e.target.dataset.paymentAmountMin;
                let amountSelector = '#' + domId + '_amount';
                this.trace('amount selector: ' + amountSelector);
                let amount = parseFloat(document.querySelector(amountSelector).value);
                if (amount >= paymentAmountMin) {
                    paymentTypeId = parseInt(paymentTypeId);
                    console.log(paymentTypeId);
                    switch (paymentTypeId) {
                        case 1:
                            let savePaymentMethodSelector = '#' + domId + '_savepaymentmethod';
                            this.trace('save payment method selector: ' + savePaymentMethodSelector);
                            let savePaymentMethod = parseInt(document.querySelector(savePaymentMethodSelector).value);
                            $this.loadCardPaymentUrl(paymentId, amount, savePaymentMethod);
                            break;
                        case 2:
                            $this.loadInvoicePaymentUrl(invoiceTemplateId, amount);
                            break;
                    }

                } else {
                    alert('Минимальная сумма платежа: ' + paymentAmountMin + ', ваша: ' + amount);
                    e.target.disabled = false;
                }
            });
        }
    }

    this.getConfig = function () {
        return window['easyBillingPaymentFormConf'];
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

    this.getParam = function (param) {
        var res = (window.location.search.match(new RegExp('[?&]' + param + '=([^&]+)')) || [, null])[1];
        if (res === null || res === undefined) {
            res = '';
        }
        return res;
    };
}

if (typeof eb_start === 'undefined') {
    var eb_start = Date.now();
}

let easyBillingPaymentFormClient = new EasyBillingPaymentForm();
easyBillingPaymentFormClient.run();