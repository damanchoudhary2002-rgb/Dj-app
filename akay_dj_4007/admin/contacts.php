<?php
require_once 'auth.php';
require_once '../includes/email.php';

// Initialize variables
$rows = [];

// Handle contact actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = ?');
        $stmt->execute([$id]);
        flash('msg', 'Contact deleted successfully');
        header('Location: contacts.php');
        exit;
    }

    if ($action === 'update_status') {
        $status = clean($_POST['status'] ?? '');
        if (in_array($status, ['new', 'read', 'replied'])) {
            $stmt = $pdo->prepare('UPDATE contacts SET status = ? WHERE id = ?');
            $stmt->execute([$status, $id]);
            flash('msg', 'Status updated successfully');
        }
        header('Location: contacts.php');
        exit;
    }

    if ($action === 'send_reply') {
        $contactId = (int)$_POST['contact_id'];
        $subject = clean($_POST['reply_subject'] ?? '');
        $message = clean($_POST['reply_message'] ?? '');
        $fromName = clean($_POST['from_name'] ?? 'A-kay DJ Links');
        $replyTo = clean($_POST['reply_to'] ?? '');

        if (!empty($subject) && !empty($message) && !empty($replyTo)) {
            // Send email
            $emailSent = sendReplyEmail($replyTo, $subject, $message, $fromName);
            
            if ($emailSent) {
                // Update contact status to replied
                $stmt = $pdo->prepare('UPDATE contacts SET status = "replied" WHERE id = ?');
                $stmt->execute([$contactId]);
                
                flash('msg', 'Reply sent successfully!');
            } else {
                flash('msg', 'Failed to send email. Please check your mail settings.');
            }
        } else {
            flash('msg', 'Please fill in all required fields.');
        }
        header('Location: contacts.php');
        exit;
    }
}

// Handle GET actions
if (isset($_GET['status']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare('UPDATE contacts SET status = ? WHERE id = ?');
    $stmt->execute([$_GET['status'], (int)$_GET['id']]);
    header('Location: contacts.php');
    exit;
}

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM contacts WHERE id = ?')->execute([(int)$_GET['delete']]);
    header('Location: contacts.php');
    exit;
}

// Fetch contacts with error handling
try {
    $rows = $pdo->query('SELECT * FROM contacts ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $rows = [];
}

// Email sending function
function sendReplyEmail($to, $subject, $message, $fromName = 'A-kay DJ Links') {
    global $pdo;
    $siteName = setting($pdo, 'site_name', 'A-kay DJ Links');
    $siteEmail = setting($pdo, 'email', 'info@akaydjlinks.com');
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . $fromName . " <" . $siteEmail . ">\r\n";
    $headers .= "Reply-To: " . $siteEmail . "\r\n";
    
    $htmlMessage = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #f7971e, #ffd200); padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .header h2 { color: #1a1a2e; margin: 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            .divider { border-top: 2px solid #f7971e; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>' . $siteName . '</h2>
                <p style="color: #1a1a2e; margin: 5px 0 0;">Premium Entertainment Solutions</p>
            </div>
            <div class="content">
                ' . nl2br($message) . '
                <div class="divider"></div>
                <p style="color: #666; font-size: 14px;">
                    <strong>Warm Regards,</strong><br>
                    Team ' . $siteName . '<br>
                    <a href="tel:' . setting($pdo, 'phone', '+91 98765 43210') . '">' . setting($pdo, 'phone', '+91 98765 43210') . '</a><br>
                    <a href="mailto:' . $siteEmail . '">' . $siteEmail . '</a>
                </p>
            </div>
            <div class="footer">
                <p>&copy; ' . date('Y') . ' ' . $siteName . '. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    return mail($to, $subject, $htmlMessage, $headers);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Contact Enquiries</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .reply-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }
        .reply-modal-content {
            background: #fff;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 12px;
            max-width: 700px;
            position: relative;
            animation: slideDown 0.3s ease;
            max-height: 90vh;
            overflow-y: auto;
        }
        .reply-modal-content .close {
            position: absolute;
            right: 1.2rem;
            top: 1rem;
            font-size: 1.5rem;
            font-weight: 700;
            cursor: pointer;
            color: #6c757d;
            transition: all 0.3s ease;
        }
        .reply-modal-content .close:hover {
            color: #1a1a2e;
        }
        .btn-reply {
            background: #17a2b8;
            color: #fff;
            border: none;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-reply:hover {
            background: #138496;
        }
        .btn-danger {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-success {
            background: #28a745;
            color: #fff;
            border: none;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            background: #218838;
        }
        .status-badge {
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }
        .status-badge.status-new { background: rgba(23, 162, 184, 0.15); color: #17a2b8; }
        .status-badge.status-read { background: rgba(40, 167, 69, 0.15); color: #28a745; }
        .status-badge.status-replied { background: rgba(108, 117, 125, 0.15); color: #6c757d; }
        .alert {
            padding: 0.8rem 1.2rem;
            border-radius: 8px;
            margin-bottom: 1.2rem;
            border-left: 4px solid transparent;
        }
        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
            border-left-color: #28a745;
        }
        .form-group {
            margin-bottom: 1.2rem;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
        }
        .form-group input, 
        .form-group textarea {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        .form-group input:focus, 
        .form-group textarea:focus {
            outline: none;
            border-color: #f7971e;
            box-shadow: 0 0 0 3px rgba(247, 151, 30, 0.1);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #f7971e, #ffd200);
            color: #1a1a2e;
            border: none;
            padding: 0.7rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(247, 151, 30, 0.3);
        }
        .btn-secondary {
            background: #e9ecef;
            color: #1a1a2e;
            border: none;
            padding: 0.7rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-left: 0.5rem;
        }
        .btn-secondary:hover {
            background: #dde0e3;
        }
        .form-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .table-responsive {
            overflow-x: auto;
            background: #fff;
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }
        table thead {
            background: #f8f9fa;
        }
        table th {
            padding: 0.8rem 1rem;
            text-align: left;
            font-weight: 600;
            color: #6c757d;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e9ecef;
        }
        table td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid #e9ecef;
        }
        table tbody tr:hover {
            background: rgba(247, 151, 30, 0.03);
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @media (max-width: 768px) {
            .reply-modal-content {
                margin: 10% 1rem;
                padding: 1.5rem;
            }
            .form-actions {
                flex-direction: column;
            }
            .form-actions .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <?php include 'sidebar.php'; ?>
        <main class="main">
            <div class="top">
                <h1>Contact Enquiries</h1>
            </div>
            
            <?php if ($msg = flash('msg')): ?>
                <div class="alert alert-success"><?= clean($msg) ?></div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($rows as $r): ?>
                            <tr>
                                <td><strong><?= clean($r['name']) ?></strong></td>
                                <td><?= clean($r['email']) ?></td>
                                <td><?= clean($r['phone'] ?? 'N/A') ?></td>
                                <td>
                                    <?= clean($r['subject'] ?? 'Booking Enquiry') ?>
                                    <?php if (!empty($r['message'])): ?>
                                        <br>
                                        <small class="text-muted"><?= clean(substr($r['message'], 0, 50)) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= clean($r['status'] ?? 'new') ?>">
                                        <?= clean($r['status'] ?? 'new') ?>
                                    </span>
                                </td>
                                <td>
                                    <a class="btn btn-success" href="contacts.php?id=<?= $r['id'] ?>&status=read">
                                        <i class="fas fa-check"></i> Read
                                    </a>
                                    <button class="btn btn-reply" onclick="openReplyModal(<?= $r['id'] ?>, '<?= clean($r['name']) ?>', '<?= clean($r['email']) ?>')">
                                        <i class="fas fa-reply"></i>
                                    </button>
                                    <a class="btn btn-danger" href="contacts.php?delete=<?= $r['id'] ?>" onclick="return confirm('Delete this enquiry?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if(!$rows): ?>
                            <tr>
                                <td colspan="6" class="text-center">No enquiries found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Reply Modal -->
    <div class="reply-modal" id="replyModal">
        <div class="reply-modal-content">
            <span class="close" onclick="closeReplyModal()">&times;</span>
            <h2><i class="fas fa-reply"></i> Reply to Contact</h2>
            
            <div class="booking-info" style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <p><strong>Contact:</strong> <span id="contactName"></span></p>
                <p><strong>Email:</strong> <span id="contactEmail"></span></p>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="send_reply">
                <input type="hidden" name="contact_id" id="replyContactId">
                <input type="hidden" name="reply_to" id="replyTo">
                
                <div class="form-group">
                    <label for="from_name">From Name</label>
                    <input type="text" name="from_name" id="fromName" value="A-kay DJ Links" required>
                </div>
                
                <div class="form-group">
                    <label for="reply_subject">Subject</label>
                    <input type="text" name="reply_subject" id="replySubject" placeholder="Re: Your Enquiry" required>
                </div>
                
                <div class="form-group">
                    <label for="reply_message">Message</label>
                    <textarea name="reply_message" id="replyMessage" rows="8" placeholder="Type your reply here..." required></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Reply
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="closeReplyModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openReplyModal(id, name, email) {
            document.getElementById('replyContactId').value = id;
            document.getElementById('replyTo').value = email;
            document.getElementById('contactName').textContent = name;
            document.getElementById('contactEmail').textContent = email;
            document.getElementById('replySubject').value = `Re: Your Enquiry to A-kay DJ Links`;
            document.getElementById('replyMessage').value = `Dear ${name},\n\nThank you for contacting us. We have received your enquiry and will get back to you shortly.\n\nBest regards,\nTeam A-kay DJ Links`;
            document.getElementById('replyModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeReplyModal() {
            document.getElementById('replyModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        // Close modal on outside click
        window.onclick = function(event) {
            const modal = document.getElementById('replyModal');
            if (event.target === modal) {
                closeReplyModal();
            }
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeReplyModal();
            }
        });
    </script>
</body>
</html>