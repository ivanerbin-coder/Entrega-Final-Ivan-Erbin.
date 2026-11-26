<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/Services/AuthService.php';
require_once __DIR__ . '/../app/Controllers/ChatController.php';

$uid = (new AuthService())->requireLogin();
$controller = new ChatController();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = $controller->handleSend($_POST);
}

$vehicleId = (int) ($_GET['vehicle_id'] ?? 0);
$otherId = (int) ($_GET['other_id'] ?? 0);
$state = $controller->workspace($uid, $vehicleId, $otherId);

require_once __DIR__ . '/_header.php';
?>
<div class="chat-layout">
    <aside class="panel">
        <h3 style="margin-bottom: 12px;">Conversaciones</h3>
        <?php if (empty($state['threads'])): ?>
            <p class="meta">Aún no tienes mensajes.</p>
        <?php else: ?>
            <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px;">
                <?php foreach ($state['threads'] as $t): ?>
                    <li>
                        <a href="chat.php?vehicle_id=<?= (int) $t['vehicle_id'] ?>&other_id=<?= (int) $t['other_user_id'] ?>">
                            <strong><?= e($t['other_user_name']) ?></strong>
                            <div class="meta"><?= e($t['vehicle_title']) ?></div>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>

    <section class="panel">
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <?php if ($state['vehicle'] && $otherId > 0): ?>
            <h3 style="margin-bottom: 12px;">Chat sobre: <?= e($state['vehicle']['title']) ?></h3>
            <div id="chatBox" class="chat-box">
                <?php foreach ($state['messages'] as $m): ?>
                    <?php $mine = ((int) $m['sender_id'] === $uid); ?>
                    <div class="msg <?= $mine ? 'msg-mine' : 'msg-other' ?>">
                        <div><?= nl2br(e($m['body'])) ?></div>
                        <div class="meta" style="font-size: 0.72rem; <?= $mine ? 'color: #dbeafe;' : '' ?>">
                            <?= e($m['sender_name']) ?> · <?= e($m['created_at']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <form method="POST" style="display: flex; gap: 10px;">
                <input type="hidden" name="vehicle_id" value="<?= $vehicleId ?>">
                <input type="hidden" name="receiver_id" value="<?= $otherId ?>">
                <input type="text" name="body" placeholder="Escribe tu consulta..." required style="flex: 1; padding: 10px; border: 1px solid var(--gray-200); border-radius: 7px;">
                <button type="submit" class="btn btn-primary">Enviar</button>
            </form>
        <?php else: ?>
            <p class="meta">Selecciona una conversación de la izquierda o inicia un chat desde la ficha de un vehículo.</p>
        <?php endif; ?>
    </section>
</div>
</main>
<script src="assets/js/app.js"></script>
</body>
</html>
