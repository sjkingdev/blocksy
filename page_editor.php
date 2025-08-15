<?php
// page_editor.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Page Editor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="editor.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <h1 class="mb-4">Page Editor</h1>

    <!-- Toolbar -->
    <div class="mb-3 d-flex gap-2">
        <button id="addRowBtn" class="btn btn-primary">Add Row</button>
        <button id="saveBtn" class="btn btn-success">Save Page</button>
    </div>

    <!-- Page content area -->
    <div id="pageContent" class="border p-3 rounded" style="min-height: 400px;">
        <!-- Rows will be added here -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="editor.js"></script>
</body>
</html>
