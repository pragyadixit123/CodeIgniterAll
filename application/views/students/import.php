<!DOCTYPE html>
<html>
<head>
    <title>Import CSV</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

</head>
<body>

<div class="container mt-5">

    <h3>Bulk Upload Students</h3>

    <form method="post"
          action="<?= site_url('students/importCSV'); ?>"
          enctype="multipart/form-data">

        <input type="file"
               name="csv_file"
               class="form-control mb-3"
               accept=".csv"
               required>

        <button class="btn btn-primary">
            Import CSV
        </button>

    </form>

</div>

</body>
</html>