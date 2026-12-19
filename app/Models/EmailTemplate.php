<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = [
        'name',
        'subject',
        'body',
        'variables',
        'type',
        'is_active',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get email logs for this template
     */
    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class, 'template_id');
    }

    /**
     * Render template with provided variables
     */
    public function render(array $data = [])
    {
        $body = $this->body;
        $subject = $this->subject;

        foreach ($data as $key => $value) {
            $body = str_replace('{{'.$key.'}}', $value, $body);
            $subject = str_replace('{{'.$key.'}}', $value, $subject);
        }

        return [
            'subject' => $subject,
            'body' => $body,
        ];
    }

    /**
     * Scope for active templates
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for template type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }
}
