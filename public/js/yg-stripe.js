/* Stripe payments: express buttons on the basket and checkout, plus card and PayPal in the checkout form.
   Settings come from partials/stripe-scripts. */
(function () {
    'use strict';

    const cfg = window.__YG_STRIPE;
    if (!cfg) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const isApple = /iPhone|iPad|iPod|Macintosh/i.test(navigator.userAgent);
    const isPhone = window.matchMedia('(max-width: 900px)').matches;
    const stripe = typeof window.Stripe === 'function' ? window.Stripe(cfg.key, { locale: 'en-GB' }) : null;
    let cardNumber = null;

    function showError(id, message) {
        const box = document.getElementById(id);
        if (!box) return;
        box.textContent = message || '';
        box.hidden = !message;
        if (message) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    async function startPayment(details) {
        const res = await fetch(cfg.intentUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ ...details, amount: cfg.amount }),
        });
        const data = await res.json().catch(() => ({}));
        if (data.reload) window.setTimeout(() => window.location.reload(), 2500);
        if (!res.ok || !data.client_secret) {
            throw new Error(data.error || 'We could not start your payment. You have not been charged. Please try again.');
        }
        return data.client_secret;
    }

    /* ---------- express buttons ---------- */

    // Wallets give one full name and one address; the order needs them in the checkout form's fields
    function walletCustomer(event) {
        const contact = event.billingDetails || {};
        const to = event.shippingAddress || {};
        const address = to.address || {};
        const names = (to.name || contact.name || '').trim().split(/\s+/);
        return {
            express: true,
            email: contact.email || '',
            billing_first_name: names.shift() || '',
            billing_last_name: names.join(' '),
            billing_phone: contact.phone || '',
            billing_address1: address.line1 || '',
            billing_address2: address.line2 || '',
            billing_city: address.city || '',
            billing_postcode: address.postal_code || '',
            billing_region: address.country || 'GB',
            delivery_same_as_billing: '1',
            payment_method: event.expressPaymentType || 'express',
        };
    }

    function mountExpress() {
        const mount = document.getElementById('yg-stripe-express');
        if (!mount || !stripe) return;

        const elements = stripe.elements({
            mode: 'payment',
            amount: cfg.amount,
            currency: 'gbp',
            locale: 'en-GB',
            allowedPaymentMethodTypes: cfg.methods,
            appearance: { variables: { borderRadius: '8px' } },
        });

        const shippingRates = [{ id: 'standard', displayName: 'Standard delivery', amount: cfg.delivery }];
        const express = elements.create('expressCheckout', {
            buttonHeight: isPhone ? 44 : 48,
            buttonTheme: { applePay: 'black', googlePay: 'black', paypal: 'gold' },
            buttonType: { applePay: 'plain', googlePay: 'plain', paypal: 'checkout', klarna: 'pay' },
            paymentMethodOrder: ['paypal', 'amazon_pay', 'apple_pay', 'google_pay', 'klarna'],
            // Same rule as the mock-up: Apple Pay on Apple devices, Google Pay everywhere else
            paymentMethods: {
                applePay: isApple && cfg.showApplePay ? 'always' : 'never',
                googlePay: isApple ? 'never' : 'always',
                link: 'never',
            },
            layout: { maxColumns: isPhone ? 2 : 4, overflow: 'never' },
            emailRequired: true,
            phoneNumberRequired: false,
            billingAddressRequired: true,
            shippingAddressRequired: true,
            allowedShippingCountries: ['GB'],
            shippingRates,
            lineItems: [{ name: 'Basket', amount: cfg.goods }],
        });

        express.on('availablepaymentmethodschange', ({ paymentMethods }) => {
            const any = !!paymentMethods && Object.values(paymentMethods).some((m) => (m && typeof m === 'object' ? m.available : m));
            mount.parentElement.classList.toggle('yg-stripe-ready', any);
        });

        express.on('confirm', async (event) => {
            showError('yg-stripe-express-error', '');
            try {
                const { error: submitError } = await elements.submit();
                if (submitError) throw submitError;

                const clientSecret = await startPayment(walletCustomer(event));
                const { error } = await stripe.confirmPayment({
                    elements,
                    clientSecret,
                    confirmParams: { return_url: cfg.returnUrl },
                });
                if (error) throw error;
            } catch (e) {
                event.paymentFailed?.({ reason: 'fail' });
                showError('yg-stripe-express-error', e.message);
            }
        });

        express.mount(mount);
    }

    /* ---------- card fields in the checkout form ---------- */

    function mountCard() {
        if (!stripe || !document.getElementById('yg-stripe-number')) return;

        const elements = stripe.elements({ locale: 'en-GB' });
        const style = { base: { fontSize: '16px', color: '#222', fontFamily: 'Arial, Helvetica, sans-serif' }, invalid: { color: '#b3261e' } };

        const add = (type, id, options) => {
            const field = document.getElementById(id);
            const element = elements.create(type, { style, placeholder: '', ...options });
            element.mount(field);
            element.on('focus', () => field.classList.add('is-focused'));
            element.on('blur', () => field.classList.remove('is-focused'));
            element.on('change', (e) => {
                field.classList.toggle('is-invalid', !!e.error);
                showError('yg-stripe-pay-error', '');
            });
            return element;
        };

        cardNumber = add('cardNumber', 'yg-stripe-number', { disableLink: true });
        add('cardExpiry', 'yg-stripe-expiry');
        add('cardCvc', 'yg-stripe-cvc');
    }

    async function pay(form) {
        showError('yg-stripe-pay-error', '');
        try {
            if (!stripe) throw new Error('Secure payment did not load. Please refresh the page and try again.');

            const details = Object.fromEntries(new FormData(form).entries());
            const method = details.payment_method || 'card';
            if (!['card', 'paypal', 'klarna', 'clearpay'].includes(method)) throw new Error('Please choose a way to pay.');

            const clientSecret = await startPayment(details);

            if (method === 'paypal') {
                const { error } = await stripe.confirmPayPalPayment(clientSecret, { return_url: cfg.returnUrl });
                if (error) throw error;
                return;
            }

            const value = (key) => (details[`billing_${key}`] || '').trim() || undefined;
            const billing = {
                name: [value('first_name'), value('last_name')].filter(Boolean).join(' ') || undefined,
                email: (details.email || '').trim() || undefined,
                address: {
                    line1: value('address1'),
                    line2: value('address2'),
                    city: value('city'),
                    postal_code: value('postcode'),
                    country: value('region') || 'GB',
                },
            };

            if (method === 'klarna' || method === 'clearpay') {
                // Both send the customer to their own site and back to returnUrl
                const confirm = method === 'klarna' ? stripe.confirmKlarnaPayment : stripe.confirmAfterpayClearpayPayment;
                const { error } = await confirm.call(stripe, clientSecret, {
                    payment_method: { billing_details: billing },
                    return_url: cfg.returnUrl,
                });
                if (error) throw error;
                return;
            }

            const { error, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
                payment_method: {
                    card: cardNumber,
                    billing_details: {
                        ...billing,
                        name: form.querySelector('[autocomplete="cc-name"]')?.value.trim() || billing.name,
                    },
                },
            });
            if (error) throw error;
            window.location.href = `${cfg.returnUrl}?payment_intent=${encodeURIComponent(paymentIntent.id)}`;
            await new Promise(() => {}); // keep the button busy while the confirmation page loads
        } catch (e) {
            showError('yg-stripe-pay-error', e.message);
        }
    }

    window.YGStripe = { pay };
    mountExpress();
    mountCard();
})();
