<?php
require_once 'auth.php';
require_once '../includes/email.php';

// Initialize variables
$statusCounts = [];
$bookings = [];
$statusFilter = '';
$search = '';

// Handle booking actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = ?');
        $stmt->execute([$id]);
        flash('msg', 'Booking deleted successfully');
        header('Location: bookings.php');
        exit;
    }

    if ($action === 'update_status') {
        $status = clean($_POST['status'] ?? '');
        if (in_array($status, ['new', 'contacted', 'confirmed', 'completed', 'cancelled'])) {
            $stmt = $pdo->prepare('UPDATE bookings SET status = ? WHERE id = ?');
            $stmt->execute([$status, $id]);
            flash('msg', 'Status updated successfully');
        }
        header('Location: bookings.php');
        exit;
    }

    if ($action === 'add_note') {
        $note = clean($_POST['note'] ?? '');
        if (!empty($note)) {
            $stmt = $pdo->prepare('UPDATE bookings SET admin_note = CONCAT(admin_note, ?) WHERE id = ?');
            $stmt->execute(["\n" . date('Y-m-d H:i') . ": " . $note, $id]);
            flash('msg', 'Note added successfully');
        }
        header('Location: bookings.php');
        exit;
    }

    if ($action === 'send_reply') {
        $bookingId = (int)$_POST['booking_id'];
        $subject = clean($_POST['reply_subject'] ?? '');
        $message = clean($_POST['reply_message'] ?? '');
        $fromName = clean($_POST['from_name'] ?? 'A-kay DJ Links');
        $replyTo = clean($_POST['reply_to'] ?? '');

        if (!empty($subject) && !empty($message) && !empty($replyTo)) {
            $emailSent = sendEmail($replyTo, $subject, $message, $fromName);
            
            if ($emailSent) {
                $stmt = $pdo->prepare('UPDATE bookings SET status = "contacted" WHERE id = ?');
                $stmt->execute([$bookingId]);
                
                try {
                    $logStmt = $pdo->prepare('INSERT INTO email_logs (booking_id, recipient, subject, message, sent_by, status) VALUES (?, ?, ?, ?, ?, ?)');
                    $logStmt->execute([$bookingId, $replyTo, $subject, $message, $_SESSION['admin_id'], 'sent']);
                } catch (Exception $e) {
                    // Log error but continue
                }
                
                flash('msg', '✅ Reply sent successfully!');
            } else {
                flash('msg', '❌ Failed to send email. Please check your SMTP settings.', 'danger');
            }
        } else {
            flash('msg', 'Please fill in all required fields.', 'danger');
        }
        header('Location: bookings.php');
        exit;
    }
}

// Filter bookings
$statusFilter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$query = "SELECT * FROM bookings WHERE 1=1";
$params = [];

if (!empty($statusFilter) && in_array($statusFilter, ['new', 'contacted', 'confirmed', 'completed', 'cancelled'])) {
    $query .= " AND status = ?";
    $params[] = $statusFilter;
}

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get status counts
$statuses = ['new', 'contacted', 'confirmed', 'completed', 'cancelled'];
$statusCounts = [];
foreach ($statuses as $status) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE status = ?");
        $stmt->execute([$status]);
        $statusCounts[$status] = (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        $statusCounts[$status] = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings | Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* All your existing styles here */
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
        .reply-modal-content h2 {
            margin-bottom: 0.5rem;
        }
        .reply-modal-content .booking-info {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        .reply-modal-content .booking-info p {
            margin: 0.3rem 0;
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
        .btn-reply {
            background: #17a2b8;
            color: #fff;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }
        .btn-reply:hover {
            background: #138496;
        }
        .status-badge {
            padding: 0.2rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }
        .status-badge.status-new { background: rgba(23, 162, 184, 0.15); color: #17a2b8; }
        .status-badge.status-contacted { background: rgba(247, 151, 30, 0.15); color: #f7971e; }
        .status-badge.status-confirmed { background: rgba(40, 167, 69, 0.15); color: #28a745; }
        .status-badge.status-completed { background: rgba(108, 117, 125, 0.15); color: #6c757d; }
        .status-badge.status-cancelled { background: rgba(220, 53, 69, 0.15); color: #dc3545; }
        .btn-sm {
            padding: 0.3rem 0.7rem;
            font-size: 0.8rem;
        }
        .btn-danger {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-info {
            background: #17a2b8;
            color: #fff;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-info:hover {
            background: #138496;
        }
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
        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border-left-color: #dc3545;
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
        .filter-bar {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin: 1rem 0;
        }
        .filter-btn {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            background: #fff;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .filter-btn:hover {
            border-color: #f7971e;
            color: #1a1a2e;
        }
        .filter-btn.active {
            background: #f7971e;
            color: #fff;
            border-color: #f7971e;
        }
        .filter-btn .badge {
            background: rgba(0,0,0,0.1);
            padding: 0.05rem 0.5rem;
            border-radius: 10px;
            font-size: 0.7rem;
        }
        .search-bar {
            margin: 1rem 0;
        }
        .search-form {
            display: flex;
            gap: 0.5rem;
            max-width: 500px;
        }
        .search-form input {
            flex: 1;
            padding: 0.6rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .search-form input:focus {
            outline: none;
            border-color: #f7971e;
            box-shadow: 0 0 0 3px rgba(247, 151, 30, 0.1);
        }
        .search-form button {
            padding: 0.6rem 1.2rem;
            background: #f7971e;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .search-form button:hover {
            background: #d67f0a;
        }
        .text-center {
            text-align: center;
        }
        .text-muted {
            color: #6c757d;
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
            .filter-btn {
                font-size: 0.75rem;
                padding: 0.3rem 0.7rem;
            }
            table {
                font-size: 0.85rem;
            }
            table th, table td {
                padding: 0.5rem;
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
                <h1>Booking Requests</h1>
                <div class="top-actions">
                    <a href="test_email.php" class="btn btn-info">
                        <i class="fas fa-envelope"></i> Test Email
                    </a>
                    <a href="export_bookings.php" class="btn btn-primary">
                        <i class="fas fa-download"></i> Export
                    </a>
                </div>
            </div>

            <?php if ($msg = flash('msg')): ?>
                <div class="alert alert-success"><?= clean($msg) ?></div>
            <?php endif; ?>

            <!-- Status Filters -->
            <div class="filter-bar">
                <a href="bookings.php" class="filter-btn <?= !$statusFilter ? 'active' : '' ?>">
                    All <span class="badge"><?= array_sum($statusCounts) ?></span>
                </a>
                <?php foreach ($statuses as $status): ?>
                    <a href="?status=<?= $status ?>" class="filter-btn <?= $statusFilter === $status ? 'active' : '' ?>">
                        <?= ucfirst($status) ?> <span class="badge"><?= $statusCounts[$status] ?? 0 ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Search -->
            <div class="search-bar">
                <form method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search by name, email or phone..." value="<?= clean($search) ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <!-- Bookings Table -->
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($bookings): ?>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td>
                                        <strong><?= clean($booking['name']) ?></strong>
                                        <br>
                                        <small><?= clean($booking['email']) ?></small>
                                        <br>
                                        <small><?= clean($booking['phone']) ?></small>
                                    </td>
                                    <td>
                                        <?= clean($booking['event_type']) ?>
                                        <?php if (!empty($booking['event_location'])): ?>
                                            <br>
                                            <small><i class="fas fa-map-marker-alt"></i> <?= clean($booking['event_location']) ?></small>
                                        <?php endif; ?>
                                        <?php if (!empty($booking['message'])): ?>
                                            <br>
                                            <small class="text-muted"><?= clean(substr($booking['message'], 0, 50)) ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= date('d M Y', strtotime($booking['event_date'])) ?>
                                        <br>
                                        <small>Booked: <?= date('d M Y', strtotime($booking['created_at'] ?? $booking['event_date'])) ?></small>
                                    </td>
                                    <td>
                                        <form method="POST" class="status-form" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                                            <input type="hidden" name="action" value="update_status">
                                            <select name="status" onchange="this.form.submit()" class="status-select">
                                                <option value="new" <?= $booking['status'] === 'new' ? 'selected' : '' ?>>New</option>
                                                <option value="contacted" <?= $booking['status'] === 'contacted' ? 'selected' : '' ?>>Contacted</option>
                                                <option value="confirmed" <?= $booking['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                                <option value="completed" <?= $booking['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                                <option value="cancelled" <?= $booking['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" onclick="viewBooking(<?= $booking['id'] ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-reply" onclick="openReplyModal(<?= $booking['id'] ?>, '<?= clean($booking['name']) ?>', '<?= clean($booking['email']) ?>')">
                                            <i class="fas fa-reply"></i>
                                        </button>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this booking?')">
                                            <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No bookings found</td>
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
            <h2><i class="fas fa-reply"></i> Reply to Customer</h2>
            
            <div class="booking-info" id="bookingInfo">
                <p><strong>Customer:</strong> <span id="customerName"></span></p>
                <p><strong>Email:</strong> <span id="customerEmail"></span></p>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="send_reply">
                <input type="hidden" name="booking_id" id="replyBookingId">
                <input type="hidden" name="reply_to" id="replyTo">
                
                <div class="form-group">
                    <label for="from_name">From Name</label>
                    <input type="text" name="from_name" id="fromName" value="A-kay DJ Links" required>
                </div>
                
                <div class="form-group">
                    <label for="reply_subject">Subject</label>
                    <input type="text" name="reply_subject" id="replySubject" placeholder="Re: Your Booking Enquiry" required>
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
        function viewBooking(id) {
            fetch(`get_booking.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    const detailHtml = `
                        <h2>Booking Details</h2>
                        <p><strong>Name:</strong> ${data.name}</p>
                        <p><strong>Email:</strong> ${data.email}</p>
                        <p><strong>Phone:</strong> ${data.phone}</p>
                        <p><strong>Event:</strong> ${data.event_type}</p>
                        <p><strong>Date:</strong> ${data.event_date}</p>
                        <p><strong>Location:</strong> ${data.event_location || 'Not specified'}</p>
                        <p><strong>Message:</strong> ${data.message || 'No message'}</p>
                        <p><strong>Status:</strong> <span class="status-badge status-${data.status}">${data.status}</span></p>
                        <p><strong>Booked on:</strong> ${data.created_at || 'N/A'}</p>
                        <hr>
                        <button class="btn btn-reply" onclick="closeModal(); openReplyModal(${data.id}, '${data.name}', '${data.email}')">
                            <i class="fas fa-reply"></i> Reply to Customer
                        </button>
                    `;
                    
                    const modal = document.createElement('div');
                    modal.className = 'reply-modal';
                    modal.style.display = 'block';
                    modal.innerHTML = `
                        <div class="reply-modal-content">
                            <span class="close" onclick="this.parentElement.parentElement.remove()">&times;</span>
                            ${detailHtml}
                        </div>
                    `;
                    document.body.appendChild(modal);
                })
                .catch(() => alert('Error loading booking details'));
        }

        function openReplyModal(id, name, email) {
            document.getElementById('replyBookingId').value = id;
            document.getElementById('replyTo').value = email;
            document.getElementById('customerName').textContent = name;
            document.getElementById('customerEmail').textContent = email;
            document.getElementById('replySubject').value = `Re: Your Booking Enquiry with A-kay DJ Links`;
            document.getElementById('replyMessage').value = `Dear ${name},\n\nThank you for your enquiry. We have received your booking request and will get back to you shortly.\n\nBest regards,\nTeam A-kay DJ Links`;
            document.getElementById('replyModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeReplyModal() {
            document.getElementById('replyModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('replyModal');
            if (event.target === modal) {
                closeReplyModal();
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeReplyModal();
            }
        });
    </script>
</body>
</html>