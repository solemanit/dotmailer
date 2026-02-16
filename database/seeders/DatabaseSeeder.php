<?php

namespace Database\Seeders;

use App\Models\Email;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create sample email records for testing
        Email::create([
            'recipient_email' => 'john.doe@example.com',
            'recipient_name' => 'John Doe',
            'subject' => 'Welcome to Email Sender Panel',
            'body' => 'This is a sample email to demonstrate the panel functionality.',
            'status' => 'sent',
            'sent_at' => now()->subHours(2),
            'created_at' => now()->subHours(2),
        ]);

        Email::create([
            'recipient_email' => 'jane.smith@example.com',
            'recipient_name' => 'Jane Smith',
            'subject' => 'Testing Email System',
            'body' => 'This is another test email to show multiple records in the dashboard.',
            'status' => 'sent',
            'sent_at' => now()->subHour(),
            'created_at' => now()->subHour(),
        ]);

        Email::create([
            'recipient_email' => 'invalid@domain.com',
            'subject' => 'Failed Email Example',
            'body' => 'This email failed to send due to an error.',
            'status' => 'failed',
            'error_message' => 'SMTP connection failed: Connection timeout',
            'created_at' => now()->subMinutes(30),
        ]);

        Email::create([
            'recipient_email' => 'pending@example.com',
            'subject' => 'Pending Email Example',
            'body' => 'This email is still pending.',
            'status' => 'pending',
            'created_at' => now()->subMinutes(15),
        ]);
    }
}
