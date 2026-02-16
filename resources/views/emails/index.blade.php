{{-- resources/views/emails/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Email Dashboard')

@section('styles')
    <style>
        .email-list-panel {
            width: var(--list-width);
            background: white;
            border-right: 1px solid #e1dfdd;
            display: flex;
            flex-direction: column;
        }

        .list-toolbar {
            height: var(--toolbar-height);
            border-bottom: 1px solid #e1dfdd;
            display: flex;
            align-items: center;
            padding: 0 12px;
            gap: 8px;
        }

        .toolbar-btn {
            background: transparent;
            border: none;
            padding: 6px 10px;
            border-radius: 3px;
            cursor: pointer;
            color: #323130;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s;
        }

        .toolbar-btn:hover:not(:disabled) {
            background: #f3f2f1;
        }

        .toolbar-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .toolbar-btn.danger:hover:not(:disabled) {
            background: #fde7e9;
            color: #d13438;
        }

        .toolbar-divider {
            width: 1px;
            height: 20px;
            background: #e1dfdd;
            margin: 0 4px;
        }

        .list-header {
            padding: 12px 16px 8px;
            font-size: 18px;
            font-weight: 600;
            color: #323130;
            border-bottom: 1px solid #e1dfdd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .select-info {
            font-size: 12px;
            font-weight: 400;
            color: #605e5c;
        }

        .email-list {
            flex: 1;
            overflow-y: auto;
        }

        .email-item {
            padding: 12px 16px;
            border-bottom: 1px solid #f3f2f1;
            cursor: pointer;
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            transition: background 0.15s;
        }

        .email-item:hover {
            background: #f3f2f1;
        }

        .email-item.selected {
            background: var(--outlook-selected);
            border-left: 3px solid var(--outlook-blue);
            padding-left: 13px;
        }

        .email-checkbox {
            width: 16px;
            height: 16px;
            margin-top: 2px;
            cursor: pointer;
            accent-color: var(--outlook-blue);
        }

        .email-content {
            flex: 1;
            min-width: 0;
        }

        .email-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
        }

        .email-from {
            font-size: 13px;
            color: #323130;
            font-weight: 600;
        }

        .email-time {
            font-size: 11px;
            color: #605e5c;
            flex-shrink: 0;
            margin-left: 8px;
        }

        .email-subject {
            font-size: 13px;
            color: #323130;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .email-preview {
            font-size: 12px;
            color: #605e5c;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .email-flags {
            display: flex;
            gap: 4px;
            margin-top: 4px;
            flex-wrap: wrap;
        }

        .flag {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 2px 6px;
            border-radius: 2px;
            font-size: 11px;
            font-weight: 500;
        }

        .flag.sent {
            background: #dff6dd;
            color: #107c10;
        }

        .flag.failed {
            background: #fde7e9;
            color: #d13438;
        }

        .flag.pending {
            background: #fff4ce;
            color: #c19c00;
        }

        .flag i {
            font-size: 10px;
        }

        .reading-pane {
            flex: 1;
            background: white;
            display: flex;
            flex-direction: column;
            transition: opacity 0.2s;
        }

        .reading-pane.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .reading-toolbar {
            height: var(--toolbar-height);
            border-bottom: 1px solid #e1dfdd;
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 8px;
        }

        .reading-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e1dfdd;
        }

        .reading-subject {
            font-size: 20px;
            font-weight: 600;
            color: #323130;
            margin-bottom: 12px;
            word-wrap: break-word;
        }

        .reading-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }

        .reading-meta .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--outlook-blue);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .reading-meta-details {
            flex: 1;
        }

        .reading-from {
            font-weight: 600;
            color: #323130;
            word-wrap: break-word;
        }

        .reading-to {
            font-size: 12px;
            color: #605e5c;
        }

        .reading-date {
            font-size: 12px;
            color: #605e5c;
        }

        .reading-body {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
        }

        .attachment-section {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e1dfdd;
        }

        .attachment-title {
            font-size: 13px;
            font-weight: 600;
            color: #323130;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .attachment-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px;
            background: #f8f9fa;
            border: 1px solid #e1dfdd;
            border-radius: 3px;
            margin-bottom: 6px;
            font-size: 12px;
        }

        .attachment-item i {
            color: var(--outlook-blue);
            font-size: 14px;
        }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #605e5c;
        }

        .empty-state i {
            font-size: 64px;
            color: #e1dfdd;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 13px;
        }

        .alert {
            margin: 12px 16px;
            padding: 12px;
            border-radius: 3px;
            font-size: 13px;
        }

        .alert-success {
            background: #dff6dd;
            border: 1px solid #107c10;
            color: #107c10;
        }

        .alert-danger {
            background: #fde7e9;
            border: 1px solid #d13438;
            color: #d13438;
        }

        .btn-close {
            float: right;
            background: transparent;
            border: none;
            font-size: 16px;
            cursor: pointer;
            opacity: 0.6;
        }

        .btn-close:hover {
            opacity: 1;
        }

        @media (max-width: 768px) {
            .email-list-panel {
                width: 100%;
            }

            .reading-pane {
                display: none;
            }

            .reading-pane.show {
                position: fixed;
                top: var(--header-height);
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 999;
                display: flex;
            }
        }
    </style>
@endsection

@section('content')
    <div class="email-list-panel">
        <div class="list-toolbar">
            <input type="checkbox" id="selectAll" class="email-checkbox" onchange="toggleSelectAll(this)" title="Select all">
            <div class="toolbar-divider"></div>
            <button class="toolbar-btn" title="Refresh" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
            <button class="toolbar-btn danger" id="deleteBtn" title="Delete selected" onclick="deleteSelected()" disabled>
                <i class="bi bi-trash"></i>
                <span>Delete</span>
            </button>
        </div>
        <div class="list-header">
            <span>Inbox</span>
            <span class="select-info" id="selectInfo">{{ $emails->total() }} emails</span>
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                <button type="button" class="btn-close" onclick="this.parentElement.remove()">×</button>
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                <button type="button" class="btn-close" onclick="this.parentElement.remove()">×</button>
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            </div>
        @endif
        <div class="email-list" id="emailList">
            @forelse ($emails as $email)
                <div class="email-item" data-email-id="{{ $email->id }}"
                    onclick="selectEmail(this, {{ $email->id }}, event)">
                    <input type="checkbox" class="email-checkbox" onclick="event.stopPropagation(); updateSelection();">
                    <div class="email-content">
                        <div class="email-header">
                            <div class="email-from">{{ $email->recipient_email }}</div>
                            <div class="email-time">{{ $email->created_at->format('M d') }}</div>
                        </div>
                        <div class="email-subject">{{ $email->subject }}</div>
                        <div class="email-preview">{{ Str::words(strip_tags($email->body), 10, '...') }}</div>
                        <div class="email-flags">
                            @if ($email->status === 'sent')
                                <span class="flag sent"><i class="bi bi-check-circle-fill"></i>Sent</span>
                            @elseif($email->status === 'failed')
                                <span class="flag failed"><i class="bi bi-x-circle-fill"></i>Failed</span>
                            @else
                                <span class="flag pending"><i class="bi bi-clock-fill"></i>Pending</span>
                            @endif
                            @if ($email->attachments && count($email->attachments) > 0)
                                <span class="flag" style="background:#e1dfdd;color:#323130;">
                                    <i class="bi bi-paperclip"></i>{{ count($email->attachments) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h3>No emails</h3>
                    <p>Your inbox is empty</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="reading-pane {{ $emails->count() > 0 ? '' : 'hidden' }}" id="readingPane">
        @if ($emails->count() > 0)
            @php $firstEmail = $emails->first(); @endphp
            <div class="reading-toolbar">
                <button class="toolbar-btn" title="Reply"><i class="bi bi-reply"></i><span>Reply</span></button>
                <button class="toolbar-btn" title="Forward"><i class="bi bi-forward"></i><span>Forward</span></button>
                <div class="toolbar-divider"></div>
                <button class="toolbar-btn" onclick="viewFullDetails()" title="View Details">
                    <i class="bi bi-eye"></i><span>Details</span>
                </button>
                <button class="toolbar-btn danger" title="Delete" onclick="deleteCurrentEmail()">
                    <i class="bi bi-trash"></i><span>Delete</span>
                </button>
                @if (method_exists($firstEmail, 'canResend') && $firstEmail->canResend())
                    <div class="toolbar-divider"></div>
                    <button class="toolbar-btn" id="resendBtn" title="Resend" onclick="resendCurrentEmail()">
                        <i class="bi bi-arrow-repeat"></i><span>Resend</span>
                    </button>
                @endif
                <button class="toolbar-btn d-md-none ms-auto" onclick="closeReadingPane()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="reading-header">
                <div class="reading-subject" id="readingSubject">{{ $firstEmail->subject }}</div>
                <div class="reading-meta">
                    <div class="avatar" id="readingAvatar">{{ strtoupper(substr($firstEmail->recipient_email, 0, 1)) }}
                    </div>
                    <div class="reading-meta-details">
                        <div class="reading-from" id="readingFrom">
                            To: {{ $firstEmail->recipient_email }}
                            @if ($firstEmail->recipient_name)
                                ({{ $firstEmail->recipient_name }})
                            @endif
                        </div>
                        <div class="reading-to">From: {{ config('mail.from.address') }}</div>
                    </div>
                    <div class="reading-date" id="readingDate">{{ $firstEmail->created_at->format('M d, Y h:i A') }}</div>
                </div>
            </div>
            <div class="reading-body" id="readingBody">
                {!! $firstEmail->body !!}
                @if ($firstEmail->attachments && count($firstEmail->attachments) > 0)
                    <div class="attachment-section" id="attachmentSection">
                        <div class="attachment-title">
                            <i class="bi bi-paperclip"></i>
                            {{ count($firstEmail->attachments) }}
                            Attachment{{ count($firstEmail->attachments) > 1 ? 's' : '' }}
                        </div>
                        @foreach ($firstEmail->attachments as $attachment)
                            <div class="attachment-item">
                                <i class="bi bi-file-earmark"></i>
                                <span>{{ $attachment['name'] ?? 'Unknown' }}</span>
                                <small style="color:#605e5c;">({{ number_format(($attachment['size'] ?? 0) / 1024, 2) }}
                                    KB)</small>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-envelope-open"></i>
                <h3>Select an email</h3>
                <p>Choose an email from the list to read</p>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        const emailsData = {!! json_encode(
            $emails->map(function ($e) {
                    return [
                        'id' => $e->id,
                        'recipient_email' => $e->recipient_email,
                        'recipient_name' => $e->recipient_name,
                        'subject' => $e->subject,
                        'body' => $e->body,
                        'status' => $e->status,
                        'created_at' => $e->created_at->format('M d, Y h:i A'),
                        'can_resend' => method_exists($e, 'canResend') ? $e->canResend() : false,
                        'attachments' => $e->attachments,
                    ];
                })->values(),
        ) !!};

        let currentEmailId = {{ $emails->count() > 0 ? $emails->first()->id : 'null' }};
        let selectedEmails = new Set();

        function selectEmail(element, emailId, event) {
            // Prevent checkbox click from triggering email selection
            if (event.target.type === 'checkbox') return;

            const email = emailsData.find(e => e.id === emailId);
            if (!email) return;

            // Toggle selection if clicking same email
            const wasSelected = element.classList.contains('selected');

            // Remove all selections
            document.querySelectorAll('.email-item').forEach(el => el.classList.remove('selected'));

            if (wasSelected) {
                // Deselect and hide preview
                currentEmailId = null;
                document.getElementById('readingPane').classList.add('hidden');
            } else {
                // Select and show preview
                element.classList.add('selected');
                currentEmailId = emailId;
                updateReadingPane(email);
                document.getElementById('readingPane').classList.remove('hidden');

                // Show on mobile
                if (window.innerWidth <= 768) {
                    document.getElementById('readingPane').classList.add('show');
                }
            }
        }

        function updateReadingPane(email) {
            document.getElementById('readingSubject').textContent = email.subject;
            document.getElementById('readingAvatar').textContent = email.recipient_email.charAt(0).toUpperCase();
            document.getElementById('readingFrom').innerHTML =
                `To: ${email.recipient_email}${email.recipient_name ? ' (' + email.recipient_name + ')' : ''}`;
            document.getElementById('readingDate').textContent = email.created_at;

            // Update body with attachments
            let bodyHtml = email.body;
            if (email.attachments && email.attachments.length > 0) {
                bodyHtml += `<div class="attachment-section">
            <div class="attachment-title">
                <i class="bi bi-paperclip"></i>
                ${email.attachments.length} Attachment${email.attachments.length > 1 ? 's' : ''}
            </div>`;
                email.attachments.forEach((att, index) => {
                    bodyHtml += `<div class="attachment-item" onclick="showAttachmentPreview(emailsData.find(e => e.id === ${email.id}).attachments[${index}])" style="cursor:pointer;">
                <i class="bi bi-file-earmark"></i>
                <span>${att.name || 'Unknown'}</span>
                <small style="color:#605e5c;">(${((att.size || 0) / 1024).toFixed(2)} KB)</small>
                <i class="bi bi-box-arrow-up-right" style="margin-left:auto; font-size:12px; color:#605e5c;"></i>
            </div>`;
                });
                bodyHtml += '</div>';
            }
            document.getElementById('readingBody').innerHTML = bodyHtml;

            // Update resend button visibility
            const resendBtn = document.getElementById('resendBtn');
            if (resendBtn) {
                resendBtn.style.display = email.can_resend ? 'flex' : 'none';
            }
        }


        function closeReadingPane() {
            document.getElementById('readingPane').classList.remove('show');
        }

        function toggleSelectAll(checkbox) {
            const checkboxes = document.querySelectorAll('.email-item .email-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = checkbox.checked;
                const emailId = parseInt(cb.closest('.email-item').dataset.emailId);
                if (checkbox.checked) {
                    selectedEmails.add(emailId);
                } else {
                    selectedEmails.delete(emailId);
                }
            });
            updateSelection();
        }

        function updateSelection() {
            selectedEmails.clear();
            const checkboxes = document.querySelectorAll('.email-item .email-checkbox:checked');
            checkboxes.forEach(cb => {
                selectedEmails.add(parseInt(cb.closest('.email-item').dataset.emailId));
            });

            const deleteBtn = document.getElementById('deleteBtn');
            const selectInfo = document.getElementById('selectInfo');
            const selectAll = document.getElementById('selectAll');

            deleteBtn.disabled = selectedEmails.size === 0;

            if (selectedEmails.size > 0) {
                selectInfo.textContent = `${selectedEmails.size} selected`;
                selectAll.checked = selectedEmails.size === document.querySelectorAll('.email-item').length;
            } else {
                selectInfo.textContent = '{{ $emails->total() }} emails';
                selectAll.checked = false;
            }
        }

        function deleteSelected() {
            if (selectedEmails.size === 0) return;

            const count = selectedEmails.size;
            if (!confirm(`Delete ${count} selected email${count > 1 ? 's' : ''}?`)) return;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('emails.bulk-delete') }}';

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            selectedEmails.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'email_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }

        function viewFullDetails() {
            if (currentEmailId) {
                location.href = `/emails/${currentEmailId}`;
            }
        }

        function deleteCurrentEmail() {
            if (!currentEmailId) return;
            if (confirm('Delete this email?')) {
                deleteEmail(currentEmailId);
            }
        }

        function resendCurrentEmail() {
            if (!currentEmailId) return;
            const email = emailsData.find(e => e.id === currentEmailId);
            if (confirm(`Resend this email to ${email.recipient_email}?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/emails/${currentEmailId}/resend`;
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function deleteEmail(emailId) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/emails/${emailId}`;
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';
            form.appendChild(csrf);
            form.appendChild(method);
            document.body.appendChild(form);
            form.submit();
        }

        function searchEmails(searchTerm) {
            const items = document.querySelectorAll('.email-item');
            const term = searchTerm.toLowerCase();
            let visibleCount = 0;

            items.forEach(item => {
                const from = item.querySelector('.email-from').textContent.toLowerCase();
                const subject = item.querySelector('.email-subject').textContent.toLowerCase();
                const preview = item.querySelector('.email-preview').textContent.toLowerCase();
                const isVisible = from.includes(term) || subject.includes(term) || preview.includes(term);
                item.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleCount++;
            });

            // Update select info
            const selectInfo = document.getElementById('selectInfo');
            if (term) {
                selectInfo.textContent = `${visibleCount} of {{ $emails->total() }} emails`;
            } else {
                selectInfo.textContent = '{{ $emails->total() }} emails';
            }
        }
    </script>
@endsection
