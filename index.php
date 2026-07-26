<?php 
include_once './layouts/header.php';
include_once './database/env.php';

// Fetch Summary Stats
$total_query = "SELECT COUNT(*) as total FROM `admission_form`";
$total_res = mysqli_query($connection, $total_query);
$total_row = $total_res ? mysqli_fetch_assoc($total_res) : ['total' => 0];
$total_students = $total_row['total'] ?? 0;

// Paid Data
$paid_query = "SELECT COUNT(*) as total, SUM(`amount`) as paid_total FROM `admission_form` WHERE `transaction_status` = 'Paid'";
$paid_res = mysqli_query($connection, $paid_query);
$paid_data = $paid_res ? mysqli_fetch_assoc($paid_res) : ['total' => 0, 'paid_total' => 0.00];
$paid_students = $paid_data['total'] ?? 0;
$paid_amount = $paid_data['paid_total'] ?? 0.00;

// Unpaid Data
$unpaid_query = "SELECT COUNT(*) as total, SUM(`amount`) as unpaid_total FROM `admission_form` WHERE `transaction_status` = 'Unpaid'";
$unpaid_res = mysqli_query($connection, $unpaid_query);
$unpaid_data = $unpaid_res ? mysqli_fetch_assoc($unpaid_res) : ['total' => 0, 'unpaid_total' => 0.00];
$unpaid_students = $unpaid_data['total'] ?? 0;
$unpaid_amount = $unpaid_data['unpaid_total'] ?? 0.00;

// Recent Enrollments
$recent_query = "SELECT * FROM `admission_form` ORDER BY `id` DESC LIMIT 6";
$recent_res = mysqli_query($connection, $recent_query);
$recent_students = $recent_res ? mysqli_fetch_all($recent_res, MYSQLI_ASSOC) : [];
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

  .dashboard-hero {
    background: linear-gradient(135deg, var(--slate-dark) 0%, var(--slate-card) 100%);
    color: #ffffff;
    border-radius: 16px;
    padding: 32px;
  }

  .stat-card {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
  }

  .icon-shape {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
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

    <!-- Top Hero Banner -->
    <div class="dashboard-hero mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-bold mb-2" style="font-size: 12px;">
                    ADMINISTRATOR PORTAL
                </span>
                <h2 class="fw-bold m-0" style="font-size: 28px;">Management Overview</h2>
                <p class="text-white-50 m-0 mt-1" style="font-size: 14px;">Real-time tuition metrics, total enrollment figures, and quick student actions.</p>
            </div>
            <div>
                <a href="./list.php" class="btn btn-indigo px-4 py-2.5 fw-semibold shadow-sm" style="font-size: 14px; border-radius: 8px;">
                    View Full Student Registry →
                </a>
            </div>
        </div>
    </div>

    <!-- Analytics Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Students -->
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Total Registered</span>
                        <h2 class="fw-bold text-dark m-0 mt-1" style="font-size: 28px;"><?= $total_students ?></h2>
                        <span class="text-muted" style="font-size: 13px;">Active Enrolled Students</span>
                    </div>
                    <div class="icon-shape" style="background-color: var(--indigo-subtle); color: var(--indigo-text);">
                        👥
                    </div>
                </div>
            </div>
        </div>

        <!-- Cleared Fees -->
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Fees Cleared</span>
                        <h2 class="fw-bold m-0 mt-1" style="font-size: 28px; color: var(--emerald-accent);">$<?= number_format($paid_amount, 2) ?></h2>
                        <span class="text-muted" style="font-size: 13px;"><?= $paid_students ?> Paid Students</span>
                    </div>
                    <div class="icon-shape" style="background-color: var(--emerald-subtle); color: var(--emerald-text);">
                        ✓
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Balance -->
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Pending Balance</span>
                        <h2 class="fw-bold m-0 mt-1" style="font-size: 28px; color: var(--rose-accent);">$<?= number_format($unpaid_amount, 2) ?></h2>
                        <span class="text-muted" style="font-size: 13px;"><?= $unpaid_students ?> Unpaid Students</span>
                    </div>
                    <div class="icon-shape" style="background-color: var(--rose-subtle); color: var(--rose-text);">
                        ⏳
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Admissions Table Card -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom border-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold m-0 text-dark" style="font-size: 16px;">Recent Registrations</h5>
                <p class="text-muted m-0" style="font-size: 12px;">Latest enrolled students and transaction status</p>
            </div>
            <a href="./list.php" class="btn btn-sm btn-light border text-secondary fw-semibold px-3" style="font-size: 12px; border-radius: 6px;">
                All Records
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-custom align-middle mb-0">
                <thead style="background-color: #0f172a; color: #f8fafc;">
                    <tr>
                        <th scope="col" class="ps-4 fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">ID</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Student</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Course</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Tuition</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Payment Date</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Method</th>
                        <th scope="col" class="fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                        <th scope="col" class="pe-4 text-end fw-semibold" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Action</th>
                    </tr>
                </thead>
                <tbody style="background-color: #ffffff;">
                    <?php if (count($recent_students) > 0): ?>
                        <?php foreach($recent_students as $student): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td class="ps-4 text-secondary fw-semibold" style="font-size: 13px;">#<?= $student['id'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-initial">
                                            <?= strtoupper(substr($student['name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark mb-0" style="font-size: 14px;"><?= htmlspecialchars($student['name']) ?></div>
                                            <div class="text-muted" style="font-size: 12px;"><?= htmlspecialchars($student['email']) ?></div>
                                        </div>
                                    </div>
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
                                    <a href="./controller/manage_student.php?action=toggle_payment&id=<?= $student['id'] ?>&current_status=<?= $student['transaction_status'] ?>" 
                                       class="btn btn-sm <?= $student['transaction_status'] === 'Paid' ? 'btn-outline-warning' : 'btn-outline-success' ?> px-3 py-1 fw-medium"
                                       style="font-size: 12px; border-radius: 6px;"
                                       title="Toggle Payment Status">
                                        <?= $student['transaction_status'] === 'Paid' ? 'Mark Unpaid' : 'Mark Paid' ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <div style="font-size: 32px; margin-bottom: 8px;">📥</div>
                                <p class="m-0" style="font-size: 14px;">No student records found in the system.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once './layouts/footer.php'; ?>