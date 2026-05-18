<?php

$Webhook_url = 'https://automation.uxify.cloud/webhook/client-ad-brief';

if($_SERVER['REQUEST_METHOD'] !== 'POST')
{
    http_response_code(405);
    die('Method Not Allowed');
}


$payload = [

    // Receiver Phone Number
    'manager_phone' => trim($_POST['manager_phone'] ?? ''),

    //Company Info
    'company_name' => trim($_POST['company_name'] ?? ''),
    'industry' => trim($_POST['industry'] ?? ''),
    'website_url' => trim($_POST['website_url'] ?? ''),
    'social_media_links' => trim($_POST['social_media_links'] ?? ''),
    'brand_tone' => trim($_POST['brand_tone'] ?? ''),

    // Checkboxes come as array - join into string 
    'preferred_language' => implode(', ', $_POST['preferred_language'] ?? []),

   
    'product_service' => trim($_POST['product_service'] ?? ''),
    'campaign_objective' => trim($_POST['campaign_objective'] ?? ''),
    'campaign_duration' => trim($_POST['campaign_duration'] ?? ''),

    //Targat Audience
    'target_location' => trim($_POST['target_location'] ?? ''),
    'target_age_group' => trim($_POST['target_age_group'] ?? ''),
    'target_gender' => trim($_POST['target_gender'] ?? ''),
    'customer_type' => implode(', ', $_POST['customer_type'] ?? []),
    'customer_interest' => implode(', ', $_POST['customer_interest'] ?? []),

    'target_audience_notes' => trim($_POST['target_audience_notes'] ?? ''),
    'customer_pain_points' => trim($_POST['customer_pain_points'] ?? ''),
    'usp' => trim($_POST['usp'] ?? ''),
    'promotion_offer' => trim($_POST['promotion_offer'] ?? ''),
    'call_to_action' => trim($_POST['call_to_action'] ?? ''),
    'whatsapp_number' => trim($_POST['whatsapp_number'] ?? ''),

    //Creatve Direction
    'design_preference' => trim($_POST['design_preference'] ?? ''),
    'brand_colors' => trim($_POST['brand_colors'] ?? ''),
    'design_reference' => trim($_POST['design_reference'] ?? ''),
    'dos_and_donts' => trim($_POST['dos_and_donts'] ?? ''),

    // File And Assets
    'logo_link' => trim($_POST['logo_link'] ?? ''),
    'product_photo_links' => trim($_POST['product_photo_links'] ?? ''),

];

// Basic validation
if (empty($payload['company_name']) || empty($payload['industry']) || empty($payload['product_service']) || empty($payload['campaign_objective'])) {
    die('Error: Required fields are missing.');
}

// Send data to webhook
$ch = curl_init($Webhook_url);

curl_setopt_array($ch,[
    CURLOPT_POST=> true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);

// Handle Results
if($curl_error){
    http_response_code(500);
    die('Connection Error: ' . htmlspecialchars($curl_error));
}

if ($http_code >= 200 && $http_code < 300) {
    $result = json_decode($response, true);
    $job_id = $result['job_id'] ?? 'N/A';

    // Succss Page

    echo '<!DOCTYPE html><html><head>
        <meta charset="UTF-8">
        <title>Brief Submitted</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-slate-100 flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-2xl shadow-xl p-10 text-center max-w-md">
            <div class="text-5xl mb-4">✅</div>
            <h1 class="text-2xl font-bold text-blue-700 mb-2">Brief Submitted!</h1>
            <p class="text-slate-500 mb-4">Your campaign brief has been sent. Our AI is generating the ad content now.</p>
            <p class="text-sm text-slate-400">Job ID: <strong>' . htmlspecialchars($job_id) . '</strong></p>
            <a href="index.php" class="mt-6 inline-block bg-blue-700 text-white px-6 py-3 rounded-xl">Submit Another</a>
        </div>
    </body></html>';
}
else
{
    http_response_code(500);
    echo 'Submission Failed: Server responded with status ' . $http_code;
}


?>