window.TimsList = {
    setError(banner, message) {
        if (!banner) {
            return;
        }

        if (message) {
            banner.textContent = message;
            banner.style.display = 'block';
        } else {
            banner.textContent = '';
            banner.style.display = 'none';
        }
    },

    buildActionsCell(baseUrl, recordId, csrfToken) {
        const actionsCell = document.createElement('td');
        actionsCell.className = 'whitespace-nowrap px-4 py-3.5';

        const actions = document.createElement('div');
        actions.className = 'flex items-center gap-2';

        const encodedId = encodeURIComponent(String(recordId));

        const viewLink = document.createElement('a');
        viewLink.href = `${baseUrl}/${encodedId}`;
        viewLink.className = 'inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-700';
        viewLink.textContent = 'View';
        actions.appendChild(viewLink);

        const editLink = document.createElement('a');
        editLink.href = `${baseUrl}/${encodedId}/edit`;
        editLink.className = 'inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50';
        editLink.textContent = 'Edit';
        actions.appendChild(editLink);

        const deleteForm = document.createElement('form');
        deleteForm.action = `${baseUrl}/${encodedId}`;
        deleteForm.method = 'POST';
        deleteForm.className = 'inline-flex';

        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = csrfToken;
        deleteForm.appendChild(tokenInput);

        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        deleteForm.appendChild(methodInput);

        const deleteButton = document.createElement('button');
        deleteButton.type = 'submit';
        deleteButton.className = 'inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-red-700';
        deleteButton.textContent = 'Delete';
        deleteButton.addEventListener('click', (event) => {
            if (!confirm('Are you sure you want to delete this record?')) {
                event.preventDefault();
            }
        });
        deleteForm.appendChild(deleteButton);

        actions.appendChild(deleteForm);
        actionsCell.appendChild(actions);

        return actionsCell;
    },
};
