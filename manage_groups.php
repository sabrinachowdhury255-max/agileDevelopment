<?php
require 'config.php';
require 'header.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO groups (user_id, name) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $name]);
        header("Location: manage_groups.php");
        exit;
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM groups WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['delete'], $_SESSION['user_id']]);
    header("Location: manage_groups.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM groups WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$groups = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Contact Book</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* Color scheme */
        :root {
            --primary: #4a6cf7;
            --primary-light: #eef2ff;
            --secondary: #6c757d;
            --success: #28a745;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
            --border: #dee2e6;
            --shadow: rgba(0, 0, 0, 0.1);
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark);
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            box-shadow: 0 2px 10px var(--shadow);
            padding: 15px 0;
            margin-bottom: 30px;
            border-radius: 12px;
        }
        
        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }
        
        nav a {
            margin-left: 20px;
            text-decoration: none;
            color: var(--secondary);
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        nav a:hover, nav a.active {
            background: var(--primary-light);
            color: var(--primary);
        }
        
        .content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px var(--shadow);
            margin-bottom: 30px;
        }
        
        h2 {
            color: var(--primary);
            font-weight: 700;
            font-size: 28px;
            margin: 0 0 25px 0;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }
        
        .add-form {
            background: var(--light);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 1px solid var(--border);
        }
        
        .form-group {
            display: flex;
            gap: 12px;
            align-items: flex-end;
        }
        
        input[type="text"] {
            flex: 1;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid var(--border);
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.2);
        }
        
        .btn {
            padding: 12px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        
        .btn:hover {
            background: #3a5bd9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(74, 108, 247, 0.3);
        }
        
        .categories-list {
            margin-top: 30px;
        }
        
        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }
        
        .category-item:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 8px var(--shadow);
            border-color: var(--primary-light);
        }
        
        .category-name {
            font-weight: 600;
            font-size: 16px;
            color: var(--dark);
        }
        
        .delete-btn {
            background: var(--danger);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .delete-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 2px 6px rgba(220, 53, 69, 0.3);
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            padding: 10px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            background: var(--primary-light);
            color: var(--primary);
            text-decoration: none;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--secondary);
            background: var(--light);
            border-radius: 10px;
            border: 1px dashed var(--border);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .header .container {
                flex-direction: column;
                gap: 15px;
            }
            
            nav {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }
            
            nav a {
                margin: 0;
            }
            
            .form-group {
                flex-direction: column;
                align-items: stretch;
            }
            
            .btn {
                width: 100%;
            }
            
            .category-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            
            .delete-btn {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
           <a href="dashboard.php" style="text-decoration: none;">
    
</a>
            
        </div>
    </header>

    <div class="container">
        <div class="content">
            <h2>Manage Categories</h2>
            
            <div class="add-form">
                <form method="post">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Enter new category name" required>
                        <button type="submit" class="btn">➕ Add Category</button>
                    </div>
                </form>
            </div>
            
            <div class="categories-list">
                <?php if (empty($groups)): ?>
                    <div class="empty-state">
                        <p>No categories found. Create your first category above!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($groups as $g): ?>
                        <div class="category-item">
                            <span class="category-name"><?= htmlspecialchars($g['name']) ?></span>
                            <a href="?delete=<?= $g['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this category?')">
                                🗑️ Delete
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <a href="view_contacts.php" class="back-link">← Back to Contacts</a>
        </div>
    </div>

    <script>
        // Simple confirmation for delete actions
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-btn');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this category?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>