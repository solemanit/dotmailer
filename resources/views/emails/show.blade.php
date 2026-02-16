{{-- resources/views/emails/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Email Details')

@section('styles')
    <style>
        .email-detail-container {
            flex: 1;
            background: white;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .detail-toolbar {
            height: var(--toolbar-height);
            border-bottom: 1px solid #e1dfdd;
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 8px;
            background: white;
        }

        .toolbar-btn {
            background: transparent;
            border: none;
            padding: 6px 12px;
            border-radius: 3px;
            cursor: pointer;
            color: #323130;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .toolbar-btn:hover {
            background: #f3f2f1;
        }

        .toolbar-btn.danger:hover {
            background: #fde7e9;
            color: #d13438;
        }

        .toolbar-btn.success:hover {
            background: #dff6dd;
            color: #107c10;
        }

        .toolbar-divider {
            width: 1px;
            height: 24px;
            background: #e1dfdd;
            margin: 0 4px;
        }

        .detail-header {
            padding: 24px;
            border-bottom: 1px solid #e1dfdd;
        }

        .detail-subject {
            font-size: 24px;
            font-weight: 600;
            color: #323130;
            margin-bottom: 16px;
        }

        .detail-meta {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .detail-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--outlook-blue);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 16px;
            flex-shrink: 0;
        }

        .detail-info {
            flex: 1;
        }

        .detail-from {
            font-size: 14px;
            font-weight: 600;
            color: #323130;
            margin-bottom: 4px;
        }

        .detail-to {
            font-size: 13px;
            color: #605e5c;
            margin-bottom: 2px;
        }

        .detail-date {
            font-size: 12px;
            color: #605e5c;
        }

        .status-badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-badge.sent {
            background: #dff6dd;
            color: #107c10;
        }

        .status-badge.failed {
            background: #fde7e9;
            color: #d13438;
        }

        .status-badge.pending {
            background: #fff4ce;
            color: #c19c00;
        }

        .status-badge.info {
            background: #deecf9;
            color: #0078d4;
        }

        .detail-body {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
        }

        .detail-content {
            max-width: 800px;
            line-height: 1.6;
            color: #323130;
        }

        .detail-section {
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid #f3f2f1;
        }

        .detail-section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #323130;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 12px;
            font-size: 13px;
        }

        .info-label {
            color: #605e5c;
            font-weight: 500;
        }

        .info-value {
            color: #323130;
        }

        .attachment-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .attachment-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f8f9fa;
            border: 1px solid #e1dfdd;
            border-radius: 4px;
        }

        .attachment-icon {
            width: 32px;
            height: 32px;
            background: white;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: var(--outlook-blue);
        }

        .attachment-item {
            transition: all 0.2s;
        }

        .attachment-item:hover {
            background: #e8f4fd !important;
            border-color: var(--outlook-blue) !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 120, 212, 0.15);
        }

        .attachment-info {
            flex: 1;
        }

        .attachment-name {
            font-size: 13px;
            font-weight: 500;
            color: #323130;
            margin-bottom: 2px;
        }

        .attachment-meta {
            font-size: 11px;
            color: #605e5c;
        }

        .message-body {
            padding: 20px;
            background: #fafafa;
            border: 1px solid #e1dfdd;
            border-radius: 4px;
            font-size: 13px;
            line-height: 1.8;
        }

        .error-alert {
            padding: 12px 16px;
            background: #fde7e9;
            border: 1px solid #d13438;
            border-radius: 4px;
            color: #d13438;
            font-size: 13px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .toggle-view {
            display: inline-flex;
            border: 1px solid #e1dfdd;
            border-radius: 3px;
            overflow: hidden;
        }

        .toggle-btn {
            padding: 6px 12px;
            background: white;
            border: none;
            font-size: 12px;
            cursor: pointer;
            color: #605e5c;
        }

        .toggle-btn.active {
            background: var(--outlook-blue);
            color: white;
        }

        .html-view {
            background: #f8f9fa;
            padding: 16px;
            border: 1px solid #e1dfdd;
            border-radius: 4px;
            overflow-x: auto;
        }

        .html-view pre {
            margin: 0;
            font-size: 12px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .detail-meta {
                flex-direction: column;
            }

            .status-badges {
                width: 100%;
            }
        }
    </style>
@endsection

@section('content')
    <div class="email-detail-container">
        <div class="detail-toolbar">
            <button class="toolbar-btn" onclick="window.history.back()" title="Back">
                <i class="bi bi-arrow-left"></i>
                <span>Back</span>
            </button>
            <div class="toolbar-divider"></div>
            <button class="toolbar-btn" title="Reply">
                <i class="bi bi-reply"></i>
                <span>Reply</span>
            </button>
            <button class="toolbar-btn" title="Forward">
                <i class="bi bi-forward"></i>
                <span>Forward</span>
            </button>
            <div class="toolbar-divider"></div>
            @if ($email->canResend())
                <form action="{{ route('emails.resend', $email) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="toolbar-btn success" title="Resend"
                        onclick="return confirm('Resend this email to {{ $email->recipient_email }}?')">
                        <i class="bi bi-arrow-repeat"></i>
                        <span>Resend</span>
                    </button>
                </form>
            @endif
            <form action="{{ route('emails.destroy', $email) }}" method="POST" style="display:inline;" class="ms-auto"
                onsubmit="return confirm('Are you sure you want to delete this email?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="toolbar-btn danger" title="Delete">
                    <i class="bi bi-trash"></i>
                    <span>Delete</span>
                </button>
            </form>
        </div>

        <div class="detail-header">
            <div class="detail-subject">{{ $email->subject }}</div>
            <div class="detail-meta">
                <div class="detail-avatar">{{ strtoupper(substr($email->recipient_email, 0, 1)) }}</div>
                <div class="detail-info">
                    <div class="detail-from">
                        To: {{ $email->recipient_email }}
                        @if ($email->recipient_name)
                            ({{ $email->recipient_name }})
                        @endif
                    </div>
                    <div class="detail-to">From: {{ config('mail.from.address') }} ({{ config('mail.from.name') }})</div>
                    <div class="detail-date">
                        <i class="bi bi-clock"></i>
                        {{ $email->created_at->format('l, F d, Y \a\t g:i A') }}
                        @if ($email->sent_at)
                            • Sent {{ $email->sent_at->diffForHumans() }}
                        @endif
                    </div>
                </div>
                <div class="status-badges">
                    @if ($email->status === 'sent')
                        <span class="status-badge sent">
                            <i class="bi bi-check-circle-fill"></i>Sent
                        </span>
                    @elseif($email->status === 'failed')
                        <span class="status-badge failed">
                            <i class="bi bi-x-circle-fill"></i>Failed
                        </span>
                    @else
                        <span class="status-badge pending">
                            <i class="bi bi-clock-fill"></i>Pending
                        </span>
                    @endif
                    @if ($email->resent_count > 0)
                        <span class="status-badge info">
                            <i class="bi bi-arrow-repeat"></i>Resent {{ $email->resent_count }}x
                        </span>
                    @endif
                    @if ($email->attachments && count($email->attachments) > 0)
                        <span class="status-badge info">
                            <i class="bi bi-paperclip"></i>{{ count($email->attachments) }}
                            attachment{{ count($email->attachments) > 1 ? 's' : '' }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="detail-body">
            <!-- Email Message -->
            <div class="detail-section">
                <div class="section-title">
                    <i class="bi bi-envelope-open"></i>
                    Message
                    <div class="toggle-view ms-auto">
                        <button class="toggle-btn active" onclick="toggleView('preview', this)">Preview</button>
                        <button class="toggle-btn" onclick="toggleView('html', this)">HTML</button>
                    </div>
                </div>
                <div id="preview-view" class="message-body">
                    {!! $email->body !!}
                </div>
                <div id="html-view" class="html-view" style="display:none;">
                    <pre><code>{{ $email->body }}</code></pre>
                </div>
            </div>

            <!-- Attachments -->
            @if ($email->attachments && count($email->attachments) > 0)
                <div class="detail-section">
                    <div class="section-title">
                        <i class="bi bi-paperclip"></i>
                        Attachments ({{ count($email->attachments) }})
                    </div>
                    <div class="attachment-list">
                        @foreach ($email->attachments as $index => $attachment)
                            <div class="attachment-item" onclick="showAttachmentPreview({{ json_encode($attachment) }})"
                                style="cursor:pointer; transition:all 0.2s;">
                                <div class="attachment-icon">
                                    <i class="bi bi-file-earmark-{{ getFileIconType($attachment['name'] ?? '') }}"></i>
                                </div>
                                <div class="attachment-info">
                                    <div class="attachment-name">{{ $attachment['name'] ?? 'Unknown' }}</div>
                                    <div class="attachment-meta">
                                        {{ number_format(($attachment['size'] ?? 0) / 1024, 2) }} KB
                                        • {{ $attachment['mime'] ?? 'Unknown type' }}
                                        @if (isset($attachment['path']) && file_exists($attachment['path']))
                                            • <span style="color:#107c10;">✓ Available</span>
                                        @else
                                            • <span style="color:#d13438;">✗ Missing</span>
                                        @endif
                                    </div>
                                </div>
                                <i class="bi bi-box-arrow-up-right"
                                    style="margin-left:auto; font-size:14px; color:#605e5c;"></i>
                            </div>
                        @endforeach
                        <div class="info-value" style="margin-top:8px;font-size:12px;color:#605e5c;">
                            <strong>Total:</strong> {{ $email->formatted_attachment_size ?? 'N/A' }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Technical Details -->
            <div class="detail-section">
                <div class="section-title">
                    <i class="bi bi-info-circle"></i>
                    Technical Details
                </div>
                <div class="info-grid">
                    <div class="info-label">Email ID</div>
                    <div class="info-value">#{{ $email->id }}</div>

                    <div class="info-label">Status</div>
                    <div class="info-value">
                        @if ($email->status === 'sent')
                            <span class="status-badge sent"><i class="bi bi-check-circle-fill"></i>Sent</span>
                        @elseif($email->status === 'failed')
                            <span class="status-badge failed"><i class="bi bi-x-circle-fill"></i>Failed</span>
                        @else
                            <span class="status-badge pending"><i class="bi bi-clock-fill"></i>Pending</span>
                        @endif
                    </div>

                    <div class="info-label">Created</div>
                    <div class="info-value">{{ $email->created_at->format('F d, Y H:i:s') }}</div>

                    @if ($email->sent_at)
                        <div class="info-label">Sent At</div>
                        <div class="info-value">
                            {{ $email->sent_at->format('F d, Y H:i:s') }}
                            <small style="color:#605e5c;">({{ $email->sent_at->diffForHumans() }})</small>
                        </div>
                    @endif

                    @if ($email->email_size)
                        <div class="info-label">Email Size</div>
                        <div class="info-value">
                            {{ $email->formatted_email_size }}
                            @if ($email->compressed)
                                <span class="status-badge" style="background:#dff6dd;color:#107c10;margin-left:8px;">
                                    <i class="bi bi-file-zip"></i>Compressed (~{{ $email->compression_savings }}% savings)
                                </span>
                            @endif
                        </div>
                    @endif

                    @if ($email->total_size)
                        <div class="info-label">Total Size</div>
                        <div class="info-value">
                            {{ $email->formatted_total_size }}
                            <small style="color:#605e5c;">(including attachments)</small>
                        </div>
                    @endif

                    @if ($email->ip_address)
                        <div class="info-label">IP Address</div>
                        <div class="info-value"><code>{{ $email->ip_address }}</code></div>
                    @endif

                    @if ($email->user_agent)
                        <div class="info-label">User Agent</div>
                        <div class="info-value" style="font-size:12px;color:#605e5c;">{{ $email->user_agent }}</div>
                    @endif
                </div>
            </div>

            <!-- Error Message -->
            @if ($email->error_message)
                <div class="detail-section">
                    <div class="section-title">
                        <i class="bi bi-exclamation-triangle"></i>
                        Error Information
                    </div>
                    <div class="error-alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>{{ $email->error_message }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function toggleView(view, button) {
            const previewView = document.getElementById('preview-view');
            const htmlView = document.getElementById('html-view');
            const buttons = button.parentElement.querySelectorAll('.toggle-btn');

            buttons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            if (view === 'preview') {
                previewView.style.display = 'block';
                htmlView.style.display = 'none';
            } else {
                previewView.style.display = 'none';
                htmlView.style.display = 'block';
            }
        }
    </script>

    @php
        function getFileIconType($filename)
        {
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $types = [
                'pdf' => 'pdf',
                'doc' => 'word',
                'docx' => 'word',
                'xls' => 'excel',
                'xlsx' => 'excel',
                'ppt' => 'ppt',
                'pptx' => 'ppt',
                'jpg' => 'image',
                'jpeg' => 'image',
                'png' => 'image',
                'gif' => 'image',
                'zip' => 'zip',
                'rar' => 'zip',
                'txt' => 'text',
            ];
            return $types[$ext] ?? 'text';
        }
    @endphp
@endsection
