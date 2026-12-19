<?php

namespace App\Services;

use App\Models\EmailLog;
use App\Models\EmailSubscriber;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

class EmailService
{
    /**
     * Send email using template
     */
    public function sendWithTemplate($templateName, $recipient, array $data = [])
    {
        $template = EmailTemplate::where('name', $templateName)->active()->first();

        if (! $template) {
            throw new \Exception("Email template '{$templateName}' not found or inactive");
        }

        $rendered = $template->render($data);

        // Create email log
        $log = EmailLog::create([
            'recipient' => $recipient,
            'subject' => $rendered['subject'],
            'template_id' => $template->id,
            'status' => 'pending',
        ]);

        try {
            Mail::html($rendered['body'], function ($message) use ($recipient, $rendered) {
                $message->to($recipient)
                    ->subject($rendered['subject']);
            });

            $log->markAsSent();

            return true;
        } catch (\Exception $e) {
            $log->markAsFailed($e->getMessage());
            throw $e;
        }
    }

    /**
     * Send newsletter to all active subscribers
     */
    public function sendNewsletter($subject, $body)
    {
        $subscribers = EmailSubscriber::active()->get();

        foreach ($subscribers as $subscriber) {
            Queue::push(function () use ($subscriber, $subject, $body) {
                $log = EmailLog::create([
                    'recipient' => $subscriber->email,
                    'subject' => $subject,
                    'status' => 'pending',
                ]);

                try {
                    Mail::html($body, function ($message) use ($subscriber, $subject) {
                        $message->to($subscriber->email)
                            ->subject($subject);
                    });

                    $log->markAsSent();
                } catch (\Exception $e) {
                    $log->markAsFailed($e->getMessage());
                }
            });
        }

        return $subscribers->count();
    }

    /**
     * Send test email
     */
    public function sendTestEmail($recipient)
    {
        try {
            Mail::raw('This is a test email from IESL Admin Panel.', function ($message) use ($recipient) {
                $message->to($recipient)
                    ->subject('Test Email - IESL');
            });

            return true;
        } catch (\Exception $e) {
            throw new \Exception('Failed to send test email: '.$e->getMessage());
        }
    }

    /**
     * Get email statistics
     */
    public function getStatistics()
    {
        return [
            'total_sent' => EmailLog::sent()->count(),
            'total_failed' => EmailLog::failed()->count(),
            'total_pending' => EmailLog::pending()->count(),
            'total_subscribers' => EmailSubscriber::active()->count(),
            'recent_logs' => EmailLog::with('template')->latest()->limit(10)->get(),
        ];
    }
}
