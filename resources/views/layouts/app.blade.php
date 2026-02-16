{{-- FILE 1: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Email Sender Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --outlook-blue: #0078d4;
            --outlook-hover: #106ebe;
            --outlook-selected: #deecf9;
            --sidebar-width: 200px;
            --list-width: 320px;
            --header-height: 48px;
            --toolbar-height: 40px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 13px;
            background: #f3f2f1;
            overflow: hidden;
            height: 100vh;
        }

        .top-header {
            height: var(--header-height);
            background: var(--outlook-blue);
            color: white;
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 12px;
        }

        .app-title {
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-search {
            flex: 1;
            max-width: 500px;
            position: relative;
        }

        .header-search input {
            width: 100%;
            padding: 6px 12px 6px 32px;
            border: none;
            border-radius: 3px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 13px;
        }

        .header-search input::placeholder {
            color: rgba(255, 255, 255, 0.8);
        }

        .header-search input:focus {
            outline: none;
            background: white;
            color: #333;
        }

        .header-search i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.8;
        }

        .header-actions {
            display: flex;
            gap: 8px;
            margin-left: auto;
        }

        .header-btn {
            background: transparent;
            border: none;
            color: white;
            padding: 6px 12px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 13px;
        }

        .header-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .main-container {
            display: flex;
            height: calc(100vh - var(--header-height));
        }

        .sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid #e1dfdd;
            display: flex;
            flex-direction: column;
        }

        .compose-btn {
            margin: 12px;
            padding: 8px 16px;
            background: var(--outlook-blue);
            color: white;
            border: none;
            border-radius: 3px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .compose-btn:hover {
            background: var(--outlook-hover);
        }

        .folder-list {
            flex: 1;
            overflow-y: auto;
            padding: 4px 0;
        }

        .folder-item {
            display: flex;
            align-items: center;
            padding: 6px 16px;
            color: #323130;
            cursor: pointer;
            gap: 8px;
            font-size: 13px;
            text-decoration: none;
        }

        .folder-item:hover {
            background: #f3f2f1;
        }

        .folder-item.active {
            background: var(--outlook-selected);
            border-left: 3px solid var(--outlook-blue);
            padding-left: 13px;
            font-weight: 600;
        }

        .folder-item i {
            width: 16px;
            font-size: 14px;
        }

        .folder-item .count {
            margin-left: auto;
            font-weight: 600;
            color: var(--outlook-blue);
        }

        .folder-divider {
            height: 1px;
            background: #e1dfdd;
            margin: 8px 0;
        }

        .folder-label {
            padding: 8px 16px 4px;
            font-size: 11px;
            color: #605e5c;
            font-weight: 600;
            text-transform: uppercase;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f3f2f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c8c6c4;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a19f9d;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -200px;
                top: var(--header-height);
                height: calc(100vh - var(--header-height));
                z-index: 1000;
                transition: left 0.3s;
            }

            .sidebar.show {
                left: 0;
            }
        }
    </style>
    @yield('styles')
</head>

<body>
    <div class="top-header">
        <button class="header-btn d-md-none" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <div class="app-title">
            <i class="bi bi-envelope-fill"></i>
            <span>Email Sender</span>
        </div>
        <div class="header-search">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Search emails..."
                onkeyup="typeof searchEmails === 'function' && searchEmails(this.value)">
        </div>
        <div class="header-actions">
            <button class="header-btn" onclick="location.reload()" title="Refresh">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
        </div>
    </div>
    <div class="main-container">
        <aside class="sidebar" id="sidebar">
            <button class="compose-btn" onclick="location.href='{{ route('emails.create') }}'">
                <i class="bi bi-plus-lg"></i>
                <span>New email</span>
            </button>
            <div class="folder-list">
                <div class="folder-label">Folders</div>
                <a href="{{ route('emails.index') }}"
                    class="folder-item {{ request()->routeIs('emails.index') && !request('status') ? 'active' : '' }}">
                    <i class="bi bi-inbox-fill"></i>
                    <span>Inbox</span>
                    <span class="count">{{ $stats['total'] ?? 0 }}</span>
                </a>
                <a href="{{ route('emails.index') }}?status=sent" class="folder-item">
                    <i class="bi bi-send-fill"></i>
                    <span>Sent</span>
                    <span class="count">{{ $stats['sent'] ?? 0 }}</span>
                </a>
                <a href="{{ route('emails.index') }}?status=pending" class="folder-item">
                    <i class="bi bi-clock-fill"></i>
                    <span>Pending</span>
                    <span class="count">{{ $stats['pending'] ?? 0 }}</span>
                </a>
                <a href="{{ route('emails.index') }}?status=failed" class="folder-item">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Failed</span>
                    <span class="count">{{ $stats['failed'] ?? 0 }}</span>
                </a>
                <div class="folder-divider"></div>
                <div class="folder-label">Quick Actions</div>
                <a href="#" class="folder-item" onclick="showTestEmailModal(); return false;">
                    <i class="bi bi-wifi"></i>
                    <span>Test SMTP</span>
                </a>
            </div>
        </aside>
        @yield('content')
        <!-- Attachment Preview Modal -->
        <div id="attachmentModal"
            style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
            <div
                style="background:white; border-radius:8px; width:90%; max-width:600px; max-height:80vh; overflow:hidden; box-shadow:0 8px 32px rgba(0,0,0,0.3);">
                <div
                    style="display:flex; justify-content:space-between; align-items:center; padding:20px; border-bottom:1px solid #e1dfdd;">
                    <h3 style="margin:0; font-size:18px; color:#323130; font-weight:600;">
                        <i class="bi bi-file-earmark" style="margin-right:8px; color:var(--outlook-blue);"></i>
                        <span id="modalFileName">Attachment</span>
                    </h3>
                    <button onclick="closeAttachmentModal()"
                        style="background:transparent; border:none; font-size:24px; cursor:pointer; color:#605e5c; padding:0; width:32px; height:32px; display:flex; align-items:center; justify-content:center; border-radius:4px;">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <div style="padding:24px; overflow-y:auto; max-height:calc(80vh - 140px);">
                    <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
                        <div id="modalFileIcon"
                            style="width:64px; height:64px; background:#deecf9; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:32px; color:var(--outlook-blue);">
                            <i class="bi bi-file-earmark"></i>
                        </div>
                        <div style="flex:1;">
                            <div style="font-size:16px; font-weight:600; color:#323130; margin-bottom:4px;"
                                id="modalFileNameDetail"></div>
                            <div style="font-size:13px; color:#605e5c;" id="modalFileSize"></div>
                            <div style="font-size:13px; color:#605e5c;" id="modalFileType"></div>
                        </div>
                    </div>

                    <div
                        style="background:#f8f9fa; border:1px solid #e1dfdd; border-radius:6px; padding:16px; margin-bottom:16px;">
                        <div style="display:grid; grid-template-columns:120px 1fr; gap:12px; font-size:13px;">
                            <div style="color:#605e5c; font-weight:500;">Status:</div>
                            <div id="modalFileStatus"></div>

                            <div style="color:#605e5c; font-weight:500;">Size:</div>
                            <div id="modalFileSizeDetail"></div>

                            <div style="color:#605e5c; font-weight:500;">Type:</div>
                            <div id="modalFileTypeDetail"></div>

                            <div style="color:#605e5c; font-weight:500;">Path:</div>
                            <div id="modalFilePath"
                                style="word-break:break-all; font-size:11px; font-family:monospace;"></div>
                        </div>
                    </div>

                    <div id="imagePreview" style="display:none; margin-top:16px;">
                        <div style="font-size:13px; font-weight:600; color:#323130; margin-bottom:8px;">Preview:</div>
                        <img id="previewImage" style="width:100%; border-radius:6px; border:1px solid #e1dfdd;">
                    </div>
                </div>
                <div
                    style="padding:16px 24px; border-top:1px solid #e1dfdd; display:flex; gap:8px; justify-content:flex-end; background:#f8f9fa;">
                    <button onclick="closeAttachmentModal()"
                        style="padding:8px 16px; background:white; border:1px solid #e1dfdd; border-radius:4px; color:#323130; font-size:13px; cursor:pointer; font-weight:500;">
                        Close
                    </button>
                    <button id="downloadBtn"
                        style="padding:8px 16px; background:var(--outlook-blue); border:none; border-radius:4px; color:white; font-size:13px; cursor:pointer; font-weight:500; display:flex; align-items:center; gap:6px;">
                        <i class="bi bi-download"></i>
                        Download
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth <= 768 && sidebar.classList.contains('show')) {
                if (!sidebar.contains(event.target) && !event.target.closest('.header-btn')) {
                    sidebar.classList.remove('show');
                }
            }
        });

        function showTestEmailModal() {
            const email = prompt('Enter your email address to send a test email:');
            if (!email) return;
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                alert('Please enter a valid email address.');
                return;
            }
            fetch('{{ route('send.test.email') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        test_email: email
                    })
                })
                .then(response => response.json())
                .then(data => alert((data.success ? '✓ ' : '✗ ') + data.message))
                .catch(error => alert('✗ Error: ' + error.message));
        }
    </script>

    <script>
        let currentAttachment = null;

        function showAttachmentPreview(attachment) {
            currentAttachment = attachment;
            const modal = document.getElementById('attachmentModal');

            // Set file details
            document.getElementById('modalFileName').textContent = attachment.name || 'Unknown';
            document.getElementById('modalFileNameDetail').textContent = attachment.name || 'Unknown';
            document.getElementById('modalFileSize').textContent = formatFileSize(attachment.size || 0);
            document.getElementById('modalFileType').textContent = attachment.mime || 'Unknown type';
            document.getElementById('modalFileSizeDetail').textContent = formatFileSize(attachment.size || 0);
            document.getElementById('modalFileTypeDetail').textContent = attachment.mime || 'Unknown type';
            document.getElementById('modalFilePath').textContent = attachment.path || 'N/A';

            // Set file icon
            const iconElement = document.getElementById('modalFileIcon');
            const iconClass = getFileIcon(attachment.name || '');
            iconElement.innerHTML = `<i class="bi bi-file-earmark-${iconClass}"></i>`;

            // Set status
            const statusElement = document.getElementById('modalFileStatus');
            if (attachment.exists !== false) {
                statusElement.innerHTML =
                    '<span style="color:#107c10;"><i class="bi bi-check-circle-fill"></i> Available</span>';
            } else {
                statusElement.innerHTML = '<span style="color:#d13438;"><i class="bi bi-x-circle-fill"></i> Missing</span>';
            }

            // Handle image preview
            const imagePreview = document.getElementById('imagePreview');
            const previewImage = document.getElementById('previewImage');
            if (isImage(attachment.name) && attachment.path) {
                // For demo purposes, hide image preview as we don't have a route to serve files
                imagePreview.style.display = 'none';
            } else {
                imagePreview.style.display = 'none';
            }

            // Show modal
            modal.style.display = 'flex';

            // Add download handler
            document.getElementById('downloadBtn').onclick = function() {
                downloadAttachment(attachment);
            };
        }

        function closeAttachmentModal() {
            document.getElementById('attachmentModal').style.display = 'none';
            currentAttachment = null;
        }

        function downloadAttachment(attachment) {
            // Since we don't have a download route, show an alert
            // In production, you would create a download route
            alert('Download functionality requires a server route.\n\nFile: ' + attachment.name + '\nPath: ' + attachment
                .path);
        }

        function isImage(filename) {
            const ext = (filename || '').split('.').pop().toLowerCase();
            return ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'].includes(ext);
        }

        function getFileIcon(filename) {
            const ext = (filename || '').split('.').pop().toLowerCase();
            const icons = {
                'pdf': 'pdf',
                'doc': 'word',
                'docx': 'word',
                'xls': 'excel',
                'xlsx': 'excel',
                'ppt': 'ppt',
                'pptx': 'ppt',
                'jpg': 'image',
                'jpeg': 'image',
                'png': 'image',
                'gif': 'image',
                'zip': 'zip',
                'rar': 'zip',
                'txt': 'text'
            };
            return icons[ext] || 'text';
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        // Close modal when clicking outside
        document.getElementById('attachmentModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeAttachmentModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && document.getElementById('attachmentModal').style.display === 'flex') {
                closeAttachmentModal();
            }
        });
    </script>

    @yield('scripts')
</body>

</html>
