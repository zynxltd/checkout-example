<div class="demo-prototype-stack" id="demo-checkout-prototype-stack">
    <button type="button" class="demo-prototype-stack__dock" data-prototype-dock aria-expanded="false" aria-controls="demo-checkout-prototype-stack-body">Prototype tools</button>
    <div class="demo-prototype-stack__body" id="demo-checkout-prototype-stack-body">
        <div class="demo-prototype-stack__bar">
            <span class="demo-prototype-stack__bar-title">Prototype tools</span>
            <button type="button" class="demo-prototype-stack__minimize" data-prototype-minimize aria-label="Minimise prototype tools">Minimise</button>
        </div>
        <div class="demo-prototype-stack__content">
            <aside class="demo-controls" aria-label="Order shortcut">
                <h3>Order</h3>
                <button type="submit" form="co-form" name="prototype_skip" value="1" formnovalidate class="demo-controls__action">Skip to order confirmation</button>
                <p class="demo-controls__hint">Places the order without filling in the form. Blank fields use demo details.</p>
            </aside>
            <aside class="demo-controls" aria-label="Payment method controls">
                <h3>Payment methods</h3>
                <label class="demo-toggle"><input type="checkbox" id="toggle-apple-pay" data-option="apple_pay" {{ ($cart['show_apple_pay'] ?? true) ? 'checked' : '' }}><span>Apple Pay</span></label>
                <label class="demo-toggle"><input type="checkbox" id="toggle-google-pay" data-option="google_pay" {{ ($cart['show_google_pay'] ?? false) ? 'checked' : '' }}><span>Google Pay</span></label>
                <label class="demo-toggle"><input type="checkbox" id="toggle-clearpay" data-option="clearpay" {{ ($cart['show_clearpay'] ?? false) ? 'checked' : '' }}><span>Clearpay</span></label>
                <label class="demo-toggle"><input type="checkbox" id="toggle-klarna" data-option="klarna" {{ ($cart['show_klarna'] ?? false) ? 'checked' : '' }}><span>Klarna</span></label>
                <p class="demo-controls__hint">BNPL options in checkout payment stack (prototype only).</p>
            </aside>
        </div>
    </div>
</div>
