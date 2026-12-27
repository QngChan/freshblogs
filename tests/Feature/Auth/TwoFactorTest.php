<?php

use App\Models\User;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use PragmaRX\Google2FA\Google2FA;

it('asks for the password before enabling two factor authentication', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('two-factor.enable'))
        ->assertRedirect(route('password.confirm'));

    $this->get(route('password.confirm'))->assertOk()->assertSee('Şifreni doğrula');
});

it('shows the QR code, confirms the setup and logs in with a recovery code', function () {
    $user = User::factory()->create();
    app(EnableTwoFactorAuthentication::class)($user);
    $confirmed = ['auth.password_confirmed_at' => time()];

    $this->actingAs($user)->get(route('security.edit'))->assertOk()->assertDontSee('fb-qr', false);
    $this->withSession($confirmed)->get(route('security.edit'))->assertOk()->assertSee('fb-qr', false);

    $code = app(Google2FA::class)->getCurrentOtp(decrypt($user->fresh()->two_factor_secret));
    $this->withSession($confirmed)->post(route('two-factor.confirm'), ['code' => $code])->assertSessionHasNoErrors();
    expect($user->fresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();

    $this->post(route('logout'));
    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('two-factor.login'));
    $this->post(route('two-factor.login.store'), ['recovery_code' => $user->fresh()->recoveryCodes()[0]]);
    $this->assertAuthenticatedAs($user);
});
