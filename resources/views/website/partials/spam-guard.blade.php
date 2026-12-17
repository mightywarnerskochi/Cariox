{{-- Spam protection: a honeypot field people never see, and the time the form was shown. --}}
<div style="position: absolute; left: -10000px; top: auto; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
    <label>Leave this field empty <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off"></label>
</div>
<input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">
