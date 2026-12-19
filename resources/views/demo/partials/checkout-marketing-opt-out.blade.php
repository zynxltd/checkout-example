{{-- Marketing opt-out, same wording and behaviour as the live checkout: ticking a box opts OUT. --}}
<div class="co-optout" id="co-optout">
    <p class="co-optout__intro">
        We would like to tell you about our exclusive offers and new products via email, post and SMS.<br>
        To opt out and see further details, <button type="button" class="co-optout__toggle" id="co-optout-toggle" aria-expanded="false" aria-controls="co-optout-panel">click here</button>
    </p>

    <div class="co-optout__panel" id="co-optout-panel" hidden>
        <div data-optout-guest @if($checkoutAccount) hidden @endif>
            <p class="co-optout__lead">By placing an order with us, you become a You Garden customer.</p>
            <label class="co-check">
                <input type="checkbox" name="communication_opt_out[]" value="catalogues">
                <span>As a You Garden customer we would like to send you our catalogues featuring new varieties and exclusive offers. Please tick if you DO NOT wish to receive</span>
            </label>
            <label class="co-check">
                <input type="checkbox" name="communication_opt_out[]" value="email_offers">
                <span>We would like to send you exclusive offers and discounts by email. Please tick if you DO NOT wish to receive</span>
            </label>
            <label class="co-check">
                <input type="checkbox" name="communication_opt_out[]" value="phone_sms">
                <span>We would like to send you garden related offers and contact you by Telephone and SMS. Please tick if you DO NOT wish to receive</span>
            </label>
            <label class="co-check co-optout__partners">
                <input type="checkbox" name="communication_opt_out[]" value="partners">
                <span>We think you'd enjoy some of the latest products and offers by post from our trusted partners; companies operating in the retail, charity, finance, travel, FMCG and utility sectors. If you DO NOT wish to receive these please tick.</span>
            </label>
        </div>
        <p class="co-optout__account" data-optout-account @if(!$checkoutAccount) hidden @endif>To change your permissions and update your account settings please check your account information.</p>
    </div>

    <p class="co-optout__privacy">To see how we store and use your data please see our <a href="{{ route('demo.page', 'privacy-policy') }}">privacy policy</a></p>
</div>
