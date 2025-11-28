<!DOCTYPE html>
<html>
<head>
    <title>User Details</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .box { width: 300px; margin: auto; border: 1px solid #ccc; padding: 20px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Submitted Details</h2>

    <?php
        // Use null coalescing operator to avoid undefined index warnings
        // And escape output to avoid XSS
        $name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');

        echo "<p><strong>Name:</strong> " . $name . "</p>";
        echo "<p><strong>Email:</strong> " . $email . "</p>";
    ?>
</div>

</body>
</html>
