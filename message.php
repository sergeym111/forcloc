<?php
?>
<!-- Модальное окно -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Уведомление</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <?php if ($modalMessage): ?>
                    <?= htmlspecialchars($modalMessage) ?>
                <?php else: ?>
                    Никаких изменений не выполнено.
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Если есть сообщение для модального окна, показываем его
        <?php if ($modalMessage): ?>
        var myModal = new bootstrap.Modal(document.getElementById('exampleModal'), {});
        myModal.show();

        // Редирект на ту же страницу без параметров через 3 секунды
        setTimeout(function() {
            // Получаем текущий URL
            let currentUrl = window.location.origin + window.location.pathname;
            // Редиректим на URL без параметров
            window.location.href = currentUrl;
        }, 3000);
        <?php endif; ?>
    });
</script>

