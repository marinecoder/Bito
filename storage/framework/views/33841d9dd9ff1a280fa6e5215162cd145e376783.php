<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { background: #000; color: #aaa; font-family: 'DM Sans', sans-serif; -webkit-font-smoothing: antialiased; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        p { font-size: .95rem; font-weight: 500; color: #fff; text-align: center; }
    </style>
</head>
<body>
    <div>
        <?php echo $__env->yieldContent('message'); ?>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\errors\layout.blade.php ENDPATH**/ ?>