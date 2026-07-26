<?php 
include_once './layouts/header.php';
include_once './database/env.php';

// Search and Filter Handling
$search = isset($_GET['search']) ? mysqli_real_escape_string($connection, trim($_GET['search'])) : '';
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($connection, $_GET['status']) : '';

$where_clauses = [];
if (!empty($search)) {
    $where_clauses[] = "(`name` LIKE '%$search%' OR `email` LIKE '%$search%' OR `phone` LIKE '%$search%' OR `username` LIKE '%$search%')";
}
if (!empty($status_filter)) {
    $where_clauses[] = "`transaction_status` = '$status_filter'";
}

$where_sql = count($where_clauses) > 0 ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

$query = "SELECT * FROM `admission_form` $where_sql ORDER BY `id` DESC";
$res = mysqli_query($connection, $query);
$students = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
?>

<style>
  :root {
    --slate-dark: #0f172a;
    --slate-card: #1e293b;
    --emerald-accent: #059669;
    --emerald-subtle: #d1fae5;
    --emerald-text: #065f46;
    --rose-accent: #e11d48;
    --rose-subtle: #ffe4e6;
    --rose-text: #9f1239;
    --indigo-primary: #4f46e5;
    --indigo-subtle: #e0e7ff;
    --indigo-text: #3730a3;
  }

  body {
    background-color: #f8fafc;
  }

  .registry-hero {
    background: linear-gradient(135deg, var(--slate-dark) 0%, var(--slate-card) 100%);
    color: #ffffff;
    border-radius: 16px;
    padding: 32px;
  }

  .table-custom tbody tr {
    transition: background-color 0.2s ease;
  }

  .table-custom tbody tr:hover {
    background-color: #f1f5f9;
  }

  .avatar-initial {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 15px;
    box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);
  }

  /* Custom Contrast Badges */
  .badge-paid {
    background-color: var(--emerald-subtle);
    color: var(--emerald-text);
    border: 1px solid #a7f3d0;
  }

  .badge-unpaid {
    background-color: var(--rose-subtle);
    color: var(--rose-text);
    border: 1px solid #fecdd3;
  }

  .badge-course {
    background-color: var(--indigo-subtle);
    color: var(--indigo-text);
    border: 1px solid #c7d2fe;
  }

  .search-card {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
  }

  .btn-indigo {
    background-color: var(--indigo-primary);
    color: #ffffff;
    border: none;
  }

  .btn-indigo:hover {
    background-color: #4338ca;
    color: #ffffff;
  }
</style>

<div class="container my-4">

    <!-- Hero Header Banner -->
    <div class="registry-hero mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-bold" style="font-size: 12px;">
                        STUDENT REGISTRY
                    </span>
                    <span class="badge bg-emerald-accent text-white px-3 py-2 rounded-pill fw-semibold" style="font-size: 12px; background-color: #059669;">
                        <?= count($students) ?> Active Records
                    </span>
                </div>
                <h2 class="fw-bold m-0" style="font-size: 28px;">Enrollment Management</h2>
                <p class="text-white-50 m-0 mt-1" style="font-size: 14px;">Review student applications, manage course tuition statuses, and perform administration tasks.</p>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="search-card p-3 shadow-sm mb-4">
        <form method="GET" action="./list.php" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control bg-light border-0 px-3 py-2" 
                       style="font-size: 14px;"
                       placeholder="Search student name, email, phone, or username..." 
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select bg-light border-0 py-2" style="font-size: 14px;">
                    <option value="">All Payment Statuses</option>
                    <option value="Paid" <?= $status_filter === 'Paid' ? 'selected' : '' ?>>Paid Only</option>
                    <option value="Unpaid" <?= $status_filter === 'Unpaid' ? 'selected' : '' ?>>Unpaid Only</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-indigo w-100 fw-semibold py-2" style="font-size: 14px;">Filter</button>
                <?php if (!empty($search) || !empty($status_filter)): ?>
                    <a href="./list.php" class="btn btn-light border w-100 fw-semibold py-2" style="font-size: 14px;">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Registry Table Card -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-custom align-middle mb-0">
                <thead style="background-color: #0f172a; color: #f8fafc;">
                    <tr>
                        <th scope="col" class="ps-4 fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">ID</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Student</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Contact & Gender</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Course</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Tuition</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Payment Date</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Method</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                        <th scope="col" class="pe-4 text-end fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Actions</th>
                    </tr>
                </thead>
                <tbody style="background-color: #ffffff;">
                    <?php if (count($students) > 0): ?>
                        <?php foreach($students as $student): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td class="ps-4 text-secondary fw-semibold" style="font-size: 13px;">#<?= $student['id'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-initial">
                                            <?= strtoupper(substr($student['name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark mb-0" style="font-size: 14px;"><?= htmlspecialchars($student['name']) ?></div>
                                            <div class="text-muted" style="font-size: 12px;">@<?= htmlspecialchars($student['username']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-dark fw-medium" style="font-size: 13px;"><?= htmlspecialchars($student['email']) ?></div>
                                    <div class="text-muted" style="font-size: 12px;"><?= htmlspecialchars($student['phone']) ?> • <?= htmlspecialchars($student['gender'] ?? 'Male') ?></div>
                                </td>
                                <td>
                                    <span class="badge badge-course px-3 py-1.5 fw-semibold" style="font-size: 12px; border-radius: 6px;">
                                        <?= htmlspecialchars($student['course'] ?? 'Web Development') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 14px;">$<?= number_format($student['amount'] ?? 0, 2) ?></div>
                                </td>
                                <td>
                                    <span class="text-dark fw-medium" style="font-size: 13px;">
                                        <?= !empty($student['amount_date']) ? date('M d, Y', strtotime($student['amount_date'])) : '—' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2.5 py-1 fw-medium" style="font-size: 12px; border-radius: 6px;">
                                        <?= htmlspecialchars($student['payment']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if(($student['transaction_status'] ?? 'Unpaid') === 'Paid'): ?>
                                        <span class="badge badge-paid px-3 py-1.5 rounded-pill fw-semibold" style="font-size: 12px;">Paid</span>
                                    <?php else: ?>
                                        <span class="badge badge-unpaid px-3 py-1.5 rounded-pill fw-semibold" style="font-size: 12px;">Unpaid</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-1">
                                        <!-- Toggle Payment Status -->
                                        <a href="./controller/manage_student.php?action=toggle_payment&id=<?= $student['id'] ?>&current_status=<?= $student['transaction_status'] ?>" 
                                           class="btn btn-sm <?= $student['transaction_status'] === 'Paid' ? 'btn-outline-warning' : 'btn-outline-success' ?> px-3 py-1 fw-medium"
                                           style="font-size: 12px; border-radius: 6px;"
                                           title="Toggle Payment Status">
                                            <?= $student['transaction_status'] === 'Paid' ? 'Mark Unpaid' : 'Mark Paid' ?>
                                        </a>

                                        <!-- Delete with Confirmation -->
                                        <a href="./controller/manage_student.php?action=delete&id=<?= $student['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger px-3 py-1 fw-medium"
                                           style="font-size: 12px; border-radius: 6px;"
                                           onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars(addslashes($student['name'])) ?>? This action cannot be undone.');"
                                           title="Delete Record">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <div style="font-size: 32px; margin-bottom: 8px;">📑</div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 16px;">No Student Records Found</h6>
                                <p class="text-muted m-0" style="font-size: 13px;">Try adjusting your search query or status filter criteria.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once './layouts/footer.php'; ?>