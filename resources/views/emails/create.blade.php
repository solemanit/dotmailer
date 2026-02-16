{{-- resources/views/emails/create.blade.php --}}
@extends('layouts.app')

@section('title', 'New Email')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
    <style>
        .compose-container {
            flex: 1;
            background: white;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .compose-header {
            height: var(--toolbar-height);
            border-bottom: 1px solid #e1dfdd;
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 8px;
            background: white;
        }

        .compose-title {
            font-size: 16px;
            font-weight: 600;
            color: #323130;
            flex: 1;
        }

        .compose-tabs {
            display: flex;
            border-bottom: 1px solid #e1dfdd;
            background: white;
            padding: 0 16px;
        }

        .compose-tab {
            padding: 10px 16px;
            border: none;
            background: transparent;
            color: #605e5c;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .compose-tab:hover {
            color: #323130;
            background: #f3f2f1;
        }

        .compose-tab.active {
            color: var(--outlook-blue);
            border-bottom-color: var(--outlook-blue);
        }

        .compose-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .compose-form {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-row {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #f3f2f1;
            padding: 8px 0;
            min-height: 40px;
        }

        .form-row:last-child {
            border-bottom: none;
        }

        .form-label-inline {
            width: 80px;
            font-size: 13px;
            color: #605e5c;
            font-weight: 500;
            flex-shrink: 0;
        }

        .form-input-inline {
            flex: 1;
            border: none;
            outline: none;
            font-size: 13px;
            padding: 4px 8px;
            color: #323130;
        }

        .form-input-inline:focus {
            background: #f8f9fa;
            border-radius: 3px;
        }

        .form-input-inline::placeholder {
            color: #a19f9d;
        }

        .editor-container {
            margin-top: 16px;
            border: 1px solid #e1dfdd;
            border-radius: 3px;
        }

        .note-editor.note-frame {
            border: none;
        }

        .note-toolbar {
            background: #f8f9fa !important;
            border-bottom: 1px solid #e1dfdd !important;
            padding: 8px !important;
        }

        .note-editable {
            min-height: 300px;
            font-size: 13px;
            padding: 16px;
        }

        .attachment-zone {
            margin-top: 16px;
            padding: 16px;
            border: 2px dashed #e1dfdd;
            border-radius: 4px;
            background: #fafafa;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .attachment-zone:hover {
            border-color: var(--outlook-blue);
            background: #f8f9fa;
        }

        .attachment-zone.has-files {
            border-style: solid;
            border-color: var(--outlook-blue);
            background: #deecf9;
        }

        .attachment-icon {
            font-size: 32px;
            color: #605e5c;
            margin-bottom: 8px;
        }

        .attachment-text {
            font-size: 13px;
            color: #605e5c;
        }

        .file-input {
            display: none;
        }

        .attached-files {
            margin-top: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .file-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: white;
            border: 1px solid #e1dfdd;
            border-radius: 16px;
            font-size: 12px;
            color: #323130;
        }

        .file-chip i {
            font-size: 14px;
        }

        .file-chip .remove {
            cursor: pointer;
            color: #605e5c;
            margin-left: 4px;
        }

        .file-chip .remove:hover {
            color: #d13438;
        }

        .compose-footer {
            padding: 16px 20px;
            border-top: 1px solid #e1dfdd;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-outlook {
            padding: 8px 20px;
            border: none;
            border-radius: 3px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary-outlook {
            background: var(--outlook-blue);
            color: white;
        }

        .btn-primary-outlook:hover {
            background: var(--outlook-hover);
        }

        .btn-secondary-outlook {
            background: transparent;
            color: #323130;
            border: 1px solid #e1dfdd;
        }

        .btn-secondary-outlook:hover {
            background: #f3f2f1;
        }

        .send-options {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #f0fdf4;
            border: 1px solid #86efac;
            border-radius: 3px;
            color: #166534;
            font-size: 12px;
        }

        .alert-compact {
            padding: 12px 16px;
            margin-bottom: 16px;
            border-radius: 4px;
            font-size: 13px;
            border: 1px solid;
        }

        .alert-info-compact {
            background: #e3f2fd;
            border-color: #2196f3;
            color: #0d47a1;
        }

        .alert-warning-compact {
            background: #fff4ce;
            border-color: #f59e0b;
            color: #92400e;
        }

        .tab-content-area {
            display: none;
        }

        .tab-content-area.active {
            display: block;
        }

        .recipients-textarea {
            width: 100%;
            border: 1px solid #e1dfdd;
            border-radius: 3px;
            padding: 8px;
            font-size: 13px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            resize: vertical;
            min-height: 120px;
        }

        .recipients-textarea:focus {
            outline: none;
            border-color: var(--outlook-blue);
            box-shadow: 0 0 0 2px rgba(0, 120, 212, 0.1);
        }

        .help-text {
            font-size: 12px;
            color: #605e5c;
            margin-top: 4px;
        }

        @media (max-width: 768px) {
            .compose-body {
                padding: 12px;
            }

            .form-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .form-label-inline {
                width: 100%;
                margin-bottom: 4px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="compose-container">
        <div class="compose-header">
            <div class="compose-title">
                <i class="bi bi-envelope-plus me-2"></i>New message
            </div>
            <button class="btn-secondary-outlook" onclick="window.history.back()" title="Discard">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="compose-tabs">
            <button class="compose-tab active" onclick="switchTab('single', this)">
                <i class="bi bi-person me-1"></i>Single
            </button>
            <button class="compose-tab" onclick="switchTab('bulk', this)">
                <i class="bi bi-people me-1"></i>Bulk
            </button>
        </div>

        <div class="compose-body">
            <!-- Single Email Tab -->
            <div id="single-content" class="tab-content-area active">
                <div class="compose-form">
                    <div class="alert-info-compact alert-compact">
                        <i class="bi bi-shield-check me-2"></i>
                        <strong>Secure Send:</strong> Spam detection, rate limiting, and HTML sanitization enabled
                    </div>

                    <form action="{{ route('emails.store') }}" method="POST" enctype="multipart/form-data"
                        id="singleEmailForm">
                        @csrf

                        <div class="form-row">
                            <label class="form-label-inline">To</label>
                            <input type="email" name="recipient_email"
                                class="form-input-inline @error('recipient_email') is-invalid @enderror"
                                placeholder="recipient@example.com" value="{{ old('recipient_email') }}" required>
                        </div>
                        @error('recipient_email')
                            <div class="text-danger" style="font-size:12px;margin-left:80px;margin-top:-4px;">
                                {{ $message }}</div>
                        @enderror

                        <div class="form-row">
                            <label class="form-label-inline">Name</label>
                            <input type="text" name="recipient_name"
                                class="form-input-inline @error('recipient_name') is-invalid @enderror"
                                placeholder="Recipient Name (optional)" value="{{ old('recipient_name') }}">
                        </div>

                        <div class="form-row">
                            <label class="form-label-inline">Subject</label>
                            <input type="text" name="subject"
                                class="form-input-inline @error('subject') is-invalid @enderror" placeholder="Add a subject"
                                value="{{ old('subject') }}" required>
                        </div>
                        @error('subject')
                            <div class="text-danger" style="font-size:12px;margin-left:80px;margin-top:-4px;">
                                {{ $message }}</div>
                        @enderror

                        <div class="editor-container">
                            <textarea id="summernote" name="body" required>{{ old('body') }}</textarea>
                        </div>
                        @error('body')
                            <div class="text-danger" style="font-size:12px;margin-top:8px;">{{ $message }}</div>
                        @enderror

                        <div class="attachment-zone" onclick="document.getElementById('attachments').click()">
                            <div class="attachment-icon">
                                <i class="bi bi-paperclip"></i>
                            </div>
                            <div class="attachment-text">
                                <strong>Add attachments</strong><br>
                                <small>Click to browse or drag files here (Max 10MB each)</small>
                            </div>
                            <input type="file" id="attachments" name="attachments[]" class="file-input" multiple
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.zip,.rar,.txt"
                                onchange="displayFiles(this, 'single')">
                        </div>
                        <div id="single-files" class="attached-files"></div>

                        <div class="compose-footer">
                            <button type="button" class="btn-secondary-outlook" onclick="window.history.back()">
                                <i class="bi bi-x me-1"></i>Discard
                            </button>
                            <div class="send-options">
                                <span class="info-badge">
                                    <i class="bi bi-shield-check"></i>
                                    Secure
                                </span>
                                <button type="submit" class="btn-primary-outlook">
                                    <i class="bi bi-send me-1"></i>Send
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Bulk Email Tab -->
            <div id="bulk-content" class="tab-content-area">
                <div class="compose-form">
                    <div class="alert-warning-compact alert-compact">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Bulk Send:</strong> Maximum 100 recipients. One email per line. Invalid emails will be
                        skipped.
                    </div>

                    <form action="{{ route('emails.bulk-send') }}" method="POST" enctype="multipart/form-data"
                        id="bulkEmailForm">
                        @csrf

                        <div style="margin-bottom: 16px;">
                            <label class="form-label-inline" style="display:block;margin-bottom:8px;">Recipients</label>
                            <textarea name="recipients" class="recipients-textarea @error('recipients') is-invalid @enderror"
                                placeholder="email1@example.com&#10;email2@example.com&#10;email3@example.com" required>{{ old('recipients') }}</textarea>
                            <div class="help-text">Enter one email address per line (Maximum 100)</div>
                        </div>
                        @error('recipients')
                            <div class="text-danger" style="font-size:12px;margin-top:-8px;margin-bottom:12px;">
                                {{ $message }}</div>
                        @enderror

                        <div class="form-row">
                            <label class="form-label-inline">Subject</label>
                            <input type="text" name="subject"
                                class="form-input-inline @error('subject') is-invalid @enderror"
                                placeholder="Add a subject" value="{{ old('subject') }}" required>
                        </div>

                        <div class="editor-container">
                            <textarea id="summernote-bulk" name="body" required>{{ old('body') }}</textarea>
                        </div>

                        <div class="attachment-zone" onclick="document.getElementById('bulk_attachments').click()">
                            <div class="attachment-icon">
                                <i class="bi bi-paperclip"></i>
                            </div>
                            <div class="attachment-text">
                                <strong>Add attachments</strong><br>
                                <small>Same files will be sent to all recipients (Max 10MB each)</small>
                            </div>
                            <input type="file" id="bulk_attachments" name="attachments[]" class="file-input" multiple
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.zip,.rar,.txt"
                                onchange="displayFiles(this, 'bulk')">
                        </div>
                        <div id="bulk-files" class="attached-files"></div>

                        <div class="compose-footer">
                            <button type="button" class="btn-secondary-outlook" onclick="window.history.back()">
                                <i class="bi bi-x me-1"></i>Discard
                            </button>
                            <div class="send-options">
                                <span class="info-badge">
                                    <i class="bi bi-shield-check"></i>
                                    Secure
                                </span>
                                <button type="submit" class="btn-primary-outlook"
                                    onclick="return confirm('Send emails to all recipients?')">
                                    <i class="bi bi-send-check me-1"></i>Send All
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Summernote
            $('#summernote, #summernote-bulk').summernote({
                height: 300,
                placeholder: 'Type your message here...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture']],
                    ['view', ['fullscreen', 'codeview']]
                ],
                callbacks: {
                    onPaste: function(e) {
                        var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData)
                            .getData('Text');
                        e.preventDefault();
                        document.execCommand('insertText', false, bufferText);
                    }
                }
            });

            // Form validation
            $('#singleEmailForm, #bulkEmailForm').on('submit', function(e) {
                const summernoteId = $(this).attr('id') === 'singleEmailForm' ? '#summernote' :
                    '#summernote-bulk';
                const content = $(summernoteId).summernote('code');
                if (content === '' || content === '<p><br></p>') {
                    alert('Please enter email message');
                    return false;
                }
            });
        });

        function switchTab(tab, button) {
            // Update tabs
            document.querySelectorAll('.compose-tab').forEach(t => t.classList.remove('active'));
            button.classList.add('active');

            // Update content
            document.querySelectorAll('.tab-content-area').forEach(c => c.classList.remove('active'));
            document.getElementById(tab + '-content').classList.add('active');
        }

        function displayFiles(input, type) {
            const container = document.getElementById(type + '-files');
            const zone = input.closest('.attachment-zone');
            container.innerHTML = '';

            if (input.files.length === 0) {
                zone.classList.remove('has-files');
                return;
            }

            zone.classList.add('has-files');
            let totalSize = 0;

            for (let i = 0; i < input.files.length; i++) {
                const file = input.files[i];
                totalSize += file.size;

                const chip = document.createElement('div');
                chip.className = 'file-chip';
                chip.innerHTML = `
            <i class="bi bi-file-earmark"></i>
            <span>${file.name}</span>
            <small style="color:#605e5c;">(${formatFileSize(file.size)})</small>
            <i class="bi bi-x remove" onclick="removeFile(${i}, '${type}')"></i>
        `;
                container.appendChild(chip);
            }

            // Add total size
            if (input.files.length > 1) {
                const totalChip = document.createElement('div');
                totalChip.className = 'file-chip';
                totalChip.style.background = '#deecf9';
                totalChip.innerHTML = `
            <i class="bi bi-files"></i>
            <strong>${input.files.length} files</strong>
            <small style="color:#605e5c;">(Total: ${formatFileSize(totalSize)})</small>
        `;
                container.appendChild(totalChip);
            }
        }

        function removeFile(index, type) {
            const input = document.getElementById(type === 'single' ? 'attachments' : 'bulk_attachments');
            const dt = new DataTransfer();

            for (let i = 0; i < input.files.length; i++) {
                if (i !== index) dt.items.add(input.files[i]);
            }

            input.files = dt.files;
            displayFiles(input, type);
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        // Drag and drop
        document.querySelectorAll('.attachment-zone').forEach(zone => {
            zone.addEventListener('dragover', (e) => {
                e.preventDefault();
                zone.style.borderColor = 'var(--outlook-blue)';
                zone.style.background = '#deecf9';
            });

            zone.addEventListener('dragleave', () => {
                zone.style.borderColor = '#e1dfdd';
                zone.style.background = '#fafafa';
            });

            zone.addEventListener('drop', (e) => {
                e.preventDefault();
                const input = zone.querySelector('input[type="file"]');
                input.files = e.dataTransfer.files;
                displayFiles(input, input.id.includes('bulk') ? 'bulk' : 'single');
                zone.style.borderColor = '#e1dfdd';
                zone.style.background = '#fafafa';
            });
        });
    </script>
@endsection
