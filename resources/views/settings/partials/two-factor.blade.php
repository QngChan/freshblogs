<section id="iki-asamali" class="fb-settings-panel">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div><h2>İki aşamalı doğrulama</h2><p class="fb-panel-text">Girişte şifrene ek olarak telefonundaki doğrulama uygulamasının ürettiği kodu ister.</p></div>
        <span class="fb-tag {{ $twoFactorEnabled ? 'fb-tag-signal' : '' }}">{{ $twoFactorEnabled ? 'Açık' : ($twoFactorPending ? 'Kurulum bekliyor' : 'Kapalı') }}</span>
    </div>

    @if (! $twoFactorEnabled && ! $twoFactorPending)
        <form method="POST" action="{{ route('two-factor.enable') }}" class="mt-5">@csrf<button type="submit" class="fb-button">İki aşamalı doğrulamayı aç</button></form>
    @elseif (! $passwordConfirmed)
        <a href="{{ route('security.codes') }}" class="fb-button mt-5">{{ $twoFactorPending ? 'Şifreni doğrula ve kuruluma devam et' : 'Şifreni doğrula ve kurtarma kodlarını gör' }}</a>
    @elseif ($twoFactorPending)
        <ol class="fb-steps">
            <li>Google Authenticator veya Microsoft Authenticator gibi bir uygulamayla kodu tara.</li>
            <li>Uygulamada görünen 6 haneli kodu aşağıya yaz.</li>
        </ol>
        <div class="fb-two-factor">
            <div class="fb-qr">{!! auth()->user()->twoFactorQrCodeSvg() !!}</div>
            <div>
                <span class="fb-label">Elle giriş anahtarı</span>
                <code class="fb-secret">{{ decrypt(auth()->user()->two_factor_secret) }}</code>
                <form method="POST" action="{{ route('two-factor.confirm') }}" class="fb-form mt-5">
                    @csrf
                    <div class="fb-field">
                        <label for="code">Doğrulama kodu</label>
                        <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" required class="fb-input fb-input-code">
                        @error('code', 'confirmTwoFactorAuthentication')<p class="fb-form-error">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="fb-button fb-button-primary w-fit">Kodu onayla</button>
                </form>
            </div>
        </div>
    @else
        <details class="fb-details mt-5" @if (in_array(session('status'), ['two-factor-authentication-confirmed', 'recovery-codes-generated'], true)) open @endif>
            <summary>Kurtarma kodları</summary>
            <p class="fb-panel-text">Telefonunu kaybedersen bu kodlarla girebilirsin. Her kod bir kez çalışır, güvenli bir yerde sakla.</p>
            <ul class="fb-codes">@foreach (auth()->user()->recoveryCodes() as $recoveryCode)<li>{{ $recoveryCode }}</li>@endforeach</ul>
            <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}" class="mt-4">@csrf<button type="submit" class="fb-button">Kodları yenile</button></form>
        </details>
    @endif

    @if ($twoFactorEnabled || $twoFactorPending)
        <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-5">@csrf @method('DELETE')<button type="submit" class="fb-button fb-button-danger">{{ $twoFactorEnabled ? 'İki aşamalı doğrulamayı kapat' : 'Kurulumdan vazgeç' }}</button></form>
    @endif
</section>
