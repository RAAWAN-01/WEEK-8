<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <style>
        body {
            background-color: #121212;
            color: #e0e0e0;
            font-family: 'Segoe UI', sans-serif;
            max-width: 800px;
            margin: 2rem auto;
            padding: 1rem;
        }

        h2 {
            color: #ffffff;
            border-bottom: 2px solid #333;
            padding-bottom: 0.5rem;
        }

        a {
            color: #90caf9;
            text-decoration: none;
            margin-right: 1rem;
        }

        a:hover {
            text-decoration: underline;
        }

        input, button {
            background-color: #1e1e1e;
            color: #e0e0e0;
            border: 1px solid #444;
            padding: 0.5rem;
            margin-bottom: 1rem;
            width: 100%;
            box-sizing: border-box;
        }

        button {
            background-color: #2196f3;
            border: none;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: #1976d2;
        }

        ul {
            list-style-type: none;
            padding-left: 0;
        }

        li {
            background-color: #1e1e1e;
            margin-bottom: 1rem;
            padding: 1rem;
            border-radius: 6px;
            border: 1px solid #333;
        }

        li ul {
            margin-top: 0.5rem;
            padding-left: 1rem;
        }

        hr {
            border: none;
            border-top: 1px solid #333;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <h2>🌙 Simple Employee CRUD</h2>
    <hr>
    <?php echo $__env->yieldContent('content'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\WORKSHOP-8\app\views/layout.blade.php ENDPATH**/ ?>