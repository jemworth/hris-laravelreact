<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\EmployeeLeave;
use App\Models\User;

/**
 * Service for creating and managing notifications.
 */
class NotificationService
{
    /**
     * Create a notification for a user.
     *
     * @param  array<string, mixed>|null  $data
     */
    public function create(User $user, string $type, string $title, ?string $message = null, ?array $data = null): AppNotification
    {
        return AppNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(AppNotification $notification): bool
    {
        if ($notification->user_id !== auth()->id()) {
            return false;
        }

        $notification->update(['read_at' => now()]);

        return true;
    }

    /**
     * Mark all notifications as read for current user.
     */
    public function markAllAsRead(): int
    {
        return AppNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Get unread count for user.
     */
    public function getUnreadCount(?User $user = null): int
    {
        $user = $user ?? auth()->user();

        return $user ? AppNotification::where('user_id', $user->id)->unread()->count() : 0;
    }

    /**
     * Get recent notifications for user.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, AppNotification>
     */
    public function getRecent(?User $user = null, int $limit = 10)
    {
        $user = $user ?? auth()->user();

        return $user
            ? AppNotification::where('user_id', $user->id)->orderByDesc('created_at')->limit($limit)->get()
            : collect();
    }

    /**
     * Notify HR/Admin users of a new leave request needing approval.
     */
    public function notifyNewLeaveRequest(EmployeeLeave $leave): void
    {
        if (strtolower($leave->status ?? '') !== 'pending') {
            return;
        }
        $leave->load(['employee', 'leaveType']);
        $employeeName = optional($leave->employee)->full_name ?? 'An employee';
        $leaveType = optional($leave->leaveType)->name ?? 'Leave';
        $title = 'New leave request needs approval';
        $message = "{$employeeName} submitted a {$leaveType} request for " . optional($leave->start_date)->format('M d, Y') . ' – ' . optional($leave->end_date)->format('M d, Y');
        $url = route('employee-leaves.show', $leave);

        $users = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['admin', 'hr']);
        })->get();

        foreach ($users as $user) {
            $this->create($user, 'leave_request', $title, $message, ['url' => $url]);
        }
    }

    /**
     * Notify employee that their leave request was approved.
     */
    public function notifyLeaveApproved(EmployeeLeave $leave): void
    {
        $user = optional($leave->employee)->user;
        if (!$user) {
            return;
        }
        $leaveType = optional($leave->leaveType)->name ?? 'Leave';
        $title = 'Leave request approved';
        $message = "Your {$leaveType} request for " . optional($leave->start_date)->format('M d, Y') . ' – ' . optional($leave->end_date)->format('M d, Y') . ' has been approved.';
        $url = route('ess.leave-requests.index');
        $this->create($user, 'leave_approved', $title, $message, ['url' => $url]);
    }

    /**
     * Notify employee that their leave request was rejected.
     */
    public function notifyLeaveRejected(EmployeeLeave $leave): void
    {
        $user = optional($leave->employee)->user;
        if (!$user) {
            return;
        }
        $leaveType = optional($leave->leaveType)->name ?? 'Leave';
        $title = 'Leave request rejected';
        $message = "Your {$leaveType} request for " . optional($leave->start_date)->format('M d, Y') . ' – ' . optional($leave->end_date)->format('M d, Y') . ' has been rejected.';
        $url = route('ess.leave-requests.index');
        $this->create($user, 'leave_rejected', $title, $message, ['url' => $url]);
    }
}
