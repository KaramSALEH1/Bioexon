<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <body style="font-family: Cairo, Tahoma, sans-serif; background:#f2fbff; color:#0d1d38; padding:24px;">
        <div style="max-width:640px; margin:0 auto; background:#fcfeff; border-radius:16px; padding:24px;">
            <h1 style="margin-top:0;">رسالة جديدة من موقع بيوكسون</h1>
            <p><strong>الاسم:</strong> {{ $senderName }}</p>
            <p><strong>البريد الإلكتروني:</strong> {{ $senderEmail }}</p>
            <p><strong>رقم الهاتف:</strong> {{ $senderPhone ?: '—' }}</p>
            <p><strong>اسم الشركة:</strong> {{ $senderCompany ?: '—' }}</p>
            <p><strong>الموضوع:</strong> {{ $subjectLine }}</p>
            <p style="white-space:pre-wrap; line-height:1.8;">{{ $messageBody }}</p>
        </div>
    </body>
</html>
