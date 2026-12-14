initResourceTable({
    resourcePath: 'students',
    modalId: 'student-modal',
    colspan: 5,
    emptyTitle: 'No students found',
    emptySubtitle: 'Try a different search term.',
    renderRow: (student, escapeHtml) => `
        <td>${student.id}</td>
        <td>${escapeHtml(student.name)}</td>
        <td>${escapeHtml(student.email)}</td>
        <td>${escapeHtml(student.phone)}</td>
        <td>
            <a href="/students/${student.id}">View</a>
            <a href="/students/${student.id}/edit">Edit</a>
            <button type="button" class="btn btn-danger" data-id="${student.id}" onclick="openDeleteModal(this)">Delete</button>
        </td>
    `,
});
