<?php

namespace App\Http\Controllers;

use App\Models\Email;
use App\Mail\CustomEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class EmailController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Email::count(),
            'sent' => Email::successful()->count(),
            'failed' => Email::failed()->count(),
            'pending' => Email::pending()->count(),
        ];

        $emails = Email::latest()->paginate(10);

        return view('emails.index', compact('emails', 'stats'));
    }

    public function create()
    {
        return view('emails.create');
    }

    public function store(Request $request)
    {
        // Rate limiting check
        $key = 'email-send:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $seconds = RateLimiter::availableIn($key);
            return redirect()->back()
                ->with('error', "Too many emails sent. Please wait {$seconds} seconds before sending again.");
        }

        $validator = Validator::make($request->all(), [
            'recipient_email' => 'required|email',
            'recipient_name' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,zip,rar,txt', // 10MB max per file
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Spam detection
        if ($this->detectSpam($request->body, $request->subject)) {
            return redirect()->back()
                ->with('error', 'Your message appears to contain spam-like content. Please revise and try again.')
                ->withInput();
        }

        $attachments = [];

        // Handle multiple file uploads
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $originalName = $file->getClientOriginalName();
                $storedPath = $file->store('attachments', 'public');
                $fullPath = storage_path('app/public/' . $storedPath);

                $attachments[] = [
                    'name' => $originalName,
                    'path' => $fullPath,
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        // Sanitize HTML content
        $sanitizedBody = $this->sanitizeHtml($request->body);

        $email = Email::create([
            'recipient_email' => $request->recipient_email,
            'recipient_name' => $request->recipient_name,
            'subject' => $request->subject,
            'body' => $sanitizedBody,
            'attachments' => !empty($attachments) ? $attachments : null,
            'status' => 'pending',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        try {
            // Extract paths for mailable
            $attachmentPaths = array_column($attachments, 'path');

            Mail::to($email->recipient_email)
                ->send(new CustomEmail(
                    $email->subject,
                    $email->body,
                    $email->recipient_name,
                    $attachmentPaths
                ));

            $email->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            // Increment rate limiter
            RateLimiter::hit($key, 3600); // 1 hour

            $attachmentCount = count($attachments);
            $message = 'Email sent successfully!';
            if ($attachmentCount > 0) {
                $message .= " ({$attachmentCount} " . ($attachmentCount === 1 ? 'file' : 'files') . " attached)";
            }

            return redirect()->route('emails.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            $email->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return redirect()->route('emails.index')
                ->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }

    public function show(Email $email)
    {
        return view('emails.show', compact('email'));
    }

    public function resend(Email $email)
    {
        // Rate limiting check
        $key = 'email-resend:' . request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return redirect()->back()
                ->with('error', "Too many resend attempts. Please wait {$seconds} seconds.");
        }

        // Only allow resending failed or sent emails
        if (!in_array($email->status, ['failed', 'sent'])) {
            return redirect()->back()
                ->with('error', 'Only failed or sent emails can be resent.');
        }

        try {
            // Get attachment paths
            $attachmentPaths = [];
            if ($email->attachments) {
                foreach ($email->attachments as $attachment) {
                    if (isset($attachment['path']) && file_exists($attachment['path'])) {
                        $attachmentPaths[] = $attachment['path'];
                    }
                }
            }

            Mail::to($email->recipient_email)
                ->send(new CustomEmail(
                    $email->subject,
                    $email->body,
                    $email->recipient_name,
                    $attachmentPaths
                ));

            $email->update([
                'status' => 'sent',
                'sent_at' => now(),
                'error_message' => null,
                'resent_count' => ($email->resent_count ?? 0) + 1,
            ]);

            // Increment rate limiter
            RateLimiter::hit($key, 3600);

            return redirect()->back()
                ->with('success', 'Email resent successfully!');
        } catch (\Exception $e) {
            $email->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to resend email: ' . $e->getMessage());
        }
    }

    public function bulkSend(Request $request)
    {
        // Rate limiting for bulk send
        $key = 'bulk-send:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return redirect()->back()
                ->with('error', "Too many bulk send attempts. Please wait {$seconds} seconds.");
        }

        $validator = Validator::make($request->all(), [
            'recipients' => 'required|string',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,zip,rar,txt',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Spam detection
        if ($this->detectSpam($request->body, $request->subject)) {
            return redirect()->back()
                ->with('error', 'Your message appears to contain spam-like content. Please revise and try again.')
                ->withInput();
        }

        $attachments = [];

        // Handle multiple file uploads for bulk emails
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $originalName = $file->getClientOriginalName();
                $storedPath = $file->store('attachments', 'public');
                $fullPath = storage_path('app/public/' . $storedPath);

                $attachments[] = [
                    'name' => $originalName,
                    'path' => $fullPath,
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        // Sanitize HTML content
        $sanitizedBody = $this->sanitizeHtml($request->body);

        $recipients = array_filter(array_map('trim', explode("\n", $request->recipients)));

        // Limit bulk recipients to prevent abuse
        if (count($recipients) > 100) {
            return redirect()->back()
                ->with('error', 'Maximum 100 recipients allowed per bulk send.')
                ->withInput();
        }

        $sent = 0;
        $failed = 0;

        // Extract paths for mailable
        $attachmentPaths = array_column($attachments, 'path');

        foreach ($recipients as $recipient) {
            if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $email = Email::create([
                'recipient_email' => $recipient,
                'subject' => $request->subject,
                'body' => $sanitizedBody,
                'attachments' => !empty($attachments) ? $attachments : null,
                'status' => 'pending',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            try {
                Mail::to($recipient)->send(new CustomEmail(
                    $request->subject,
                    $sanitizedBody,
                    null,
                    $attachmentPaths
                ));

                $email->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
                $sent++;

                // Add small delay to prevent rate limiting
                usleep(100000); // 0.1 second delay
            } catch (\Exception $e) {
                $email->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
                $failed++;
            }
        }

        // Increment rate limiter
        RateLimiter::hit($key, 3600);

        $attachmentCount = count($attachments);
        $message = "Bulk send complete! Sent: {$sent}, Failed: {$failed}";
        if ($attachmentCount > 0) {
            $message .= " ({$attachmentCount} " . ($attachmentCount === 1 ? 'file' : 'files') . " attached)";
        }

        return redirect()->route('emails.index')
            ->with('success', $message);
    }

    public function destroy(Email $email)
    {
        // Delete associated attachments
        if ($email->attachments) {
            foreach ($email->attachments as $attachment) {
                if (isset($attachment['path']) && file_exists($attachment['path'])) {
                    @unlink($attachment['path']);
                }
            }
        }

        $email->delete();
        return redirect()->route('emails.index')
            ->with('success', 'Email record deleted successfully!');
    }

    public function testConnection()
    {
        try {
            $config = config('mail');

            if (empty($config['from']['address'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'SMTP configuration incomplete. Please set MAIL_FROM_ADDRESS in .env file.'
                ], 500);
            }

            $mailer = app('mail.manager')->mailer();

            return response()->json([
                'success' => true,
                'message' => 'SMTP configuration looks good! Send a test email to verify delivery.',
                'config' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'encryption' => config('mail.mailers.smtp.encryption'),
                    'from' => config('mail.from.address'),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'SMTP configuration error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function sendTestEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid email address.'
            ], 422);
        }

        try {
            Mail::to($request->test_email)->send(new CustomEmail(
                'SMTP Connection Test',
                'This is a test email to verify your SMTP configuration is working correctly. If you received this email, your Email Sender Panel is configured properly!',
                null,
                []
            ));

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully to ' . $request->test_email . '! Check your inbox.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Detect spam content in email
     */
    private function detectSpam($body, $subject)
    {
        $spamKeywords = [
            'viagra',
            'cialis',
            'casino',
            'lottery',
            'winner',
            'congratulations',
            'million dollars',
            'click here now',
            'act now',
            'limited time',
            'free money',
            'earn money fast',
            'work from home',
            'lose weight',
            'buy now',
            'order now',
            'subscribe',
            'unsubscribe here'
        ];

        $content = strtolower($body . ' ' . $subject);

        foreach ($spamKeywords as $keyword) {
            if (strpos($content, $keyword) !== false) {
                return true;
            }
        }

        // Check for excessive capitalization
        $upperCount = preg_match_all('/[A-Z]/', $subject);
        if ($upperCount > strlen($subject) * 0.5) {
            return true;
        }

        // Check for excessive exclamation marks
        if (substr_count($subject, '!') > 3) {
            return true;
        }

        return false;
    }

    /**
     * Sanitize HTML content
     */
    private function sanitizeHtml($html)
    {
        // Remove potentially dangerous tags and attributes
        $allowedTags = '<p><br><strong><em><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a><img><table><thead><tbody><tr><th><td><span><div>';

        $cleaned = strip_tags($html, $allowedTags);

        // Remove javascript: and other dangerous protocols from links
        $cleaned = preg_replace('/(<a[^>]+href\s*=\s*["\'])(?:javascript|data|vbscript):/i', '$1#', $cleaned);

        // Remove onclick and other event handlers
        $cleaned = preg_replace('/ on\w+\s*=\s*["\'][^"\']*["\']/i', '', $cleaned);

        return $cleaned;
    }

    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email_ids' => 'required|array|min:1',
            'email_ids.*' => 'required|integer|exists:emails,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', 'Invalid email selection.');
        }

        $emailIds = $request->input('email_ids');

        try {
            // Get emails to delete attachments
            $emails = Email::whereIn('id', $emailIds)->get();

            // Delete attachments for all selected emails
            foreach ($emails as $email) {
                if ($email->attachments) {
                    foreach ($email->attachments as $attachment) {
                        if (isset($attachment['path']) && file_exists($attachment['path'])) {
                            @unlink($attachment['path']);
                        }
                    }
                }
            }

            // Delete emails from database
            $count = Email::whereIn('id', $emailIds)->delete();

            return redirect()->route('emails.index')
                ->with('success', "{$count} email" . ($count > 1 ? 's' : '') . " deleted successfully!");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete emails: ' . $e->getMessage());
        }
    }

    public function downloadAttachment(Email $email, $index)
    {
        if (!$email->attachments || !isset($email->attachments[$index])) {
            abort(404, 'Attachment not found');
        }

        $attachment = $email->attachments[$index];
        $filePath = $attachment['path'] ?? null;

        if (!$filePath || !file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        $fileName = $attachment['name'] ?? 'attachment';
        return response()->download($filePath, $fileName);
    }
}
