<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <title>Add Student Info</title>
    <!-- Simple styling layout via Bootstrap CDN -->
    <link rel="stylesheet" href="https://jsdelivr.net">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <style>
        @media (min-width: 1025px) {
.h-custom {
height: 100vh !important;
}
}
    </style>
</head>
<body>
                <div class="container mt-5">
                    <a href="<?= base_url('students'); ?>" class="btn btn-info">
    Student List
</a>
                    <div class="row justify-content-center">
                        
                        <div class="col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">Register New Student</h5>
                                </div>
                                <div class="card-body">

                                    <!-- Flash messages for operational confirmation -->
                                    <?php if($this->session->flashdata('success')): ?>
                                        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
                                    <?php endif; ?>
                                    <?php if($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
                                    <?php endif; ?>

                                    <!-- Form initialization through built-in helper -->
                                   

                                    <form role="form" method="post" action="<?= base_url('students/store'); ?>" enctype="multipart/form-data">
                                        <div class="mb-3">
                                            <label class="form-label">Full Name</label>
                                            <input type="text" name="student_name" class="form-control" value="<?php echo set_value('student_name'); ?>">
                                            <span class="text-danger small"><?php echo form_error('student_name'); ?></span>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Email Address</label>
                                            <input type="text" name="student_email" class="form-control" value="<?php echo set_value('student_email'); ?>">
                                            <span class="text-danger small"><?php echo form_error('student_email'); ?></span>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Phone</label>
                                            <input type="number" name="student_phone" class="form-control" value="<?php echo set_value('student_phone'); ?>">
                                            <span class="text-danger small"><?php echo form_error('student_phone'); ?></span>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Gender</label>
                                            <select class="form-control" name="student_gender">
                                                <option value="">Select</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                            <span class="text-danger small"><?php echo form_error('student_gender'); ?></span>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Image</label>
                                            <input type="file" name="student_image" class="form-control" value="<?php echo set_value('student_image'); ?>">
                                            <span class="text-danger small"><?php echo form_error('student_image'); ?></span>
                                        </div>


                                        <button type="submit" class="btn btn-primary w-100">Save Student Records</button>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
</body>
</html>
