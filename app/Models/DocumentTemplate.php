<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Route;

class DocumentTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'studio_key',
        'file_path',
    ];

    /**
     * Category this administrative template belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id', 'category_id');
    }

    /**
     * Resolve Studio builder config entry from config/document_studio.php.
     */
    public function studioConfig(): ?array
    {
        $registry = config('document_studio', []);
        $key      = trim((string) ($this->studio_key ?? ''));

        $aliases = [
            'meeting_invitation'        => 'invitation_letter',
            'meeting_invitation_letter' => 'invitation_letter',
            'meeting_agenda'            => 'agenda',
            'program_agenda'            => 'agenda',
            'request'                   => 'request_letter',
            'notification'              => 'notification_letter',
            'announcement'              => 'notification_letter',
            'directive'                 => 'directive_letter',
            'assignment_order'          => 'directive_letter',
            'mission'                   => 'mission_order',
            'certificate'               => 'certificate_letter',
            'study_certificate'         => 'certificate_letter',
            'delegation'                => 'delegation_letter',
            'official_request'          => 'official_request_letter',
            'respectful_request'        => 'official_request_letter',
        ];
        if ($key !== '' && isset($aliases[$key])) {
            $key = $aliases[$key];
        }

        if ($key === '') {
            $title = (string) ($this->title ?? '');
            if (str_contains($title, 'ឧទ្ទេសនាម') || stripos($title, 'Introduction') !== false) {
                $key = 'introduction_letter';
            } elseif (str_contains($title, 'អញ្ជើញ') || stripos($title, 'Invitation') !== false) {
                $key = 'invitation_letter';
            } elseif (str_contains($title, 'របៀបវារៈ') || stripos($title, 'Agenda') !== false) {
                $key = 'agenda';
            } elseif (str_contains($title, 'គោរពជូន') || stripos($title, 'Official Respectful Request') !== false) {
                $key = 'official_request_letter';
            } elseif (str_contains($title, 'លិខិតស្នើ') || stripos($title, 'Request') !== false) {
                $key = 'request_letter';
            } elseif (str_contains($title, 'ជូនដំណឹង') || stripos($title, 'Notification') !== false) {
                $key = 'notification_letter';
            } elseif (str_contains($title, 'បង្គាប់ការ') || stripos($title, 'Directive') !== false) {
                $key = 'directive_letter';
            } elseif (str_contains($title, 'បញ្ជាបេសកកម្ម') || stripos($title, 'Mission Order') !== false) {
                $key = 'mission_order';
            } elseif (str_contains($title, 'បញ្ជាក់') || stripos($title, 'Certificate') !== false) {
                $key = 'certificate_letter';
            } elseif (str_contains($title, 'ផ្ទេរសិទ្ធ') || stripos($title, 'Delegation') !== false) {
                $key = 'delegation_letter';
            }
        }

        if ($key === '') {
            return null;
        }

        return isset($registry[$key]) && is_array($registry[$key]) ? $registry[$key] : null;
    }

    /**
     * Resolve Studio builder URL when a valid studio_key route is registered.
     */
    public function studioUrl(): ?string
    {
        $config = $this->studioConfig();
        $routeName = $config['route'] ?? '';

        if ($routeName !== '' && Route::has($routeName)) {
            return route($routeName);
        }

        return null;
    }
}
