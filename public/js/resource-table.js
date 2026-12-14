function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

function initResourceTable({ resourcePath, modalId, colspan, emptyTitle, emptySubtitle, renderRow }) {
    const modal = document.getElementById(modalId);
    const modalTitle = modal.querySelector('.modal-header h2');
    const modalBody = modal.querySelector('.modal-body');
    const searchInput = document.getElementById('search');
    const tbody = document.querySelector('table tbody');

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
            modalBody.innerHTML = '<p>Failed to load content.</p>';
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
                .querySelector(`tbody button[data-id="${id}"]`)
                ?.closest('tr')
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

    function renderTable(items) {
        tbody.innerHTML = '';

        if (items.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="${colspan}">
                        <div class="empty-state">
                            <h3>${escapeHtml(emptyTitle)}</h3>
                            <p>${escapeHtml(emptySubtitle)}</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        items.forEach((item) => {
            const row = document.createElement('tr');
            row.innerHTML = renderRow(item, escapeHtml);
            tbody.appendChild(row);
        });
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
            renderTable(items);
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
