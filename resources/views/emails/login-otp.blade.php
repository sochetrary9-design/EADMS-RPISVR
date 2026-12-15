<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>EADMS Login OTP</title>
</head>
<body style="margin:0; padding:24px; background-color:#f8fafc; font-family:'Inter','Khmer OS Siemreap',Arial,sans-serif; color:#0f172a;">
    <div style="max-width:520px; margin:0 auto; background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden;">
        <div style="background:linear-gradient(135deg,#0D2137 0%,#1A3A5C 100%); padding:20px 24px; text-align:center;">
            <p style="margin:0; font-size:15px; font-weight:700; color:#F0C94A;">RPITSSVR • EADMS</p>
            <p style="margin:4px 0 0; font-size:12px; color:#e2e8f0;">ប្រព័ន្ធគ្រប់គ្រងឯកសាររដ្ឋបាលអេឡិចត្រូនិក</p>
        </div>
        <div style="padding:24px;">
            <p style="margin:0 0 12px; font-size:15px;">សួស្ដី <strong>{{ $user->name }}</strong>,</p>
            <p style="margin:0 0 16px; font-size:14px; line-height:1.6; color:#334155;">
                សូមប្រើប្រាស់លេខកូដផ្ទៀងផ្ទាត់ (OTP) ៦ ខ្ទង់ខាងក្រោម ដើម្បីបញ្ចប់ការចូលប្រើប្រាស់ប្រព័ន្ធ EADMS។
                លេខកូដនេះនឹងផុតកំណត់ក្នុងរយៈពេល <strong>{{ $expiresInMinutes }} នាទី</strong>។
            </p>
            <div style="margin:20px 0; padding:16px; background:#f0fdf4; border:1px dashed #027658; border-radius:10px; text-align:center;">
                <span style="font-size:32px; font-weight:800; letter-spacing:0.25em; color:#027658; font-family:monospace;">{{ $otpCode }}</span>
            </div>
            <p style="margin:0; font-size:12px; color:#64748b; line-height:1.6;">
                Please enter this 6-digit code within {{ $expiresInMinutes }} minutes. If you did not request this login, please ignore this email and change your password immediately.
            </p>
        </div>
    </div>
</body>
</html>
