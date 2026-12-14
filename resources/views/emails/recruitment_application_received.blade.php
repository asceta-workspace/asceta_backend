<!DOCTYPE html>
<html>

<head>
    <title>Application for Recruitment</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div
        style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-top: 5px solid #2563eb;">
        <p>Dear {{ $applicantName }},</p>

        <p>Thank you for your interest in joining the workforce of Abia State College of Education, Arochukwu (ASCETA).</p>

        <p>We are pleased to confirm that your recruitment application has been successfully submitted and received by the institution.</p>

        <p>Your recruitment application details are provided below:</p>

        <h3 style="color: #2563eb;">RECRUITMENT APPLICATION DETAILS</h3>
        <div style="background-color: #f3f4f6; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p style="margin: 5px 0;"><strong>Applicant's Name:</strong> {{ $applicantName }}</p>
            <p style="margin: 5px 0;"><strong>Application Number:</strong> <span
                    style="font-size: 1.2em; font-weight: bold; color: #2563eb;">{{ $applicationNumber }}</span></p>
            <p style="margin: 5px 0;"><strong>Position Applied For:</strong> {{ $jobTitle }}</p>
            <p style="margin: 5px 0;"><strong>Department:</strong> {{ $department }}</p>
            <p style="margin: 5px 0;"><strong>Date Submitted:</strong> {{ $applicationDate }}</p>
        </div>

        <h3 style="color: #2563eb;">IMPORTANT INFORMATION</h3>
        <p>Please keep your Application Number safe, as it will serve as your unique reference throughout the recruitment process. You may be required to provide this number when making enquiries or checking the status of your application.</p>

        <p>Our recruitment team will review your application, and shortlisted candidates will be contacted through their registered email address or phone number regarding subsequent stages of the recruitment process.</p>

        <p>Please note that submission of an application does not guarantee employment.</p>

        <p>We appreciate your interest in working with ASCETA and wish you success throughout the recruitment process.</p>

        <p>Kind regards,</p>

        <p>Recruitment Unit<br>
            Abia State College of Education, Arochukwu (ASCETA)<br>
            Website: <a href="https://asceta.edu.ng">https://asceta.edu.ng</a></p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 0.8em; color: #888;">Abia State College of Education (Technical) Arochukwu</p>
    </div>
</body>

</html>
