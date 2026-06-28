<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\PsfmEmployee;
use App\Models\PsfmErpClient;
use App\Models\PsfmVendor;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
        'username',
        'organisation_name',
        'name',
        'avatar',
        'email',
        'number',
        'description',
        'country',
        'address',
        'state',
        'zipcode',
        'city',
        'gender',
        'status',
        'refer_code',
        'refer_earning',
        'portal_type',
        'psfm_employee_id',
        'psfm_erp_client_id',
        'psfm_vendor_id',
        'department',
        'designation',
        'company_name',
        'preferred_locale',
        'last_login_at',
        'force_password_reset',
        'password_changed_at',
        'two_factor_enabled',
        'two_factor_code',
        'two_factor_expires_at',
        'two_factor_verified_at',
        'last_portal_invite_sent_at',
        'password',
        'password_confirmation',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'last_login_at' => 'datetime',
            'force_password_reset' => 'boolean',
            'password_changed_at' => 'datetime',
            'two_factor_enabled' => 'boolean',
            'two_factor_expires_at' => 'datetime',
            'two_factor_verified_at' => 'datetime',
            'last_portal_invite_sent_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function psfmEmployee()
    {
        return $this->belongsTo(PsfmEmployee::class, 'psfm_employee_id');
    }

    public function psfmClient()
    {
        return $this->belongsTo(PsfmErpClient::class, 'psfm_erp_client_id');
    }

    public function psfmVendor()
    {
        return $this->belongsTo(PsfmVendor::class, 'psfm_vendor_id');
    }

    public function portalInvites()
    {
        return $this->hasMany(PortalInvite::class);
    }

    public function portalLoginActivities()
    {
        return $this->hasMany(PortalLoginActivity::class);
    }

    public function portalRequests()
    {
        return $this->hasMany(PortalRequest::class);
    }

    public function portalTypeLabel(): string
    {
        return match ($this->portal_type ?: 'customer') {
            'employee' => 'Employee Portal',
            'client' => 'Client Portal',
            'vendor' => 'Supplier Portal / Vendor Management Portal',
            default => 'Customer Portal',
        };
    }
}
