/** @laravel/passkeys hatalarını Türkçe mesaja çevirir; sunucudan gelen Türkçe mesajlar olduğu gibi kalır. */
const messages = {
    NotSupportedError: 'Bu tarayıcı passkey desteği sunmuyor.',
    UserCancelledError: 'Passkey işlemi iptal edildi veya süresi doldu.',
    PasskeyExistsError: 'Bu cihaz hesabına zaten eklenmiş.',
    InvalidDomainError:
        'Passkey bu adreste çalışmıyor. Siteyi 127.0.0.1 yerine localhost adresiyle aç.',
};

export const passkeyErrorMessage = (error) =>
    messages[error?.name] ||
    error?.message ||
    'Passkey işlemi tamamlanamadı.';
