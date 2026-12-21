function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

function initResourceTable({ resourcePath, modalId, emptyTitle, emptySubtitle, renderCard }) {
    const modal = document.getElementById(modalId);
    const modalTitle = modal.querySelector('.modal-header h2');
    const modalBody = modal.querySelector('.modal-body');
    const searchInput = document.getElementById('search');
    const grid = document.getElementById('resource-grid');

    let controller = null;
    let timeoutId;

    window.openDeleteModal = async function (button) {
        const id = button.dataset.id;
        modalTitle.textContent = 'Confirm Deletion?';
        modalBody.innerHTML = '<p>Loading...</p>';
        modal.classList.add('open');

        try {
            const response = await fetch(`/${resourcePath}/${id}/delete`);
            if (!response.ok) {
                throw new Error('Could not load content');
            }
            modalBody.innerHTML = await response.text();
        } catch {
            modalBody.innerHTML = '<p class="text-red-600">Failed to load content.</p>';
        }
    };

    window.confirmDelete = async function (button) {
        const id = button.dataset.id;
        const form = document.getElementById('delete-confirmation');
        const token = form.querySelector('input[name="_token"]').value;

        button.disabled = true;
        button.textContent = 'Deleting...';

        try {
            const response = await fetch(`/${resourcePath}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error(`Request failed with status ${response.status}`);
            }

            document
                .querySelector(`#resource-grid button[data-id="${id}"]`)
                ?.closest('.resource-card')
                ?.remove();

            modal.classList.remove('open');
        } catch (error) {
            console.error(error);
            alert('Could not delete the record. Please try again.');
        } finally {
            button.disabled = false;
            button.textContent = 'Yes, Delete';
        }
    };

    document.addEventListener('click', (e) => {
        if (e.target.closest('.modal-close, [data-modal-close]') || e.target === modal) {
            modal.classList.remove('open');
        }
    });

    function renderGrid(items) {
        if (items.length === 0) {
            grid.innerHTML = `
                <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h3 class="text-base font-semibold text-slate-900">${escapeHtml(emptyTitle)}</h3>
                    <p class="text-sm text-slate-500 mt-1">${escapeHtml(emptySubtitle)}</p>
                </div>
            `;
            return;
        }

        grid.innerHTML = items.map((item) => renderCard(item, escapeHtml)).join('');
    }

    async function searchRequest() {
        if (controller) {
            controller.abort();
        }
        controller = new AbortController();

        const params = new URLSearchParams({ search: searchInput.value });

        try {
            const response = await fetch(`/${resourcePath}?${params.toString()}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error(`Server responded with ${response.status}`);
            }

            const items = await response.json();
            renderGrid(items);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Search error:', error);
        }
    }

    searchInput.addEventListener('input', () => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(searchRequest, 300);
    });
}
