<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <body style="font-family: Cairo, Tahoma, sans-serif; background:#f2fbff; color:#0d1d38; padding:24px;">
        <div style="max-width:640px; margin:0 auto; background:#fcfeff; border-radius:16px; padding:24px;">
            <h1 style="margin-top:0;">{{ __('messages.contact_email_heading') }}</h1>
            <p><strong>{{ __('messages.name') }}:</strong> {{ $senderName }}</p>
            <p><strong>{{ __('messages.email') }}:</strong> {{ $senderEmail }}</p>
            <p><strong>{{ __('messages.phone') }}:</strong> {{ $senderPhone ?: '—' }}</p>
            <p><strong>{{ __('messages.company_name') }}:</strong> {{ $senderCompany ?: '—' }}</p>
            <p><strong>{{ __('messages.subject') }}:</strong> {{ $subjectLine }}</p>
            <p style="white-space:pre-wrap; line-height:1.8;">{{ $messageBody }}</p>
        </div>
    </body>
</html>
