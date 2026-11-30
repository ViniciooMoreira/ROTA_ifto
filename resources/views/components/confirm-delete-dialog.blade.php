<dialog
    id="confirm-delete-dialog"
    class="confirm-delete-dialog"
    aria-labelledby="confirm-delete-title"
    aria-describedby="confirm-delete-message"
>
    <div class="confirm-delete-dialog__panel">
        <h2 id="confirm-delete-title" class="confirm-delete-dialog__title">Confirmar exclusão</h2>
        <p id="confirm-delete-message" class="confirm-delete-dialog__message" data-confirm-message></p>
        <div class="confirm-delete-dialog__actions">
            <button type="button" class="button button--outline" data-confirm-cancel autofocus>
                Cancelar
            </button>
            <button type="button" class="button button--danger" data-confirm-submit>
                Excluir
            </button>
        </div>
    </div>
</dialog>
