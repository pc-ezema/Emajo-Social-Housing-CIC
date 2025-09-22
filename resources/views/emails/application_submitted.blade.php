<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Application</title>
</head>
<body>
    <h2>New Housing Application</h2>

    <p><strong>Full Name:</strong> {{ $application->full_name }}</p>
    <p><strong>Date of Birth:</strong> {{ $application->dob }}</p>
    <p><strong>Gender:</strong> {{ ucfirst($application->gender) }}</p>
    <p><strong>NIN:</strong> {{ $application->nin }}</p>
    <p><strong>Address:</strong> {{ $application->address }}</p>
    <p><strong>Phone:</strong> {{ $application->phone ?? 'N/A' }}</p>
    <p><strong>Email:</strong> {{ $application->email ?? 'N/A' }}</p>
    <p><strong>Reason for Accommodation:</strong> {{ $application->reason }}</p>
    <p><strong>Immigration Status:</strong> {{ $application->immigration_status }}</p>
</body>
</html>
