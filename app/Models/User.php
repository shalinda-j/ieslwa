<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, \Spatie\Permission\Traits\HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the member record associated with the user.
     */
    public function member()
    {
        return $this->hasOne(Member::class);
    }

    /**
     * Get the login activities for the user.
     */
    public function loginActivities()
    {
        return $this->hasMany(LoginActivity::class);
    }

    /**
     * Get the events created by the user.
     */
    public function eventsCreated()
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    /**
     * Get the announcements created by the user.
     */
    public function announcementsCreated()
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    /**
     * Get the pages created by the user.
     */
    public function pagesCreated()
    {
        return $this->hasMany(Page::class, 'created_by');
    }

    /**
     * Get the pages updated by the user.
     */
    public function pagesUpdated()
    {
        return $this->hasMany(Page::class, 'updated_by');
    }

    /**
     * Get the news articles authored by the user.
     */
    public function newsArticles()
    {
        return $this->hasMany(News::class, 'author_id');
    }

    /**
     * Get the issues reported by the user.
     */
    public function issuesReported()
    {
        return $this->hasMany(Issue::class, 'reporter_id');
    }

    /**
     * Get the issues assigned to the user.
     */
    public function issuesAssigned()
    {
        return $this->hasMany(Issue::class, 'assigned_to');
    }

    /**
     * Get the security logs for the user.
     */
    public function securityLogs()
    {
        return $this->hasMany(SecurityLog::class);
    }

    /**
     * Get the event registrations for the user.
     */
    public function eventRegistrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * Get the chatbot conversations for the user.
     */
    public function chatbotConversations()
    {
        return $this->hasMany(ChatbotConversation::class);
    }

    /**
     * Get the members approved by the user.
     */
    public function membersApproved()
    {
        return $this->hasMany(Member::class, 'approved_by');
    }

    /**
     * Get the member applications approved by the user.
     */
    public function memberApplicationsApproved()
    {
        return $this->hasMany(MemberApplication::class, 'approved_by');
    }
}
