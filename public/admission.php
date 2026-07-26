<?php
session_start();

$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['valid_data'] ?? [];
$success = $_SESSION['success_message'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Admission Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-card { max-width: 700px; margin: 50px auto; border-radius: 12px; }
    </style>
</head>
<body>

<div class="container">
    <div class="card border-0 shadow-sm form-card">
        <div class="card-header bg-primary text-white py-3 text-center rounded-top">
            <h3 class="fw-bold m-0">Student Admission Portal</h3>
            <p class="mb-0 small opacity-75">Please complete the form below to register your application.</p>
        </div>
        <div class="card-body p-4">
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($errors['db_error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errors['db_error']) ?></div>
            <?php endif; ?>

            <form action="../controller/validation.php" method="POST">
                <input type="hidden" name="source" value="public">

                <div class="row g-3">
                    <!-- Full Name -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($old['full_name'] ?? '') ?>" required>
                        <?php if (isset($errors['name_error'])): ?>
                            <span class="text-danger small"><?= $errors['name_error'] ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Username -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Username</label>
                        <input type="text" name="userName" class="form-control" value="<?= htmlspecialchars($old['userName'] ?? '') ?>" required>
                        <?php if (isset($errors['userName_error'])): ?>
                            <span class="text-danger small"><?= $errors['userName_error'] ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Email Address</label>
                        <input type="email" name="mail" class="form-control" value="<?= htmlspecialchars($old['mail'] ?? '') ?>" required>
                        <?php if (isset($errors['email_error'])): ?>
                            <span class="text-danger small"><?= $errors['email_error'] ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" required>
                        <?php if (isset($errors['phone_number_error'])): ?>
                            <span class="text-danger small"><?= $errors['phone_number_error'] ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Course Selection -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Desired Course</label>
                        <select name="course" class="form-select">
                            <option value="Web Development" <?= ($old['course'] ?? '') === 'Web Development' ? 'selected' : '' ?>>Web Development</option>
                            <option value="Graphics Design" <?= ($old['course'] ?? '') === 'Graphics Design' ? 'selected' : '' ?>>Graphics Design</option>
                            <option value="Digital Marketing" <?= ($old['course'] ?? '') === 'Digital Marketing' ? 'selected' : '' ?>>Digital Marketing</option>
                            <option value="App Development" <?= ($old['course'] ?? '') === 'App Development' ? 'selected' : '' ?>>App Development</option>
                        </select>
                    </div>

                    <!-- Payment Channel -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Payment Channel</label>
                        <select name="payment" class="form-select">
                            <option value="Bkash" <?= ($old['payment'] ?? '') === 'Bkash' ? 'selected' : '' ?>>Bkash</option>
                            <option value="Nagad" <?= ($old['payment'] ?? '') === 'Nagad' ? 'selected' : '' ?>>Nagad</option>
                            <option value="Cash" <?= ($old['payment'] ?? '') === 'Cash' ? 'selected' : '' ?>>Cash</option>
                            <option value="Bank Transfer" <?= ($old['payment'] ?? '') === 'Bank Transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                        </select>
                    </div>

                    <!-- Tuition Amount -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Tuition Amount ($)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" value="<?= htmlspecialchars($old['amount'] ?? '') ?>" required>
                        <?php if (isset($errors['amount_error'])): ?>
                            <span class="text-danger small"><?= $errors['amount_error'] ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Payment Date -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Payment Date</label>
                        <input type="date" name="amount_date" class="form-control" value="<?= htmlspecialchars($old['amount_date'] ?? date('Y-m-d')) ?>" required>
                        <?php if (isset($errors['date_error'])): ?>
                            <span class="text-danger small"><?= $errors['date_error'] ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Gender -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small d-block">Gender</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" value="Male" <?= ($old['gender'] ?? 'Male') === 'Male' ? 'checked' : '' ?>>
                            <label class="form-check-label">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" value="Female" <?= ($old['gender'] ?? '') === 'Female' ? 'checked' : '' ?>>
                            <label class="form-check-label">Female</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 
unset($_SESSION['form_errors']);
unset($_SESSION['valid_data']);
unset($_SESSION['success_message']);
?>