@props(['id' => 'app-modal'])

<div id="{{ $id }}" class="modal" role="dialog" aria-modal="true">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Confirm</h2>
            <button type="button" class="modal-close" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body"></div>
    </div>
</div>
