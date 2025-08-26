<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON input']);
    exit;
}

// Validate required fields
$required_fields = ['from', 'to', 'days', 'budget', 'transport'];
foreach ($required_fields as $field) {
    if (empty($input[$field])) {
        http_response_code(400);
        echo json_encode(['error' => "Missing required field: $field"]);
        exit;
    }
}

// Extract form data
$from = $input['from'];
$to = $input['to'];
$days = intval($input['days']);
$interests = isset($input['interests']) ? $input['interests'] : [];
$budget = $input['budget'];
$transport = $input['transport'];

// Create prompt for Gemini API
$interestsText = empty($interests) ? 'general sightseeing' : implode(', ', $interests);

$prompt = "Create a detailed travel plan for a {$days}-day trip from {$from} to {$to} in Sri Lanka.

Travel Details:
- Duration: {$days} days
- Budget: {$budget}
- Transport preference: {$transport}
- Interests: {$interestsText}

Please provide a comprehensive travel plan in the following JSON format:

{
  \"itinerary\": [
    {
      \"day\": 1,
      \"title\": \"Day title\",
      \"activities\": [
        {
          \"time\": \"09:00 AM\",
          \"activity\": \"Activity description\",
          \"location\": \"Location name\",
          \"duration\": \"2 hours\",
          \"cost\": \"Estimated cost\"
        }
      ],
      \"accommodation\": {
        \"name\": \"Hotel/Guesthouse name\",
        \"type\": \"Budget/Medium/Luxury\",
        \"price_range\": \"Price range per night\",
        \"description\": \"Brief description\"
      }
    }
  ],
  \"restaurants\": [
    {
      \"name\": \"Restaurant name\",
      \"cuisine\": \"Cuisine type\",
      \"budget\": \"Low/Medium/High\",
      \"specialties\": [\"dish1\", \"dish2\"],
      \"location\": \"Area/Address\",
      \"price_range\": \"Price range\"
    }
  ],
  \"transport_options\": [
    {
      \"type\": \"Transport type\",
      \"description\": \"Description\",
      \"cost\": \"Cost estimate\",
      \"booking_info\": \"How to book\"
    }
  ],
  \"total_estimated_cost\": {
    \"accommodation\": \"Cost estimate\",
    \"food\": \"Cost estimate\",
    \"transport\": \"Cost estimate\",
    \"activities\": \"Cost estimate\",
    \"total\": \"Total estimate\"
  },
  \"tips\": [
    \"Useful tip 1\",
    \"Useful tip 2\",
    \"Useful tip 3\"
  ]
}

Make sure all recommendations are realistic for Sri Lanka, include local experiences, and match the specified budget level.";

// Gemini API configuration
$api_key = 'AIzaSyBz17QD8nCNs_8qW5AtLM-QbWZlb6d9E6Y';
$api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';

// Prepare request data
$request_data = [
    'contents' => [
        [
            'parts' => [
                [
                    'text' => $prompt
                ]
            ]
        ]
    ],
    'generationConfig' => [
        'temperature' => 0.7,
        'maxOutputTokens' => 4096
    ]
];

// Initialize cURL
$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $api_url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($request_data),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-goog-api-key: ' . $api_key
    ],
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => false
]);

// Execute request
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);

curl_close($ch);

// Handle cURL errors
if ($curl_error) {
    http_response_code(500);
    echo json_encode(['error' => 'API request failed: ' . $curl_error]);
    exit;
}

// Handle HTTP errors
if ($http_code !== 200) {
    http_response_code(500);
    echo json_encode(['error' => 'API request failed with status: ' . $http_code, 'response' => $response]);
    exit;
}

// Parse API response
$api_response = json_decode($response, true);

if (!$api_response || !isset($api_response['candidates'][0]['content']['parts'][0]['text'])) {
    http_response_code(500);
    echo json_encode(['error' => 'Invalid API response format']);
    exit;
}

// Extract the generated text
$generated_text = $api_response['candidates'][0]['content']['parts'][0]['text'];

// Try to extract JSON from the response (remove markdown formatting if present)
$json_start = strpos($generated_text, '{');
$json_end = strrpos($generated_text, '}');

if ($json_start !== false && $json_end !== false) {
    $json_content = substr($generated_text, $json_start, $json_end - $json_start + 1);
    $travel_plan = json_decode($json_content, true);
    
    if ($travel_plan) {
        // Add metadata
        $travel_plan['generated_at'] = date('Y-m-d H:i:s');
        $travel_plan['form_data'] = [
            'from' => $from,
            'to' => $to,
            'days' => $days,
            'interests' => $interests,
            'budget' => $budget,
            'transport' => $transport
        ];
        
        echo json_encode([
            'success' => true,
            'travel_plan' => $travel_plan
        ]);
    } else {
        // If JSON parsing fails, return the raw text
        echo json_encode([
            'success' => true,
            'travel_plan' => [
                'raw_response' => $generated_text,
                'note' => 'Could not parse structured data, returning raw response'
            ]
        ]);
    }
} else {
    // If no JSON found, return the raw text
    echo json_encode([
        'success' => true,
        'travel_plan' => [
            'raw_response' => $generated_text,
            'note' => 'No structured data found, returning raw response'
        ]
    ]);
}
?>
