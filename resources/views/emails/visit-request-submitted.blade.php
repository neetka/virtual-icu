<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New ICU Visit Request</title>
</head>
<body>
    <h1>New ICU Visit Request</h1>

    <p>Hello {{ $doctor->name ?? 'Doctor' }},</p>

    <p>A new visit request has been submitted for your patient.</p>

    <ul>
        <li><strong>Patient:</strong> {{ $patient->patient_name }}</li>
        <li><strong>ICU Room:</strong> {{ $patient->icu_room }}</li>
        <li><strong>Requested by:</strong> {{ $family->name }}</li>
        <li><strong>Visit time:</strong> {{ $visitRequest->visit_time->format('M d, Y \a\t g:i A') }}</li>
        @if($visitRequest->notes)
            <li><strong>Notes:</strong> {{ $visitRequest->notes }}</li>
        @endif
    </ul>

    <p>Please review and approve or reject this request in the Virtual ICU dashboard.</p>

    <p>Thank you,<br>The Virtual ICU Team</p>
</body>
</html>
