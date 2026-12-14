<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;
use App\Models\Message;

class ContactController extends Controller
{
    // Render Contact Page
    public function index(): void
    {
        $contactContent = Page::getPage('contact');
        $this->render('contact', [
            'page' => $contactContent
        ]);
    }

    // Process Contact Form Submission securely
    public function submit(): void
    {
        // 1. Check Request Method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('contact');
        }

        // 2. CSRF Token Validation
        $csrfToken = $_POST['csrf_token'] ?? null;
        if (!\App\Core\Session::validateCsrfToken($csrfToken)) {
            $this->json(['error' => 'Security token validation failed (CSRF check). Refresh page and try again.'], 403);
            return;
        }

        // 3. Collect and Sanitize Inputs
        $name = $this->sanitizeString($_POST['name'] ?? '');
        $email = $this->validateEmail($_POST['email'] ?? '');
        $phone = $this->sanitizeString($_POST['phone'] ?? '');
        $category = $this->sanitizeString($_POST['category'] ?? '');
        $details = $this->sanitizeString($_POST['details'] ?? '');
        $subject = $this->sanitizeString($_POST['subject'] ?? '');

        // 4. Validate Mandatory Fields
        if (empty($name)) {
            $this->json(['error' => 'Please provide your name.'], 400);
            return;
        }
        if (!$email) {
            $this->json(['error' => 'Please enter a valid email address.'], 400);
            return;
        }

        // 5. Save Brief to Database
        $msgData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subject' => !empty($subject) ? $subject : (!empty($category) ? "Inquiry: " . ucwords(str_replace('-', ' ', $category)) : 'General Studio Brief'),
            'message' => !empty($subject)
                ? "Product: $subject\nClient Name: $name\nEmail: $email\nPhone: $phone\n\nProject details:\n$details"
                : "Client Name: $name\nEmail: $email\nPhone: $phone\nService/Category: $category\n\nProject details:\n$details",
            'status' => 'unread'
        ];

        try {
            $success = Message::save($msgData);
            if ($success) {
                // 6. Trigger Email Notification
                $this->sendEmailNotification($msgData);

                $this->json([
                    'success' => true,
                    'name' => $name,
                    'email' => $email
                ]);
            } else {
                $this->json(['error' => 'Failed to save message. Please try again.'], 500);
            }
        } catch (\Exception $e) {
            error_log("Contact Form submit error: " . $e->getMessage());
            $this->json(['error' => 'An error occurred during submission. please try again later.'], 500);
        }
    }

    // Helper: Send email notification via native mail or PHPMailer SMTP (configured in .env)
    private function sendEmailNotification(array $msg): void
    {
        $to = $_ENV['MAIL_TO_ADDRESS'] ?? $_ENV['MAIL_FROM_ADDRESS'] ?? 'info@printsignwrap.com.au';
        $subject = "[PrintSignWrap Website] " . $msg['subject'];
        $body = "New brief submitted via website contact form:\n\n" . $msg['message'];
        
        $fromName = $_ENV['MAIL_FROM_NAME'] ?? 'Print Sign Wrap';
        $fromAddress = $_ENV['MAIL_FROM_ADDRESS'] ?? 'info@printsignwrap.com.au';
        
        $headers = "From: " . $fromName . " <" . $fromAddress . ">\r\n" .
                   "Reply-To: " . $msg['email'] . "\r\n" .
                   "Content-Type: text/plain; charset=UTF-8\r\n" .
                   "X-Mailer: PHP/" . phpversion();

        // Native PHP mail fallback
        @mail($to, $subject, $body, $headers);
    }
}
