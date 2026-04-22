<?php
// Suppress any warnings/errors that could corrupt JSON output
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

// Include database connection
@include "./includes/conn.php";

function getJobStatistics($conn) {
    $stats = ['total_jobs' => 0, 'total_companies' => 0, 'total_users' => 0];
    
    // Check if database connection is valid
    if (!$conn || $conn->connect_error) {
        return $stats;
    }
    
    // Fix table name from jobposts to job_post
    $sql = "SELECT COUNT(*) as total FROM job_post";
    $result = $conn->query($sql);
    if ($result) {
        $stats['total_jobs'] = $result->fetch_assoc()['total'];
    }
    
    $sql = "SELECT COUNT(*) as total FROM company";
    $result = $conn->query($sql);
    if ($result) {
        $stats['total_companies'] = $result->fetch_assoc()['total'];
    }
    
    $sql = "SELECT COUNT(*) as total FROM users";
    $result = $conn->query($sql);
    if ($result) {
        $stats['total_users'] = $result->fetch_assoc()['total'];
    }
    
    return $stats;
}

function searchJobs($conn, $query) {
    // Check if database connection is valid
    if (!$conn || $conn->connect_error) {
        return [];
    }
    
    // Use correct table name and column names from job_post table
    $sql = "SELECT jp.*, c.companyname as company_name 
            FROM job_post jp 
            LEFT JOIN company c ON jp.id_company = c.id_company 
            WHERE jp.jobtitle LIKE ? OR 
                  jp.description LIKE ? OR 
                  jp.skills_ability LIKE ? 
            LIMIT 5";
    $searchTerm = "%" . $query . "%";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        return [];
    }
    
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result) {
        return [];
    }
    
    $jobs = [];
    while ($row = $result->fetch_assoc()) {
        // Create salary range from minimum and maximum
        $salary_range = '$' . number_format($row['minimumsalary']) . ' - $' . number_format($row['maximumsalary']);
        
        $jobs[] = [
            'title' => $row['jobtitle'],
            'company' => $row['company_name'] ?? 'Company Not Specified',
            'location' => 'Location Not Specified', // Would need to join with states/cities tables
            'salary' => $salary_range,
            'description' => substr($row['description'], 0, 100) . '...',
            'skills' => $row['skills_ability']
        ];
    }
    return $jobs;
}

function searchJobsByType($conn, $keywords, $job_type) {
    // Check if database connection is valid
    if (!$conn || $conn->connect_error) {
        return [];
    }
    
    // Convert job type to numeric ID
    $job_type_ids = [
        'full time' => 1,
        'part time' => 2, 
        'internship' => 3
    ];
    
    $job_type_id = $job_type_ids[$job_type] ?? 1;
    
    // Use correct table name and column names from job_post table
    $sql = "SELECT jp.*, c.companyname as company_name 
            FROM job_post jp 
            LEFT JOIN company c ON jp.id_company = c.id_company 
            WHERE (jp.jobtitle LIKE ? OR jp.description LIKE ? OR jp.skills_ability LIKE ?) AND jp.jobtype_id = ? 
            LIMIT 5";
    $searchTerm = "%" . $keywords . "%";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        return [];
    }
    
    $stmt->bind_param("sssi", $searchTerm, $searchTerm, $searchTerm, $job_type_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result) {
        return [];
    }
    
    $jobs = [];
    while ($row = $result->fetch_assoc()) {
        // Create salary range from minimum and maximum
        $salary_range = '$' . number_format($row['minimumsalary']) . ' - $' . number_format($row['maximumsalary']);
        
        $jobs[] = [
            'title' => $row['jobtitle'],
            'company' => $row['company_name'] ?? 'Company Not Specified',
            'location' => 'Location Not Specified', // Would need to join with states/cities tables
            'salary' => $salary_range,
            'description' => substr($row['description'], 0, 100) . '...',
            'skills' => $row['skills_ability']
        ];
    }
    return $jobs;
}

function getChatbotResponse($message, $conn) {
    $message = strtolower(trim($message));
    
    // Enhanced greeting patterns
    if (preg_match('/(hello|hi|hey|good morning|good afternoon|good evening|greetings|what\'s up)/', $message)) {
        return [
            'type' => 'greeting',
            'message' => "Hello! Welcome to JobifyHub! I'm your AI assistant. How can I help you today? You can ask me about jobs, companies, registration, or application process.",
            'quick_replies' => ['Find Jobs', 'Register', 'Application Help', 'Company Info']
        ];
    }
    
    // Job search patterns - enhanced step-by-step flow
    if (preg_match('/(job|search|find|looking for)/', $message)) {
        // Extract keywords from message
        $keywords = preg_replace('/(job|search|find|looking for|want|need)/', '', $message);
        $keywords = trim($keywords);
        
        if (empty($keywords)) {
            return [
                'type' => 'job_search_step1',
                'message' => "I can help you find your perfect job! Let's start step by step.\n\nFirst, what industry are you interested in?",
                'quick_replies' => ['IT & Telecommunication', 'Marketing/Sales', 'Engineer/Architects', 'Accounting/Finance', 'Education/Training', 'Gen Mgt/Admin', 'Design/Creative', 'Medical/Pharma', 'Other']
            ];
        }
        
        // Check if user specified industry
        $industries = [
            'it & telecommunication' => 14, 'marketing/sales' => 15, 'engineer/architects' => 5,
            'accounting/finance' => 1, 'education/training' => 4, 'gen mgt/admin' => 8,
            'design/creative' => 9, 'medical/pharma' => 18, 'supply chain/ procurement' => 3
        ];
        
        $selected_industry = null;
        foreach ($industries as $industry_name => $industry_id) {
            if (strpos($keywords, $industry_name) !== false) {
                $selected_industry = $industry_id;
                break;
            }
        }
        
        if ($selected_industry) {
            return [
                'type' => 'job_search_step2',
                'message' => "Great! You selected " . ucfirst(str_replace('/', ' & ', $keywords)) . ".\n\nNow, what type of job are you looking for?",
                'quick_replies' => ['Full Time', 'Part Time', 'Internship', 'Remote', 'Entry Level', 'Senior Level'],
                'industry_id' => $selected_industry
            ];
        }
        
        // If user specified job type but not industry
        $job_types = ['full time', 'part time', 'internship', 'remote', 'entry level', 'senior level'];
        $selected_job_type = null;
        foreach ($job_types as $job_type) {
            if (strpos($keywords, $job_type) !== false) {
                $selected_job_type = $job_type;
                break;
            }
        }
        
        if ($selected_job_type) {
            // Search for jobs with the specified criteria
            $jobs = searchJobsByType($conn, $keywords, $selected_job_type);
            if (!empty($jobs)) {
                $response = "Perfect! I found some matching jobs for you:\n\n";
                $count = 0;
                foreach ($jobs as $job) {
                    if ($count >= 2) break; // Show only 2 jobs
                    $response .= "📌 {$job['title']}\n";
                    $response .= "   🏢 {$job['company']}\n";
                    $response .= "   💰 {$job['salary']}\n";
                    $response .= "   📍 {$job['location']}\n\n";
                    $count++;
                }
                $response .= "🔗 [View All Job Listings](http://localhost/jobportal/findjobs.php)\n\n";
                $response .= "Would you like to see more details about these positions?";
                return [
                    'type' => 'job_search_results', 
                    'message' => $response,
                    'job_count' => min(2, count($jobs)),
                    'total_jobs' => count($jobs)
                ];
            } else {
                return [
                    'type' => 'job_search_results', 
                    'message' => "I couldn't find jobs matching your criteria. Try different keywords or browse all jobs:\n\n🔗 [View All Job Listings](http://localhost/jobportal/findjobs.php)"
                ];
            }
        }
        
        // Default job search with keywords
        $jobs = searchJobs($conn, $keywords);
        if (!empty($jobs)) {
            $response = "I found some relevant jobs for you:\n\n";
            $count = 0;
            foreach ($jobs as $job) {
                if ($count >= 2) break; // Show only 2 jobs
                $response .= "📌 {$job['title']}\n";
                $response .= "   🏢 {$job['company']}\n";
                $response .= "   💰 {$job['salary']}\n";
                $response .= "   📍 {$job['location']}\n\n";
                $count++;
            }
            $response .= "🔗 [View All Job Listings](http://localhost/jobportal/findjobs.php)\n\n";
            $response .= "Would you like to see more details about these positions?";
            return [
                'type' => 'job_search_results', 
                'message' => $response,
                'job_count' => min(2, count($jobs)),
                'total_jobs' => count($jobs)
            ];
        } else {
            return [
                'type' => 'job_search_step1', 
                'message' => "I couldn't find jobs matching '$keywords'. Let's try a different approach!\n\nWhat industry are you interested in?",
                'quick_replies' => ['IT & Telecommunication', 'Marketing/Sales', 'Engineer/Architects', 'Accounting/Finance', 'Education/Training', 'Gen Mgt/Admin', 'Design/Creative', 'Medical/Pharma', 'Other']
            ];
        }
    }
    
    // Registration help
    if (preg_match('/(register|signup|create account|new account)/', $message)) {
        return [
            'type' => 'registration',
            'message' => "Creating an account is easy! Click on the Login button and then select the Register tab. You'll need to provide:\n· Email address\n· Password\n· Full name\n· Phone number\n· Resume upload\n\nAfter registration, you can apply for jobs and save your favorites."
        ];
    }
    
    // Login help
    if (preg_match('/(login|sign in|access|can\'t login)/', $message)) {
        return [
            'type' => 'login',
            'message' => "To login, use your registered email and password. If you forgot your password, click on 'Forgot Password' link. Make sure:\n· Email is spelled correctly\n· Caps lock is off\n· You're using the correct password\n\nStill having issues? Contact our support team."
        ];
    }
    
    // Application help
    if (preg_match('/(apply|application|how to apply)/', $message)) {
        return [
            'type' => 'application',
            'message' => "To apply for a job:\n1. First, login to your account\n2. Browse jobs or search for specific positions\n3. Click on any job to see details\n4. Click the 'Apply' button\n5. Your profile information will be automatically sent\n6. You can track your applications in your dashboard\n\nMake sure your resume is up-to-date!"
        ];
    }
    
    // Company information
    if (preg_match('/(company|companies|employer)/', $message)) {
        $stats = getJobStatistics($conn);
        return [
            'type' => 'company_info',
            'message' => "We have {$stats['total_companies']} companies registered on JobifyHub! You can browse companies by industry, location, or size. Each company profile shows their job openings, company details, and reviews. Would you like to explore specific companies?"
        ];
    }
    
    // Statistics
    if (preg_match('/(statistics|stats|numbers|how many)/', $message)) {
        $stats = getJobStatistics($conn);
        return [
            'type' => 'statistics',
            'message' => "Here are JobifyHub's current statistics:\n· Total Jobs: {$stats['total_jobs']}\n· Registered Companies: {$stats['total_companies']}\n· Job Seekers: {$stats['total_users']}\n\nNew jobs are added daily. Check back often for the latest opportunities!"
        ];
    }
    
    // Resume help
    if (preg_match('/(resume|cv|upload resume)/', $message)) {
        return [
            'type' => 'resume',
            'message' => "Your resume is crucial for job applications! Tips:\n· Upload in PDF or DOC format\n· Include work experience and education\n· Highlight relevant skills\n· Keep it updated and professional\n· You can upload it during registration or update it later in your profile\n\nA good resume increases your chances of getting hired!"
        ];
    }
    
    // Contact/support
    if (preg_match('/(contact|support|help|issue|problem)/', $message)) {
        return [
            'type' => 'support',
            'message' => "I'm here to help! For additional support:\n· Email: support@jobifyhub.com\n· Phone: +1-800-JOBS (Mon-Fri, 9AM-6PM)\n· Live chat available on website\n· FAQ section in Help Center\n\nWhat specific issue can I help you with right now?"
        ];
    }
    
    // Default response
    return [
        'type' => 'default',
        'message' => "I'm here to help you with JobifyHub! You can ask me about:\n· Job searches ('find software developer jobs')\n· Company information\n· Registration and login help\n· Application process\n· Resume tips\n· Platform statistics\n\nWhat would you like to know?"
    ];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST['message'] ?? '';
    
    if (empty($message)) {
        echo json_encode(['error' => 'Message is required']);
        exit;
    }
    
    $response = getChatbotResponse($message, $conn);
    echo json_encode($response);
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>