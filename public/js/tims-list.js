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
        actionsCell.style.display = 'flex';
        actionsCell.style.gap = '6px';
        actionsCell.style.flexWrap = 'wrap';

        const encodedId = encodeURIComponent(String(recordId));

        const viewLink = document.createElement('a');
        viewLink.href = `${baseUrl}/${encodedId}`;
        viewLink.className = 'btn btn-primary btn-sm';
        viewLink.textContent = 'View';
        actionsCell.appendChild(viewLink);

        const editLink = document.createElement('a');
        editLink.href = `${baseUrl}/${encodedId}/edit`;
        editLink.className = 'btn btn-warning btn-sm';
        editLink.textContent = 'Edit';
        actionsCell.appendChild(editLink);

        const deleteForm = document.createElement('form');
        deleteForm.action = `${baseUrl}/${encodedId}`;
        deleteForm.method = 'POST';
        deleteForm.className = 'inline-form';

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
        deleteButton.className = 'btn btn-danger btn-sm';
        deleteButton.textContent = 'Delete';
        deleteButton.addEventListener('click', (event) => {
            if (!confirm('Are you sure you want to delete this record?')) {
                event.preventDefault();
            }
        });
        deleteForm.appendChild(deleteButton);

        actionsCell.appendChild(deleteForm);

        return actionsCell;
    },
};
