<?php
require_once 'model\config.php';
require_once 'controller\TaskManager.php';

// Initialiser le gestionnaire de tâches
$taskManager = new TaskManager();
$message = '';
$messageType = '';

// Vérifier si la base de données existe
try {
    $taskCount = $taskManager->getTaskCount();
} catch (Exception $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

// Gérer les actions POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? 0;
    $description = trim($_POST['description'] ?? '');
    
    switch ($action) {
        case 'ajouter':
            if (!empty($description)) {
                $taskManager->add($description);
                $message = '✅ Tâche ajoutée avec succès!';
                $messageType = 'success';
                header('Location: index.php?message=' . urlencode($message) . '&type=' . $messageType);
                exit();
            } else {
                $message = '⚠️ La description ne peut pas être vide.';
                $messageType = 'error';
            }
            break;
            
        case 'modifier':
            if (!empty($description) && $id > 0) {
                $taskManager->update($id, $description);
                $message = '✏️ Tâche modifiée avec succès!';
                $messageType = 'success';
                header('Location: index.php?message=' . urlencode($message) . '&type=' . $messageType);
                exit();
            }
            break;
            
        case 'supprimer':
            if ($id > 0) {
                $taskManager->delete($id);
                $message = '🗑️ Tâche supprimée avec succès!';
                $messageType = 'success';
                header('Location: index.php?message=' . urlencode($message) . '&type=' . $messageType);
                exit();
            }
            break;
    }
}

// Récupérer le message de l'URL
if (isset($_GET['message'])) {
    $message = urldecode($_GET['message']);
    $messageType = $_GET['type'] ?? 'info';
}

// Récupérer toutes les tâches
$tasks = $taskManager->getAll();
$taskCount = $taskManager->getTaskCount();

// Gestion du thème
$theme = $_COOKIE['theme'] ?? 'light';
if (isset($_GET['theme'])) {
    $theme = $_GET['theme'];
    setcookie('theme', $theme, time() + (86400 * 30), "/");
}
?>

<!DOCTYPE html>
<html lang="fr" class="<?php echo $theme; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🚀Gestionnaire tâche  </title>
    <style>
:root {
    --primary: #6366f1;
    --primary-dark: #4f46e5;
    --secondary: #06b6d4;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --light: #f8fafc;
    --dark: #1e293b;
    --gray: #64748b;
}

.light {
    /* CHANGÉ : Utiliser l'image claire comme background */
    --bg-primary: url('fond_clair.jpg');
    /* RESTÉ IDENTIQUE */
    --bg-secondary: #f8fafc;
    --bg-card: rgba(255, 255, 255, 0.9);
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --border: #e2e8f0;
    --shadow: rgba(0, 0, 0, 0.1);
}

.dark {
    /* CHANGÉ : Utiliser l'image sombre comme background */
    --bg-primary: url('fond_sombre.jpg');
    /* RESTÉ IDENTIQUE */
    --bg-secondary: #1e293b;
    --bg-card: rgba(30, 41, 59, 0.9);
    --text-primary: #f1f5f9;
    --text-secondary: #cbd5e1;
    --border: #475569;
    --shadow: rgba(0, 0, 0, 0.3);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* CHANGÉ : Pour utiliser correctement l'image de background */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: var(--bg-primary);
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;
    color: var(--text-primary);
    min-height: 100vh;
    transition: all 0.3s ease;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

/* Header */
.header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 2rem;
    border-radius: 20px;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
}

.header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
    background-size: cover;
}

.header-content {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.logo {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 1.8rem;
    font-weight: 700;
}

.logo i {
    font-size: 2.2rem;
}

.header-controls {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.theme-toggle {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.theme-toggle:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

.stats {
    background: rgba(255, 255, 255, 0.2);
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Message */
.message {
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    animation: slideIn 0.5s ease;
}

@keyframes slideIn {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.message.success {
    background: #d1fae5;
    color: #065f46;
    border-left: 4px solid var(--success);
}

.message.error {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid var(--danger);
}

.message.info {
    background: #dbeafe;
    color: #1e40af;
    border-left: 4px solid var(--primary);
}

/* Cards */
.card {
    background: var(--bg-card);
    backdrop-filter: blur(10px);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 5px 15px var(--shadow);
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.card-title {
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Form */
.task-form textarea {
    width: 100%;
    padding: 1rem;
    border: 2px solid var(--border);
    border-radius: 10px;
    background: var(--bg-secondary);
    color: var(--text-primary);
    font-size: 1rem;
    resize: vertical;
    min-height: 120px;
    transition: all 0.3s ease;
}

.task-form textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
}

.form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    flex-wrap: wrap;
}

/* Buttons */
.btn {
    padding: 0.8rem 1.5rem;
    border: none;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
}

.btn-secondary {
    background: var(--bg-secondary);
    color: var(--text-primary);
    border: 2px solid var(--border);
}

.btn-secondary:hover {
    background: var(--border);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
}

/* Task List */
.task-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.task-item {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    transition: all 0.3s ease;
    position: relative;
}

.task-item:hover {
    border-color: var(--primary);
    box-shadow: 0 5px 15px var(--shadow);
}

.task-content {
    flex: 1;
}

.task-description {
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 0.5rem;
}

.task-meta {
    display: flex;
    gap: 1rem;
    font-size: 0.9rem;
    color: var(--text-secondary);
    flex-wrap: wrap;
}

.task-date {
    display: flex;
    align-items: center;
    gap: 0.3rem;
}

.task-actions {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    padding: 0.5rem;
    border: none;
    border-radius: 8px;
    background: var(--bg-secondary);
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
}

.action-btn:hover {
    background: var(--primary);
    color: white;
    transform: scale(1.1);
}

.action-btn.delete:hover {
    background: var(--danger);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

/* Hidden class */
.hidden {
    display: none;
}

/* Footer */
.footer {
    text-align: center;
    padding: 2rem;
    color: black;
    font-size: 0.9rem;
    border-top: 1px solid var(--border);
    margin-top: 3rem;
}

/* Responsive */
@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        text-align: center;
    }
    
    .task-item {
        flex-direction: column;
    }
    
    .task-actions {
        align-self: flex-end;
    }
    
    .card-header {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* Priority indicator */
.priority {
    display: inline-block;
    padding: 0.2rem 0.8rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
}

.priority.high {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
}

.priority.medium {
    background: rgba(245, 158, 11, 0.2);
    color: #f59e0b;
}

.priority.low {
    background: rgba(16, 185, 129, 0.2);
    color: #10b981;
}

/* Animation for tasks */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.task-item {
    animation: fadeIn 0.5s ease;
}
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-content">
                <div class="logo">
                    <i>🚀</i>
                    <span>TaskFlow Pro</span>
                    <br>
                    
                </div>
                
                <div class="header-controls">
                    <div class="stats">
                        <i>📊</i>
                        <span><?php echo $taskCount; ?> tâches</span>
                    </div>
                    
                    <button class="theme-toggle" onclick="toggleTheme()">
                        <i><?php echo $theme === 'dark' ? '☀️' : '🌙'; ?></i>
                        <span><?php echo $theme === 'dark' ? 'Mode clair' : 'Mode sombre'; ?></span>
                    </button>
                </div>
            </div>
        </header>
        
        <!-- Messages -->
        <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <i><?php echo $messageType === 'success' ? '✅' : ($messageType === 'error' ? '❌' : 'ℹ️'); ?></i>
            <span><?php echo htmlspecialchars($message); ?></span>
        </div>
        <?php endif; ?>
        
        <!-- Nouvelle tâche -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i>✏️</i>
                    <?php echo isset($_GET['edit']) ? 'Modifier la tâche' : 'Nouvelle tâche'; ?>
                </h2>
            </div>
            
            <form method="POST" class="task-form">
                <textarea 
                    name="description" 
                    id="description" 
                    placeholder="Décrivez votre tâche ici..."
                    required><?php echo isset($_GET['edit']) && isset($_GET['desc']) ? htmlspecialchars(urldecode($_GET['desc'])) : ''; ?></textarea>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" name="action" value="<?php echo isset($_GET['edit']) ? 'modifier' : 'ajouter'; ?>">
                        <i><?php echo isset($_GET['edit']) ? '💾' : '➕'; ?></i>
                        <?php echo isset($_GET['edit']) ? 'Modifier' : 'Ajouter'; ?>
                    </button>
                    
                    <?php if (isset($_GET['edit'])): ?>
                    <input type="hidden" name="id" value="<?php echo $_GET['edit']; ?>">
                    <a href="index.php" class="btn btn-secondary">
                        <i>❌</i>
                        Annuler
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <!-- Liste des tâches -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i>📋</i>
                    Vos tâches
                </h2>
                <span class="priority medium"><?php echo $taskCount; ?> au total</span>
            </div>
            
            <div class="task-list">
                <?php if (count($tasks) > 0): ?>
                    <?php foreach ($tasks as $task): 
                        $created = new DateTime($task->getDateCreation());
                        $modified = new DateTime($task->getDateModification());
                        $isModified = $created != $modified;
                    ?>
                    <div class="task-item">
                        <div class="task-content">
                            <div class="task-description">
                                <?php echo nl2br(htmlspecialchars($task->getDescription())); ?>
                            </div>
                            
                            <div class="task-meta">
                                <div class="task-date">
                                    <i>📅</i>
                                    <span>Créée le <?php echo $created->format('d/m/Y H:i'); ?></span>
                                </div>
                                
                                <?php if ($isModified): ?>
                                <div class="task-date">
                                    <i>✏️</i>
                                    <span>Modifiée le <?php echo $modified->format('d/m/Y H:i'); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="task-actions">
                            <a href="index.php?edit=<?php echo $task->getId(); ?>&desc=<?php echo urlencode($task->getDescription()); ?>" 
                               class="action-btn edit" title="Modifier">
                                <i>✏️</i>
                            </a>
                            
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $task->getId(); ?>">
                                <button type="submit" 
                                        name="action" 
                                        value="supprimer" 
                                        class="action-btn delete" 
                                        title="Supprimer"
                                        onclick="return confirm('Voulez-vous vraiment supprimer cette tâche ?')">
                                    <i>🗑️</i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i>📭</i>
                        <h3>Aucune tâche pour le moment</h3>
                        <p>Commencez par ajouter votre première tâche !</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="footer">
            <p>🚀  • Gestionnaire de tâches v 2.0 </p><br>
            <br>
            <p>© <?php echo date('Y'); ?> • Contacter le developpeur :<br></p>
            <ul>
                <li> <a href="mail:landryravalison67@gmail.com" class="bouton">Envoyer un email</a></li>
                </ul>

        </footer>
    </div>
    
    <script>
        function toggleTheme() {
            const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            window.location.href = `index.php?theme=${newTheme}`;
        }
        
        // Focus sur le textarea si on est en mode édition
        <?php if (isset($_GET['edit'])): ?>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('description').focus();
            document.getElementById('description').scrollIntoView({ behavior: 'smooth' });
        });
        <?php endif; ?>
        
        // Auto-resize textarea
        const textarea = document.getElementById('description');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        }
        
        // Ajouter des animations aux tâches
        document.addEventListener('DOMContentLoaded', function() {
            const taskItems = document.querySelectorAll('.task-item');
            taskItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>