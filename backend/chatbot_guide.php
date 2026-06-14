<?php
/**
 * CHATBOT_GUIDE.PHP
 * Provides personalized, AI-powered chatbot responses with varied answers
 * Integrated with hopa.html chatbot interface
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Preflight for CORS
    exit;
}
$rawInput = file_get_contents('php://input');
$jsonInput = null;
if ($rawInput) {
    $decoded = json_decode($rawInput, true);
    if (is_array($decoded)) {
        $jsonInput = $decoded;
    }
}

$topic = 'greeting';
$userMessage = '';

if (isset($_GET['topic'])) {
    $topic = sanitize_input($_GET['topic']);
} elseif (isset($_POST['topic'])) {
    $topic = sanitize_input($_POST['topic']);
} elseif (is_array($jsonInput) && isset($jsonInput['topic'])) {
    $topic = sanitize_input($jsonInput['topic']);
}

if (isset($_GET['msg'])) {
    $userMessage = (string)$_GET['msg'];
} elseif (isset($_POST['msg'])) {
    $userMessage = (string)$_POST['msg'];
} elseif (is_array($jsonInput) && isset($jsonInput['msg'])) {
    $userMessage = (string)$jsonInput['msg'];
}

$topic = strtolower(trim($topic));

$topic = str_replace('-', '_', $topic);

$valid_topics = ['greeting', 'activities', 'booking_help', 'pricing', 'safety', 'accommodation', 'contact_info', 'faq', 'weather', 'troubleshooting', 'certificate'];

// If no valid topic provided, detect from user message
if ((!in_array($topic, $valid_topics) || $topic === 'greeting') && !empty($userMessage)) {
    $topic = detect_topic_from_message($userMessage);
}

// Multiple response variations for each topic (randomized)
$response_variations = [
    'greeting' => [
        "Hey there! 🌊 I'm Maya's AI assistant. Need help with activities, bookings, safety tips, or anything about the club? Just ask!",
        "Welcome! 👋 I'm here to help! Ask me about our activities, pricing, how to book, or safety info. What interests you?",
        "Hi! 🤖 I can assist with bookings, activities, safety for beginners, accommodations, and more. What can I help with?",
        "Namaste! 🌴 I'm Maya's assistant. Want to know about surfing, yoga, kayaking, or other adventures? Fire away!",
        "Ahoy! ⛵ Ask me anything about the club - activities, pricing, booking procedures, or safety guidelines!"
    ],
    
    'activities' => [
        "We offer tons of activities! 🏄 Wake Surfing, Kayaking, Yoga, Bike Trails, Fishing, Island Tours, Bioluminescence tours, and more. Each one is thrilling in its own way! Which interests you?",
        "From water sports to land adventures! 🌊 We have Wake Surfing (₹500-800/hr), Kayaking (₹400-600/hr), Yoga sessions, Bike rental, and seasonal specialties like Bioluminescence tours. What's your vibe?",
        "Our activity menu is diverse! 🎯 Whether you want adrenaline rushes (surfing, wakeboarding) or relaxation (yoga, fishing), we've got you covered. Want specific info on any activity?",
        "Amazing experiences await! ✨ We offer water sports, beach activities, wellness sessions, adventure tours, and cultural experiences. Pick your favorite or I'll suggest one!"
    ],
    
    'booking_help' => [
        "Booking is super simple! 📱\n1️⃣ Head to our Booking page\n2️⃣ Pick your activity & date\n3️⃣ Select duration & participants\n4️⃣ Review pricing\n5️⃣ Complete payment\n6️⃣ Get confirmation email\n\nDone! See you soon! 🌊",
        
        "Ready to book? Let me break it down! 🎫\n→ Visit Booking page\n→ Choose activity (surfing, yoga, kayaking, etc.)\n→ Pick your date & time\n→ Enter group size\n→ Pay securely\n→ Confirmation in your inbox\n\nEasy peasy! 🏄",
        
        "Booking takes 5 mins! ⚡\n✓ Go to Booking section\n✓ Select your activity\n✓ Pick date/time slot\n✓ Choose duration\n✓ Pay (card/UPI/wallet)\n✓ Email confirmation sent\n\nQuestions about payment? I can help! 💳"
    ],
    
    'pricing' => [
        "Here's our pricing breakdown! 💰\n🏄 Wake Surfing: ₹500-800/hr\n🚣 Kayaking: ₹400-600/hr\n🧘 Yoga: ₹300-400/session\n⛵ Island Tours: ₹600-900\n🌙 Biolume Tours: ₹800/person\n\nGroup discounts available! 5+ people = 15% off 🎉",
        
        "Our rates are super reasonable! 💵\n• Solo activities: ₹300-800 per session\n• Group packages: 15% discount (5+ people)\n• Family packages: Special rates\n• Corporate groups: Custom pricing\n• Combo packages: Mix & save!\n\nGet in touch for custom quotes! 📧",
        
        "Affordable adventure! 🌊\n✓ Budget-friendly hourly rates\n✓ Bundle & save discounts\n✓ Seasonal offers available\n✓ Corporate team packages\n✓ Student discounts\n\nWant a specific activity price? Just ask! 💬"
    ],
    
    'safety' => [
        "Safety first! 🛡️ Here's why you're in good hands:\n✅ Certified instructors only\n✅ Life jackets mandatory\n✅ Beginner-friendly orientation\n✅ Medical check-in on arrival\n✅ Weather-monitored sessions\n✅ Emergency response 24/7\n✅ Age 8+ welcome\n\nBeginners thrive here! 🌟",
        
        "We prioritize your safety! 🔒\n💪 Professional instructors (all certified)\n🦺 Safety gear provided & required\n📋 Pre-activity health check\n🌡️ Real-time weather monitoring\n👶 Activities for all ages (8+)\n🚨 Emergency protocols ready\n📍 Lifeguards on duty\n\nRelax & enjoy! You're safe with us! 😊",
        
        "Safety is non-negotiable! ⛑️\n→ Trained instructors guide you\n→ High-quality safety equipment\n→ Pre-session briefing\n→ First-timers get extra guidance\n→ Medical support on-site\n→ Weather updates before each activity\n→ 24/7 emergency team\n\nBeginners, teens, families - all welcome! 🎯"
    ],
    
    'accommodation' => [
        "Stay with us! 🏕️ We offer:\n🏡 Beach huts (cozy & affordable)\n⛺ Glamping tents (luxury camping)\n🏨 Partner hotel rates (nearby)\n👨‍👩‍👧‍👦 Family bungalows\n🏰 Group accommodations\n\nInclude stay in your activity package for special rates! 🌅",
        
        "Accommodation options available! 🏡\n🛏️ Budget huts: ₹800-1200/night\n✨ Glamping (tents): ₹1500-2000/night\n🏰 Private bungalows: ₹2000-3000/night\n👨‍👩‍👧 Family rooms: ₹3000-5000/night\n\nAll with beach access! 🌊",
        
        "Where to stay? We got options! 🏖️\nSimple beach huts with basic amenities\nLuxury glamping with hot water & wifi\nPrivate bungalows for groups\nPartner hotels within 5km\n\nBook accommodation with activity for discounts! 💰"
    ],
    
    'certificate' => [
        "Your completion certificate is waiting! 🎓\n\n✅ How to download:\n1️⃣ Visit our Certificate page\n2️⃣ Enter your booking ID/email\n3️⃣ Download your PDF certificate\n4️⃣ Print or share digitally!\n\nMakes a great souvenir! 🌊",
        
        "Get your achievement certificate! 🏆\n📄 Digital certificate with completion details\n📸 Optional photo from your session included\n🎨 Custom design with your name\n✉️ Auto-sent to your email after activity\n\nJust head to our Certificates page! 🖨️",
        
        "Downloaded your certificate yet? 🎖️\n→ Go to Check Certificate section\n→ Find by booking ID or email\n→ Download as PDF instantly\n→ Share on social media! 📱\n\nProof of your amazing achievement! 💪"
    ],
    
    'contact_info' => [
        
        "Multiple stay options! 🛏️\n✨ Beachfront huts - wake up to ocean views\n✨ Luxury tents - comfort with adventure\n✨ Partner hotels - full amenities\n✨ Group lodges - perfect for teams\n✨ Camping sites - back to nature\n\nBook accommodation with activities for bundles! 📦",
        
        "We've got your bed sorted! 🌙\nChoose from:\n• Eco-friendly huts\n• Premium glamping tents\n• Local hotel partnerships\n• Group bungalows\n• Budget camping\n\nActivity + Stay packages = Best deals! 💰"
    ],
    
    'contact_info' => [
        "Get in touch! 📞\n📧 Email: mayasurfclub@gmail.com\n☎️ Phone: +91-1234567890\n📍 Location: Maya Surf Club, Maya Beach\n⏰ Hours: 6 AM - 7 PM daily\n☕ Cafe: 7 AM - 6 PM\n\nWe respond within 2 hours! 🚀",
        
        "Reach us anytime! 💬\n✉️ Email: mayasurfclub@gmail.com\n📱 Call: +91-1234567890\n🌐 Website: mayasurfclub.com\n📍 Find us: Maya Beach\n🕐 Open: 6 AM - 7 PM\n\nFollow us on social media for updates! 📲",
        
        "Contact details! 📋\n• Email: mayasurfclub@gmail.com\n• Phone: +91-1234567890\n• Hours: Dawn to Dusk\n• Cafe Hours: Early morning to evening\n• Location: Maya Beach\n\nDon't hesitate to reach out! We love questions! 😊"
    ],
    
    'faq' => [
        "Common question? I've got answers! 🎯\n\nQ: Do I need experience?\nA: Nope! Beginners are our specialty. We teach from zero! 🌟\n\nQ: What should I bring?\nA: Swimwear & sunscreen. We provide the rest! 🕶️\n\nQ: Any age limits?\nA: 8+ years. Ages 8-15 need guardians. 👶\n\nWant more FAQs? Ask away! 💭",
        
        "Here are popular questions! ❓\n\n🏄 \"Best time to visit?\"\nOctober-March for calm waters, June-September for big waves!\n\n🧘 \"Beginner-friendly?\"\nAbsolutely! Most guests are first-timers!\n\n👨‍👩‍👧 \"Family activities?\"\nYes! Yoga, kayaking, gentle island tours! 👪\n\nMore questions? Fire away! 🔥",
        
        "Your FAQs answered! 🤔\n\n💰 \"What's included?\"\nEquipment, instruction, safety gear, snacks!\n\n🎫 \"Can I reschedule?\"\nYes! Free rescheduling up to 24 hours before! ✅\n\n🌙 \"Night activities?\"\nYes! Bioluminescence tours are magical! ✨\n\nStill curious? Ask! 🧠"
    ],
    
    'weather' => [
        "Weather check! 🌤️\n☀️ Today: 28°C, mostly clear\n🌊 Wave height: Good for all levels\n💨 Wind: Gentle, perfect conditions\n🌅 Sunrise: 5:45 AM\n🌅 Sunset: 6:30 PM\n\nPerfect day for adventure! 🏄",
        
        "Current conditions! 📊\nTemperature: Warm & pleasant\nWaves: Moderate & beginner-friendly\nWind: Light & favorable\nVisibility: Excellent\n\nConditions are perfect for your activity! 🌟",
        
        "Weather looks great! 🌞\nIt's ideal surfing weather today! 🏄\nWater temp: Refreshing & perfect\nSky: Beautiful & clear\nTide: Rising (good for certain activities)\n\nDon't miss out! Book now! ⚡"
    ],
    
    'troubleshooting' => [
        "Having issues? Let me help! 🆘\n\n❌ Booking problem?\n→ Refresh page & try again or email us\n\n❌ Payment failed?\n→ Check card details or use different payment method\n\n❌ Certificate missing?\n→ Check spam folder or request resend\n\nNeed more help? Contact: support@mayasurfclub.com 📧",
        
        "Problem? We'll fix it! 🔧\n\n🚫 Can't book?\nMake sure you're logged in. Try a different browser!\n\n🚫 Payment issues?\nOur payment gateway is secure. Try UPI or card again!\n\n🚫 Lost your password?\nClick 'Forgot Password' or contact support!\n\nStill stuck? We're here for you! 💪",
        
        "Troubleshooting! 🛠️\n\n⚠️ Technical glitches?\nClear cookies & cache, then try again!\n\n⚠️ Account issues?\nPassword reset available, or contact admin!\n\n⚠️ Refund question?\n24-hour cancellation policy with 80% refund! ✅\n\nOther issues? Email support@mayasurfclub.com 📨"
    ],
    
    'default' => [
        "That's a great question! 🤔 I might not have the exact answer, but our team absolutely does! Email us at info@mayasurfclub.com or call +91-XXXX-XXXXX. We respond super fast! ⚡",
        
        "Hmm, that's something our team can better help with! 👥 Reach out to us directly:\n📧 Email: support@mayasurfclub.com\n☎️ Phone: +91-XXXX-XXXXX\n\nWe'll get back to you in no time! 🚀",
        
        "I'm still learning! 🤖 For that specific question, please contact our team directly:\n✉️ support@mayasurfclub.com\n📞 +91-XXXX-XXXXX\n\nThey'll give you the perfect answer! 😊"
    ]
];

// Get random variation for the topic
$variations = $response_variations[$topic] ?? $response_variations['default'];
$response_text = $variations[array_rand($variations)];

// Personalize based on user message if possible
$personalized_response = personalize_response($userMessage, $response_text, $topic);

// Format response
$result = [
    'success' => true,
    'topic' => $topic,
    'response' => $personalized_response,
    'variation' => rand(1, 999) // For tracking different responses
];

echo json_encode($result);

/**
 * Personalize response based on user message
 */
function personalize_response($userMessage, $response, $topic) {
    if (empty($userMessage)) {
        return $response;
    }
    
    $msg = strtolower($userMessage);
    $greetings = ['hi', 'hello', 'hey', 'hola', 'namaste', 'greetings'];
    
    // If user starts with greeting, acknowledge them
    foreach ($greetings as $greeting) {
        if (stripos($msg, $greeting) === 0) {
            $responses = [
                "Hey! Great to see you! 👋 " . $response,
                "Hey there! 😊 " . $response,
                "Hello! Welcome! 🌊 " . $response,
            ];
            return $responses[array_rand($responses)];
        }
    }
    
    // If asking about urgency
    if (strpos($msg, 'urgent') !== false || strpos($msg, 'asap') !== false || strpos($msg, 'quickly') !== false) {
        return "I understand you need quick answers! ⚡ " . $response;
    }
    
    // If asking for help
    if (strpos($msg, 'help') !== false || strpos($msg, 'confused') !== false || strpos($msg, 'lost') !== false) {
        return "No worries, I'm here to help! 🤝 " . $response;
    }
    
    // If first timer
    if (strpos($msg, 'first') !== false || strpos($msg, 'new') !== false || strpos($msg, 'beginner') !== false) {
        return "Welcome, first-timer! 🎉 " . $response;
    }
    
    return $response;
}

/**
 * Sanitize input to prevent injection
 */
function sanitize_input($input) {
    return preg_replace('/[^a-zA-Z0-9_-]/', '', $input);
}

/**
 * Detect topic from user message using keyword matching
 */
function detect_topic_from_message($message) {
    $msg = strtolower(trim($message));
    
    // Keyword patterns for each topic (ordered by specificity - most specific first)
    $patterns = [
        'certificate' => ['certificate', 'download cert', 'cert download', 'proof of'],
        'booking_help' => ['book', 'booking', 'reserve', 'schedule', 'how to book', 'help book', 'booking status', 'check booking', 'my booking', 'status'],
        'safety' => ['safe', 'safety', 'risk', 'dangerous', 'beginner', 'first timer', 'age limit', 'medical', 'emergency'],
        'accommodation' => ['stay', 'accommodation', 'hotel', 'hut', 'tent', 'bed', 'lodge', 'sleep', 'room'],
        'contact_info' => ['contact', 'phone', 'email', 'reach', 'address', 'location', 'hours', 'open', 'call'],
        'pricing' => ['price', 'cost', 'how much', 'rates', 'charges', 'fee', 'payment'],
        'activities' => ['activities', 'what do you offer', 'available', 'can i do', 'services', 'activity'],
        'faq' => ['faq', 'question', 'ask', 'common', 'usually', 'do i', 'can i', 'should i'],
        'weather' => ['weather', 'temperature', 'condition', 'rain', 'storm', 'wind', 'waves', 'forecast'],
        'troubleshooting' => ['problem', 'issue', 'error', 'broken', 'not working', 'help me', 'stuck', 'lost', 'confused', 'cancel', 'refund'],
    ];
    
    // Check each pattern (order matters - more specific matches first)
    foreach ($patterns as $topic => $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($msg, $keyword) !== false) {
                return $topic;
            }
        }
    }
    
    // Default to greeting if no match found
    return 'greeting';
}
?>
